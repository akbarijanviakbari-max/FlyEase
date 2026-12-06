@extends('Layouts.manager')

@section('content')
<div class="max-w-5xl mx-auto space-y-6 animate-fadeIn">
    <!-- Header -->
    <div class="bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-xs flex justify-between items-center">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#2D0A1E]/8 text-[#2D0A1E] text-xs font-bold uppercase tracking-wider mb-2">
                <i class="bi bi-person-gear text-[#B48A1E]"></i> Seat Assignment Console
            </div>
            <h1 class="text-xl font-serif font-black text-[#181216] tracking-tight">Edit Passenger &amp; Reallocate Seat</h1>
            <p class="text-xs text-[#4B4348] mt-0.5">PNR: <strong class="text-[#DA291C] font-mono">{{ $booking->pnr_code }}</strong> • Flight: {{ $flight->flight_number }}</p>
        </div>
        <a href="{{ route('manager.bookings') }}" class="btn-secondary text-xs">
            <i class="bi bi-arrow-left"></i>
            <span>Back to Bookings</span>
        </a>
    </div>

    <form action="{{ route('manager.booking.update', $booking->id) }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        @csrf
        
        <!-- Left Side: Inputs -->
        <div class="lg:col-span-5 space-y-4 manager-card p-6">
            <h2 class="text-xs font-bold text-[#181216] uppercase tracking-wider mb-4 pb-2 border-b border-[#EFECE6]">Passenger Information</h2>
            
            <div>
                <label class="text-[11px] font-bold text-[#4B4348] uppercase tracking-wider block mb-1">Passenger Name</label>
                <input type="text" name="passenger_name" value="{{ $booking->passenger_name }}" required
                    class="manager-input w-full uppercase font-bold">
            </div>

            <div>
                <label class="text-[11px] font-bold text-[#4B4348] uppercase tracking-wider block mb-1">Passenger Email</label>
                <input type="email" name="passenger_email" value="{{ $booking->passenger_email }}" required
                    class="manager-input w-full font-mono">
            </div>

            <div>
                <label class="text-[11px] font-bold text-[#4B4348] uppercase tracking-wider block mb-1">Special Assistance Need</label>
                <select name="special_assistance" class="manager-select w-full font-semibold">
                    <option value="">None Required</option>
                    <option value="Wheelchair" {{ $booking->special_assistance == 'Wheelchair' ? 'selected' : '' }}>Wheelchair Assistance</option>
                    <option value="Visual Impairment" {{ $booking->special_assistance == 'Visual Impairment' ? 'selected' : '' }}>Visual Impairment Support</option>
                    <option value="Medication" {{ $booking->special_assistance == 'Medication' ? 'selected' : '' }}>Authorized Medication</option>
                    <option value="Unaccompanied Minor" {{ $booking->special_assistance == 'Unaccompanied Minor' ? 'selected' : '' }}>Unaccompanied Minor</option>
                </select>
            </div>

            <!-- Seat Display -->
            <div>
                <label class="text-[11px] font-bold text-[#4B4348] uppercase tracking-wider block mb-1">Allocated Seat</label>
                <div class="relative">
                    <input type="text" name="seat_number" id="selectedSeatInput" value="{{ $booking->seat_number }}" readonly required
                        class="manager-input w-full bg-[#FAF8F5] text-center font-mono font-black text-sm text-[#DA291C] tracking-widest">
                    <span class="absolute right-3.5 top-2.5 text-[10px] font-bold text-[#7A7177] uppercase">Selected</span>
                </div>
            </div>

            <button type="submit" class="btn-crimson w-full py-3 mt-2">
                <i class="bi bi-check2-circle"></i>
                <span>Commit Changes &amp; Seat</span>
            </button>
        </div>

        <!-- Right Side: Flight Seating Chart -->
        <div class="lg:col-span-7 manager-card p-6 flex flex-col items-center">
            <h2 class="text-xs font-bold text-[#181216] uppercase tracking-wider mb-4">Flight {{ $flight->flight_number }} Seat Map</h2>
            
            <!-- Indicators -->
            <div class="flex gap-4 mb-4 text-[10px] text-[#4B4348] uppercase font-bold tracking-wider border-b border-[#EFECE6] pb-3 w-full justify-center">
                <span class="flex items-center gap-1.5"><span class="w-3.5 h-3.5 bg-white border border-[#D5CEC3] rounded"></span> Available</span>
                <span class="flex items-center gap-1.5"><span class="w-3.5 h-3.5 bg-[#DA291C] rounded"></span> Selected</span>
                <span class="flex items-center gap-1.5"><span class="w-3.5 h-3.5 bg-[#FEF2F2] border border-[#FECACA] rounded"></span> Occupied</span>
            </div>

            <!-- Airplane Seating Grid -->
            <div class="bg-[#FAF8F5] p-5 rounded-2xl border border-[#E2DDD5] max-h-[420px] overflow-y-auto w-full max-w-sm space-y-2.5">
                
                <!-- Seat Letters Header -->
                <div class="grid grid-cols-7 gap-2 text-center text-[10px] text-[#7A7177] uppercase font-bold tracking-wider">
                    <div>Row</div>
                    <div>A</div>
                    <div>B</div>
                    <div>C</div>
                    <div class="w-2.5"></div> <!-- Aisle -->
                    <div>D</div>
                    <div>E</div>
                    <div>F</div>
                </div>

                <!-- Rows loop -->
                @for($r = 1; $r <= $totalRows; $r++)
                <div class="grid grid-cols-7 gap-2 items-center text-center">
                    <div class="text-[10px] text-[#7A7177] font-bold font-mono">{{ $r }}</div>
                    
                    @foreach(['A', 'B', 'C'] as $col)
                        @php 
                            $seat = $r . $col; 
                            $isOccupied = in_array($seat, $occupiedSeats);
                            $isCurrent = $booking->seat_number === $seat;
                        @endphp
                        @if($isOccupied)
                            <button type="button" disabled class="h-8 bg-[#FEF2F2] border border-[#FECACA] text-[#991B1B] text-[10px] font-bold rounded-lg cursor-not-allowed opacity-60">{{ $col }}</button>
                        @else
                            <button type="button" onclick="selectSeat('{{ $seat }}')" id="seat-{{ $seat }}" class="h-8 text-[10px] font-bold rounded-lg border transition-all {{ $isCurrent ? 'bg-[#DA291C] text-white font-black border-[#DA291C]' : 'bg-white border-[#D5CEC3] hover:border-[#2D0A1E] text-[#181216]' }}">{{ $col }}</button>
                        @endif
                    @endforeach

                    <!-- Aisle -->
                    <div class="text-[10px] text-[#D5CEC3] font-black w-2.5">|</div>

                    @foreach(['D', 'E', 'F'] as $col)
                        @php 
                            $seat = $r . $col; 
                            $isOccupied = in_array($seat, $occupiedSeats);
                            $isCurrent = $booking->seat_number === $seat;
                        @endphp
                        @if($isOccupied)
                            <button type="button" disabled class="h-8 bg-[#FEF2F2] border border-[#FECACA] text-[#991B1B] text-[10px] font-bold rounded-lg cursor-not-allowed opacity-60">{{ $col }}</button>
                        @else
                            <button type="button" onclick="selectSeat('{{ $seat }}')" id="seat-{{ $seat }}" class="h-8 text-[10px] font-bold rounded-lg border transition-all {{ $isCurrent ? 'bg-[#DA291C] text-white font-black border-[#DA291C]' : 'bg-white border-[#D5CEC3] hover:border-[#2D0A1E] text-[#181216]' }}">{{ $col }}</button>
                        @endif
                    @endforeach
                </div>
                @endfor

            </div>

        </div>
    </form>
</div>

<script>
    let activeSeat = "{{ $booking->seat_number }}";

    function selectSeat(seatCode) {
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
        document.getElementById('selectedSeatInput').value = seatCode;
    }
</script>
@endsection
