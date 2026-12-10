<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Aircraft;
use App\Models\Airport;
use App\Models\Flight;
use App\Models\MaintenanceLog;
use App\Models\AuditLog;
use App\Models\GlobalSettings;
use App\Models\Bookings;
use App\Models\Coupon;
use App\Models\Alert;
use App\Models\BaggagePolicy;
use App\Models\Notification;
use App\Models\PaymentTransaction;

class UserController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // 1. Get the user's next upcoming active booking flight
        $upcomingBooking = Bookings::where('user_id', $user->id)
            ->whereHas('flight', function ($q) {
                $q->where('departure_time', '>', now());
            })
            ->where('boarding_status', '!=', 'Cancelled')
            ->with(['flight.departureAirport', 'flight.arrivalAirport', 'flight.aircraft'])
            ->orderBy('created_at', 'desc')
            ->first();

        $featuredFlight = $upcomingBooking ? $upcomingBooking->flight : Flight::where('departure_time', '>', now())
            ->with(['departureAirport', 'arrivalAirport', 'aircraft'])
            ->orderBy('departure_time', 'asc')
            ->first();

        // 2. Real database metrics
        $activeBookingsCount = Bookings::where('user_id', $user->id)
            ->whereHas('flight', function ($q) {
                $q->where('departure_time', '>', now());
            })
            ->where('boarding_status', '!=', 'Cancelled')
            ->count();

        $totalBookingsCount = Bookings::where('user_id', $user->id)->count();

        $cancelledBookingsCount = Bookings::where('user_id', $user->id)
            ->where('boarding_status', 'Cancelled')
            ->count();

        // 3. User's recent 5 bookings
        $recentBookings = Bookings::where('user_id', $user->id)
            ->with(['flight.departureAirport', 'flight.arrivalAirport', 'flight.aircraft'])
            ->latest()
            ->take(5)
            ->get();

        // 4. Available flight offers created by Admin
        $availableOffers = Flight::where('departure_time', '>', now())
            ->with(['departureAirport', 'arrivalAirport', 'aircraft'])
            ->orderBy('departure_time', 'asc')
            ->take(4)
            ->get();

        // 5. Unread notification count
        $unreadNotificationsCount = Notification::where(function ($q) use ($user) {
            $q->whereNull('user_id')->orWhere('user_id', $user->id);
        })->where('is_read', false)->count();

        AuditLog::create([
            'actor' => $user->name,
            'action_category' => 'USER_DASHBOARD',
            'description' => "User accessed personal dashboard.",
            'ip_address' => request()->ip(),
        ]);

        return view('User.dashboard', compact(
            'user',
            'featuredFlight',
            'upcomingBooking',
            'activeBookingsCount',
            'totalBookingsCount',
            'cancelledBookingsCount',
            'recentBookings',
            'availableOffers',
            'unreadNotificationsCount'
        ));
    }

    public function book()
    {
        $flights = Flight::where('departure_time', '>', now())
            ->with(['departureAirport', 'arrivalAirport', 'aircraft'])
            ->orderBy('departure_time', 'asc')
            ->get();

        foreach ($flights as $f) {
            $capacity = $f->aircraft->capacity ?? 180;
            $bookedSeats = Bookings::where('flight_id', $f->id)
                ->where('boarding_status', '!=', 'Cancelled')
                ->count();
            $f->available_seats = max(0, $capacity - $bookedSeats);
        }

        return view('User.book', compact('flights'));
    }

    public function searchFlights(Request $request)
    {
        $tripType = $request->input('trip_type', $request->input('trip', 'oneway'));
        $origin = trim(explode('(', $request->input('origin', ''))[0]);
        $destination = trim(explode('(', $request->input('destination', ''))[0]);
        $departureDate = $request->input('departure_date');
        $returnDate = $request->input('return_date');
        $carrier = $request->input('carrier');

        $multiOrigins = $request->input('multi_origin', []);
        $multiDests = $request->input('multi_destination', []);
        $multiDates = $request->input('multi_departure_date', []);

        // If multi-city, use the first segment as primary origin/destination for main filtering
        if ($tripType === 'multi' && !empty($multiOrigins[0])) {
            $origin = trim(explode('(', $multiOrigins[0])[0]);
            if (!empty($multiDests[0])) {
                $destination = trim(explode('(', $multiDests[0])[0]);
            }
            if (!empty($multiDates[0])) {
                $departureDate = $multiDates[0];
            }
        }

        // Direct flights query
        $query = Flight::with(['departureAirport', 'arrivalAirport', 'aircraft']);

        if (!empty($origin)) {
            $query->whereHas('departureAirport', function ($q) use ($origin) {
                $q->where('city', 'LIKE', '%' . $origin . '%')
                  ->orWhere('icao_code', 'LIKE', '%' . $origin . '%')
                  ->orWhere('country', 'LIKE', '%' . $origin . '%');
            });
        }

        if (!empty($destination)) {
            $query->whereHas('arrivalAirport', function ($q) use ($destination) {
                $q->where('city', 'LIKE', '%' . $destination . '%')
                  ->orWhere('icao_code', 'LIKE', '%' . $destination . '%')
                  ->orWhere('country', 'LIKE', '%' . $destination . '%');
            });
        }

        if (!empty($departureDate)) {
            $query->whereDate('departure_time', $departureDate);
        } else {
            $query->where('departure_time', '>', now());
        }

        if (!empty($carrier)) {
            $query->whereHas('aircraft', function ($q) use ($carrier) {
                $q->where('airline_name', 'LIKE', '%' . $carrier . '%');
            });
        }

        $flights = $query->orderBy('departure_time', 'asc')->get();

        // Round Trip Return Flights Query
        $returnFlights = collect();
        if ($tripType === 'roundtrip' && (!empty($destination) || !empty($origin))) {
            $retQuery = Flight::with(['departureAirport', 'arrivalAirport', 'aircraft']);

            if (!empty($destination)) {
                $retQuery->whereHas('departureAirport', function ($q) use ($destination) {
                    $q->where('city', 'LIKE', '%' . $destination . '%')
                      ->orWhere('icao_code', 'LIKE', '%' . $destination . '%')
                      ->orWhere('country', 'LIKE', '%' . $destination . '%');
                });
            }

            if (!empty($origin)) {
                $retQuery->whereHas('arrivalAirport', function ($q) use ($origin) {
                    $q->where('city', 'LIKE', '%' . $origin . '%')
                      ->orWhere('icao_code', 'LIKE', '%' . $origin . '%')
                      ->orWhere('country', 'LIKE', '%' . $origin . '%');
                });
            }

            if (!empty($returnDate)) {
                $retQuery->whereDate('departure_time', $returnDate);
            } else {
                $retQuery->where('departure_time', '>', now());
            }

            if (!empty($carrier)) {
                $retQuery->whereHas('aircraft', function ($q) use ($carrier) {
                    $q->where('airline_name', 'LIKE', '%' . $carrier . '%');
                });
            }

            $returnFlights = $retQuery->orderBy('departure_time', 'asc')->get();
        }

        // CONNECTING FLIGHT SEARCH LOGIC
        $connectingJourneys = collect();

        if (!empty($origin) && !empty($destination)) {
            $originAirports = Airport::where('city', 'LIKE', '%' . $origin . '%')
                ->orWhere('icao_code', 'LIKE', '%' . $origin . '%')
                ->orWhere('country', 'LIKE', '%' . $origin . '%')
                ->pluck('id');

            $destAirports = Airport::where('city', 'LIKE', '%' . $destination . '%')
                ->orWhere('icao_code', 'LIKE', '%' . $destination . '%')
                ->orWhere('country', 'LIKE', '%' . $destination . '%')
                ->pluck('id');

            if ($originAirports->count() > 0 && $destAirports->count() > 0) {
                $leg1Query = Flight::with(['departureAirport', 'arrivalAirport', 'aircraft'])
                    ->whereIn('departure_airport_id', $originAirports);

                if (!empty($departureDate)) {
                    $leg1Query->whereDate('departure_time', $departureDate);
                } else {
                    $leg1Query->where('departure_time', '>', now());
                }

                if (!empty($carrier)) {
                    $leg1Query->whereHas('aircraft', function ($q) use ($carrier) {
                        $q->where('airline_name', 'LIKE', '%' . $carrier . '%');
                    });
                }

                $leg1Flights = $leg1Query->get();

                foreach ($leg1Flights as $l1) {
                    $leg2Query = Flight::with(['departureAirport', 'arrivalAirport', 'aircraft'])
                        ->where('departure_airport_id', $l1->arrival_airport_id)
                        ->whereIn('arrival_airport_id', $destAirports)
                        ->where('departure_time', '>', $l1->arrival_time);

                    $leg2Flights = $leg2Query->get();

                    foreach ($leg2Flights as $l2) {
                        $dep1 = \Carbon\Carbon::parse($l1->arrival_time);
                        $dep2 = \Carbon\Carbon::parse($l2->departure_time);
                        $layoverMins = $dep1->diffInMinutes($dep2);

                        // Safe minimum connection time: >= 90 mins and <= 1440 mins
                        if ($layoverMins >= 90 && $layoverMins <= 1440) {
                            $seats1 = $l1->available_seats;
                            $seats2 = $l2->available_seats;

                            if ($seats1 > 0 && $seats2 > 0) {
                                $layoverStr = floor($layoverMins / 60) . 'h ' . ($layoverMins % 60) . 'm';
                                $totalMins = \Carbon\Carbon::parse($l1->departure_time)->diffInMinutes(\Carbon\Carbon::parse($l2->arrival_time));
                                $totalJourneyStr = floor($totalMins / 60) . 'h ' . ($totalMins % 60) . 'm';

                                $subtotal = $l1->price + $l2->price;
                                $taxes = round($subtotal * 0.12, 2);
                                $serviceFee = 250.00;
                                $totalFare = $subtotal + $taxes + $serviceFee;

                                $connectingJourneys->push((object)[
                                    'leg1' => $l1,
                                    'leg2' => $l2,
                                    'layover_airport' => $l1->arrivalAirport,
                                    'layover_duration' => $layoverStr,
                                    'total_journey_time' => $totalJourneyStr,
                                    'leg1_fare' => $l1->price,
                                    'leg2_fare' => $l2->price,
                                    'taxes' => $taxes,
                                    'service_fee' => $serviceFee,
                                    'total_fare' => $totalFare,
                                    'available_seats' => min($seats1, $seats2)
                                ]);
                            }
                        }
                    }
                }
            }
        }

        AuditLog::create([
            'actor' => auth()->user()->name ?? 'Guest',
            'action_category' => 'FLIGHT_SEARCH',
            'description' => "Searched flights from '{$origin}' to '{$destination}' (Type: {$tripType})",
            'ip_address' => $request->ip(),
        ]);

        return view('User.searchResults', compact('flights', 'returnFlights', 'connectingJourneys', 'origin', 'destination', 'departureDate', 'returnDate', 'tripType'));
    }

    public function seatSelection($id, $modify = null)
    {
        $flight = Flight::with('aircraft')->findOrFail($id);
        $availableCoupons = Coupon::where('is_active', true)
            ->where('expiry_date', '>=', now())
            ->whereRaw('used_count < usage_limit')
            ->get();

        // Active occupied seats (excluding cancelled bookings)
        $occupiedSeats = Bookings::where('flight_id', $id)
            ->where('boarding_status', '!=', 'Cancelled')
            ->pluck('seat_number')
            ->toArray();

        $currentBooking = null;
        if ($modify) {
            $currentBooking = Bookings::findOrFail($modify);
            if ($currentBooking->user_id !== auth()->id()) {
                abort(403);
            }
            $occupiedSeats = array_diff($occupiedSeats, [$currentBooking->seat_number]);
        }

        $settings = GlobalSettings::pluck('setting_value', 'setting_key')->toArray();

        $multipliers = [
            'first'    => (float) ($settings['multiplier_first'] ?? 5.0),
            'business' => (float) ($settings['multiplier_business'] ?? 2.5),
            'economy'  => (float) ($settings['multiplier_economy'] ?? 1.0),
        ];

        $basePrice = $flight->price;
        $capacity = $flight->aircraft->capacity ?? 180;
        $totalRows = ceil($capacity / 6);
        $fareTier = ucfirst(request('fare_tier', 'Value'));

        return view('User.seatSelection', compact(
            'flight',
            'availableCoupons',
            'totalRows',
            'currentBooking',
            'modify',
            'occupiedSeats',
            'basePrice',
            'multipliers',
            'fareTier'
        ));
    }

    public function processSeatSwap(Request $request, $id)
    {
        $booking = Bookings::findOrFail($id);

        $request->validate([
            'new_seat' => 'required'
        ]);

        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        // Check if new seat is already taken
        $isTaken = Bookings::where('flight_id', $booking->flight_id)
            ->where('seat_number', $request->new_seat)
            ->where('boarding_status', '!=', 'Cancelled')
            ->where('id', '!=', $booking->id)
            ->exists();

        if ($isTaken) {
            return back()->with('error', "Seat {$request->new_seat} is already occupied by another passenger.");
        }

        $oldSeat = $booking->seat_number;
        $booking->update([
            'seat_number' => $request->new_seat
        ]);

        AuditLog::create([
            'actor' => auth()->user()->name,
            'action_category' => 'BOOKING_MOD',
            'description' => "Changed seat for Booking ID: {$id} from {$oldSeat} to {$request->new_seat}",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('User.modifications')->with('msg', 'Seat swapped successfully to ' . $request->new_seat);
    }

    public function showPassengerForm(Request $request, $id)
    {
        $selectedSeats = $request->input('selected_seats');

        if (!$selectedSeats) {
            return back()->with('error', 'Please select at least one seat.');
        }

        $flight = Flight::with(['departureAirport', 'arrivalAirport', 'aircraft'])->findOrFail($id);
        $fareTier = $request->input('fare_tier', 'Value');

        return view('User.passenger_details', compact('flight', 'selectedSeats', 'fareTier'));
    }

    public function processBooking(Request $request, $id)
    {
        $flight = Flight::with(['departureAirport', 'arrivalAirport'])->findOrFail($id);
        $discountPercent = (float) session('applied_coupon.percent', 0);
        $user = auth()->user();

        // Verify seats are not already booked
        $requestedSeats = array_column($request->passengers ?? [], 'seat');
        $alreadyBooked = Bookings::where('flight_id', $id)
            ->whereIn('seat_number', $requestedSeats)
            ->where('boarding_status', '!=', 'Cancelled')
            ->pluck('seat_number')
            ->toArray();

        if (!empty($alreadyBooked)) {
            $seatList = implode(', ', $alreadyBooked);
            return back()->with('error', "Seat(s) {$seatList} have just been booked by another user. Please select available seats.");
        }

        $settings = GlobalSettings::pluck('setting_value', 'setting_key')->toArray();
        $mEconomy  = (float) ($settings['multiplier_economy'] ?? 1.0);
        $mBusiness = (float) ($settings['multiplier_business'] ?? 2.5);
        $mFirst    = (float) ($settings['multiplier_first'] ?? 5.0);

        $fareTier = $request->input('fare_tier', 'Value');
        $tierMultiplier = match(strtolower($fareTier)) {
            'classic' => 1.25,
            'flex', 'business' => 1.75,
            default => 1.0,
        };

        $paymentMethod = $request->input('payment_method', 'Wallet');
        $lastBookingId = null;

        // Pre-calculate total order cost and verify Wallet credits before issuing tickets
        $preparedPassengers = [];
        $totalOrderCost = 0;

        foreach ($request->passengers as $data) {
            $row = (int) filter_var($data['seat'], FILTER_SANITIZE_NUMBER_INT);

            if ($row <= 2) {
                $multiplier = $mFirst;
                $class = 'First';
            } elseif ($row <= 5) {
                $multiplier = $mBusiness;
                $class = 'Business';
            } else {
                $multiplier = $mEconomy;
                $class = 'Economy';
            }

            $extraBaggage = $data['extra_baggage'] ?? '0kg';
            $baggageFee = match($extraBaggage) {
                '5kg' => 1200,
                '10kg' => 2200,
                default => 0,
            };

            $mealPref = $data['meal_preference'] ?? 'Veg Hindu Meal (AVML)';
            $subtotal = ($flight->price * $multiplier * $tierMultiplier) + $baggageFee;
            $discountAmount = ($subtotal * $discountPercent) / 100;
            $finalPrice = max(500, round($subtotal - $discountAmount, 2));

            $totalOrderCost += $finalPrice;
            $preparedPassengers[] = [
                'data' => $data,
                'class' => $class,
                'extraBaggage' => $extraBaggage,
                'mealPref' => $mealPref,
                'finalPrice' => $finalPrice,
            ];
        }

        if ($paymentMethod === 'Wallet' && $user) {
            if (($user->credits ?? 0) < $totalOrderCost) {
                return back()->with('error', 'Insufficient Wallet Credits (Available: ₹' . number_format($user->credits ?? 0, 2) . ', Required: ₹' . number_format($totalOrderCost, 2) . '). Please select Card or UPI.');
            }
            $user->decrement('credits', $totalOrderCost);
        }

        $charset = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';

        foreach ($preparedPassengers as $item) {
            $data = $item['data'];
            $class = $item['class'];
            $extraBaggage = $item['extraBaggage'];
            $mealPref = $item['mealPref'];
            $finalPrice = $item['finalPrice'];

            // Generate unique 6-character alphanumeric PNR (e.g. FE8K2P)
            do {
                $pnr = 'FE' . substr(str_shuffle($charset), 0, 4);
            } while (Bookings::where('pnr_code', $pnr)->exists());

            $ticketNo = 'TK-' . rand(100000, 999999);

            $newBooking = Bookings::create([
                'flight_id'       => $id,
                'user_id'         => auth()->id(),
                'passenger_name'  => $data['name'],
                'passenger_email' => auth()->user()->email,
                'dob'             => $data['dob'] ?? '1995-01-01',
                'gender'          => $data['gender'] ?? 'Male',
                'nationality'     => $data['nationality'] ?? 'Indian',
                'passport_number' => $data['passport_number'] ?? ('P' . rand(1000000, 9999999)),
                'seat_number'     => $data['seat'],
                'pnr_code'        => $pnr,
                'ticket_number'   => $ticketNo,
                'boarding_status' => 'Confirmed',
                'checkin_status'  => 'Awaiting',
                'class'           => $class,
                'fare_tier'       => ucfirst($fareTier),
                'meal_preference' => $mealPref,
                'extra_baggage'   => $extraBaggage,
                'payment_method'  => $paymentMethod,
                'price_paid'      => $finalPrice,
            ]);

            $lastBookingId = $newBooking->id;

            PaymentTransaction::create([
                'booking_id' => $newBooking->id,
                'transaction_id' => 'TX-' . strtoupper(bin2hex(random_bytes(4))),
                'amount' => $finalPrice,
                'payment_date' => now(),
                'payment_method' => $paymentMethod,
                'payment_status' => 'Paid',
                'refund_status' => 'None',
            ]);

            Notification::create([
                'user_id' => auth()->id(),
                'type' => 'Booking',
                'title' => 'Flight Ticket Confirmed',
                'message' => "Your seat {$data['seat']} on flight {$flight->flight_number} ({$flight->departureAirport->city} -> {$flight->arrivalAirport->city}) is confirmed. PNR: {$pnr}",
            ]);

            AuditLog::create([
                'actor' => auth()->user()->name,
                'action_category' => 'BOOKING_SUCCESS',
                'description' => "New Booking created for {$data['name']} on Flight {$flight->flight_number} (PNR: {$pnr}, Fare Tier: {$fareTier})",
                'ip_address' => $request->ip(),
            ]);
        }

        session()->forget('applied_coupon');

        if ($lastBookingId) {
            return redirect()->route('user.viewTicket', $lastBookingId)->with('msg', 'Booking successful! Your E-Ticket and Boarding Pass are generated below.');
        }

        return redirect()->route('User.dashboard')->with('msg', 'Booking Successful!');
    }

    public function connectingSeatSelection($leg1_id, $leg2_id)
    {
        $leg1 = Flight::with(['departureAirport', 'arrivalAirport', 'aircraft'])->findOrFail($leg1_id);
        $leg2 = Flight::with(['departureAirport', 'arrivalAirport', 'aircraft'])->findOrFail($leg2_id);

        $availableCoupons = Coupon::where('is_active', true)
            ->where('expiry_date', '>=', now())
            ->whereRaw('used_count < usage_limit')
            ->get();

        $occupiedSeats1 = Flight::getOccupiedSeats($leg1_id);
        $occupiedSeats2 = Flight::getOccupiedSeats($leg2_id);

        $settings = GlobalSettings::pluck('setting_value', 'setting_key')->toArray();
        $multipliers = [
            'first'    => (float) ($settings['multiplier_first'] ?? 5.0),
            'business' => (float) ($settings['multiplier_business'] ?? 2.5),
            'economy'  => (float) ($settings['multiplier_economy'] ?? 1.0),
        ];

        $capacity1 = $leg1->aircraft->capacity ?? 180;
        $totalRows1 = (int) ceil($capacity1 / 6);

        $capacity2 = $leg2->aircraft->capacity ?? 180;
        $totalRows2 = (int) ceil($capacity2 / 6);

        $dep1 = \Carbon\Carbon::parse($leg1->arrival_time);
        $dep2 = \Carbon\Carbon::parse($leg2->departure_time);
        $layoverMins = $dep1->diffInMinutes($dep2);
        $layoverStr = floor($layoverMins / 60) . 'h ' . ($layoverMins % 60) . 'm';

        $totalMins = \Carbon\Carbon::parse($leg1->departure_time)->diffInMinutes(\Carbon\Carbon::parse($leg2->arrival_time));
        $totalJourneyStr = floor($totalMins / 60) . 'h ' . ($totalMins % 60) . 'm';

        return view('User.connectingSeatSelection', compact(
            'leg1', 'leg2',
            'occupiedSeats1', 'occupiedSeats2',
            'totalRows1', 'totalRows2',
            'availableCoupons', 'multipliers',
            'layoverStr', 'totalJourneyStr'
        ));
    }

    public function showConnectingPassengerForm(Request $request, $leg1_id, $leg2_id)
    {
        $leg1_seat = $request->input('leg1_seat');
        $leg2_seat = $request->input('leg2_seat');
        $travel_class = $request->input('travel_class', 'Economy');

        if (!$leg1_seat || !$leg2_seat) {
            return back()->with('error', 'Please select a seat for both flight legs.');
        }

        $leg1 = Flight::with(['departureAirport', 'arrivalAirport', 'aircraft'])->findOrFail($leg1_id);
        $leg2 = Flight::with(['departureAirport', 'arrivalAirport', 'aircraft'])->findOrFail($leg2_id);

        $selectedSeats = [$leg1_seat, $leg2_seat];
        $isConnecting = true;

        return view('User.passenger_details', compact('leg1', 'leg2', 'leg1_seat', 'leg2_seat', 'travel_class', 'selectedSeats', 'isConnecting'));
    }

    public function processConnectingBooking(Request $request, $leg1_id, $leg2_id)
    {
        $leg1 = Flight::with(['departureAirport', 'arrivalAirport'])->findOrFail($leg1_id);
        $leg2 = Flight::with(['departureAirport', 'arrivalAirport'])->findOrFail($leg2_id);

        $leg1_seat = $request->input('leg1_seat');
        $leg2_seat = $request->input('leg2_seat');
        $travelClass = $request->input('travel_class', 'Economy');

        $taken1 = in_array($leg1_seat, Flight::getOccupiedSeats($leg1_id));
        $taken2 = in_array($leg2_seat, Flight::getOccupiedSeats($leg2_id));

        if ($taken1 || $taken2) {
            return back()->with('error', 'One of your selected seats is already reserved. Please select available seats.');
        }

        $settings = GlobalSettings::pluck('setting_value', 'setting_key')->toArray();
        $mEconomy  = (float) ($settings['multiplier_economy'] ?? 1.0);
        $mBusiness = (float) ($settings['multiplier_business'] ?? 2.5);
        $mFirst    = (float) ($settings['multiplier_first'] ?? 5.0);

        $multiplier = match(strtolower($travelClass)) {
            'first' => $mFirst,
            'business' => $mBusiness,
            default => $mEconomy,
        };

        $leg1Fare = $leg1->price * $multiplier;
        $leg2Fare = $leg2->price * $multiplier;
        $subtotal = $leg1Fare + $leg2Fare;

        $taxes = round($subtotal * 0.12, 2);
        $serviceFee = 250.00;

        $discountPercent = (float) session('applied_coupon.percent', 0);
        $discountAmount = round(($subtotal * $discountPercent) / 100, 2);

        $finalPrice = max(0, $subtotal + $taxes + $serviceFee - $discountAmount);

        $paymentMethod = $request->input('payment_method', 'Wallet');
        $user = auth()->user();
        if ($paymentMethod === 'Wallet' && $user) {
            if (($user->credits ?? 0) < $finalPrice) {
                return back()->with('error', 'Insufficient Wallet Credits (Available: ₹' . number_format($user->credits ?? 0, 2) . ', Required: ₹' . number_format($finalPrice, 2) . '). Please select Card or UPI.');
            }
            $user->decrement('credits', $finalPrice);
        }

        $pnr = 'FX' . strtoupper(bin2hex(random_bytes(2)));
        $ticketNo = 'TK-' . rand(100000, 999999);

        $dep1 = \Carbon\Carbon::parse($leg1->arrival_time);
        $dep2 = \Carbon\Carbon::parse($leg2->departure_time);
        $layoverMins = $dep1->diffInMinutes($dep2);
        $layoverStr = floor($layoverMins / 60) . 'h ' . ($layoverMins % 60) . 'm';

        $totalMins = \Carbon\Carbon::parse($leg1->departure_time)->diffInMinutes(\Carbon\Carbon::parse($leg2->arrival_time));
        $totalJourneyStr = floor($totalMins / 60) . 'h ' . ($totalMins % 60) . 'm';

        $passengerName = $request->input('passenger_name') ?? ($request->has('passengers') ? $request->passengers[0]['name'] : auth()->user()->name);
        $passportNo = $request->input('passport_number') ?? ($request->has('passengers') ? $request->passengers[0]['id_number'] : null);

        $booking = Bookings::create([
            'flight_id'          => $leg1_id,
            'is_connecting'     => true,
            'second_flight_id'   => $leg2_id,
            'user_id'            => auth()->id(),
            'passenger_name'     => $passengerName,
            'passenger_email'    => auth()->user()->email,
            'dob'                => $request->input('dob'),
            'gender'             => $request->input('gender'),
            'nationality'        => $request->input('nationality'),
            'passport_number'    => $passportNo,
            'seat_number'        => $leg1_seat,
            'second_seat_number' => $leg2_seat,
            'layover_airport_id' => $leg1->arrival_airport_id,
            'layover_duration'   => $layoverStr,
            'total_journey_time' => $totalJourneyStr,
            'pnr_code'           => $pnr,
            'ticket_number'      => $ticketNo,
            'class'              => ucfirst($travelClass),
            'boarding_status'    => 'Confirmed',
            'price_paid'         => $finalPrice,
            'leg1_fare'          => $leg1Fare,
            'leg2_fare'          => $leg2Fare,
            'taxes_amount'       => $taxes,
            'service_fee'        => $serviceFee,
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

        Notification::create([
            'user_id' => auth()->id(),
            'type' => 'Booking',
            'title' => 'Connecting Flight Ticket Confirmed',
            'message' => "Connecting journey PNR {$pnr} ({$leg1->departureAirport->city} -> {$leg1->arrivalAirport->city} -> {$leg2->arrivalAirport->city}) is confirmed. Seats: {$leg1_seat} & {$leg2_seat}.",
        ]);

        AuditLog::create([
            'actor' => auth()->user()->name,
            'action_category' => 'BOOKING_SUCCESS',
            'description' => "Connecting Booking created for {$passengerName} (PNR: {$pnr})",
            'ip_address' => $request->ip(),
        ]);

        session()->forget('applied_coupon');

        return redirect()->route('user.viewTicket', $booking->id)->with('msg', 'Connecting Journey Booking Successful! Your E-Ticket and Boarding Pass are generated below.');
    }

    public function history()
    {
        $bookings = Bookings::where('user_id', auth()->id())
            ->with([
                'flight.departureAirport', 'flight.arrivalAirport', 'flight.aircraft',
                'secondFlight.departureAirport', 'secondFlight.arrivalAirport', 'secondFlight.aircraft',
                'layoverAirport'
            ])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('User.history', compact('bookings'));
    }

    public function modifications()
    {
        $activeBookings = Bookings::where('user_id', auth()->id())
            ->where('boarding_status', '!=', 'Cancelled')
            ->whereHas('flight', function ($query) {
                $query->where('departure_time', '>', now());
            })
            ->with(['flight.departureAirport', 'flight.arrivalAirport'])
            ->get();

        return view('User.modifications', compact('activeBookings'));
    }

    public function updatePassengerName(Request $request, $id)
    {
        $request->validate([
            'passenger_name' => 'required|string|max:255',
        ]);

        $booking = Bookings::findOrFail($id);

        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        $oldName = $booking->passenger_name;
        $booking->update([
            'passenger_name' => $request->passenger_name
        ]);

        AuditLog::create([
            'actor' => auth()->user()->name,
            'action_category' => 'BOOKING_MOD',
            'description' => "Updated passenger identity for PNR {$booking->pnr_code} from '{$oldName}' to '{$request->passenger_name}'",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('msg', 'Passenger name updated successfully.');
    }

    public function viewTicket($id)
    {
        $booking = Bookings::with([
            'flight.departureAirport', 'flight.arrivalAirport', 'flight.aircraft',
            'secondFlight.departureAirport', 'secondFlight.arrivalAirport', 'secondFlight.aircraft',
            'layoverAirport'
        ])->findOrFail($id);

        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        return view('User.tickets', compact('booking'));
    }

    public function bookingDetails($id)
    {
        $booking = Bookings::with([
            'flight.departureAirport', 'flight.arrivalAirport', 'flight.aircraft',
            'secondFlight.departureAirport', 'secondFlight.arrivalAirport', 'secondFlight.aircraft',
            'layoverAirport'
        ])->findOrFail($id);

        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        return view('User.tickets', compact('booking'));
    }

    public function passengerInfo($id)
    {
        $flight = Flight::findOrFail($id);
        $selectedSeats = ['1A'];
        return view('User.passenger_details', compact('flight', 'selectedSeats'));
    }

    public function profile()
    {
        $user = auth()->user();
        return view('User.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'passport_number' => 'nullable|string|max:100',
            'contact' => 'nullable|string|max:50',
            'dob' => 'nullable|date',
            'gender' => 'nullable|string|max:20',
            'nationality' => 'nullable|string|max:100',
        ]);

        $user->update($request->only([
            'name', 'email', 'passport_number', 'contact', 'dob', 'gender', 'nationality'
        ]));

        AuditLog::create([
            'actor' => $user->name,
            'action_category' => 'PROFILE_UPDATE',
            'description' => "User updated profile information",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('msg', 'Profile updated successfully.');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->old_password, $user->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }

        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        AuditLog::create([
            'actor' => $user->name,
            'action_category' => 'PASSWORD_CHANGE',
            'description' => "User successfully changed password.",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('msg', 'Password changed successfully.');
    }

    public function cancelBooking($id)
    {
        $booking = Bookings::with('flight')->findOrFail($id);
        $user = auth()->user();

        if ($booking->user_id !== $user->id) {
            abort(403);
        }

        if ($booking->boarding_status === 'Cancelled') {
            return back()->with('error', 'This booking has already been cancelled.');
        }

        if ($booking->flight && \Carbon\Carbon::parse($booking->flight->departure_time)->isPast()) {
            return back()->with('error', 'Cannot cancel a flight that has already departed.');
        }

        $tier = strtolower($booking->fare_tier ?? 'value');
        $refundMultiplier = match($tier) {
            'flex', 'business' => 1.0,
            'classic' => 0.90,
            default => 0.80,
        };
        $refundAmount = round($booking->price_paid * $refundMultiplier, 2);

        $user->increment('credits', $refundAmount);
        $user->update(['refund_balance' => $refundAmount]);

        $booking->update([
            'boarding_status' => 'Cancelled',
            'checkin_status' => 'Cancelled'
        ]);

        $pt = PaymentTransaction::where('booking_id', $booking->id)->first();
        if ($pt) {
            $pt->update([
                'refund_status' => 'Refunded',
                'payment_status' => 'Refunded'
            ]);
        } else {
            PaymentTransaction::create([
                'booking_id' => $booking->id,
                'transaction_id' => 'TX-' . strtoupper(bin2hex(random_bytes(4))),
                'amount' => $booking->price_paid,
                'payment_date' => now(),
                'payment_method' => 'Wallet',
                'payment_status' => 'Refunded',
                'refund_status' => 'Refunded',
            ]);
        }

        Notification::create([
            'user_id' => $user->id,
            'type' => 'Cancellation',
            'title' => 'Trip Cancelled & Refunded',
            'message' => "PNR {$booking->pnr_code} cancelled. Refund of ₹" . number_format($refundAmount) . " credited to your wallet.",
        ]);

        AuditLog::create([
            'actor' => $user->name,
            'action_category' => 'BOOKING_CANCEL',
            'description' => "Cancelled PNR {$booking->pnr_code}. Refund of ₹" . number_format($refundAmount) . " credited to wallet.",
            'ip_address' => request()->ip(),
        ]);

        return back()->with('msg', 'Trip cancelled. ₹' . number_format($refundAmount) . ' credited to your wallet.');
    }

    public function applyCoupon(Request $request)
    {
        $code = $request->input('coupon_code');

        $coupon = Coupon::where('code', $code)
            ->where('is_active', true)
            ->where('expiry_date', '>=', now())
            ->whereRaw('used_count < usage_limit')
            ->first();

        if (!$coupon) {
            return back()->with('error', 'This coupon is invalid, expired, or fully used.');
        }

        session(['applied_coupon' => [
            'code' => $coupon->code,
            'percent' => $coupon->discount_percentage
        ]]);

        AuditLog::create([
            'actor' => auth()->user()->name,
            'action_category' => 'PROMO_CODE',
            'description' => "Applied coupon code: {$code} ({$coupon->discount_percentage}% discount)",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('msg', 'Discount coupon applied!');
    }

    public function removeCoupon()
    {
        session()->forget('applied_coupon');
        return back()->with('msg', 'Coupon removed.');
    }

    public function notifications()
    {
        $user = auth()->user();
        $notifications = Notification::where(function ($q) use ($user) {
            $q->whereNull('user_id')->orWhere('user_id', $user->id);
        })->orderBy('created_at', 'desc')->get();

        return view('User.notifications', compact('notifications'));
    }

    public function markNotificationRead($id)
    {
        $notif = Notification::findOrFail($id);
        if ($notif->user_id !== null && $notif->user_id !== auth()->id()) {
            abort(403);
        }
        $notif->update(['is_read' => true]);

        return back()->with('msg', 'Notification marked as read.');
    }

    public function markAllNotificationsRead()
    {
        $user = auth()->user();
        Notification::where(function ($q) use ($user) {
            $q->whereNull('user_id')->orWhere('user_id', $user->id);
        })->update(['is_read' => true]);

        return back()->with('msg', 'All notifications marked as read.');
    }

    public function checkinShow()
    {
        $user = auth()->user();
        $activeBookings = Bookings::where('user_id', $user->id)
            ->where('boarding_status', '!=', 'Cancelled')
            ->whereHas('flight', function ($q) {
                $q->where('departure_time', '>', now());
            })
            ->with(['flight.departureAirport', 'flight.arrivalAirport'])
            ->get();

        return view('User.checkin', compact('activeBookings'));
    }

    public function checkinProcess(Request $request)
    {
        $request->validate([
            'pnr_code' => 'required|string',
        ]);

        $pnr = trim($request->pnr_code);
        $booking = Bookings::where('pnr_code', $pnr)
            ->with(['flight.departureAirport', 'flight.arrivalAirport', 'flight.aircraft'])
            ->first();

        if (!$booking) {
            return back()->with('error', "No booking record found for PNR: {$pnr}");
        }

        if ($booking->boarding_status === 'Cancelled') {
            return back()->with('error', "Cannot check in: Booking for PNR {$pnr} is cancelled.");
        }

        if (\Carbon\Carbon::parse($booking->flight->departure_time)->isPast()) {
            return back()->with('error', "Cannot check in: Flight {$booking->flight->flight_number} has already departed.");
        }

        $booking->update([
            'checkin_status' => 'Checked-in',
            'boarding_status' => $booking->boarding_status === 'Boarded' ? 'Boarded' : 'Confirmed',
        ]);

        Notification::create([
            'user_id' => auth()->id(),
            'type' => 'Check-in',
            'title' => 'Web Check-in Successful',
            'message' => "Check-in completed for PNR {$booking->pnr_code}. Seat {$booking->seat_number} is confirmed.",
        ]);

        return redirect()->route('user.viewTicket', $booking->id)->with('msg', "Check-in Successful for PNR {$pnr}! Your Boarding Pass is ready.");
    }
}
