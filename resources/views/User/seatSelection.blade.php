@extends('Layouts.user')

@section('content')
<div class="max-w-6xl mx-auto space-y-8 animate-fadeIn">
    
    {{-- Header Banner --}}
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)] flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#2D0A1E]/8 text-[#2D0A1E] text-xs font-bold uppercase tracking-wider mb-2">
                <i class="bi bi-person-workspace text-[#C59B27]"></i> Aircraft Cabin Layout
            </div>
            <h2 class="text-2xl sm:text-3xl font-bold text-[#181216] font-serif-luxury tracking-tight">
                {{ isset($modify) ? 'Reselect Your Aircraft Seat' : 'Select Your Preferred Seat' }}
            </h2>
            <p class="text-xs text-[#4B4348] mt-1 font-medium">
                Flight <strong class="text-[#181216]">{{ $flight->flight_number }}</strong> • 
                {{ $flight->departureAirport->icao_code }} → {{ $flight->arrivalAirport->icao_code }} • 
                Aircraft: <span class="text-[#2D0A1E] font-bold">{{ $flight->aircraft->model ?? 'A320neo' }}</span> • 
                Selected Tier: <span class="px-2 py-0.5 rounded font-bold bg-[#C59B27]/20 text-[#2D0A1E]">{{ $fareTier ?? 'Value' }}</span>
            </p>
        </div>

        <div class="flex items-center gap-4 text-xs font-semibold text-[#4B4348] bg-[#F8F6F2] p-3 rounded-xl border border-[#E2DDD5]">
            <div class="flex items-center gap-1.5">
                <div class="w-4 h-4 rounded bg-[#F8F6F2] border border-[#E2DDD5]"></div>
                <span>Available</span>
            </div>
            <div class="flex items-center gap-1.5">
                <div class="w-4 h-4 rounded bg-[#2D0A1E] border border-[#D4AF37]"></div>
                <span>Selected</span>
            </div>
            <div class="flex items-center gap-1.5">
                <div class="w-4 h-4 rounded bg-rose-50 border border-rose-200 text-rose-500 text-center text-[10px] leading-4 font-bold">✕</div>
                <span>Occupied</span>
            </div>
        </div>
    </div>

    {{-- Main Seat Picker & Summary Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- Left: Interactive Aircraft Cabin Seat Map --}}
        <div class="lg:col-span-2 bg-white p-6 sm:p-10 rounded-2xl border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)]">
            
            {{-- Cockpit / Nose Simulation --}}
            <div class="flex flex-col items-center mb-8">
                <div class="w-32 h-10 border-t-2 border-x-2 border-[#E2DDD5] rounded-t-full bg-[#F8F6F2] flex items-center justify-center">
                    <span class="text-[9px] font-bold uppercase tracking-widest text-[#4B4348]">Front / Cockpit</span>
                </div>
                <div class="w-full h-px bg-[#E2DDD5] mt-2"></div>
            </div>

            <form action="{{ isset($modify) ? route('user.processSwap', $modify) : route('user.passengerForm', $flight->id) }}" method="POST" id="bookingForm">
                @csrf
                <input type="hidden" name="fare_tier" value="{{ $fareTier ?? 'Value' }}">

                <div class="space-y-3">
                    @for ($i = 1; $i <= $totalRows; $i++)
                        @php
                            if($i <= 2) { $class = 'First'; $m = $multipliers['first']; }
                            elseif($i <= 5) { $class = 'Business'; $m = $multipliers['business']; }
                            else { $class = 'Economy'; $m = $multipliers['economy']; }
                        @endphp

                        @if($i == 1)
                            <div class="flex items-center gap-4 py-2">
                                <div class="h-px flex-1 bg-[#C59B27]/40"></div>
                                <span class="text-[10px] font-bold text-[#2D0A1E] uppercase tracking-widest bg-[#C59B27]/15 px-3 py-1 rounded-full border border-[#C59B27]/30">
                                    FlyEase Royal First Class (Extra Legroom)
                                </span>
                                <div class="h-px flex-1 bg-[#C59B27]/40"></div>
                            </div>
                        @elseif($i == 3)
                            <div class="flex items-center gap-4 py-2">
                                <div class="h-px flex-1 bg-[#E2DDD5]"></div>
                                <span class="text-[10px] font-bold text-[#2D0A1E] uppercase tracking-widest bg-[#2D0A1E]/8 px-3 py-1 rounded-full border border-[#2D0A1E]/15">
                                    Business Class (Preferred Seating)
                                </span>
                                <div class="h-px flex-1 bg-[#E2DDD5]"></div>
                            </div>
                        @elseif($i == 6)
                            <div class="flex items-center gap-4 py-2">
                                <div class="h-px flex-1 bg-[#E2DDD5]"></div>
                                <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-widest bg-[#F8F6F2] px-3 py-1 rounded-full border border-[#E2DDD5]">
                                    Economy Cabin
                                </span>
                                <div class="h-px flex-1 bg-[#E2DDD5]"></div>
                            </div>
                        @endif

                        <div class="flex items-center justify-center gap-4 sm:gap-6 py-1">
                            {{-- Row Number --}}
                            <span class="text-xs font-bold text-[#4B4348] w-6 text-center font-mono">{{ $i }}</span>
                            
                            {{-- Left Seats A, B, C (Window to Aisle) --}}
                            <div class="flex gap-2">
                                @foreach(['A', 'B', 'C'] as $letter)
                                   @include('User.partials.seat-item', ['seat' => $i.$letter, 'multiplier' => $m, 'class' => $class, 'occupiedSeats' => $occupiedSeats])
                                @endforeach
                            </div>

                            {{-- Aisle Spacer --}}
                            <div class="w-8 flex items-center justify-center text-[10px] font-mono text-[#7A7177] select-none">
                                <i class="bi bi-chevron-bar-expand"></i>
                            </div>

                            {{-- Right Seats D, E, F (Aisle to Window) --}}
                            <div class="flex gap-2">
                                @foreach(['D', 'E', 'F'] as $letter)
                                   @include('User.partials.seat-item', ['seat' => $i.$letter, 'multiplier' => $m, 'class' => $class, 'occupiedSeats' => $occupiedSeats])
                                @endforeach
                            </div>
                        </div>
                    @endfor
                </div>

                @if(isset($modify))
                    <input type="hidden" name="is_modification" value="1">
                @endif
            </form>
        </div>

        {{-- Right: Fare Summary & Selected Seats --}}
        <div class="space-y-6">
            <div class="bg-white p-6 sm:p-8 rounded-2xl border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)]">
                <div class="flex items-center justify-between pb-4 border-b border-[#E2DDD5]">
                    <h3 class="font-bold text-sm text-[#181216] uppercase tracking-wider flex items-center gap-2">
                        <i class="bi bi-receipt text-[#DA291C]"></i> Fare Summary
                    </h3>
                    <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-[#C59B27]/20 text-[#2D0A1E]">
                        {{ $fareTier ?? 'Value' }} Tier
                    </span>
                </div>

                {{-- Seat Selection Live List --}}
                <div class="py-4">
                    <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider block mb-2">Selected Seats:</span>
                    <div class="summary-list min-h-[60px] space-y-2">
                        <p class="text-[#7A7177] italic text-xs py-3 text-center">Click seats on the cabin map to select</p>
                    </div>
                </div>

                {{-- Offers / Coupon Section --}}
                @if(!isset($modify))
                <div class="pt-4 border-t border-[#E2DDD5]">
                    <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider block mb-2">Promotional Voucher:</span>
                    <form action="{{ route('user.applyCoupon') }}" method="POST" class="flex gap-2">
                        @csrf
                        <input type="text" name="coupon_code" id="coupon_input" placeholder="e.g. FLYEASE500" 
                               class="bg-white border border-[#E2DDD5] rounded-xl px-3 py-2 text-xs outline-none focus:border-[#2D0A1E] w-full text-[#181216] font-bold uppercase placeholder:text-[#7A7177]"
                               value="{{ session('applied_coupon.code') }}">
                        <button type="submit" class="bg-[#2D0A1E] text-white px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider hover:bg-[#4A1030] transition shadow-sm cursor-pointer">
                            Apply
                        </button>
                    </form>
                    
                    @if(session('applied_coupon'))
                        <div class="mt-2 flex justify-between items-center bg-emerald-50 border border-emerald-200 p-2 rounded-xl text-xs text-emerald-800">
                            <span class="font-bold">✓ {{ session('applied_coupon.code') }} ({{ session('applied_coupon.percent') }}% Off)</span>
                            <a href="{{ route('user.removeCoupon') }}" class="text-rose-600 hover:underline"><i class="bi bi-x-circle"></i></a>
                        </div>
                    @endif
                </div>
                @endif

                {{-- Price Total & Submit CTA --}}
                <div class="pt-6 border-t border-[#E2DDD5] mt-6">
                    <div class="flex justify-between items-baseline mb-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#4B4348]">Total Fare:</span>
                        <div class="text-right">
                            <span class="text-sm font-bold text-[#181216]">₹</span>
                            <span class="grand-total-amount text-3xl font-bold text-[#181216]">0</span>
                        </div>
                    </div>

                    <button type="submit" form="bookingForm" 
                            class="w-full py-4 rounded-xl bg-[#DA291C] hover:bg-[#B91C1C] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-md active:scale-[0.99] flex items-center justify-center gap-2 cursor-pointer">
                        <span>{{ isset($modify) ? 'Confirm Seat Swap' : 'Continue to Passenger Details' }}</span>
                        <i class="bi bi-arrow-right"></i>
                    </button>
                </div>

            </div>

            @if(isset($modify))
            <div class="p-5 bg-amber-50 border border-amber-200 rounded-2xl">
                <p class="text-xs font-bold text-amber-900 uppercase">Modifying Booking #{{ $currentBooking->pnr_code }}</p>
                <p class="text-xs text-amber-800 mt-1">Your existing seat <strong>{{ $currentBooking->seat_number }}</strong> has been temporarily held for you.</p>
            </div>
            @endif
        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.seat-checkbox');
    const totalDisplay = document.querySelector('.grand-total-amount');
    const summaryList = document.querySelector('.summary-list');
    const basePrice = {{ $basePrice }};
    const discountPercent = {{ session('applied_coupon.percent', 0) }};

    // Fare Tier multiplier: Classic 1.25x, Flex 1.75x, Value 1.0x
    const fareTier = '{{ strtolower($fareTier ?? "value") }}';
    let tierMultiplier = 1.0;
    if (fareTier === 'classic') tierMultiplier = 1.25;
    if (fareTier === 'flex' || fareTier === 'business') tierMultiplier = 1.75;

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            @if(isset($modify))
                if(this.checked) {
                    checkboxes.forEach(cb => { if(cb !== this) cb.checked = false; });
                }
            @endif

            let subtotal = 0;
            let selectedItems = [];

            checkboxes.forEach(cb => {
                if (cb.checked) {
                    const multiplier = parseFloat(cb.getAttribute('data-multiplier')) || 1.0;
                    const seatName = cb.value;
                    const seatPrice = basePrice * multiplier * tierMultiplier;
                    subtotal += seatPrice;
                    selectedItems.push({ seat: seatName, price: seatPrice });
                    
                    @if(isset($modify))
                        cb.setAttribute('name', 'new_seat');
                    @endif
                }
            });

            let discountAmount = (subtotal * discountPercent) / 100;
            let finalTotal = Math.max(0, subtotal - discountAmount);

            if(totalDisplay) {
                totalDisplay.innerText = Math.round(finalTotal).toLocaleString('en-IN');
            }

            if(selectedItems.length > 0) {
                summaryList.innerHTML = selectedItems.map(item => 
                    `<div class="flex justify-between items-center text-xs text-[#181216] bg-[#F8F6F2] p-2.5 rounded-lg border border-[#E2DDD5]">
                        <span class="font-bold">Seat ${item.seat}</span>
                        <span class="font-mono font-bold text-[#2D0A1E]">₹${Math.round(item.price).toLocaleString('en-IN')}</span>
                    </div>`
                ).join('');
                
                if(discountPercent > 0) {
                    summaryList.innerHTML += `
                        <div class="pt-2 border-t border-[#E2DDD5] flex justify-between text-xs text-emerald-800 font-bold">
                            <span>Coupon Savings (${discountPercent}%)</span>
                            <span>- ₹${Math.round(discountAmount).toLocaleString('en-IN')}</span>
                        </div>
                    `;
                }
            } else {
                summaryList.innerHTML = '<p class="text-[#7A7177] italic text-xs py-3 text-center">Click seats on the cabin map to select</p>';
            }
        });
    });
});
</script>
@endsection