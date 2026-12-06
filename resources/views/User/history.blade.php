@extends('Layouts.user')

@section('content')
<div class="space-y-8 animate-fadeIn max-w-7xl mx-auto">
    {{-- PAGE HEADER --}}
    <header class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#2D0A1E]/8 text-[#2D0A1E] text-xs font-bold uppercase tracking-wider mb-2">
                <i class="bi bi-clock-history text-[#C59B27]"></i> Travel Archive &amp; Issued Tickets
            </div>
            <h2 class="text-3xl sm:text-4xl font-bold text-[#181216] font-serif-luxury tracking-tight">
                Booking History &amp; E-Tickets
            </h2>
            <p class="text-[#4B4348] text-xs font-medium mt-1">
                Complete log of all flight reservations, boarding passes, and ticket itineraries associated with your account.
            </p>
        </div>
        <a href="{{ route('User.book') }}" class="bg-[#DA291C] hover:bg-[#B91C1C] text-white font-bold text-xs uppercase tracking-wider px-6 py-3 rounded-xl shadow-md transition-all active:scale-95 flex items-center gap-2">
            <i class="bi bi-airplane-engines"></i> Book Another Flight
        </a>
    </header>

    {{-- BOOKING HISTORY TABLE CARD --}}
    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)]">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left text-xs font-medium">
                <thead class="text-[9px] uppercase font-bold text-[#4B4348] tracking-wider bg-[#F8F6F2] border-b border-[#E2DDD5]">
                    <tr>
                        <th class="px-4 py-4 rounded-l-xl">PNR &amp; Flight</th>
                        <th class="px-4 py-4">Route / Journey</th>
                        <th class="px-4 py-4">Travel Date</th>
                        <th class="px-4 py-4">Seat / Class</th>
                        <th class="px-4 py-4 text-center">Status</th>
                        <th class="px-4 py-4 text-right">Fare Paid</th>
                        <th class="px-4 py-4 text-right rounded-r-xl">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2DDD5]">
                    @forelse($bookings as $booking)
                    <tr class="hover:bg-[#F8F6F2] transition-colors">
                        <td class="px-4 py-4 text-[#181216]">
                            <span class="font-mono text-[#2D0A1E] font-bold text-xs block">PNR: {{ $booking->pnr_code }}</span>
                            @if($booking->is_connecting && $booking->secondFlight)
                                <span class="bg-[#C59B27]/15 text-[#2D0A1E] border border-[#C59B27]/30 px-2 py-0.5 rounded text-[8px] font-bold uppercase tracking-wider inline-block mt-1">
                                    Connecting (2 Legs)
                                </span>
                                <span class="text-[#181216] font-bold text-[10px] uppercase block mt-1">
                                    {{ $booking->flight->flight_number }} &amp; {{ $booking->secondFlight->flight_number }}
                                </span>
                            @else
                                <span class="text-[#181216] font-bold text-xs uppercase">Flight {{ $booking->flight->flight_number }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-4 text-[#181216]">
                            @if($booking->is_connecting && $booking->secondFlight)
                                <p class="font-bold uppercase text-xs flex items-center gap-1.5 text-[#181216]">
                                    {{ $booking->flight->departureAirport->city }}
                                    <i class="bi bi-arrow-right text-[#C59B27]"></i>
                                    <span class="text-[#2D0A1E]">{{ $booking->flight->arrivalAirport->city }}</span>
                                    <i class="bi bi-arrow-right text-[#C59B27]"></i>
                                    {{ $booking->secondFlight->arrivalAirport->city }}
                                </p>
                                <span class="text-[9px] text-[#4B4348] font-mono block mt-0.5">
                                    {{ $booking->flight->departureAirport->icao_code }} ➔ {{ $booking->flight->arrivalAirport->icao_code }} ➔ {{ $booking->secondFlight->arrivalAirport->icao_code }}
                                    (Layover: {{ $booking->layover_duration ?? '2h 30m' }})
                                </span>
                            @else
                                <p class="font-bold uppercase text-xs text-[#181216]">
                                    {{ $booking->flight->departureAirport->city ?? $booking->flight->departureAirport->icao_code }}
                                    <i class="bi bi-arrow-right text-[#C59B27] mx-1"></i>
                                    {{ $booking->flight->arrivalAirport->city ?? $booking->flight->arrivalAirport->icao_code }}
                                </p>
                                <span class="text-[9px] text-[#4B4348] font-mono">{{ $booking->flight->departureAirport->icao_code }} ➔ {{ $booking->flight->arrivalAirport->icao_code }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-4 text-[#181216] text-xs font-semibold">
                            {{ \Carbon\Carbon::parse($booking->flight->departure_time)->format('d M Y, H:i') }}
                        </td>
                        <td class="px-4 py-4 text-xs text-[#181216]">
                            @if($booking->is_connecting)
                                <span class="font-bold text-[#2D0A1E] block">L1: Seat {{ $booking->seat_number }}</span>
                                <span class="font-bold text-[#C59B27] block">L2: Seat {{ $booking->second_seat_number }}</span>
                            @else
                                <span class="font-bold text-[#2D0A1E]">Seat {{ $booking->seat_number }}</span>
                            @endif
                            <span class="text-[9px] text-[#4B4348] block uppercase font-bold">{{ $booking->fare_tier ?? $booking->class }} Class</span>
                        </td>
                        <td class="px-4 py-4 text-center">
                            <span class="{{ $booking->boarding_status === 'Cancelled' ? 'text-rose-700 bg-rose-50 border-rose-200' : 'text-emerald-800 bg-emerald-50 border-emerald-200' }} px-3 py-1 rounded-full text-[9px] font-bold uppercase tracking-wider border">
                                {{ $booking->boarding_status ?? 'Confirmed' }}
                            </span>
                        </td>
                        <td class="px-4 py-4 text-right font-bold text-[#181216] text-xs">
                            ₹{{ number_format($booking->price_paid) }}
                        </td>
                        <td class="px-4 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('user.viewTicket', $booking->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-[#E2DDD5] hover:border-[#DA291C] hover:text-[#DA291C] text-[#181216] text-[10px] font-bold uppercase tracking-wider transition shadow-sm">
                                    <i class="bi bi-ticket-perforated text-[#C59B27]"></i> E-Ticket
                                </a>

                                @if($booking->boarding_status !== 'Cancelled' && \Carbon\Carbon::parse($booking->flight->departure_time)->isFuture())
                                    <form action="{{ route('user.cancelBooking', $booking->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to cancel this booking? Refund will be credited directly to your FlyEase Wallet.');">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 hover:bg-rose-100 text-[10px] font-bold uppercase tracking-wider transition cursor-pointer">
                                            Cancel
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-[#4B4348] italic text-xs">
                            No flight bookings recorded. <a href="{{ route('User.book') }}" class="text-[#DA291C] font-semibold underline ml-1">Search and book a flight now</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection