<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Aircraft;
use App\Models\Airport;
use App\Models\Flight;
use App\Models\Bookings;
use App\Models\Coupon;
use App\Models\PaymentTransaction;
use App\Models\Notification;
use App\Models\AuditLog;

class HomeController extends Controller
{
    /**
     * Display the main FlyEase landing page with active flights and deals.
     */
    public function index(Request $request)
    {
        // 1. Fetch active scheduled flights (deduplicated & 100% FlyEase branded)
        $flights = $this->getDistinctScheduledFlights();

        // 2. Fetch active coupons
        $coupons = Coupon::where('is_active', true)->get();

        // 3. Check for any query-based search results
        $searchResults = null;
        $searchParams = null;
        if ($request->has('origin') || $request->has('destination') || $request->has('trip')) {
            $searchResults = $this->queryFlights($request);
            $searchParams = $request->all();
        }

        return view('main', compact('flights', 'coupons', 'searchResults', 'searchParams'));
    }

    /**
     * Public flight search endpoint.
     */
    public function search(Request $request)
    {
        $searchResults = $this->queryFlights($request);
        $searchParams = $request->all();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'count' => $searchResults->count(),
                'flights' => $searchResults,
            ]);
        }

        // Redirect back to main page with search results and scroll target
        $flights = $this->getDistinctScheduledFlights();
        $coupons = Coupon::where('is_active', true)->get();

        return view('main', compact('flights', 'coupons', 'searchResults', 'searchParams'));
    }

    /**
     * Resolve carrier name to 100% consistent FlyEase branding.
     */
    private function sanitizeFlyEaseAirline($aircraft)
    {
        $carrier = trim($aircraft->airline_name ?? '');
        if (empty($carrier) || !str_starts_with($carrier, 'FlyEase')) {
            if (stripos($carrier, 'Singapore') !== false || stripos($carrier, 'Qatar') !== false || stripos($carrier, 'Emirates') !== false) {
                return 'FlyEase Premium';
            } elseif (stripos($carrier, 'Express') !== false || stripos($carrier, 'Spice') !== false || stripos($carrier, 'IndiGo') !== false) {
                return 'FlyEase Express';
            }
            return 'FlyEase Air';
        }
        return $carrier;
    }

    /**
     * Retrieve active scheduled flights, ensuring distinct routes/schedules
     * and strictly consistent FlyEase branding.
     */
    private function getDistinctScheduledFlights()
    {
        $flights = Flight::with(['departureAirport', 'arrivalAirport', 'aircraft'])
                    ->where('departure_time', '>=', Carbon::now()->subHours(6))
                    ->orderBy('departure_time', 'asc')
                    ->get();

        if ($flights->isEmpty()) {
            $flights = Flight::with(['departureAirport', 'arrivalAirport', 'aircraft'])
                        ->orderBy('departure_time', 'desc')
                        ->limit(12)
                        ->get();
        }

        // Deduplicate by flight number so every scheduled flight (including newly added Admin flights) appears
        $distinct = collect();
        $seen = [];

        foreach ($flights as $f) {
            $flightKey = strtoupper(trim($f->flight_number ?? (string) $f->id));

            if (!isset($seen[$flightKey])) {
                $seen[$flightKey] = true;

                // Replace any third-party airline carrier with FlyEase branding
                if ($f->aircraft) {
                    $f->aircraft->airline_name = $this->sanitizeFlyEaseAirline($f->aircraft);
                }

                // Standardize flight number prefix to FlyEase FE-
                if (preg_match('/^(QR|SQ|AI|6E|SG|EK|BA|LH)-?(\d+)$/i', $f->flight_number, $m)) {
                    $f->flight_number = 'FE-' . $m[2];
                }

                $f->available_seats_count = $f->available_seats;
                $f->fare_tiers = [
                    'value' => [
                        'name' => 'Value',
                        'price' => round($f->price),
                        'cabin_baggage' => '7 kg Cabin Baggage',
                        'checkin_baggage' => '15 kg Check-in Baggage',
                        'seat_selection' => 'Standard seat from ₹150',
                        'flexibility' => 'Date change with fee',
                        'badge' => 'Best Value',
                    ],
                    'classic' => [
                        'name' => 'Classic',
                        'price' => round($f->price * 1.25),
                        'cabin_baggage' => '7 kg Cabin Baggage',
                        'checkin_baggage' => '25 kg Check-in Baggage',
                        'seat_selection' => 'Free standard seat selection',
                        'flexibility' => '1 Free Date Change',
                        'badge' => 'Extra Baggage',
                    ],
                    'flex' => [
                        'name' => 'Flex / Business',
                        'price' => round($f->price * 1.75),
                        'cabin_baggage' => '10 kg Cabin Baggage',
                        'checkin_baggage' => '35 kg Check-in Baggage',
                        'seat_selection' => 'Free Preferred & Legroom Seat',
                        'flexibility' => 'Free Cancellation & Changes',
                        'badge' => 'Maharaja Privileges',
                    ],
                ];

                $distinct->push($f);
            }
        }

        return $distinct;
    }

    /**
     * Query flights helper.
     */
    private function queryFlights(Request $request)
    {
        $origin = trim(explode('(', $request->input('origin', ''))[0]);
        $dest = trim(explode('(', $request->input('destination', ''))[0]);
        $depDate = $request->input('departure_date');
        $trip = $request->input('trip', 'oneway');
        $multiOrigins = $request->input('multi_origin', []);
        $multiDests = $request->input('multi_destination', []);

        $query = Flight::with(['departureAirport', 'arrivalAirport', 'aircraft']);

        if ($trip === 'multi' && !empty($multiOrigins[0])) {
            $origin = trim(explode('(', $multiOrigins[0])[0]);
            if (!empty($multiDests[0])) {
                $dest = trim(explode('(', $multiDests[0])[0]);
            }
        }

        if (!empty($origin)) {
            $query->whereHas('departureAirport', function ($q) use ($origin) {
                $q->where('city', 'LIKE', "%{$origin}%")
                  ->orWhere('icao_code', 'LIKE', "%{$origin}%")
                  ->orWhere('name', 'LIKE', "%{$origin}%");
            });
        }

        if (!empty($dest)) {
            $query->whereHas('arrivalAirport', function ($q) use ($dest) {
                $q->where('city', 'LIKE', "%{$dest}%")
                  ->orWhere('icao_code', 'LIKE', "%{$dest}%")
                  ->orWhere('name', 'LIKE', "%{$dest}%");
            });
        }

        if (!empty($depDate)) {
            $query->whereDate('departure_time', '>=', $depDate);
        } else {
            $query->where('departure_time', '>=', Carbon::now()->subHours(6));
        }

        $results = $query->orderBy('departure_time', 'asc')->get();

        // If no strict match, find route alternatives so the demo never breaks
        if ($results->isEmpty() && (!empty($origin) || !empty($dest))) {
            $fallbackQuery = Flight::with(['departureAirport', 'arrivalAirport', 'aircraft']);
            if (!empty($origin)) {
                $fallbackQuery->whereHas('departureAirport', function ($q) use ($origin) {
                    $q->where('city', 'LIKE', "%{$origin}%")
                      ->orWhere('icao_code', 'LIKE', "%{$origin}%");
                });
            }
            $results = $fallbackQuery->orderBy('departure_time', 'asc')->limit(6)->get();
        }

        // Apply special fare calculation
        $fareType = $request->input('fare_type', 'regular');
        $discountPct = match ($fareType) {
            'student' => 15,
            'senior_citizen' => 10,
            'armed_forces' => 20,
            default => 0,
        };

        foreach ($results as $f) {
            // Guarantee 100% FlyEase airline branding
            if ($f->aircraft) {
                $f->aircraft->airline_name = $this->sanitizeFlyEaseAirline($f->aircraft);
            }

            if (preg_match('/^(QR|SQ|AI|6E|SG|EK|BA|LH)-?(\d+)$/i', $f->flight_number, $m)) {
                $f->flight_number = 'FE-' . $m[2];
            }

            $effectivePrice = $f->price;
            if ($discountPct > 0) {
                $f->original_price = $f->price;
                $f->discount_percentage = $discountPct;
                $effectivePrice = round($f->price * (1 - ($discountPct / 100)));
                $f->discounted_price = $effectivePrice;
            }

            $f->available_seats_count = $f->available_seats;
            $f->fare_tiers = [
                'value' => [
                    'name' => 'Value',
                    'price' => round($effectivePrice),
                    'cabin_baggage' => '7 kg Cabin Baggage',
                    'checkin_baggage' => '15 kg Check-in Baggage',
                    'seat_selection' => 'Standard seat from ₹150',
                    'flexibility' => 'Date change with fee',
                    'badge' => 'Best Value',
                ],
                'classic' => [
                    'name' => 'Classic',
                    'price' => round($effectivePrice * 1.25),
                    'cabin_baggage' => '7 kg Cabin Baggage',
                    'checkin_baggage' => '25 kg Check-in Baggage',
                    'seat_selection' => 'Free standard seat selection',
                    'flexibility' => '1 Free Date Change',
                    'badge' => 'Extra Baggage',
                ],
                'flex' => [
                    'name' => 'Flex / Business',
                    'price' => round($effectivePrice * 1.75),
                    'cabin_baggage' => '10 kg Cabin Baggage',
                    'checkin_baggage' => '35 kg Check-in Baggage',
                    'seat_selection' => 'Free Preferred & Legroom Seat',
                    'flexibility' => 'Free Cancellation & Changes',
                    'badge' => 'Maharaja Privileges',
                ],
            ];
        }

        return $results;
    }

    /**
     * Web Check-in PNR Lookup.
     */
    public function checkinLookup(Request $request)
    {
        $pnr = strtoupper(trim($request->input('pnr', '')));

        if (empty($pnr)) {
            return response()->json([
                'success' => false,
                'message' => 'Please enter a valid PNR number (e.g. FLY-A1B2C3).',
            ], 422);
        }

        $booking = Bookings::with(['flight.departureAirport', 'flight.arrivalAirport', 'flight.aircraft'])
                    ->where('pnr_code', $pnr)
                    ->first();

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => "No booking found for PNR '{$pnr}'. Try demo PNRs: FLY-A1B2C3, FLY-DEMO99, or FLY-VIP777.",
            ], 404);
        }

        $flight = $booking->flight;
        $depTime = $flight ? Carbon::parse($flight->departure_time)->format('h:i A, d M Y') : 'N/A';
        $arrTime = $flight ? Carbon::parse($flight->arrival_time)->format('h:i A, d M Y') : 'N/A';

        return response()->json([
            'success' => true,
            'booking' => [
                'id' => $booking->id,
                'pnr' => $booking->pnr_code,
                'ticket_number' => $booking->ticket_number,
                'passenger_name' => $booking->passenger_name,
                'passenger_email' => $booking->passenger_email,
                'seat_number' => $booking->seat_number,
                'class' => $booking->class,
                'boarding_status' => $booking->boarding_status,
                'checkin_status' => $booking->checkin_status,
                'flight_number' => $flight->flight_number ?? 'FE-101',
                'airline' => $flight && $flight->aircraft ? $this->sanitizeFlyEaseAirline($flight->aircraft) : 'FlyEase Premium',
                'origin' => ($flight->departureAirport->city ?? 'Mumbai') . ' (' . ($flight->departureAirport->icao_code ?? 'BOM') . ')',
                'destination' => ($flight->arrivalAirport->city ?? 'Delhi') . ' (' . ($flight->arrivalAirport->icao_code ?? 'DEL') . ')',
                'departure_time' => $depTime,
                'arrival_time' => $arrTime,
                'gate' => $flight->gate ?? 'G-04',
                'terminal' => $flight->terminal ?? 'T2',
            ],
        ]);
    }

    /**
     * Process Web Check-In.
     */
    public function checkinProcess(Request $request)
    {
        $pnr = strtoupper(trim($request->input('pnr', '')));

        $booking = Bookings::where('pnr_code', $pnr)->first();
        if (!$booking) {
            return response()->json(['success' => false, 'message' => 'Booking not found.'], 404);
        }

        if ($booking->boarding_status === 'Cancelled') {
            return response()->json(['success' => false, 'message' => 'Cannot check in: Booking is cancelled.'], 422);
        }

        $booking->checkin_status = 'Checked-in';
        if ($booking->boarding_status !== 'Boarded') {
            $booking->boarding_status = 'Confirmed';
        }
        $booking->save();

        return response()->json([
            'success' => true,
            'message' => "Web check-in confirmed for {$booking->passenger_name}! Boarding pass generated.",
            'booking' => $booking,
        ]);
    }

    /**
     * Flight Status Lookup.
     */
    public function flightStatusLookup(Request $request)
    {
        $queryStr = strtoupper(trim($request->input('flight_number', '')));

        if (empty($queryStr)) {
            return response()->json([
                'success' => false,
                'message' => 'Please enter a flight number (e.g. FE-101) or city route.',
            ], 422);
        }

        $flight = Flight::with(['departureAirport', 'arrivalAirport', 'aircraft'])
                    ->where('flight_number', 'LIKE', "%{$queryStr}%")
                    ->orWhereHas('departureAirport', function($q) use ($queryStr) {
                        $q->where('icao_code', 'LIKE', "%{$queryStr}%")
                          ->orWhere('city', 'LIKE', "%{$queryStr}%");
                    })
                    ->orWhereHas('arrivalAirport', function($q) use ($queryStr) {
                        $q->where('icao_code', 'LIKE', "%{$queryStr}%")
                          ->orWhere('city', 'LIKE', "%{$queryStr}%");
                    })
                    ->orderBy('departure_time', 'asc')
                    ->first();

        if (!$flight) {
            return response()->json([
                'success' => false,
                'message' => "Flight '{$queryStr}' not found. Try FE-101, FE-204, FE-305, or FE-402.",
            ], 404);
        }

        $dep = Carbon::parse($flight->departure_time);
        $arr = Carbon::parse($flight->arrival_time);
        $diffHours = (int) $dep->diffInHours($arr);
        $diffMins = (int) ($dep->diffInMinutes($arr) % 60);

        return response()->json([
            'success' => true,
            'flight' => [
                'id' => $flight->id,
                'flight_number' => $flight->flight_number,
                'airline' => $flight && $flight->aircraft ? $this->sanitizeFlyEaseAirline($flight->aircraft) : 'FlyEase Premium',
                'aircraft' => $flight->aircraft->model ?? 'Airbus A320neo',
                'price' => round($flight->price),
                'origin_code' => $flight->departureAirport->icao_code ?? 'BOM',
                'origin_city' => $flight->departureAirport->city ?? 'Mumbai',
                'dest_code' => $flight->arrivalAirport->icao_code ?? 'DEL',
                'dest_city' => $flight->arrivalAirport->city ?? 'Delhi',
                'departure_time' => $dep->format('h:i A, d M Y'),
                'arrival_time' => $arr->format('h:i A, d M Y'),
                'duration' => "{$diffHours}h {$diffMins}m",
                'status' => $flight->status ?? 'Scheduled',
                'delay_status' => $flight->delay_status ?? 'On Time',
                'gate' => $flight->gate ?? 'G-04',
                'terminal' => $flight->terminal ?? 'T2',
            ],
        ]);
    }

    /**
     * Manage Booking Lookup.
     */
    public function manageLookup(Request $request)
    {
        $pnr = strtoupper(trim($request->input('pnr', '')));

        if (empty($pnr)) {
            return response()->json(['success' => false, 'message' => 'Please provide a PNR number.'], 422);
        }

        $booking = Bookings::with(['flight.departureAirport', 'flight.arrivalAirport', 'flight.aircraft'])
                    ->where('pnr_code', $pnr)
                    ->first();

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => "No booking found for PNR '{$pnr}'. Try demo PNR: FLY-A1B2C3 or FLY-DEMO99.",
            ], 404);
        }

        $flight = $booking->flight;

        return response()->json([
            'success' => true,
            'booking' => [
                'id' => $booking->id,
                'pnr' => $booking->pnr_code,
                'ticket_number' => $booking->ticket_number,
                'passenger_name' => $booking->passenger_name,
                'passenger_email' => $booking->passenger_email,
                'seat_number' => $booking->seat_number,
                'class' => $booking->class,
                'price_paid' => number_format($booking->price_paid, 2),
                'boarding_status' => $booking->boarding_status,
                'checkin_status' => $booking->checkin_status,
                'flight_number' => $flight->flight_number ?? 'FE-101',
                'airline' => $flight && $flight->aircraft ? $this->sanitizeFlyEaseAirline($flight->aircraft) : 'FlyEase Premium',
                'origin' => ($flight->departureAirport->city ?? 'Mumbai') . ' (' . ($flight->departureAirport->icao_code ?? 'BOM') . ')',
                'destination' => ($flight->arrivalAirport->city ?? 'Delhi') . ' (' . ($flight->arrivalAirport->icao_code ?? 'DEL') . ')',
                'departure_time' => $flight ? Carbon::parse($flight->departure_time)->format('h:i A, d M Y') : 'N/A',
                'gate' => $flight->gate ?? 'G-04',
                'terminal' => $flight->terminal ?? 'T2',
            ],
        ]);
    }

    /**
     * Cancel Booking in Manage Booking tab with Wallet credit.
     */
    public function manageCancel(Request $request)
    {
        $pnr = strtoupper(trim($request->input('pnr', '')));

        $booking = Bookings::where('pnr_code', $pnr)->first();
        if (!$booking) {
            return response()->json(['success' => false, 'message' => 'Booking not found.'], 404);
        }

        if ($booking->boarding_status === 'Cancelled') {
            return response()->json(['success' => false, 'message' => 'This booking has already been cancelled.'], 422);
        }

        // FlyEase refund policy: Flex 100%, Classic 90%, Value 80%
        $tier = strtolower($booking->fare_tier ?? 'value');
        $refundPct = match ($tier) {
            'flex', 'business' => 1.0,
            'classic' => 0.90,
            default => 0.80,
        };
        $refundAmount = round($booking->price_paid * $refundPct, 2);

        $booking->boarding_status = 'Cancelled';
        $booking->checkin_status = 'Cancelled';
        $booking->save();

        // Credit User Wallet
        if ($booking->user_id) {
            $user = User::find($booking->user_id);
            if ($user) {
                $user->increment('credits', $refundAmount);
                $user->update(['refund_balance' => $refundAmount]);

                Notification::create([
                    'user_id' => $user->id,
                    'type' => 'Cancellation',
                    'title' => 'Booking Cancelled & Refund Credited',
                    'message' => "PNR {$pnr} was cancelled. ₹" . number_format($refundAmount, 2) . " has been credited to your FlyEase Wallet.",
                ]);
            }
        }

        PaymentTransaction::where('booking_id', $booking->id)->update([
            'payment_status' => 'Refunded',
            'refund_status' => 'Refunded',
        ]);

        AuditLog::create([
            'actor' => $booking->passenger_name ?? 'Passenger',
            'action_category' => 'BOOKING_CANCEL',
            'description' => "Cancelled PNR {$pnr}. Refund of ₹" . number_format($refundAmount, 2) . " credited to wallet.",
            'ip_address' => $request->ip(),
        ]);

        return response()->json([
            'success' => true,
            'message' => "Booking {$pnr} has been cancelled successfully.",
            'refund_msg' => "₹" . number_format($refundAmount, 2) . " credited to your FlyEase Wallet.",
            'refund_amount' => $refundAmount,
        ]);
    }

    /**
     * Quick Booking endpoint for FlyEase reservation flow.
     */
    public function quickBook(Request $request)
    {
        $request->validate([
            'flight_id' => 'required|exists:flight,id',
            'passenger_name' => 'required|string|max:100',
            'passenger_email' => 'required|email|max:150',
        ]);

        $flight = Flight::with(['departureAirport', 'arrivalAirport', 'aircraft'])->findOrFail($request->flight_id);

        if ($flight->available_seats <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Sorry, this flight is currently sold out.',
            ], 422);
        }

        // Class multiplier
        $travelClass = $request->input('travel_class', 'Economy');
        $classMultiplier = match (strtolower($travelClass)) {
            'business' => 1.8,
            'first', 'first class' => 2.5,
            default => 1.0,
        };

        // Fare Tier multiplier (consistent across Value 1.0x, Classic 1.25x, Flex 1.75x)
        $fareTier = $request->input('fare_tier', 'Value');
        $tierMultiplier = match (strtolower($fareTier)) {
            'classic' => 1.25,
            'flex', 'business' => 1.75,
            default => 1.0,
        };

        // Extra Baggage calculation (normalize '+5kg' / '5kg')
        $rawBaggage = trim($request->input('extra_baggage', '0kg'));
        $extraBaggage = ltrim(strtolower($rawBaggage), '+');
        $baggageFee = match ($extraBaggage) {
            '5kg' => 1200,
            '10kg' => 2200,
            '15kg' => 3200,
            default => 0,
        };

        // Meal preference
        $mealPreference = $request->input('meal_preference', 'Veg Hindu Meal (AVML)');

        // Payment Method
        $paymentMethod = $request->input('payment_method', 'Card');

        $basePrice = ($flight->price * $classMultiplier * $tierMultiplier) + $baggageFee;

        // Special Fare discount
        $fareType = $request->input('fare_type', 'regular');
        $discountPct = match ($fareType) {
            'student' => 15,
            'senior_citizen' => 10,
            'armed_forces' => 20,
            default => 0,
        };

        // Promo code discount
        $promoCode = strtoupper(trim($request->input('promo_code', '')));
        $appliedCoupon = null;
        if (!empty($promoCode)) {
            $appliedCoupon = Coupon::where('code', $promoCode)
                ->where('is_active', true)
                ->where(function ($q) {
                    $q->whereNull('expiry_date')->orWhere('expiry_date', '>=', now());
                })
                ->whereRaw('used_count < usage_limit')
                ->first();
            if ($appliedCoupon) {
                $discountPct += $appliedCoupon->discount_percentage;
            }
        }

        $discountPct = min($discountPct, 50);
        $finalPrice = max(500, round($basePrice * (1 - ($discountPct / 100)), 2));

        // Pick or validate seat
        $occupiedSeats = Flight::getOccupiedSeats($flight->id);
        $requestedSeat = strtoupper(trim($request->input('seat_number', '')));

        if (!empty($requestedSeat) && in_array($requestedSeat, $occupiedSeats)) {
            return response()->json([
                'success' => false,
                'message' => "Seat {$requestedSeat} has just been taken. Please select another available seat.",
            ], 422);
        }

        $assignedSeat = $requestedSeat;
        if (empty($assignedSeat)) {
            $rows = range(1, 28);
            $letters = ['A', 'B', 'C', 'D', 'E', 'F'];
            $assignedSeat = null;
            foreach ($rows as $r) {
                foreach ($letters as $l) {
                    $candidate = "{$r}{$l}";
                    if (!in_array($candidate, $occupiedSeats)) {
                        $assignedSeat = $candidate;
                        break 2;
                    }
                }
            }
            if (!$assignedSeat) $assignedSeat = '14B';
        }

        // Wallet validation & deduction
        $user = auth()->user();
        $isWalletPayment = in_array($paymentMethod, ['Wallet', 'Wallet Credits']);
        if ($isWalletPayment) {
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please sign in to pay using FlyEase Wallet Credits, or select Card / UPI.',
                ], 422);
            }
            if (($user->credits ?? 0) < $finalPrice) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient Wallet Credits (Balance: ₹' . number_format($user->credits ?? 0, 2) . '). Please select Card or UPI.',
                ], 422);
            }
            $user->decrement('credits', $finalPrice);
        }

        $userId = $user ? $user->id : 0;

        if ($appliedCoupon) {
            $appliedCoupon->increment('used_count');
        }

        // Generate unique 6-character alphanumeric PNR (e.g. FE8K2P)
        $charset = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
        do {
            $pnr = 'FE' . substr(str_shuffle($charset), 0, 4);
        } while (Bookings::where('pnr_code', $pnr)->exists());

        // Generate ticket number
        $ticketNo = 'TK-' . ($flight->flight_number) . '-' . rand(1000, 9999);

        $booking = Bookings::create([
            'flight_id' => $flight->id,
            'user_id' => $userId,
            'passenger_name' => $request->passenger_name,
            'passenger_email' => $request->passenger_email,
            'dob' => $request->input('dob', '1996-05-15'),
            'gender' => $request->input('gender', 'Male'),
            'nationality' => $request->input('nationality', 'Indian'),
            'passport_number' => $request->input('passport_number', 'P' . rand(1000000, 9999999)),
            'seat_number' => $assignedSeat,
            'pnr_code' => $pnr,
            'ticket_number' => $ticketNo,
            'class' => ucfirst($travelClass),
            'fare_tier' => ucfirst($fareTier),
            'meal_preference' => $mealPreference,
            'extra_baggage' => $extraBaggage,
            'payment_method' => $paymentMethod,
            'boarding_status' => 'Confirmed',
            'checkin_status' => 'Awaiting',
            'price_paid' => $finalPrice,
        ]);

        PaymentTransaction::create([
            'booking_id' => $booking->id,
            'transaction_id' => 'TX-' . strtoupper(bin2hex(random_bytes(4))),
            'amount' => $finalPrice,
            'payment_date' => now(),
            'payment_method' => $paymentMethod,
            'payment_status' => 'Paid',
            'refund_status' => 'None',
        ]);

        if ($user) {
            Notification::create([
                'user_id' => $user->id,
                'type' => 'Booking',
                'title' => 'Flight Confirmed - PNR ' . $pnr,
                'message' => "Your reservation on {$flight->flight_number} ({$flight->departureAirport->icao_code} → {$flight->arrivalAirport->icao_code}) is confirmed. Seat {$assignedSeat}.",
            ]);
        }

        AuditLog::create([
            'actor' => $request->passenger_name,
            'action_category' => 'BOOKING_SUCCESS',
            'description' => "Booking issued for PNR {$pnr} on Flight {$flight->flight_number} (Seat {$assignedSeat}, Fare: ₹{$finalPrice})",
            'ip_address' => $request->ip(),
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'pnr' => $pnr,
                'ticket_number' => $ticketNo,
                'booking_id' => $booking->id,
                'passenger_name' => $booking->passenger_name,
                'flight_number' => $flight->flight_number,
                'route' => "{$flight->departureAirport->icao_code} → {$flight->arrivalAirport->icao_code}",
                'seat_number' => $assignedSeat,
                'fare_tier' => ucfirst($fareTier),
                'meal_preference' => $mealPreference,
                'payment_method' => $paymentMethod,
                'price_paid' => number_format($finalPrice, 2),
                'confirmation_url' => route('flights.bookingConfirmation', ['pnr' => $pnr]),
                'message' => "Booking successful! Your PNR is {$pnr}.",
            ]);
        }

        return redirect()->route('flights.bookingConfirmation', ['pnr' => $pnr])
                         ->with('success', "Flight booked successfully! Your PNR is {$pnr}.");
    }

    /**
     * Get real-time seat occupancy & map data for a flight.
     */
    public function getFlightSeats($id)
    {
        $flight = Flight::with(['aircraft', 'departureAirport', 'arrivalAirport'])->findOrFail($id);
        $occupied = Flight::getOccupiedSeats($id);
        $capacity = $flight->aircraft->capacity ?? 180;

        return response()->json([
            'success' => true,
            'flight_id' => $flight->id,
            'flight_number' => $flight->flight_number,
            'airline' => $flight->aircraft->airline_name ?? 'FlyEase',
            'model' => $flight->aircraft->model ?? 'A320neo',
            'capacity' => $capacity,
            'occupied_seats' => $occupied,
            'available_count' => max(0, $capacity - count($occupied)),
            'base_price' => $flight->price,
            'route' => ($flight->departureAirport->city ?? 'Origin') . ' → ' . ($flight->arrivalAirport->city ?? 'Destination'),
            'departure_time' => Carbon::parse($flight->departure_time)->format('d M Y, h:i A'),
        ]);
    }

    /**
     * Booking confirmation / E-ticket receipt view.
     */
    public function bookingConfirmation($pnr)
    {
        $booking = Bookings::with(['flight.departureAirport', 'flight.arrivalAirport', 'flight.aircraft'])
                    ->where('pnr_code', strtoupper($pnr))
                    ->firstOrFail();

        return view('booking_confirmation', compact('booking'));
    }

    /**
     * Active Coupons list for promo code verification.
     */
    public function getCoupons()
    {
        $coupons = Coupon::where('is_active', true)->get();
        return response()->json(['success' => true, 'coupons' => $coupons]);
    }
}
