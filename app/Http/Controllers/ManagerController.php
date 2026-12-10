<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Aircraft;
use App\Models\Airport;
use App\Models\Flight;
use App\Models\AuditLog;
use App\Models\GlobalSettings;
use App\Models\Bookings;
use App\Models\Coupon;
use App\Models\Alert;
use App\Models\BaggagePolicy;
use App\Models\Baggage;
use App\Models\ManagerActivity;
use App\Models\Notification;
use Carbon\Carbon;
use Auth;
use Hash;

class ManagerController extends Controller
{
    // Log manager action helper
    private function logAction($action, $flightId = null, $bookingId = null, $details = "")
    {
        ManagerActivity::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'flight_id' => $flightId,
            'booking_id' => $bookingId,
            'details' => $details,
            'ip_address' => request()->ip(),
        ]);

        AuditLog::create([
            'actor' => auth()->user()->name ?? 'Manager_OP',
            'action_category' => 'MANAGER_OPS',
            'description' => $details,
            'ip_address' => request()->ip(),
        ]);
    }

    // 1. DASHBOARD
    public function dashboard()
    {
        $today = Carbon::today();
        
        // Stats queries
        $todayFlightsQuery = Flight::whereDate('departure_time', $today);
        $todayFlightsCount = $todayFlightsQuery->count();
        
        $scheduledCount = Flight::where('status', 'Scheduled')->count();
        
        $activeCount = Flight::whereIn('status', ['Boarding', 'Departed', 'Delayed'])->count();
        $delayedCount = Flight::where('status', 'Delayed')->count();
        $cancelledCount = Flight::where('status', 'Cancelled')->count();
        
        $activeBookingsCount = Bookings::where('boarding_status', '!=', 'Cancelled')->count();
        
        // Passengers booked on flights departing today
        $todayPassengersCount = Bookings::whereHas('flight', function($q) use ($today) {
            $q->whereDate('departure_time', $today);
        })->where('boarding_status', '!=', 'Cancelled')->count();

        // Checked-in passengers
        $checkedInCount = Bookings::whereIn('checkin_status', ['Checked-in', 'Checked In', 'Checked-In'])->count();

        // Revenue today (bookings created today)
        $revenueToday = Bookings::whereDate('created_at', now()->today())
            ->where('boarding_status', '!=', 'Cancelled')
            ->sum('price_paid');

        // Available seats today
        $todayFlights = Flight::with(['aircraft', 'bookings' => function($q) {
            $q->where('boarding_status', '!=', 'Cancelled');
        }])->whereDate('departure_time', $today)->get();

        $availableSeatsToday = 0;
        foreach ($todayFlights as $flight) {
            $capacity = $flight->aircraft->capacity ?? 60;
            $booked = $flight->bookings->count();
            $availableSeatsToday += max(0, $capacity - $booked);
        }

        // Feeds
        $todaySchedules = Flight::with(['departureAirport', 'arrivalAirport'])
            ->whereDate('departure_time', $today)
            ->orderBy('departure_time', 'asc')
            ->take(5)
            ->get();

        $upcomingFlights = Flight::with(['departureAirport', 'arrivalAirport'])
            ->where('departure_time', '>', now())
            ->orderBy('departure_time', 'asc')
            ->take(5)
            ->get();

        $recentBookings = Bookings::with(['flight'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $recentActivities = ManagerActivity::with(['user', 'flight'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $notifications = Notification::latest()
            ->take(5)
            ->get();

        $stats = [
            'today_flights' => $todayFlightsCount,
            'scheduled' => $scheduledCount,
            'active_flights' => $activeCount,
            'delayed' => $delayedCount,
            'cancelled' => $cancelledCount,
            'active_bookings' => $activeBookingsCount,
            'today_passengers' => $todayPassengersCount,
            'checked_in' => $checkedInCount,
            'revenue_today' => number_format($revenueToday, 2),
            'available_seats' => $availableSeatsToday,
        ];

        return view('Manager.dashboard', compact(
            'stats', 
            'todaySchedules', 
            'upcomingFlights', 
            'recentBookings', 
            'recentActivities', 
            'notifications'
        ));
    }

    // 2. FLIGHT OPERATIONS
    public function operations(Request $request)
    {
        $query = Flight::with(['departureAirport', 'arrivalAirport', 'aircraft', 'bookings' => function($q) {
            $q->where('boarding_status', '!=', 'Cancelled');
        }]);

        // Filters
        if ($request->filled('search')) {
            $query->where('flight_number', 'LIKE', '%' . $request->search . '%');
        }

        if ($request->filled('date')) {
            $query->whereDate('departure_time', $request->date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('airport')) {
            $airportVal = $request->airport;
            $query->where(function($q) use ($airportVal) {
                $q->where('departure_airport_id', $airportVal)
                  ->orWhere('arrival_airport_id', $airportVal);
            });
        }

        if ($request->has('today_only')) {
            $query->whereDate('departure_time', Carbon::today());
        }

        $flights = $query->orderBy('departure_time', 'asc')->get();
        $airports = Airport::all();

        return view('Manager.operations', compact('flights', 'airports'));
    }

    // Update status from ops or status page
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Scheduled,On Time,Delayed,Boarding,Departed,Arrived,Cancelled',
            'gate' => 'nullable|string|max:50',
            'terminal' => 'nullable|string|max:50',
            'flight_boarding_status' => 'nullable|in:Scheduled,Awaiting Checkin,Gate Open,Boarding Started,Final Call,Boarding Closed',
            'delay_status' => 'nullable|string|max:150',
            'departure_time' => 'required|date',
            'arrival_time' => 'required|date|after:departure_time',
            'operational_notes' => 'nullable|string',
        ]);

        $flight = Flight::findOrFail($id);
        $oldStatus = $flight->status;
        $oldGate = $flight->gate;

        $flight->update([
            'status' => $request->status,
            'gate' => $request->gate,
            'terminal' => $request->terminal ?? $flight->terminal,
            'flight_boarding_status' => $request->flight_boarding_status ?? $flight->flight_boarding_status,
            'delay_status' => $request->delay_status ?? $flight->delay_status,
            'operational_notes' => $request->operational_notes ?? $flight->operational_notes,
            'departure_time' => $request->departure_time ? Carbon::parse($request->departure_time) : $flight->departure_time,
            'arrival_time' => $request->arrival_time ? Carbon::parse($request->arrival_time) : $flight->arrival_time,
        ]);

        // Generate Alert & Log
        $details = "Updated flight {$flight->flight_number}: status {$oldStatus}➔{$request->status}, Gate {$oldGate}➔{$request->gate}";
        if ($request->delay_status) {
            $details .= ", Delay: {$request->delay_status}";
        }
        $this->logAction('Flight Status Update', $flight->id, null, $details);

        // Save Alert in Alerts table
        Alert::create([
            'flight_id' => $flight->id,
            'type' => $request->status == 'Cancelled' ? 'Emergency' : ($request->status == 'Delayed' ? 'Emergency' : 'Information'),
            'message' => "Flight {$flight->flight_number} update: status is now {$request->status} at Gate {$request->gate} " . ($request->delay_status ? "({$request->delay_status} delay)" : ""),
            'is_priority' => in_array($request->status, ['Cancelled', 'Delayed'])
        ]);

        // Create Passenger-wide System Notification
        Notification::create([
            'type' => $request->status == 'Cancelled' ? 'Cancellation' : ($request->status == 'Delayed' ? 'Delay' : 'Flight'),
            'title' => "Flight Update: {$flight->flight_number}",
            'message' => $details,
            'is_read' => false
        ]);

        return redirect()->back()->with('msg', "Flight {$flight->flight_number} details successfully updated.");
    }

    // 3. FLIGHT BOARD
    public function flightBoard(Request $request)
    {
        $query = Flight::with(['departureAirport', 'arrivalAirport', 'aircraft', 'alerts' => function($q) {
            $q->latest()->limit(1);
        }]);

        if ($request->filled('search')) {
            $query->where('flight_number', 'LIKE', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Departures today
        $flights = $query->whereDate('departure_time', Carbon::today())
            ->orderBy('departure_time', 'asc')
            ->get();

        return view('Manager.board', compact('flights'));
    }

    // 4. MANAGE BOOKINGS
    public function bookings(Request $request)
    {
        $query = Bookings::with(['flight.departureAirport', 'flight.arrivalAirport', 'flight.aircraft', 'baggages']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('pnr_code', 'LIKE', '%' . $search . '%')
                  ->orWhere('passenger_name', 'LIKE', '%' . $search . '%')
                  ->orWhereHas('flight', function($sf) use ($search) {
                      $sf->where('flight_number', 'LIKE', '%' . $search . '%');
                  });
            });
        }

        $bookings = $query->orderBy('created_at', 'desc')->get();
        return view('Manager.bookings', compact('bookings'));
    }

    public function bookingDetails($id)
    {
        $booking = Bookings::with(['flight.departureAirport', 'flight.arrivalAirport', 'flight.aircraft', 'baggages', 'user'])->findOrFail($id);
        return response()->json($booking);
    }

    public function confirmBooking(Request $request, $id)
    {
        $booking = Bookings::findOrFail($id);
        $booking->update([
            'boarding_status' => 'Awaiting', 
            'checkin_status' => 'Awaiting'
        ]);

        $this->logAction('Booking Confirmed', $booking->flight_id, $booking->id, "Manually confirmed booking PNR {$booking->pnr_code} for {$booking->passenger_name}");
        return back()->with('msg', "Booking PNR {$booking->pnr_code} has been confirmed.");
    }

    public function cancelBooking(Request $request, $id)
    {
        $booking = Bookings::findOrFail($id);
        if ($booking->boarding_status === 'Cancelled') {
            return back()->with('error', 'Booking is already cancelled.');
        }

        $user = $booking->user_id ? User::find($booking->user_id) : null;

        // Refund Calculations using global settings
        $settings = GlobalSettings::pluck('setting_value', 'setting_key')->toArray();
        $refundFeePct = (float) ($settings['refund_fee_pct'] ?? 20);
        $refundMultiplier = (100 - $refundFeePct) / 100;
        $refundAmount = $booking->price_paid * $refundMultiplier;

        if ($user) {
            $user->increment('credits', $refundAmount);
            $user->update(['refund_balance' => $refundAmount]);
        }

        $booking->update([
            'boarding_status' => 'Cancelled',
            'checkin_status' => 'Cancelled'
        ]);

        // Release bags & update payment status
        Baggage::where('booking_id', $booking->id)->update(['status' => 'Unloaded']);
        \App\Models\PaymentTransaction::where('booking_id', $booking->id)->update([
            'payment_status' => 'Refunded',
            'refund_status' => 'Refunded',
        ]);

        $message = "Cancelled Booking for PNR {$booking->pnr_code} (Passenger: {$booking->passenger_name}). Refund of ₹" . number_format($refundAmount) . " processed.";
        $this->logAction('Booking Cancelled', $booking->flight_id, $booking->id, $message);

        Notification::create([
            'type' => 'Cancellation',
            'title' => "Booking Cancelled PNR: {$booking->pnr_code}",
            'message' => $message,
            'is_read' => false
        ]);

        return back()->with('msg', "Booking cancelled. Refund of ₹" . number_format($refundAmount) . " successfully credited back.");
    }

    public function editBooking($id)
    {
        $booking = Bookings::with('flight.aircraft')->findOrFail($id);
        $flight = $booking->flight;
        
        $occupiedSeats = Bookings::where('flight_id', $flight->id)
            ->where('boarding_status', '!=', 'Cancelled')
            ->where('id', '!=', $booking->id)
            ->pluck('seat_number')
            ->toArray();

        $capacity = $flight->aircraft->capacity ?? 60;
        $totalRows = ceil($capacity / 6);

        return view('Manager.edit_booking', compact('booking', 'flight', 'occupiedSeats', 'totalRows'));
    }

    public function updateBooking(Request $request, $id)
    {
        $booking = Bookings::findOrFail($id);
        
        $oldName = $booking->passenger_name;
        $oldEmail = $booking->passenger_email;
        $oldSeat = $booking->seat_number;

        $request->validate([
            'passenger_name' => 'required',
            'passenger_email' => 'required|email',
            'seat_number' => 'required'
        ]);

        // Check seat availability if changed
        if ($request->seat_number !== $booking->seat_number) {
            $seatTaken = Bookings::where('flight_id', $booking->flight_id)
                ->where('seat_number', $request->seat_number)
                ->where('boarding_status', '!=', 'Cancelled')
                ->where('id', '!=', $booking->id)
                ->exists();

            if ($seatTaken) {
                return back()->with('error', "Seat {$request->seat_number} is already occupied.");
            }
        }

        $booking->update([
            'passenger_name' => $request->passenger_name,
            'passenger_email' => $request->passenger_email,
            'seat_number' => $request->seat_number,
            'special_assistance' => $request->special_assistance,
        ]);

        $details = "Updated PNR {$booking->pnr_code} details: Name: '{$oldName}'➔'{$request->passenger_name}', Seat: '{$oldSeat}'➔'{$request->seat_number}'";
        $this->logAction('Booking Details Edited', $booking->flight_id, $booking->id, $details);

        return redirect()->route('manager.bookings')->with('msg', "Booking details updated successfully.");
    }

    // 5. PASSENGER MANAGEMENT
    public function passengers(Request $request)
    {
        $query = Bookings::with(['flight.departureAirport', 'flight.arrivalAirport'])
            ->where('boarding_status', '!=', 'Cancelled');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('passenger_name', 'LIKE', '%' . $search . '%')
                  ->orWhere('pnr_code', 'LIKE', '%' . $search . '%');
            });
        }

        if ($request->filled('checkin_filter')) {
            $query->where('checkin_status', $request->checkin_filter);
        }

        if ($request->filled('boarding_filter')) {
            $query->where('boarding_status', $request->boarding_filter);
        }

        $passengers = $query->orderBy('passenger_name', 'asc')->get();
        return view('Manager.passengers', compact('passengers'));
    }

    // 6. CHECK-IN & BOARDING
    public function checkinShow(Request $request)
    {
        $checkedInList = Bookings::with('flight')
            ->whereIn('checkin_status', ['Checked-in', 'Checked In', 'Checked-In'])
            ->where('boarding_status', '!=', 'Cancelled')
            ->orderBy('updated_at', 'desc')
            ->get();

        $boardedList = Bookings::with('flight')
            ->where('boarding_status', 'Boarded')
            ->orderBy('updated_at', 'desc')
            ->get();

        $passenger = null;
        $flight = null;
        $occupiedSeats = [];
        $totalRows = 0;

        if ($request->filled('search')) {
            $search = $request->search;
            $passenger = Bookings::with(['flight.aircraft', 'baggages'])
                ->where(function($q) use ($search) {
                    $q->where('pnr_code', $search)
                      ->orWhere('passenger_name', 'LIKE', '%' . $search . '%');
                })->first();

            if ($passenger) {
                $flight = $passenger->flight;
                $occupiedSeats = Bookings::where('flight_id', $flight->id)
                    ->where('boarding_status', '!=', 'Cancelled')
                    ->where('id', '!=', $passenger->id)
                    ->pluck('seat_number')
                    ->toArray();
                $capacity = $flight->aircraft->capacity ?? 60;
                $totalRows = ceil($capacity / 6);
            } else {
                session()->now('error', 'No passenger records matched the search query.');
            }
        }

        return view('Manager.checkin', compact('checkedInList', 'boardedList', 'passenger', 'flight', 'occupiedSeats', 'totalRows'));
    }

    public function performCheckin(Request $request, $id)
    {
        $booking = Bookings::with('flight')->findOrFail($id);

        // Security / Eligibility checks
        if ($booking->boarding_status === 'Cancelled') {
            return back()->with('error', 'Check-in Denied: Booking is cancelled.');
        }

        if ($booking->flight->status === 'Cancelled') {
            return back()->with('error', 'Check-in Denied: Scheduled flight is cancelled.');
        }

        // Verify Payment (check if payment status in transactions is Paid)
        $paymentStatus = \App\Models\PaymentTransaction::where('booking_id', $booking->id)->value('payment_status');
        if ($paymentStatus !== 'Paid' && $booking->price_paid > 0) {
            // Check if there are payment transactions or if it's considered unpaid
            $tx = \App\Models\PaymentTransaction::where('booking_id', $booking->id)->first();
            if ($tx && $tx->payment_status !== 'Paid') {
                return back()->with('error', 'Check-in Denied: Outstanding payment balance.');
            }
        }

        // Optionally change seat
        if ($request->filled('assigned_seat') && $request->assigned_seat !== $booking->seat_number) {
            $seatTaken = Bookings::where('flight_id', $booking->flight_id)
                ->where('seat_number', $request->assigned_seat)
                ->where('boarding_status', '!=', 'Cancelled')
                ->where('id', '!=', $booking->id)
                ->exists();

            if ($seatTaken) {
                return back()->with('error', "Seat {$request->assigned_seat} is occupied.");
            }
            $booking->seat_number = $request->assigned_seat;
        }

        $booking->checkin_status = 'Checked-in';
        $booking->save();

        $this->logAction('Passenger Check-in', $booking->flight_id, $booking->id, "Checked-in passenger {$booking->passenger_name} (PNR: {$booking->pnr_code}) on seat {$booking->seat_number}");

        return back()->with('msg', "Passenger {$booking->passenger_name} checked-in successfully.")
                     ->with('show_boarding_pass', $booking->id);
    }

    public function undoCheckin(Request $request, $id)
    {
        $booking = Bookings::findOrFail($id);
        $booking->update([
            'checkin_status' => 'Awaiting',
            'boarding_status' => 'Awaiting' // reset boarding as well
        ]);

        $this->logAction('Undo Check-in', $booking->flight_id, $booking->id, "Reverted check-in status for {$booking->passenger_name} (PNR: {$booking->pnr_code})");
        return back()->with('msg', "Check-in undone successfully for {$booking->passenger_name}.");
    }

    public function checkinSearch(Request $request)
    {
        return $this->checkinShow($request);
    }

    public function seatSelection($id)
    {
        return $this->editBooking($id);
    }

    public function swapSeat(Request $request, $id)
    {
        $request->validate([
            'seat_number' => 'required|string',
        ]);

        $booking = Bookings::findOrFail($id);
        $seatTaken = Bookings::where('flight_id', $booking->flight_id)
            ->where('seat_number', $request->seat_number)
            ->where('boarding_status', '!=', 'Cancelled')
            ->where('id', '!=', $booking->id)
            ->exists();

        if ($seatTaken) {
            return back()->with('error', "Seat {$request->seat_number} is already occupied.");
        }

        $oldSeat = $booking->seat_number;
        $booking->update(['seat_number' => $request->seat_number]);
        $this->logAction('Seat Swapped', $booking->flight_id, $booking->id, "Swapped seat for PNR {$booking->pnr_code}: {$oldSeat}➔{$request->seat_number}");

        return back()->with('msg', "Seat updated to {$request->seat_number}.");
    }

    public function performBoarding(Request $request, $id)
    {
        $booking = Bookings::findOrFail($id);
        if (!in_array(strtolower(str_replace('-', ' ', $booking->checkin_status ?? '')), ['checked in'])) {
            return back()->with('error', 'Passenger must check-in before boarding call.');
        }

        $booking->update(['boarding_status' => 'Boarded']);
        $this->logAction('Boarding Updates', $booking->flight_id, $booking->id, "Marked passenger {$booking->passenger_name} (PNR: {$booking->pnr_code}) as Boarded");

        return back()->with('msg', "Passenger {$booking->passenger_name} marked as Boarded.");
    }

    public function viewTicket($id)
    {
        $booking = Bookings::with(['flight.departureAirport', 'flight.arrivalAirport', 'flight.aircraft'])->findOrFail($id);
        return view('User.tickets', compact('booking'));
    }

    // 7. BAGGAGE MANAGEMENT
    // Displays policies + lists recorded baggages
    public function baggage()
    {
        $policies = BaggagePolicy::all();
        $baggages = Baggage::with(['booking.flight'])->orderBy('created_at', 'desc')->get();
        
        // Fetch all active flight bookings for recording new baggage
        $activeBookings = Bookings::with('flight')
            ->where('boarding_status', '!=', 'Cancelled')
            ->orderBy('passenger_name')
            ->get();

        return view('Manager.baggage', compact('policies', 'baggages', 'activeBookings'));
    }

    public function saveBaggage(Request $request)
    {
        $request->validate([
            'booking_id' => 'required',
            'weight' => 'required|numeric|min:0.1',
            'number_of_bags' => 'required|integer|min:1',
            'status' => 'required'
        ]);

        $booking = Bookings::with(['flight'])->findOrFail($request->booking_id);
        
        // Generate tag number e.g. BG-87A49
        $tagNumber = $request->tag_number ?: 'BG-' . strtoupper(substr(md5(uniqid()), 0, 8));

        // Excess fee check
        $classPolicy = BaggagePolicy::where('class_name', $booking->class)->first();
        $excessFee = 0.00;
        if ($classPolicy) {
            $allowedWeight = (float) $classPolicy->checkin_weight;
            $ticketWeight = (float) $request->weight;
            if ($ticketWeight > $allowedWeight) {
                $excessWeight = $ticketWeight - $allowedWeight;
                $excessFee = $excessWeight * (float) $classPolicy->excess_fee_per_kg;
            }
        }

        $baggage = Baggage::create([
            'booking_id' => $request->booking_id,
            'tag_number' => $tagNumber,
            'weight' => $request->weight,
            'number_of_bags' => $request->number_of_bags,
            'status' => $request->status,
            'issues' => $request->issues,
            'excess_fee' => $excessFee
        ]);

        $details = "Recorded baggage for {$booking->passenger_name} ({$booking->pnr_code}): Tag {$tagNumber}, {$request->weight}kg, Fee: ₹" . number_format($excessFee);
        $this->logAction('Baggage Logged', $booking->flight_id, $booking->id, $details);

        return back()->with('msg', "Baggage logs updated. Tag assigned: {$tagNumber}. Excess fee: ₹" . number_format($excessFee));
    }

    public function reportBaggageIssue(Request $request, $id)
    {
        $bag = Baggage::findOrFail($id);
        $bag->update([
            'status' => $request->status,
            'issues' => $request->issues
        ]);

        $booking = Bookings::find($bag->booking_id);
        $details = "Updated Baggage Tag {$bag->tag_number} status to {$request->status} for passenger {$booking->passenger_name}";
        $this->logAction('Baggage Logged', $booking->flight_id, $booking->id, $details);

        return back()->with('msg', "Baggage status successfully updated.");
    }

    // Edit Baggage Policy (Keep existing admin mapping but restrict to Admin if wanted. Manager is permitted according to current codes)
    public function editBaggage($id) 
    {
        $policy = BaggagePolicy::findOrFail($id);
        return view('Manager.edit_baggage', compact('policy'));
    }

    public function updateBaggage(Request $request, $id) 
    {
        $policy = BaggagePolicy::findOrFail($id);
        $policy->update([
            'cabin_weight' => $request->cabin_weight,
            'checkin_weight' => $request->checkin_weight,
            'excess_fee_per_kg' => $request->excess_fee_per_kg,
        ]);

        $this->logAction('Baggage Policy Update', null, null, "Updated Baggage policy settings for class {$policy->class_name}");
        return redirect()->route('manager.baggage')->with('msg', $policy->class_name . ' Allowances updated.');
    }

    // 8. STATUS UPDATES
    public function updates()
    {
        $flights = Flight::with(['departureAirport', 'arrivalAirport'])->get();
        $alerts = Alert::with('flight')->latest()->take(10)->get();
        return view('Manager.updates', compact('flights', 'alerts'));
    }

    public function sendAlert(Request $request)
    {
        $flight = Flight::findOrFail($request->flight_id);
        
        Alert::create([
            'flight_id' => $request->flight_id,
            'type' => $request->type,
            'message' => $request->message,
            'is_priority' => $request->has('priority') || $request->type == 'Emergency'
        ]);

        Notification::create([
            'type' => $request->type == 'Emergency' ? 'Cancellation' : 'Delay',
            'title' => "Broadcast: {$flight->flight_number}",
            'message' => $request->message,
            'is_read' => false
        ]);

        $this->logAction('Broadcast Alert', $flight->id, null, "Broadcasted {$request->type} alert to passengers of {$flight->flight_number}: {$request->message}");
        return back()->with('msg', 'Operational alert broadcasted & notifications dispatched.');
    }

    public function updateTerminal($id, $terminal) 
    {
        $flight = Flight::findOrFail($id);
        $oldTerminal = $flight->terminal;
        $flight->terminal = 'T' . $terminal;
        $flight->save();

        $this->logAction('Flight Status Update', $flight->id, null, "Reassigned {$flight->flight_number} Terminal: {$oldTerminal}➔T{$terminal}");
        return back()->with('msg', "Gate terminal updated to T{$terminal}.");
    }

    // 9. NOTIFICATION CENTER
    public function notifications()
    {
        $notifications = Notification::latest()->get();
        return view('Manager.notifications', compact('notifications'));
    }

    public function markNotificationRead($id)
    {
        $notif = Notification::findOrFail($id);
        $notif->update(['is_read' => true]);
        if (request()->expectsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'unread_count' => Notification::where('is_read', false)->count()
            ]);
        }
        return back()->with('msg', 'Notification marked as read.');
    }

    public function markAllNotificationsRead()
    {
        Notification::where('is_read', false)->update(['is_read' => true]);
        if (request()->expectsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'unread_count' => 0
            ]);
        }
        return back()->with('msg', 'All notifications marked as read.');
    }

    // 10. ANALYTICS & REPORTS
    public function reports(Request $request)
    {
        $range = $request->query('range', 'month');
        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();

        if ($range === 'today') {
            $startDate = now()->startOfDay();
            $endDate = now()->endOfDay();
        } elseif ($range === 'yesterday') {
            $startDate = now()->subDay()->startOfDay();
            $endDate = now()->subDay()->endOfDay();
        } elseif ($range === 'week') {
            $startDate = now()->startOfWeek();
            $endDate = now()->endOfWeek();
        } elseif ($range === 'custom' && $request->filled('start_date') && $request->filled('end_date')) {
            $startDate = Carbon::parse($request->start_date)->startOfDay();
            $endDate = Carbon::parse($request->end_date)->endOfDay();
        }

        // Metrics calculations
        $flightsCount = Flight::whereBetween('departure_time', [$startDate, $endDate])->count();
        if ($flightsCount === 0) $flightsCount = Flight::count(); // fallback

        $bookingsCount = Bookings::whereBetween('created_at', [$startDate, $endDate])->count();
        $cancellationsCount = Bookings::whereBetween('created_at', [$startDate, $endDate])
            ->where('boarding_status', 'Cancelled')->count();

        $checkedInCount = Bookings::whereIn('checkin_status', ['Checked-in', 'Checked In', 'Checked-In'])->count();
        $boardedCount = Bookings::where('boarding_status', 'Boarded')->count();

        // Delay stats (delayed flights)
        $delaysCount = Flight::whereBetween('departure_time', [$startDate, $endDate])
            ->where('status', 'Delayed')->count();

        // Total capacity & available seats
        $flightsList = Flight::with(['aircraft', 'bookings'])->whereBetween('departure_time', [$startDate, $endDate])->get();
        if ($flightsList->isEmpty()) $flightsList = Flight::with(['aircraft', 'bookings'])->get();

        $totalCapacity = 0;
        $totalBooked = 0;
        foreach ($flightsList as $f) {
            $cap = $f->aircraft->capacity ?? 60;
            $totalCapacity += $cap;
            $totalBooked += $f->bookings->where('boarding_status', '!=', 'Cancelled')->count();
        }
        
        $occupancyRate = $totalCapacity > 0 ? round(($totalBooked / $totalCapacity) * 100, 1) : 0;
        $availableSeats = max(0, $totalCapacity - $totalBooked);

        // Daily chart points
        $revenueData = Bookings::selectRaw('DATE(bookings.created_at) as date, SUM(price_paid) as total')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('boarding_status', '!=', 'Cancelled')
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        $labels = $revenueData->pluck('date');
        $values = $revenueData->pluck('total');

        $passengerCount = $totalBooked;

        $stats = [
            'flights' => $flightsCount,
            'occupancy' => $occupancyRate,
            'passengers' => $passengerCount,
            'bookings' => $bookingsCount,
            'cancellations' => $cancellationsCount,
            'delays' => $delaysCount,
            'available_seats' => $availableSeats,
            'checked_in' => $checkedInCount,
            'boarded' => $boardedCount,
        ];

        return view('Manager.reports', compact('stats', 'labels', 'values', 'range', 'startDate', 'endDate'));
    }

    // 11. COUPON MANAGEMENT
    public function coupons()
    {
        $coupons = Coupon::all();
        // Return view but with actions and store checks restricted
        return view('Manager.coupons', compact('coupons'));
    }

    // Disable Coupon store and delete for manager back door security
    public function storeCoupon(Request $request)
    {
        return back()->with('error', 'Security Policy Alert: Manager is restricted from launching coupon campaigns.');
    }

    public function deleteCoupon($id)
    {
        return back()->with('error', 'Security Policy Alert: Manager is restricted from changing Coupon operational states.');
    }

    // 12. FLIGHT MANIFESTS
    public function manifest(Request $request)
    {
        $selected_id = $request->input('flight_id');
        $flights = Flight::with(['departureAirport', 'arrivalAirport'])->get();
        
        $selectedFlight = null;
        $bookings = collect();
        $totalSeats = 0;
        $bookedSeats = 0;
        $availSeats = 0;
        $checkedInCount = 0;
        $boardedCount = 0;

        if ($selected_id) {
            $selectedFlight = Flight::with(['aircraft', 'departureAirport', 'arrivalAirport'])->findOrFail($selected_id);
            $query = Bookings::where('flight_id', $selected_id)->with(['baggages']);
            
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('passenger_name', 'LIKE', '%' . $search . '%')
                      ->orWhere('pnr_code', 'LIKE', '%' . $search . '%');
                });
            }

            if ($request->filled('checkin_status')) {
                $query->where('checkin_status', $request->checkin_status);
            }

            $bookings = $query->get();

            $totalSeats = $selectedFlight->aircraft->capacity ?? 60;
            $bookedSeats = Bookings::where('flight_id', $selected_id)->where('boarding_status', '!=', 'Cancelled')->count();
            $availSeats = max(0, $totalSeats - $bookedSeats);
            $checkedInCount = Bookings::where('flight_id', $selected_id)->whereIn('checkin_status', ['Checked-in', 'Checked In', 'Checked-In'])->count();
            $boardedCount = Bookings::where('flight_id', $selected_id)->where('boarding_status', 'Boarded')->count();

            // Perform CSV Export if requested
            if ($request->has('export')) {
                return $this->exportManifestCSV($selectedFlight, $bookings);
            }
        }

        return view('Manager.manifest', compact(
            'flights', 
            'selected_id', 
            'selectedFlight',
            'bookings',
            'totalSeats',
            'bookedSeats',
            'availSeats',
            'checkedInCount',
            'boardedCount'
        ));
    }

    private function exportManifestCSV($flight, $bookings)
    {
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=Flight_Manifest_" . $flight->flight_number . "_" . date('Ymd_His') . ".csv",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Passenger Name', 'Email', 'PNR Code', 'Ticket Number', 'Class', 'Seat', 'Check-in Status', 'Boarding Status', 'Bags Logged', 'Total Bag Weight (kg)'];

        $callback = function() use($bookings, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($bookings as $b) {
                $bagsCount = $b->baggages->count();
                $bagsWeight = $b->baggages->sum('weight');
                fputcsv($file, [
                    $b->passenger_name,
                    $b->passenger_email,
                    $b->pnr_code,
                    $b->ticket_number,
                    $b->class,
                    $b->seat_number,
                    $b->checkin_status,
                    $b->boarding_status,
                    $bagsCount,
                    $bagsWeight
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // 13. MANAGER ACTIVITY LOG
    public function activities()
    {
        $activities = ManagerActivity::with(['user', 'flight', 'booking'])->latest()->get();
        return view('Manager.activities', compact('activities'));
    }

    // 14. MANAGER PROFILE
    public function profile()
    {
        $user = auth()->user();
        return view('Manager.profile', compact('user'));
    }

    public function profileUpdate(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'name' => 'required|string|max:255',
            'contact' => 'required',
        ]);

        $user->update([
            'name' => $request->name,
            'contact' => $request->contact,
        ]);

        $this->logAction('Profile Update', null, null, "Updated profile contact properties for manager: {$user->name}");
        return back()->with('msg', 'Profile settings saved successfully.');
    }

    public function passwordUpdate(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'old_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        if (!Hash::check($request->old_password, $user->password)) {
            return back()->with('error', 'Verification Failed: Old password input does not match current records.');
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        $this->logAction('Password Changed', null, null, "Security credentials updated for manager: {$user->name}");
        return back()->with('msg', 'Password successfully reset.');
    }
}
