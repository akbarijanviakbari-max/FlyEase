@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto space-y-6 animate-fadeIn">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-[#E2DDD5]">
        <div>
            <a href="{{ route('admin.book.search') }}" class="text-xs text-[#C59B27] font-bold uppercase tracking-wider hover:underline flex items-center gap-1 mb-1.5">
                <i class="bi bi-arrow-left"></i> Re-Route Flight
            </a>
            <h2 class="text-2xl sm:text-3xl font-bold font-serif-luxury text-[#181216]">Aircraft Cabin Seating</h2>
            <p class="text-xs text-[#4B4348] mt-0.5">
                Service: <strong class="text-[#181216]">{{ $flight->flight_number }}</strong> ({{ $flight->aircraft->airline_name ?? 'FlyEase' }} · {{ $flight->aircraft->model ?? 'A320neo' }})
            </p>
        </div>
        <div class="badge-neutral font-mono">
            {{ count($occupiedSeats) }} Occupied / {{ ($totalRows * 6) - count($occupiedSeats) }} Available
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Airplane Seating Map -->
        <div class="lg:col-span-2 admin-card p-6 sm:p-8 relative">
            <div class="text-center mb-6">
                <span class="text-[10px] font-bold uppercase tracking-[0.25em] text-[#7A7177] block">▲ Cockpit / Front of Aircraft ▲</span>
                <div class="w-20 h-1 bg-[#C59B27]/40 rounded-full mx-auto mt-2"></div>
            </div>

            <!-- Legend -->
            <div class="flex flex-wrap items-center justify-center gap-4 text-xs font-medium mb-6 pb-4 border-b border-[#E2DDD5]">
                <div class="flex items-center gap-1.5">
                    <span class="w-4 h-4 rounded bg-white border border-[#E2DDD5] inline-block shadow-sm"></span>
                    <span class="text-[#4B4348]">Available</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="w-4 h-4 rounded bg-[#2D0A1E] border border-[#D4AF37] inline-block shadow-sm"></span>
                    <span class="text-[#181216] font-bold">Selected</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="w-4 h-4 rounded bg-rose-50 border border-rose-200 inline-block"></span>
                    <span class="text-[#7A7177] line-through">Occupied</span>
                </div>
            </div>
            
            <form action="{{ route('admin.book.passengerForm', $flight->id) }}" method="POST" id="bookingForm">
                @csrf
                <div class="space-y-4">
                    @for ($i = 1; $i <= $totalRows; $i++)
                        @php
                            if ($i <= 2) { $class = 'First'; $m = $multipliers['first']; $badge = 'bg-[#C59B27]/15 text-[#8F6B12] border-[#C59B27]/30'; }
                            elseif ($i <= 5) { $class = 'Business'; $m = $multipliers['business']; $badge = 'bg-[#2D0A1E]/10 text-[#2D0A1E] border-[#2D0A1E]/20'; }
                            else { $class = 'Economy'; $m = $multipliers['economy']; $badge = 'bg-slate-100 text-slate-700 border-slate-200'; }
                        @endphp

                        @if ($i == 1)
                            <div class="flex items-center gap-3 py-2">
                                <div class="h-px flex-1 bg-[#E2DDD5]"></div>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $badge }}">
                                    First Class ({{ $multipliers['first'] }}x) — ₹{{ number_format($basePrice * $multipliers['first']) }}
                                </span>
                                <div class="h-px flex-1 bg-[#E2DDD5]"></div>
                            </div>
                        @elseif ($i == 3)
                            <div class="flex items-center gap-3 py-2">
                                <div class="h-px flex-1 bg-[#E2DDD5]"></div>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $badge }}">
                                    Business Class ({{ $multipliers['business'] }}x) — ₹{{ number_format($basePrice * $multipliers['business']) }}
                                </span>
                                <div class="h-px flex-1 bg-[#E2DDD5]"></div>
                            </div>
                        @elseif ($i == 6)
                            <div class="flex items-center gap-3 py-2">
                                <div class="h-px flex-1 bg-[#E2DDD5]"></div>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $badge }}">
                                    Economy Class ({{ $multipliers['economy'] }}x) — ₹{{ number_format($basePrice * $multipliers['economy']) }}
                                </span>
                                <div class="h-px flex-1 bg-[#E2DDD5]"></div>
                            </div>
                        @endif

                        <div class="flex items-center justify-center gap-3 sm:gap-6 font-mono">
                            <span class="text-xs font-bold text-[#7A7177] w-5 text-center">{{ $i }}</span>
                            <!-- Left Seats (A, B, C) -->
                            <div class="flex gap-1.5">
                                @foreach(['A', 'B', 'C'] as $letter)
                                    @php 
                                        $seat = $i.$letter;
                                        $isOccupied = in_array($seat, $occupiedSeats); 
                                    @endphp
                                    <label class="relative group cursor-pointer">
                                        <input type="checkbox" name="selected_seats[]" value="{{ $seat }}" 
                                               data-multiplier="{{ $m }}" data-class="{{ $class }}"
                                               {{ $isOccupied ? 'disabled' : '' }}
                                               class="peer hidden seat-checkbox">
                                        
                                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl flex items-center justify-center text-xs font-bold transition-all shadow-sm
                                            {{ $isOccupied ? 'bg-rose-50 border border-rose-200 text-rose-300 line-through cursor-not-allowed' : 'bg-white border border-[#E2DDD5] text-[#181216] hover:border-[#2D0A1E] peer-checked:bg-[#2D0A1E] peer-checked:text-[#D4AF37] peer-checked:border-[#D4AF37] peer-checked:shadow-md' }}">
                                            {{ $letter }}
                                        </div>
                                    </label>
                                @endforeach
                            </div>

                            <!-- Aisle Space -->
                            <div class="w-6 text-center text-[10px] text-[#C59B27] font-bold">|</div>

                            <!-- Right Seats (D, E, F) -->
                            <div class="flex gap-1.5">
                                @foreach(['D', 'E', 'F'] as $letter)
                                    @php 
                                        $seat = $i.$letter;
                                        $isOccupied = in_array($seat, $occupiedSeats); 
                                    @endphp
                                    <label class="relative group cursor-pointer">
                                        <input type="checkbox" name="selected_seats[]" value="{{ $seat }}" 
                                               data-multiplier="{{ $m }}" data-class="{{ $class }}"
                                               {{ $isOccupied ? 'disabled' : '' }}
                                               class="peer hidden seat-checkbox">
                                        
                                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl flex items-center justify-center text-xs font-bold transition-all shadow-sm
                                            {{ $isOccupied ? 'bg-rose-50 border border-rose-200 text-rose-300 line-through cursor-not-allowed' : 'bg-white border border-[#E2DDD5] text-[#181216] hover:border-[#2D0A1E] peer-checked:bg-[#2D0A1E] peer-checked:text-[#D4AF37] peer-checked:border-[#D4AF37] peer-checked:shadow-md' }}">
                                            {{ $letter }}
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endfor
                </div>

                <div class="mt-8 pt-6 border-t border-[#E2DDD5] flex items-center justify-between">
                    <div>
                        <span class="text-xs text-[#4B4348]">Selected Passenger Seats:</span>
                        <strong class="text-sm text-[#181216] font-mono selected-seats-badge">0</strong>
                    </div>
                    <button type="submit" class="btn-crimson px-7 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider shadow cursor-pointer">
                        Proceed to Passenger Details &rarr;
                    </button>
                </div>
            </form>
        </div>

        <!-- Sidebar Summary -->
        <div class="space-y-6">
            <!-- Price Summary Card -->
            <div class="admin-card p-6">
                <div class="pb-3 mb-4 border-b border-[#E2DDD5] flex justify-between items-center">
                    <h3 class="text-xs font-bold text-[#181216] uppercase tracking-wider">Reservation Summary</h3>
                    <span class="badge-neutral font-mono">{{ $flight->flight_number }}</span>
                </div>

                <div class="summary-list space-y-2 mb-4 min-h-[80px]">
                    <p class="text-[#7A7177] italic text-center py-6 text-xs">No cabins or seats checked</p>
                </div>

                <div class="p-4 bg-[#F7F5F0] rounded-xl border border-[#E2DDD5] flex justify-between items-center">
                    <div>
                        <span class="text-[10px] text-[#4B4348] font-bold uppercase tracking-wider block">Grand Total</span>
                        <span class="text-[10px] text-[#7A7177]">All inclusive</span>
                    </div>
                    <div class="text-right">
                        <span class="text-2xl font-bold font-mono text-[#181216]">₹<span class="grand-total-amount">0</span></span>
                    </div>
                </div>
            </div>

            <!-- Flight Details Card -->
            <div class="admin-card p-6">
                <h4 class="text-xs font-bold text-[#181216] uppercase tracking-wider mb-3 pb-2 border-b border-[#E2DDD5]">Sector Overview</h4>
                <div class="space-y-2.5 text-xs text-[#181216]">
                    <div class="flex justify-between">
                        <span class="text-[#4B4348]">Departure:</span>
                        <span class="font-bold font-mono">{{ \Carbon\Carbon::parse($flight->departure_time)->format('d M, H:i') }} hrs</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-[#4B4348]">Arrival:</span>
                        <span class="font-bold font-mono">{{ \Carbon\Carbon::parse($flight->arrival_time)->format('d M, H:i') }} hrs</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-[#4B4348]">Aircraft Airframe:</span>
                        <span class="font-bold">{{ $flight->aircraft->tail_id ?? 'Airbus A320' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.seat-checkbox');
    const totalDisplay = document.querySelector('.grand-total-amount');
    const summaryList = document.querySelector('.summary-list');
    const basePrice = {{ $basePrice }};

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            let subtotal = 0;
            let selectedItems = [];

            checkboxes.forEach(cb => {
                if (cb.checked) {
                    const multiplier = parseFloat(cb.getAttribute('data-multiplier'));
                    const classType = cb.getAttribute('data-class');
                    const seatName = cb.value;
                    subtotal += basePrice * multiplier;
                    selectedItems.push({ seat: seatName, class: classType, price: basePrice * multiplier });
                }
            });

            if(totalDisplay) {
                totalDisplay.innerText = Math.round(subtotal).toLocaleString('en-IN');
            }

            const seatCountBadges = document.querySelectorAll('.selected-seats-badge');
            seatCountBadges.forEach(badge => {
                badge.innerText = selectedItems.length;
            });

            if(selectedItems.length > 0) {
                summaryList.innerHTML = selectedItems.map(item => 
                    `<div class="flex justify-between items-center text-xs text-[#181216] py-1 border-b border-[#EFECE6]">
                        <span>Seat <strong class="font-mono text-[#2D0A1E]">${item.seat}</strong> <span class="text-[10px] text-[#4B4348]">(${item.class})</span></span>
                        <span class="font-mono font-bold">₹${Math.round(item.price).toLocaleString('en-IN')}</span>
                    </div>`
                ).join('');
            } else {
                summaryList.innerHTML = '<p class="text-[#7A7177] italic text-center py-6 text-xs">No cabins or seats checked</p>';
            }
        });
    });
});
</script>
@endsection
