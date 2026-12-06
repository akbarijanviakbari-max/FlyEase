@extends('Layouts.user')

@section('content')
<div class="max-w-6xl mx-auto space-y-8 animate-fadeIn">
    {{-- PAGE HEADER --}}
    <header class="text-center max-w-3xl mx-auto">
        <span class="bg-[#C59B27]/15 text-[#2D0A1E] border border-[#C59B27]/30 px-4 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-widest inline-flex items-center gap-2 mb-3">
            <i class="bi bi-diagram-3-fill text-[#C59B27]"></i> Multi-Leg Connecting Journey Seat Selection
        </span>
        <h2 class="text-3xl sm:text-4xl font-bold text-[#181216] font-serif-luxury tracking-tight">
            Choose Seats for Both Flight Legs
        </h2>
        <p class="text-xs text-[#4B4348] font-medium mt-2">
            Leg 1: <strong>{{ $leg1->departureAirport->city }} ({{ $leg1->departureAirport->icao_code }})</strong> ➔ <strong>{{ $leg1->arrivalAirport->city }} ({{ $leg1->arrivalAirport->icao_code }})</strong> •
            Leg 2: <strong>{{ $leg2->departureAirport->city }} ({{ $leg2->departureAirport->icao_code }})</strong> ➔ <strong>{{ $leg2->arrivalAirport->city }} ({{ $leg2->arrivalAirport->icao_code }})</strong>
        </p>
    </header>

    <form action="{{ route('user.connectingPassengerForm', ['leg1_id' => $leg1->id, 'leg2_id' => $leg2->id]) }}" method="POST" id="connectingBookingForm">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            {{-- SEAT MAPS COLUMN --}}
            <div class="lg:col-span-2 space-y-8">
                
                {{-- LEG 1 SEAT MAP --}}
                <div class="bg-white p-6 sm:p-8 rounded-2xl border border-[#E2DDD5] border-t-4 border-t-[#2D0A1E] shadow-[0_1px_4px_rgba(24,18,22,0.04)]">
                    <div class="flex justify-between items-center pb-5 border-b border-[#E2DDD5] mb-6">
                        <div>
                            <span class="text-[#2D0A1E] font-bold text-xs uppercase tracking-wider block">FLIGHT LEG 1</span>
                            <h3 class="text-xl font-bold text-[#181216] font-serif-luxury tracking-tight">{{ $leg1->flight_number }}</h3>
                            <p class="text-[#4B4348] text-[10px] font-semibold uppercase">{{ $leg1->aircraft->airline_name ?? 'FlyEase' }} • {{ $leg1->aircraft->model ?? 'A320neo' }}</p>
                        </div>
                        <div class="text-right">
                            <span class="text-[#4B4348] text-[10px] uppercase font-bold block">{{ $leg1->departureAirport->icao_code }} ➔ {{ $leg1->arrivalAirport->icao_code }}</span>
                            <span class="text-[#181216] text-xs font-bold">Base Fare: ₹{{ number_format($leg1->price) }}</span>
                        </div>
                    </div>

                    <div class="space-y-3">
                        @for ($i = 1; $i <= min(10, $totalRows1); $i++)
                            <div class="flex items-center justify-center gap-3 sm:gap-4 py-1">
                                <span class="text-xs font-mono font-bold text-[#4B4348] w-4 text-center">{{ $i }}</span>
                                <div class="flex gap-2">
                                    @foreach(['A', 'B', 'C'] as $letter)
                                        @php
                                            $seatCode = $i . $letter;
                                            $isOccupied = in_array($seatCode, $occupiedSeats1);
                                        @endphp
                                        <label class="relative cursor-pointer">
                                            <input type="radio" name="leg1_seat" value="{{ $seatCode }}" 
                                                   class="peer hidden leg1-radio" 
                                                   data-price="{{ $leg1->price }}"
                                                   {{ $isOccupied ? 'disabled' : '' }} required>
                                            <div class="w-10 h-11 rounded-xl flex flex-col items-center justify-center border transition-all text-xs font-bold
                                                {{ $isOccupied ? 'bg-rose-50 border-rose-200 text-rose-500 cursor-not-allowed opacity-75' : 'bg-[#F8F6F2] border-[#E2DDD5] text-[#181216] peer-checked:bg-[#2D0A1E] peer-checked:text-[#D4AF37] peer-checked:border-[#D4AF37] peer-checked:scale-105 peer-checked:shadow-md hover:border-[#C59B27]' }}">
                                                @if($isOccupied)
                                                    <span class="text-xs font-bold text-rose-500"><i class="bi bi-x-lg"></i></span>
                                                @else
                                                    <span>{{ $seatCode }}</span>
                                                @endif
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                                <div class="w-6 border-l border-[#E2DDD5] border-dashed h-8"></div>
                                <div class="flex gap-2">
                                    @foreach(['D', 'E', 'F'] as $letter)
                                        @php
                                            $seatCode = $i . $letter;
                                            $isOccupied = in_array($seatCode, $occupiedSeats1);
                                        @endphp
                                        <label class="relative cursor-pointer">
                                            <input type="radio" name="leg1_seat" value="{{ $seatCode }}" 
                                                   class="peer hidden leg1-radio" 
                                                   data-price="{{ $leg1->price }}"
                                                   {{ $isOccupied ? 'disabled' : '' }} required>
                                            <div class="w-10 h-11 rounded-xl flex flex-col items-center justify-center border transition-all text-xs font-bold
                                                {{ $isOccupied ? 'bg-rose-50 border-rose-200 text-rose-500 cursor-not-allowed opacity-75' : 'bg-[#F8F6F2] border-[#E2DDD5] text-[#181216] peer-checked:bg-[#2D0A1E] peer-checked:text-[#D4AF37] peer-checked:border-[#D4AF37] peer-checked:scale-105 peer-checked:shadow-md hover:border-[#C59B27]' }}">
                                                @if($isOccupied)
                                                    <span class="text-xs font-bold text-rose-500"><i class="bi bi-x-lg"></i></span>
                                                @else
                                                    <span>{{ $seatCode }}</span>
                                                @endif
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endfor
                    </div>
                </div>

                {{-- LEG 2 SEAT MAP --}}
                <div class="bg-white p-6 sm:p-8 rounded-2xl border border-[#E2DDD5] border-t-4 border-t-[#C59B27] shadow-[0_1px_4px_rgba(24,18,22,0.04)]">
                    <div class="flex justify-between items-center pb-5 border-b border-[#E2DDD5] mb-6">
                        <div>
                            <span class="text-[#C59B27] font-bold text-xs uppercase tracking-wider block">FLIGHT LEG 2</span>
                            <h3 class="text-xl font-bold text-[#181216] font-serif-luxury tracking-tight">{{ $leg2->flight_number }}</h3>
                            <p class="text-[#4B4348] text-[10px] font-semibold uppercase">{{ $leg2->aircraft->airline_name ?? 'FlyEase' }} • {{ $leg2->aircraft->model ?? 'Boeing 777' }}</p>
                        </div>
                        <div class="text-right">
                            <span class="text-[#4B4348] text-[10px] uppercase font-bold block">{{ $leg2->departureAirport->icao_code }} ➔ {{ $leg2->arrivalAirport->icao_code }}</span>
                            <span class="text-[#181216] text-xs font-bold">Base Fare: ₹{{ number_format($leg2->price) }}</span>
                        </div>
                    </div>

                    <div class="space-y-3">
                        @for ($i = 1; $i <= min(10, $totalRows2); $i++)
                            <div class="flex items-center justify-center gap-3 sm:gap-4 py-1">
                                <span class="text-xs font-mono font-bold text-[#4B4348] w-4 text-center">{{ $i }}</span>
                                <div class="flex gap-2">
                                    @foreach(['A', 'B', 'C'] as $letter)
                                        @php
                                            $seatCode = $i . $letter;
                                            $isOccupied = in_array($seatCode, $occupiedSeats2);
                                        @endphp
                                        <label class="relative cursor-pointer">
                                            <input type="radio" name="leg2_seat" value="{{ $seatCode }}" 
                                                   class="peer hidden leg2-radio" 
                                                   data-price="{{ $leg2->price }}"
                                                   {{ $isOccupied ? 'disabled' : '' }} required>
                                            <div class="w-10 h-11 rounded-xl flex flex-col items-center justify-center border transition-all text-xs font-bold
                                                {{ $isOccupied ? 'bg-rose-50 border-rose-200 text-rose-500 cursor-not-allowed opacity-75' : 'bg-[#F8F6F2] border-[#E2DDD5] text-[#181216] peer-checked:bg-[#2D0A1E] peer-checked:text-[#D4AF37] peer-checked:border-[#D4AF37] peer-checked:scale-105 peer-checked:shadow-md hover:border-[#C59B27]' }}">
                                                @if($isOccupied)
                                                    <span class="text-xs font-bold text-rose-500"><i class="bi bi-x-lg"></i></span>
                                                @else
                                                    <span>{{ $seatCode }}</span>
                                                @endif
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                                <div class="w-6 border-l border-[#E2DDD5] border-dashed h-8"></div>
                                <div class="flex gap-2">
                                    @foreach(['D', 'E', 'F'] as $letter)
                                        @php
                                            $seatCode = $i . $letter;
                                            $isOccupied = in_array($seatCode, $occupiedSeats2);
                                        @endphp
                                        <label class="relative cursor-pointer">
                                            <input type="radio" name="leg2_seat" value="{{ $seatCode }}" 
                                                   class="peer hidden leg2-radio" 
                                                   data-price="{{ $leg2->price }}"
                                                   {{ $isOccupied ? 'disabled' : '' }} required>
                                            <div class="w-10 h-11 rounded-xl flex flex-col items-center justify-center border transition-all text-xs font-bold
                                                {{ $isOccupied ? 'bg-rose-50 border-rose-200 text-rose-500 cursor-not-allowed opacity-75' : 'bg-[#F8F6F2] border-[#E2DDD5] text-[#181216] peer-checked:bg-[#2D0A1E] peer-checked:text-[#D4AF37] peer-checked:border-[#D4AF37] peer-checked:scale-105 peer-checked:shadow-md hover:border-[#C59B27]' }}">
                                                @if($isOccupied)
                                                    <span class="text-xs font-bold text-rose-500"><i class="bi bi-x-lg"></i></span>
                                                @else
                                                    <span>{{ $seatCode }}</span>
                                                @endif
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endfor
                    </div>
                </div>

            </div>

            {{-- SIDEBAR: BAGGAGE & ITEMIZED FARE BREAKDOWN --}}
            <div class="space-y-6">
                
                {{-- BAGGAGE ALLOWANCE PER LEG --}}
                <div class="bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)] space-y-4">
                    <h3 class="text-xs font-bold text-[#181216] uppercase tracking-wider flex items-center gap-2">
                        <i class="bi bi-bag-check-fill text-[#C59B27]"></i> Baggage Policy Per Leg
                    </h3>
                    
                    {{-- Leg 1 Baggage --}}
                    <div class="bg-[#F8F6F2] p-4 rounded-xl border border-[#E2DDD5] space-y-1">
                        <span class="text-[9px] font-bold text-[#2D0A1E] uppercase">Leg 1: {{ $leg1->departureAirport->icao_code }} ➔ {{ $leg1->arrivalAirport->icao_code }}</span>
                        <p class="text-xs text-[#181216] font-bold">Cabin Baggage: 1x 7kg Included</p>
                        <p class="text-[10px] text-[#4B4348] font-medium">Check-in Baggage: 1x 15kg Included</p>
                    </div>

                    {{-- Leg 2 Baggage --}}
                    <div class="bg-[#F8F6F2] p-4 rounded-xl border border-[#E2DDD5] space-y-1">
                        <span class="text-[9px] font-bold text-[#C59B27] uppercase">Leg 2: {{ $leg2->departureAirport->icao_code }} ➔ {{ $leg2->arrivalAirport->icao_code }}</span>
                        <p class="text-xs text-[#181216] font-bold">Cabin Baggage: 1x 7kg Included</p>
                        <p class="text-[10px] text-[#4B4348] font-medium">Check-in Baggage: 1x 23kg Included (International Standard)</p>
                    </div>
                </div>

                {{-- ITEMIZED FARE BREAKDOWN --}}
                <div class="bg-white p-6 sm:p-8 rounded-2xl border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)] space-y-5">
                    <h3 class="text-xs font-bold text-[#181216] uppercase tracking-wider flex items-center gap-2">
                        <i class="bi bi-receipt text-[#DA291C]"></i> Journey Fare Breakdown
                    </h3>

                    <div class="space-y-3 text-xs font-semibold border-b border-[#E2DDD5] pb-4">
                        <div class="flex justify-between text-[#4B4348]">
                            <span>Leg 1 Fare ({{ $leg1->flight_number }}):</span>
                            <span class="text-[#181216] font-mono font-bold">₹{{ number_format($leg1->price) }}</span>
                        </div>
                        <div class="flex justify-between text-[#4B4348]">
                            <span>Leg 2 Fare ({{ $leg2->flight_number }}):</span>
                            <span class="text-[#181216] font-mono font-bold">₹{{ number_format($leg2->price) }}</span>
                        </div>
                        <div class="flex justify-between text-[#4B4348]">
                            <span>Taxes &amp; Airport Charges (12%):</span>
                            <span class="text-[#181216] font-mono font-bold">₹{{ number_format(($leg1->price + $leg2->price) * 0.12) }}</span>
                        </div>
                        <div class="flex justify-between text-[#4B4348]">
                            <span>Connecting Service Fee:</span>
                            <span class="text-[#181216] font-mono font-bold">₹250</span>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <div class="flex justify-between items-baseline text-xs">
                            <span class="text-[10px] font-bold uppercase text-[#4B4348]">Selected Seats:</span>
                            <span class="text-xs font-bold text-[#2D0A1E]">
                                L1: <strong id="selected-leg1-seat" class="text-[#181216]">None</strong> |
                                L2: <strong id="selected-leg2-seat" class="text-[#181216]">None</strong>
                            </span>
                        </div>
                        
                        <div class="pt-3 border-t border-[#E2DDD5]">
                            <span class="text-[9px] font-bold uppercase text-[#4B4348] block mb-1">Total Journey Fare</span>
                            <p class="text-3xl font-bold text-[#181216] font-serif-luxury">
                                ₹<span id="grand-total-display">{{ number_format(($leg1->price + $leg2->price) * 1.12 + 250) }}</span>
                            </p>
                        </div>
                    </div>

                    <button type="submit" 
                            class="w-full bg-[#DA291C] hover:bg-[#B91C1C] text-white py-4 rounded-xl font-bold text-xs uppercase tracking-wider transition-all shadow-md active:scale-95 cursor-pointer flex items-center justify-center gap-2">
                        <span>Proceed to Passenger Details</span>
                        <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </div>

        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const leg1Radios = document.querySelectorAll('.leg1-radio');
    const leg2Radios = document.querySelectorAll('.leg2-radio');
    const selLeg1Display = document.getElementById('selected-leg1-seat');
    const selLeg2Display = document.getElementById('selected-leg2-seat');

    leg1Radios.forEach(r => {
        r.addEventListener('change', function() {
            if (this.checked) {
                selLeg1Display.innerText = this.value;
            }
        });
    });

    leg2Radios.forEach(r => {
        r.addEventListener('change', function() {
            if (this.checked) {
                selLeg2Display.innerText = this.value;
            }
        });
    });
});
</script>
@endsection