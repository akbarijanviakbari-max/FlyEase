@extends('Layouts.user')

@section('content')
<div class="space-y-8 animate-fadeIn max-w-7xl mx-auto">
    {{-- PAGE HEADER --}}
    <header class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#2D0A1E]/8 text-[#2D0A1E] text-xs font-bold uppercase tracking-wider mb-2">
                <i class="bi bi-pencil-square text-[#C59B27]"></i> Reservation Adjustments
            </div>
            <h2 class="text-3xl sm:text-4xl font-bold text-[#181216] font-serif-luxury tracking-tight">
                Trip Modifications
            </h2>
            <p class="text-[#4B4348] text-xs font-medium mt-1">
                Change seats, correct passenger name spellings, and manage active booking windows.
            </p>
        </div>
        <a href="{{ route('User.book') }}" class="bg-[#DA291C] hover:bg-[#B91C1C] text-white font-bold text-xs uppercase tracking-wider px-6 py-3 rounded-xl shadow-md transition-all active:scale-95 flex items-center gap-2">
            <i class="bi bi-airplane-engines"></i> Book New Flight
        </a>
    </header>

    @forelse($activeBookings as $booking)
    @php
        $departure = \Carbon\Carbon::parse($booking->flight->departure_time);
        $created = \Carbon\Carbon::parse($booking->created_at);
        $now = now();
        
        // Window closes 24 hours before departure
        $windowCloseTime = $departure->copy()->subHours(24);
        $isWindowOpen = $now->lt($windowCloseTime);

        // Calculate progress: (Time Elapsed / Total Window Duration)
        $totalWindowDuration = $windowCloseTime->diffInSeconds($created);
        $timeElapsed = $now->diffInSeconds($created);
        
        // If the window is still open, calculate percentage
        $percentage = $totalWindowDuration > 0 
            ? max(0, min(100, 100 - (($timeElapsed / $totalWindowDuration) * 100))) 
            : 0;
    @endphp

    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)] hover:shadow-md transition-all mb-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
            
            <div class="flex items-center gap-5">
                <div class="w-12 h-12 bg-[#2D0A1E]/8 rounded-xl border border-[#2D0A1E]/15 text-[#2D0A1E] text-2xl flex items-center justify-center flex-shrink-0">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-[#C59B27] uppercase tracking-wider block mb-0.5">
                        Passenger: {{ $booking->passenger_name }}
                    </span>
                    <h4 class="text-xl font-bold text-[#181216] font-serif-luxury tracking-tight">
                        Flight {{ $booking->flight->flight_number }} 
                        <span class="font-mono text-xs text-[#2D0A1E] bg-[#F8F6F2] px-2.5 py-0.5 rounded border border-[#E2DDD5] ml-2">PNR: {{ $booking->pnr_code }}</span>
                    </h4>
                    <p class="text-xs text-[#4B4348] font-medium mt-1">
                        {{ $booking->flight->departureAirport->city }} ({{ $booking->flight->departureAirport->icao_code }}) 
                        <i class="bi bi-arrow-right text-[#C59B27] mx-1"></i> 
                        {{ $booking->flight->arrivalAirport->city }} ({{ $booking->flight->arrivalAirport->icao_code }}) • 
                        {{ $departure->format('d M Y, H:i') }} • Assigned Seat: <strong class="text-[#181216]">{{ $booking->seat_number }}</strong>
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto">
                @if($isWindowOpen)
                    <a href="{{ route('user.seatSelection', ['id' => $booking->flight_id, 'modify' => $booking->id]) }}" 
                       class="px-5 py-2.5 rounded-xl bg-white hover:bg-[#2D0A1E] text-[#181216] hover:text-white border border-[#E2DDD5] hover:border-[#2D0A1E] text-xs font-bold uppercase tracking-wider transition-all shadow-sm flex items-center gap-2">
                       <i class="bi bi-grid-3x3-gap text-[#C59B27]"></i> Change Seat
                    </a>
                    <button onclick="openNameModal('{{ $booking->id }}', '{{ $booking->passenger_name }}')" 
                            class="px-5 py-2.5 rounded-xl bg-[#2D0A1E] hover:bg-[#4A1030] text-[#D4AF37] text-xs font-bold uppercase tracking-wider transition-all shadow-sm flex items-center gap-2 cursor-pointer">
                        <i class="bi bi-person-gear"></i> Update Name
                    </button>
                @else
                    <span class="px-5 py-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold uppercase tracking-wider">
                        Modification Window Closed
                    </span>
                @endif
            </div>
        </div>

        {{-- PROGRESS BAR SECTION --}}
        <div class="mt-6 pt-5 border-t border-[#E2DDD5]">
            <div class="flex justify-between items-center mb-2">
                <span class="text-[9px] font-bold text-[#4B4348] uppercase tracking-wider">Modification Window Status</span>
                <span class="text-[9px] font-bold {{ $isWindowOpen ? 'text-emerald-800' : 'text-rose-700' }} uppercase tracking-wider">
                    {{ $isWindowOpen ? 'Open until ' . $windowCloseTime->format('d M, H:i') : 'Closed (Within 24 Hours of Departure)' }}
                </span>
            </div>
            <div class="w-full h-2 bg-[#F8F6F2] border border-[#E2DDD5] rounded-full overflow-hidden">
                <div class="{{ $isWindowOpen ? 'bg-[#C59B27]' : 'bg-rose-400' }} h-full rounded-full transition-all duration-1000" 
                     style="width: {{ $isWindowOpen ? $percentage : 0 }}%">
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="bg-white p-12 rounded-2xl border border-[#E2DDD5] text-center shadow-[0_1px_4px_rgba(24,18,22,0.04)]">
        <i class="bi bi-ticket-perforated text-4xl text-[#C59B27] mb-3 block"></i>
        <h4 class="text-lg font-bold text-[#181216] font-serif-luxury">No Active Bookings Eligible for Modification</h4>
        <p class="text-xs text-[#4B4348] mt-1">Bookings within the 24-hour departure window will show here automatically.</p>
        <a href="{{ route('User.book') }}" class="inline-block mt-4 bg-[#DA291C] hover:bg-[#B91C1C] text-white px-6 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider shadow-md transition-all">
            Book a Flight
        </a>
    </div>
    @endforelse

    {{-- Modification Policy Notice Card --}}
    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)]">
        <h3 class="text-xs font-bold text-[#4B4348] uppercase tracking-wider mb-3 flex items-center gap-2">
            <i class="bi bi-shield-check text-[#C59B27]"></i> Airline Modification Guidelines
        </h3>
        <p class="text-xs text-[#4B4348] leading-relaxed">
            Free online modifications (such as seat reselection and passenger name correction) are permitted up to <strong>24 hours</strong> prior to flight departure. Within 24 hours of scheduled departure, flight manifests are frozen for airport security processing.
        </p>
    </div>
</div>

{{-- UPDATE NAME MODAL --}}
<div id="nameModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-[#181216]/60 backdrop-blur-sm" onclick="closeNameModal()"></div>

        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-2xl border border-[#E2DDD5] shadow-2xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="p-6 sm:p-8">
                <div class="flex justify-between items-center mb-5 pb-3 border-b border-[#E2DDD5]">
                    <h3 class="text-lg font-bold text-[#181216] font-serif-luxury">Update Passenger Name</h3>
                    <button onclick="closeNameModal()" class="text-[#7A7177] hover:text-[#181216] transition-all p-1 text-base cursor-pointer">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <form id="updateNameForm" method="POST" action="">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="text-[9px] font-bold text-[#4B4348] uppercase tracking-wider mb-1 block">Current Registered Name</label>
                            <input type="text" id="current_name_display" disabled class="w-full bg-[#F8F6F2] border border-[#E2DDD5] rounded-xl px-4 py-3 text-xs font-semibold text-[#4B4348] cursor-not-allowed">
                        </div>

                        <div>
                            <label class="text-[9px] font-bold text-[#2D0A1E] uppercase tracking-wider mb-1 block">New Corrected Name (As per Govt Photo ID)</label>
                            <input type="text" name="passenger_name" required placeholder="Enter full legal name" 
                                   class="w-full bg-white border border-[#E2DDD5] rounded-xl px-4 py-3 text-xs font-bold text-[#181216] focus:border-[#2D0A1E] focus:ring-1 focus:ring-[#2D0A1E] outline-none transition-all placeholder:text-[#7A7177]">
                        </div>
                    </div>

                    <div class="mt-6 flex gap-3">
                        <button type="button" onclick="closeNameModal()" class="flex-1 px-5 py-3 rounded-xl text-xs font-bold uppercase tracking-wider text-[#4B4348] bg-white border border-[#E2DDD5] hover:bg-[#F8F6F2] transition-all cursor-pointer">
                            Cancel
                        </button>
                        <button type="submit" class="flex-1 bg-[#DA291C] hover:bg-[#B91C1C] text-white px-5 py-3 rounded-xl text-xs font-bold uppercase tracking-wider shadow-md transition-all cursor-pointer">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function openNameModal(id, currentName) {
        const modal = document.getElementById('nameModal');
        const form = document.getElementById('updateNameForm');
        const nameInput = document.getElementById('current_name_display');

        form.action = `/modify/name/${id}`;
        nameInput.value = currentName;

        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeNameModal() {
        const modal = document.getElementById('nameModal');
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }
</script>
@endsection