@extends('Layouts.manager')

@section('content')
<div class="space-y-6 animate-fadeIn max-w-7xl mx-auto">
    <!-- Header -->
    <div class="bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-xs flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#2D0A1E]/8 text-[#2D0A1E] text-xs font-bold uppercase tracking-wider mb-2">
                <i class="bi bi-qr-code-scan text-[#B48A1E]"></i> Departure Gate Terminal
            </div>
            <h1 class="text-2xl font-serif font-black text-[#181216] tracking-tight">Check-In &amp; Boarding Operations</h1>
            <p class="text-xs text-[#4B4348] mt-1 font-medium">Validate passenger PNRs, allocate aircraft seats, and issue verified electronic boarding passes.</p>
        </div>
    </div>

    <!-- Search Box -->
    <div class="manager-card p-5">
        <form action="{{ route('manager.checkin') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
            <div class="relative flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Enter Passenger PNR Code or Full Name..." required
                    class="manager-input w-full font-mono uppercase tracking-wider font-bold">
            </div>
            <button type="submit" class="btn-crimson px-8">
                <i class="bi bi-person-check"></i>
                <span>Load Passenger</span>
            </button>
        </form>
    </div>

    @if($passenger)
    <!-- Active Workspace Panel -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Left Side: Booking & Boarding State Controls -->
        <div class="lg:col-span-5 manager-card p-6 space-y-5">
            <div class="border-b border-[#EFECE6] pb-4">
                <span class="text-[10px] text-[#B48A1E] font-bold uppercase tracking-wider block">Operational Passenger File</span>
                <h2 class="text-xl font-serif font-black text-[#181216] tracking-tight mt-1">{{ $passenger->passenger_name }}</h2>
                <p class="text-xs text-[#4B4348] font-mono mt-0.5">{{ $passenger->passenger_email }}</p>
            </div>

            <!-- Seat input & assistance displays -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <span class="text-[10px] text-[#7A7177] uppercase font-bold block mb-0.5">PNR Reference</span>
                    <span class="font-mono text-[#DA291C] font-black tracking-wider text-base">{{ $passenger->pnr_code }}</span>
                </div>
                <div>
                    <span class="text-[10px] text-[#7A7177] uppercase font-bold block mb-0.5">Class / Fare Group</span>
                    <span class="text-[#181216] uppercase font-bold text-xs">{{ $passenger->class }} Class</span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <span class="text-[10px] text-[#7A7177] uppercase font-bold block mb-0.5">Allocated Seat</span>
                    <span class="text-[#2D0A1E] font-mono font-black text-base" id="activeSeatLabel">{{ $passenger->seat_number }}</span>
                </div>
                <div>
                    <span class="text-[10px] text-[#7A7177] uppercase font-bold block mb-0.5">Special Care Needs</span>
                    @if($passenger->special_assistance)
                        <span class="badge-danger text-[10px] mt-0.5">
                            <i class="bi bi-heart-pulse"></i> {{ $passenger->special_assistance }}
                        </span>
                    @else
                        <span class="text-[#7A7177] text-xs font-medium block mt-0.5">None Required</span>
                    @endif
                </div>
            </div>

            <!-- Check-in & Boarding Triggers -->
            <div class="space-y-3 pt-4 border-t border-[#EFECE6]">
                @php $isPassengerCheckedIn = in_array(strtolower(str_replace('-', ' ', $passenger->checkin_status ?? '')), ['checked in']); @endphp
                @if(!$isPassengerCheckedIn)
                    <!-- Perform Check-In Form -->
                    <form action="{{ route('manager.checkin.perform', $passenger->id) }}" method="POST" class="space-y-3">
                        @csrf
                        <input type="hidden" name="assigned_seat" id="hideSeatInput" value="{{ $passenger->seat_number }}">
                        <button type="submit" class="btn-crimson w-full py-3">
                            <i class="bi bi-qr-code-scan"></i>
                            <span>Perform Check-In &amp; Issue Pass</span>
                        </button>
                    </form>
                @else
                    <!-- Undo Checkin -->
                    <div class="bg-[#FAF8F5] border border-[#E2DDD5] p-4 rounded-xl text-center space-y-3">
                        <span class="badge-success text-xs">
                            <i class="bi bi-check2-circle"></i> Passenger Successfully Checked-In
                        </span>
                        
                        <div class="flex gap-2">
                            <button onclick="openPassDirectly()" class="btn-secondary flex-1 text-xs">
                                <i class="bi bi-ticket-perforated text-[#2D0A1E]"></i>
                                <span>View Boarding Pass</span>
                            </button>
                            
                            <form action="{{ route('manager.checkin.undo', $passenger->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-2 rounded-xl bg-[#FEF2F2] border border-[#FECACA] text-[#991B1B] hover:bg-[#DA291C] hover:text-white text-xs font-bold transition shadow-xs">
                                    Undo
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Boarding logic -->
                    @if($passenger->boarding_status !== 'Boarded')
                        <form action="{{ route('manager.checkin.board', $passenger->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-aubergine w-full py-3">
                                <i class="bi bi-airplane"></i>
                                <span>Mark Passenger as Boarded</span>
                            </button>
                        </form>
                    @else
                        <div class="bg-[#FAF8F5] border border-[#A7F3D0] p-3 rounded-xl text-center text-[#065F46] font-bold text-xs">
                            ● Passenger Boarded &amp; Seated
                        </div>
                    @endif
                @endif
            </div>
        </div>

        <!-- Right Side: Flight Seating Chart Swap Utility -->
        <div class="lg:col-span-7 manager-card p-6 flex flex-col items-center">
            <h2 class="text-xs font-bold text-[#181216] uppercase tracking-wider mb-1">Swap / Allocate Seat</h2>
            <p class="text-[11px] text-[#7A7177] mb-4 uppercase text-center font-mono">Flight {{ $flight->flight_number }} • Total Rows: {{ $totalRows }}</p>

            <div class="bg-[#FAF8F5] p-5 rounded-2xl border border-[#E2DDD5] max-h-[380px] overflow-y-auto w-full max-w-sm space-y-2.5">
                <div class="grid grid-cols-8 gap-2 text-center text-[10px] text-[#7A7177] uppercase font-bold">
                    <div>Row</div>
                    <div>A</div>
                    <div>B</div>
                    <div>C</div>
                    <div class="w-2.5"></div>
                    <div>D</div>
                    <div>E</div>
                    <div>F</div>
                </div>

                @for($r = 1; $r <= $totalRows; $r++)
                <div class="grid grid-cols-8 gap-2 items-center text-center">
                    <div class="text-[10px] text-[#7A7177] font-bold font-mono">{{ $r }}</div>
                    
                    @foreach(['A', 'B', 'C'] as $col)
                        @php 
                            $seat = $r . $col; 
                            $isOccupied = in_array($seat, $occupiedSeats);
                            $isCurrent = $passenger->seat_number === $seat;
                        @endphp
                        @if($isOccupied)
                            <button type="button" disabled class="h-8 bg-[#FEF2F2] border border-[#FECACA] text-[#991B1B] text-[10px] font-bold rounded-lg cursor-not-allowed opacity-60">{{ $col }}</button>
                        @else
                            <button type="button" onclick="assignSeat('{{ $seat }}')" id="seat-{{ $seat }}" class="h-8 text-[10px] font-bold rounded-lg border transition-all {{ $isCurrent ? 'bg-[#DA291C] text-white font-black border-[#DA291C]' : 'bg-white border-[#D5CEC3] hover:border-[#2D0A1E] text-[#181216]' }}">{{ $col }}</button>
                        @endif
                    @endforeach

                    <!-- Aisle -->
                    <div class="text-[10px] text-[#D5CEC3] font-black w-2.5">|</div>

                    @foreach(['D', 'E', 'F'] as $col)
                        @php 
                            $seat = $r . $col; 
                            $isOccupied = in_array($seat, $occupiedSeats);
                            $isCurrent = $passenger->seat_number === $seat;
                        @endphp
                        @if($isOccupied)
                            <button type="button" disabled class="h-8 bg-[#FEF2F2] border border-[#FECACA] text-[#991B1B] text-[10px] font-bold rounded-lg cursor-not-allowed opacity-60">{{ $col }}</button>
                        @else
                            <button type="button" onclick="assignSeat('{{ $seat }}')" id="seat-{{ $seat }}" class="h-8 text-[10px] font-bold rounded-lg border transition-all {{ $isCurrent ? 'bg-[#DA291C] text-white font-black border-[#DA291C]' : 'bg-white border-[#D5CEC3] hover:border-[#2D0A1E] text-[#181216]' }}">{{ $col }}</button>
                        @endif
                    @endforeach
                </div>
                @endfor
            </div>
        </div>

    </div>
    @endif

    <!-- Split Registry Feeds -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
        
        <!-- Checked-In Passengers Feed -->
        <div class="manager-card p-6">
            <h2 class="text-xs font-bold text-[#181216] uppercase tracking-wider mb-4 pb-2 border-b border-[#EFECE6]">Recently Checked-In Queue</h2>
            <div class="space-y-3 max-h-[360px] overflow-y-auto pr-1">
                @forelse($checkedInList as $cp)
                <div class="flex items-center justify-between p-3.5 bg-[#FAF8F5] border border-[#E2DDD5] rounded-xl">
                    <div>
                        <h3 class="text-xs font-bold text-[#181216]">{{ $cp->passenger_name }}</h3>
                        <span class="text-[10px] text-[#4B4348] font-mono">PNR: <strong class="text-[#DA291C]">{{ $cp->pnr_code }}</strong> • Seat: {{ $cp->seat_number }} ({{ $cp->flight->flight_number }})</span>
                    </div>
                    <form action="{{ route('manager.checkin.undo', $cp->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-[#FEF2F2] border border-[#FECACA] text-[#991B1B] hover:bg-[#DA291C] hover:text-white text-[10px] font-bold transition shadow-xs">
                            Revoke
                        </button>
                    </form>
                </div>
                @empty
                <p class="text-[#7A7177] text-xs italic text-center py-8">No checked-in passengers logged in this queue.</p>
                @endforelse
            </div>
        </div>

        <!-- Boarded Passengers Feed -->
        <div class="manager-card p-6">
            <h2 class="text-xs font-bold text-[#181216] uppercase tracking-wider mb-4 pb-2 border-b border-[#EFECE6]">Boarded Passengers Log</h2>
            <div class="space-y-3 max-h-[360px] overflow-y-auto pr-1">
                @forelse($boardedList as $bp)
                <div class="flex items-center justify-between p-3.5 bg-[#FAF8F5] border border-[#E2DDD5] rounded-xl">
                    <div>
                        <h3 class="text-xs font-bold text-[#181216]">{{ $bp->passenger_name }}</h3>
                        <span class="text-[10px] text-[#4B4348] font-mono">PNR: <strong class="text-[#DA291C]">{{ $bp->pnr_code }}</strong> • Seat: {{ $bp->seat_number }} ({{ $bp->flight->flight_number }})</span>
                    </div>
                    <span class="badge-success text-[10px]">
                        Boarded
                    </span>
                </div>
                @empty
                <p class="text-[#7A7177] text-xs italic text-center py-8">No passengers boarded yet.</p>
                @endforelse
            </div>
        </div>

    </div>
</div>

<!-- Boarding Pass Issue Modal -->
<div id="boardingPassModal" class="fixed inset-0 bg-black/60 backdrop-blur-xs z-50 hidden flex items-center justify-center animate-fadeIn p-4">
    <div class="bg-white max-w-md w-full rounded-2xl border border-[#E2DDD5] overflow-hidden shadow-2xl relative text-[#181216]">
        <button onclick="closePassModal()" class="absolute top-4 right-4 text-white hover:text-[#B48A1E] text-lg transition z-10 cursor-pointer">✕</button>
        
        <!-- Boarding Pass Theme Card Header -->
        <div class="p-6 bg-[#2D0A1E] text-white relative">
            <p class="text-[#D4AF37] font-mono text-[9px] tracking-widest block uppercase font-bold">BOARDING PASS • FLIGHT OPERATIONS</p>
            <h2 class="text-xl font-serif font-black tracking-tight uppercase mt-2 text-[#F8F6F2]" id="bpPassName">PASSENGER NAME</h2>
            <p class="text-[11px] text-white/70 font-mono mt-0.5" id="bpPassEmail">email@example.com</p>

            <div class="absolute right-6 top-6 bg-[#C59B27] text-[#2D0A1E] font-black text-[9px] px-3 py-1 rounded-full uppercase tracking-wider font-mono">
                FLYEASE
            </div>
        </div>

        <div class="p-6 space-y-4 text-xs">
            <div class="grid grid-cols-2 gap-4 border-b border-[#EFECE6] pb-3">
                <div>
                    <span class="text-[10px] text-[#7A7177] uppercase font-bold tracking-wider block">Flight Number</span>
                    <span class="text-[#2D0A1E] font-black font-mono tracking-wider text-base" id="bpFlight">FE-201</span>
                </div>
                <div>
                    <span class="text-[10px] text-[#7A7177] uppercase font-bold tracking-wider block">Allocated Seat</span>
                    <span class="text-[#DA291C] font-mono font-black text-xl italic" id="bpSeat">14A</span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 border-b border-[#EFECE6] pb-3">
                <div>
                    <span class="text-[10px] text-[#7A7177] uppercase font-bold tracking-wider block">Terminal / Gate</span>
                    <span class="text-[#181216] font-bold" id="bpGate">T1 — Gate 12</span>
                </div>
                <div>
                    <span class="text-[10px] text-[#7A7177] uppercase font-bold tracking-wider block">PNR Code</span>
                    <span class="text-[#181216] font-mono font-bold uppercase tracking-widest text-sm" id="bpPNR">A5BS7D</span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 border-b border-[#EFECE6] pb-3">
                <div>
                    <span class="text-[10px] text-[#7A7177] uppercase font-bold tracking-wider block">Class Category</span>
                    <span class="text-[#181216] uppercase font-bold" id="bpClass">Economy</span>
                </div>
                <div>
                    <span class="text-[10px] text-[#7A7177] uppercase font-bold tracking-wider block">Special Assistance</span>
                    <span class="text-[#991B1B] font-bold" id="bpAssistance">None</span>
                </div>
            </div>

            <!-- Simulated QR scanner font pattern -->
            <div class="flex flex-col items-center border border-[#E2DDD5] p-3 rounded-xl bg-[#FAF8F5]">
                <div class="h-8 w-full flex justify-between items-center gap-0.5 font-mono text-[9px] text-[#181216] tracking-tighter select-none">
                    ||||| | | || ||| |||| | ||| | ||| || ||| |||| | ||| | ||| || ||| | ||| |||| | ||| 
                </div>
                <span class="text-[8px] text-[#7A7177] font-mono tracking-widest uppercase mt-1">FLIGHTOPS IATA BOARDING BARCODE</span>
            </div>
            
            <div class="flex gap-3 pt-2">
                <button onclick="window.print()" class="btn-crimson flex-1 py-2.5">
                    <i class="bi bi-printer-fill mr-1"></i> Print Boarding Ticket
                </button>
                <button onclick="closePassModal()" class="btn-secondary px-5 py-2.5">
                    Done
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let activeSeat = "{{ $passenger->seat_number ?? '' }}";

    function assignSeat(seatCode) {
        if (activeSeat) {
            const oldSel = document.getElementById('seat-' + activeSeat);
            if (oldSel) {
                oldSel.classList.remove('bg-[#DA291C]', 'text-white', 'font-black', 'border-[#DA291C]');
                oldSel.classList.add('bg-white', 'border-[#D5CEC3]', 'text-[#181216]');
            }
        }

        const newSel = document.getElementById('seat-' + seatCode);
        if (newSel) {
            newSel.classList.remove('bg-white', 'border-[#D5CEC3]', 'text-[#181216]');
            newSel.classList.add('bg-[#DA291C]', 'text-white', 'font-black', 'border-[#DA291C]');
        }

        activeSeat = seatCode;
        if (document.getElementById('hideSeatInput')) {
            document.getElementById('hideSeatInput').value = seatCode;
        }
        if (document.getElementById('activeSeatLabel')) {
            document.getElementById('activeSeatLabel').innerText = seatCode;
        }
    }

    function openPassDirectly() {
        const pDetailsText = {
            name: "{{ $passenger->passenger_name ?? '' }}",
            email: "{{ $passenger->passenger_email ?? '' }}",
            pnr: "{{ $passenger->pnr_code ?? '' }}",
            seat: "{{ $passenger->seat_number ?? '' }}",
            flight: "{{ $passenger->flight->flight_number ?? '' }}",
            gate: "{{ $passenger->flight->terminal ?? 'T1' }} — Gate {{ $passenger->flight->gate ?? 'TBA' }}",
            class: "{{ $passenger->class ?? 'Economy' }}",
            assistance: "{{ $passenger->special_assistance ?? 'None' }}"
        };

        document.getElementById('bpPassName').innerText = pDetailsText.name;
        document.getElementById('bpPassEmail').innerText = pDetailsText.email;
        document.getElementById('bpFlight').innerText = pDetailsText.flight;
        document.getElementById('bpSeat').innerText = pDetailsText.seat;
        document.getElementById('bpGate').innerText = pDetailsText.gate;
        document.getElementById('bpPNR').innerText = pDetailsText.pnr;
        document.getElementById('bpClass').innerText = pDetailsText.class;
        document.getElementById('bpAssistance').innerText = pDetailsText.assistance || 'None';

        document.getElementById('boardingPassModal').classList.remove('hidden');
    }

    function closePassModal() {
        document.getElementById('boardingPassModal').classList.add('hidden');
    }

    @if(session('show_boarding_pass'))
        document.addEventListener('DOMContentLoaded', () => {
            openPassDirectly();
        });
    @endif
</script>
@endsection
