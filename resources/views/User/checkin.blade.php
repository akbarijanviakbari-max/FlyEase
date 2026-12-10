@extends('Layouts.user')

@section('content')
<div class="space-y-8 animate-fadeIn max-w-4xl mx-auto">
    
    {{-- Header --}}
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)] text-center">
        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#2D0A1E]/8 text-[#2D0A1E] text-xs font-bold uppercase tracking-wider mb-3">
            <i class="bi bi-pass-fill text-[#C59B27]"></i> Fast-Track Digital Check-in
        </div>
        <h2 class="text-3xl sm:text-4xl font-bold text-[#181216] font-serif-luxury tracking-tight">
            Web Check-in &amp; Boarding Pass
        </h2>
        <p class="text-xs text-[#4B4348] mt-2 max-w-lg mx-auto">
            Confirm your assigned seat, verify passenger travel declarations, and immediately generate your digital boarding pass.
        </p>
    </div>

    {{-- PNR CHECKIN SEARCH FORM --}}
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)]">
        <h3 class="text-xs font-bold text-[#2D0A1E] uppercase tracking-wider mb-4 flex items-center justify-center gap-2">
            <i class="bi bi-search text-[#DA291C]"></i> Check-in With Booking Reference (PNR)
        </h3>

        <form action="{{ route('user.checkin.process') }}" method="POST" class="space-y-4">
            @csrf
            <div class="flex flex-col sm:flex-row gap-3 justify-center items-center max-w-xl mx-auto">
                <div class="w-full bg-white px-4 py-3.5 rounded-xl border border-[#E2DDD5] flex items-center gap-3 focus-within:border-[#2D0A1E] focus-within:ring-1 focus-within:ring-[#2D0A1E] transition-all">
                    <i class="bi bi-qr-code text-[#2D0A1E] text-lg"></i>
                    <input type="text" name="pnr_code" placeholder="Enter 6-char PNR (e.g. FE8K2P)" required 
                           class="bg-transparent text-sm font-mono font-bold text-[#181216] outline-none w-full placeholder:text-[#7A7177] uppercase tracking-widest">
                </div>
                <button type="submit" 
                        class="w-full sm:w-auto bg-[#DA291C] hover:bg-[#B91C1C] text-white font-bold text-xs uppercase tracking-wider px-8 py-3.5 rounded-xl shadow-md transition-all active:scale-95 flex items-center justify-center gap-2 cursor-pointer flex-shrink-0">
                    <i class="bi bi-check-circle-fill"></i> Check-in Now
                </button>
            </div>
        </form>
    </div>

    {{-- USER'S UPCOMING BOOKINGS FOR QUICK CHECKIN --}}
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)]">
        <h3 class="text-xs font-bold text-[#4B4348] uppercase tracking-wider mb-6 flex items-center gap-2">
            <i class="bi bi-clock-history text-[#C59B27]"></i> Your Active Bookings Eligible for Check-in
        </h3>

        <div class="space-y-4">
            @forelse($activeBookings as $booking)
                <div class="p-5 sm:p-6 rounded-xl bg-white border border-[#E2DDD5] hover:border-[#C59B27] transition-all flex flex-col md:flex-row justify-between items-start md:items-center gap-4 shadow-sm">
                    <div>
                        <div class="flex items-center gap-3">
                            <span class="font-mono text-[#2D0A1E] font-bold text-xs bg-[#F8F6F2] px-2.5 py-1 rounded border border-[#E2DDD5]">
                                PNR: {{ $booking->pnr_code }}
                            </span>
                            @php $isCheckedIn = in_array(strtolower(str_replace('-', ' ', $booking->checkin_status ?? '')), ['checked in']); @endphp
                            <span class="text-[9px] font-bold uppercase {{ $isCheckedIn ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-[#C59B27]/15 text-[#2D0A1E] border-[#C59B27]/30' }} px-2.5 py-0.5 rounded-full border">
                                {{ $booking->checkin_status ?? 'Pending Check-in' }}
                            </span>
                        </div>
                        <h4 class="text-[#181216] font-bold text-lg font-serif-luxury mt-2">
                            {{ $booking->flight->departureAirport->city }} ({{ $booking->flight->departureAirport->icao_code }}) 
                            <i class="bi bi-arrow-right text-[#C59B27] mx-1"></i> 
                            {{ $booking->flight->arrivalAirport->city }} ({{ $booking->flight->arrivalAirport->icao_code }})
                        </h4>
                        <p class="text-[#4B4348] text-xs font-medium mt-1">
                            Flight <strong class="text-[#181216]">{{ $booking->flight->flight_number }}</strong> • 
                            Assigned Seat: <strong class="text-[#2D0A1E]">{{ $booking->seat_number }}</strong> • 
                            {{ \Carbon\Carbon::parse($booking->flight->departure_time)->format('d M Y, h:i A') }}
                        </p>
                    </div>

                    <div class="flex items-center gap-2 w-full md:w-auto">
                        @if($isCheckedIn)
                            <a href="{{ route('user.viewTicket', $booking->id) }}" 
                               class="w-full md:w-auto bg-[#2D0A1E] hover:bg-[#4A1030] text-[#D4AF37] text-xs font-bold uppercase tracking-wider px-6 py-2.5 rounded-xl transition shadow-sm text-center flex items-center justify-center gap-2">
                                <i class="bi bi-ticket-detailed"></i> View Boarding Pass
                            </a>
                        @else
                            <form action="{{ route('user.checkin.process') }}" method="POST" class="w-full md:w-auto">
                                @csrf
                                <input type="hidden" name="pnr_code" value="{{ $booking->pnr_code }}">
                                <button type="submit" 
                                        class="w-full md:w-auto bg-[#DA291C] hover:bg-[#B91C1C] text-white text-xs font-bold uppercase tracking-wider px-6 py-2.5 rounded-xl transition shadow-sm cursor-pointer flex items-center justify-center gap-2">
                                    <i class="bi bi-check-circle"></i> Instant Check-in
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-[#4B4348] italic text-xs">
                    No active bookings awaiting check-in.
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection