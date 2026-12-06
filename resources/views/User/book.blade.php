@extends('Layouts.user')

@section('content')
<style>
    .time-picker-input::-webkit-calendar-picker-indicator {
        cursor: pointer;
        opacity: 0.8;
    }
</style>

<div class="space-y-8 animate-fadeIn max-w-7xl mx-auto">
    {{-- PAGE HEADER --}}
    <header class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#2D0A1E]/8 text-[#2D0A1E] text-xs font-bold uppercase tracking-wider mb-2">
                <i class="bi bi-airplane-fill text-[#C59B27]"></i> Scheduled Commercial Flight Network
            </div>
            <h2 class="text-3xl sm:text-4xl font-bold text-[#181216] font-serif-luxury tracking-tight">
                Search &amp; Book Flights
            </h2>
            <p class="text-[#4B4348] text-xs font-medium mt-1">
                Explore real-time schedules, flexible fare tiers, and instant confirmed seat allocations.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('User.history') }}" class="bg-white hover:bg-[#F8F6F2] text-[#181216] border border-[#E2DDD5] hover:border-[#2D0A1E] font-bold text-xs uppercase tracking-wider px-5 py-2.5 rounded-xl transition shadow-sm flex items-center gap-2">
                <i class="bi bi-clock-history text-[#C59B27]"></i> Booking History
            </a>
        </div>
    </header>

    {{-- SEARCH CARD --}}
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)]">
        <form action="{{ route('user.searchFlights') }}" method="GET" id="search" class="space-y-5">
            <input type="hidden" name="trip_type" id="user-book-trip-type" value="oneway">
            
            {{-- TRIP TYPE TOGGLE & PASSENGERS / CLASS --}}
            <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-[#E2DDD5]">
                <div class="inline-flex p-1 bg-[#F8F6F2] border border-[#E2DDD5] rounded-xl gap-1" id="user-book-trip-radios">
                    <button type="button" onclick="switchUserTripType('oneway')" id="user-tab-oneway" class="user-trip-pill px-4 py-2 rounded-lg text-xs font-bold transition-all bg-[#2D0A1E] text-white shadow-sm flex items-center gap-1.5 cursor-pointer">
                        <i class="bi bi-arrow-right text-xs"></i> One Way
                    </button>
                    <button type="button" onclick="switchUserTripType('roundtrip')" id="user-tab-roundtrip" class="user-trip-pill px-4 py-2 rounded-lg text-xs font-bold transition-all text-[#181216] hover:bg-white flex items-center gap-1.5 cursor-pointer">
                        <i class="bi bi-arrow-left-right text-xs"></i> Round Trip
                    </button>
                    <button type="button" onclick="switchUserTripType('multi')" id="user-tab-multi" class="user-trip-pill px-4 py-2 rounded-lg text-xs font-bold transition-all text-[#181216] hover:bg-white flex items-center gap-1.5 cursor-pointer">
                        <i class="bi bi-diagram-3-fill text-xs text-[#C59B27]"></i> Multi-City
                    </button>
                </div>

                <div class="flex items-center gap-3">
                    <div class="bg-[#F8F6F2] px-3.5 py-2 rounded-xl border border-[#E2DDD5] flex items-center gap-2">
                        <i class="bi bi-people text-[#2D0A1E] text-xs"></i>
                        <select name="passengers" class="bg-transparent text-xs font-bold text-[#181216] outline-none cursor-pointer">
                            <option value="1">1 Passenger</option>
                            <option value="2">2 Passengers</option>
                            <option value="3">3 Passengers</option>
                            <option value="4">4 Passengers</option>
                        </select>
                    </div>

                    <div class="bg-[#F8F6F2] px-3.5 py-2 rounded-xl border border-[#E2DDD5] flex items-center gap-2">
                        <i class="bi bi-stars text-[#C59B27] text-xs"></i>
                        <select name="travel_class" class="bg-transparent text-xs font-bold text-[#181216] outline-none cursor-pointer">
                            <option value="economy">Economy Class</option>
                            <option value="business">Business Class</option>
                            <option value="first">First Class</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- STANDARD ONE WAY & ROUND TRIP FIELDS --}}
            <div id="user-book-standard-fields" class="space-y-4">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                    <div class="bg-white px-4 py-3 rounded-xl flex items-center gap-3 border border-[#E2DDD5] focus-within:border-[#2D0A1E] focus-within:ring-1 focus-within:ring-[#2D0A1E] transition-all">
                        <i class="bi bi-geo-alt text-[#2D0A1E] text-base"></i>
                        <div class="w-full">
                            <span class="text-[9px] font-bold uppercase text-[#4B4348] tracking-wider block">From / Origin</span>
                            <input type="text" name="origin" id="user-book-origin" placeholder="Mumbai (BOM)" class="bg-transparent text-xs font-bold text-[#181216] outline-none w-full placeholder:text-[#7A7177]">
                        </div>
                    </div>

                    <div class="bg-white px-4 py-3 rounded-xl flex items-center gap-3 border border-[#E2DDD5] focus-within:border-[#2D0A1E] focus-within:ring-1 focus-within:ring-[#2D0A1E] transition-all">
                        <i class="bi bi-geo-fill text-[#2D0A1E] text-base"></i>
                        <div class="w-full">
                            <span class="text-[9px] font-bold uppercase text-[#4B4348] tracking-wider block">To / Destination</span>
                            <input type="text" name="destination" id="user-book-dest" placeholder="Where to? (e.g. Delhi)" class="bg-transparent text-xs font-bold text-[#181216] outline-none w-full placeholder:text-[#7A7177]">
                        </div>
                    </div>

                    <div class="bg-white px-4 py-3 rounded-xl flex items-center gap-3 border border-[#E2DDD5] focus-within:border-[#2D0A1E] focus-within:ring-1 focus-within:ring-[#2D0A1E] transition-all">
                        <i class="bi bi-airplane-engines text-[#2D0A1E] text-base"></i>
                        <div class="w-full">
                            <span class="text-[9px] font-bold uppercase text-[#4B4348] tracking-wider block">Airline / Carrier</span>
                            <select name="carrier" class="bg-transparent text-xs font-bold text-[#181216] outline-none w-full cursor-pointer">
                                <option value="">All FlyEase Fleet</option>
                                <option value="FlyEase Premium">FlyEase Premium</option>
                                <option value="FlyEase Express">FlyEase Express</option>
                                <option value="FlyEase Air">FlyEase Air</option>
                                <option value="FlyEase Prime">FlyEase Prime</option>
                                <option value="FlyEase Global">FlyEase Global</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- DATES & SEARCH BUTTON --}}
                <div id="user-book-dates-grid" class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-center">
                    <div class="bg-white px-4 py-2.5 rounded-xl flex flex-col border border-[#E2DDD5] focus-within:border-[#2D0A1E] focus-within:ring-1 focus-within:ring-[#2D0A1E] transition-all">
                        <span class="text-[9px] uppercase font-bold text-[#4B4348] tracking-wider mb-0.5">Departure Date</span>
                        <div class="flex items-center gap-2 w-full">
                            <i class="bi bi-calendar-event text-[#2D0A1E] text-xs"></i>
                            <input type="date" name="departure_date" id="user-book-dep" class="bg-transparent text-xs font-bold text-[#181216] outline-none w-full cursor-pointer">
                        </div>
                    </div>

                    <div id="user-book-return-box" class="bg-white px-4 py-2.5 rounded-xl flex flex-col border border-[#E2DDD5] focus-within:border-[#2D0A1E] focus-within:ring-1 focus-within:ring-[#2D0A1E] transition-all hidden">
                        <span id="user-book-return-label" class="text-[9px] uppercase font-bold text-[#4B4348] tracking-wider mb-0.5">Return Date</span>
                        <div class="flex items-center gap-2 w-full">
                            <i class="bi bi-calendar-check text-[#2D0A1E] text-xs"></i>
                            <input type="date" name="return_date" id="user-book-ret" class="bg-transparent text-xs font-bold text-[#181216] outline-none w-full cursor-pointer" disabled>
                        </div>
                    </div>

                    <button type="submit" class="bg-[#DA291C] hover:bg-[#B91C1C] text-white rounded-xl text-xs font-bold uppercase tracking-wider shadow-md transition-all py-3.5 px-6 active:scale-95 flex items-center justify-center gap-2 cursor-pointer h-full">
                        <i class="bi bi-search"></i>
                        <span>Find Available Flights</span>
                    </button>
                </div>
            </div>

            {{-- MULTI-CITY FIELDS --}}
            <div id="user-book-multi-fields" class="space-y-3 hidden">
                <div id="user-book-multi-segments" class="space-y-3">
                    {{-- Flight 1 --}}
                    <div class="user-multi-row bg-[#F8F6F2] border border-[#E2DDD5] rounded-xl p-3.5 transition-all">
                        <div class="flex items-center justify-between mb-2">
                            <span class="flex items-center gap-1.5 text-xs font-bold text-[#2D0A1E]">
                                <i class="bi bi-airplane-engines text-xs text-[#C59B27]"></i>
                                <span class="user-flight-num-text">Flight 1</span>
                            </span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <div class="bg-white px-3.5 py-2 rounded-xl flex items-center gap-2 border border-[#E2DDD5]">
                                <i class="bi bi-geo-alt text-[#2D0A1E] text-xs"></i>
                                <div class="w-full">
                                    <span class="block text-[8px] font-bold uppercase text-[#4B4348]">From</span>
                                    <input type="text" name="multi_origin[]" placeholder="City or Airport (e.g. Mumbai)" class="user-multi-origin bg-transparent text-xs font-bold text-[#181216] outline-none w-full" disabled>
                                </div>
                            </div>
                            <div class="bg-white px-3.5 py-2 rounded-xl flex items-center gap-2 border border-[#E2DDD5]">
                                <i class="bi bi-geo-fill text-[#2D0A1E] text-xs"></i>
                                <div class="w-full">
                                    <span class="block text-[8px] font-bold uppercase text-[#4B4348]">To</span>
                                    <input type="text" name="multi_destination[]" placeholder="Where to? (e.g. Delhi)" class="user-multi-dest bg-transparent text-xs font-bold text-[#181216] outline-none w-full" disabled>
                                </div>
                            </div>
                            <div class="bg-white px-3.5 py-2 rounded-xl flex items-center gap-2 border border-[#E2DDD5]">
                                <i class="bi bi-calendar-event text-[#2D0A1E] text-xs"></i>
                                <div class="w-full">
                                    <span class="block text-[8px] font-bold uppercase text-[#4B4348]">Departure Date</span>
                                    <input type="date" name="multi_departure_date[]" class="user-multi-date bg-transparent text-xs font-bold text-[#181216] outline-none w-full cursor-pointer" disabled>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Flight 2 --}}
                    <div class="user-multi-row bg-[#F8F6F2] border border-[#E2DDD5] rounded-xl p-3.5 transition-all">
                        <div class="flex items-center justify-between mb-2">
                            <span class="flex items-center gap-1.5 text-xs font-bold text-[#2D0A1E]">
                                <i class="bi bi-airplane-engines text-xs text-[#C59B27]"></i>
                                <span class="user-flight-num-text">Flight 2</span>
                            </span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <div class="bg-white px-3.5 py-2 rounded-xl flex items-center gap-2 border border-[#E2DDD5]">
                                <i class="bi bi-geo-alt text-[#2D0A1E] text-xs"></i>
                                <div class="w-full">
                                    <span class="block text-[8px] font-bold uppercase text-[#4B4348]">From</span>
                                    <input type="text" name="multi_origin[]" placeholder="City or Airport (e.g. Delhi)" class="user-multi-origin bg-transparent text-xs font-bold text-[#181216] outline-none w-full" disabled>
                                </div>
                            </div>
                            <div class="bg-white px-3.5 py-2 rounded-xl flex items-center gap-2 border border-[#E2DDD5]">
                                <i class="bi bi-geo-fill text-[#2D0A1E] text-xs"></i>
                                <div class="w-full">
                                    <span class="block text-[8px] font-bold uppercase text-[#4B4348]">To</span>
                                    <input type="text" name="multi_destination[]" placeholder="Where to? (e.g. Bengaluru)" class="user-multi-dest bg-transparent text-xs font-bold text-[#181216] outline-none w-full" disabled>
                                </div>
                            </div>
                            <div class="bg-white px-3.5 py-2 rounded-xl flex items-center gap-2 border border-[#E2DDD5]">
                                <i class="bi bi-calendar-event text-[#2D0A1E] text-xs"></i>
                                <div class="w-full">
                                    <span class="block text-[8px] font-bold uppercase text-[#4B4348]">Departure Date</span>
                                    <input type="date" name="multi_departure_date[]" class="user-multi-date bg-transparent text-xs font-bold text-[#181216] outline-none w-full cursor-pointer" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Multi-city Actions & Submit --}}
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-2">
                    <button type="button" onclick="addUserMultiSegment()" id="user-add-flight-btn" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-[#2D0A1E] bg-[#2D0A1E]/8 hover:bg-[#2D0A1E]/15 border border-[#2D0A1E]/20 transition-all cursor-pointer">
                        <i class="bi bi-plus-circle text-xs text-[#C59B27]"></i> + Add Another City
                    </button>
                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        <span id="user-flight-count-indicator" class="text-[9px] font-bold uppercase tracking-wider text-[#4B4348]">
                            2 of 5 Flights
                        </span>
                        <button type="submit" class="bg-[#DA291C] hover:bg-[#B91C1C] text-white rounded-xl text-xs font-bold uppercase tracking-wider shadow-md transition-all py-2.5 px-6 active:scale-95 flex items-center justify-center gap-2 cursor-pointer flex-1 sm:flex-none">
                            <i class="bi bi-search"></i> Search Multi-City
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- FLIGHTS LIST --}}
    <div class="space-y-6 pt-2">
        <div class="flex items-center justify-between">
            <h3 class="text-xs font-bold text-[#4B4348] uppercase tracking-wider flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-[#2D0A1E]"></span>
                Available Flights Created by Admin ({{ $flights->count() }})
            </h3>
            <span class="text-[10px] text-[#4B4348] font-bold uppercase tracking-wider bg-[#F8F6F2] px-3 py-1 rounded-full border border-[#E2DDD5]">
                Live Air Inventory
            </span>
        </div>

        @forelse($flights as $f)
            @php
                $dep = \Carbon\Carbon::parse($f->departure_time);
                $arr = \Carbon\Carbon::parse($f->arrival_time);
                $diffHours = (int) $dep->diffInHours($arr);
                $diffMins = (int) ($dep->diffInMinutes($arr) % 60);
                $durationStr = "{$diffHours}h {$diffMins}m";
            @endphp
            <div class="bg-white p-6 sm:p-8 rounded-2xl border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)] hover:shadow-md transition-all flex flex-col md:flex-row items-center justify-between gap-6 group">
                
                {{-- Airline & Flight Identifiers --}}
                <div class="flex items-center gap-4 w-full md:w-auto">
                    <div class="w-12 h-12 bg-[#2D0A1E]/8 border border-[#2D0A1E]/15 rounded-xl flex items-center justify-center text-[#2D0A1E] text-xl flex-shrink-0 group-hover:scale-105 transition-transform">
                        <i class="bi bi-airplane-fill"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wide mb-0.5">
                            {{ $f->aircraft->airline_name ?? 'FlyEase Premium' }} • {{ $f->aircraft->model ?? 'A320neo' }}
                        </p>
                        <h4 class="font-bold text-[#181216] text-xl tracking-tight font-serif-luxury">{{ $f->flight_number }}</h4>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="inline-block text-[9px] bg-emerald-50 text-emerald-800 border border-emerald-200 px-2 py-0.5 rounded-full font-bold uppercase tracking-wider">
                                {{ $f->status ?? 'On Time' }}
                            </span>
                            <span class="text-[9px] bg-[#2D0A1E]/8 text-[#2D0A1E] border border-[#2D0A1E]/15 px-2 py-0.5 rounded-full font-bold uppercase tracking-wider">
                                Seats Left: {{ $f->available_seats }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Flight Timeline & Path --}}
                <div class="flex-1 flex items-center justify-between px-4 sm:px-8 w-full">
                    <div class="text-left">
                        <p class="text-3xl font-bold text-[#181216] font-serif-luxury tracking-tight leading-none">{{ $f->departureAirport->icao_code }}</p>
                        <p class="text-[10px] font-bold text-[#4B4348] uppercase mt-1">{{ $f->departureAirport->city }}</p>
                        <p class="text-xs font-bold text-[#2D0A1E] mt-1">{{ $dep->format('H:i') }}</p>
                    </div>

                    <div class="flex-1 px-4 sm:px-6 flex flex-col items-center">
                        <span class="text-[9px] font-bold text-[#4B4348] uppercase tracking-wider mb-1">{{ $durationStr }}</span>
                        <div class="w-full h-px bg-[#E2DDD5] relative mb-1">
                            <i class="bi bi-airplane-fill absolute -top-2 left-1/2 -translate-x-1/2 text-[#C59B27] text-xs"></i>
                        </div>
                        <span class="text-[9px] font-bold text-[#4B4348] uppercase tracking-widest bg-[#F8F6F2] px-2.5 py-0.5 rounded-full border border-[#E2DDD5]">
                            Direct Flight
                        </span>
                    </div>

                    <div class="text-right">
                        <p class="text-3xl font-bold text-[#181216] font-serif-luxury tracking-tight leading-none">{{ $f->arrivalAirport->icao_code }}</p>
                        <p class="text-[10px] font-bold text-[#4B4348] uppercase mt-1">{{ $f->arrivalAirport->city }}</p>
                        <p class="text-xs font-bold text-[#4B4348] mt-1">{{ $arr->format('H:i') }}</p>
                    </div>
                </div>

                {{-- Price & Select Button --}}
                <div class="flex flex-row md:flex-col items-center md:items-end justify-between md:justify-center w-full md:w-auto border-t md:border-t-0 md:border-l border-[#E2DDD5] pt-4 md:pt-0 md:pl-8">
                    <div class="mb-0 md:mb-3 text-left md:text-right">
                        <p class="text-[9px] font-bold text-[#4B4348] uppercase tracking-wider mb-0.5">Base Fare</p>
                        <p class="text-2xl sm:text-3xl font-bold text-[#181216] font-serif-luxury">₹{{ number_format($f->price) }}</p>
                    </div>
                    <a href="{{ route('user.seatSelection', $f->id) }}" 
                       class="bg-[#DA291C] hover:bg-[#B91C1C] text-white px-6 py-3 rounded-xl font-bold text-xs uppercase tracking-wider transition-all shadow-md active:scale-95 flex items-center gap-1.5 cursor-pointer">
                        <span>Select Flight</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        @empty
            <div class="bg-white p-12 rounded-2xl text-center border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)]">
                <i class="bi bi-airplane text-4xl text-[#C59B27] mb-3 block"></i>
                <h4 class="text-lg font-bold text-[#181216] font-serif-luxury">No Flights Currently Available</h4>
                <p class="text-xs text-[#4B4348] mt-1">Flights created by Admin will appear here automatically.</p>
            </div>
        @endforelse
    </div>
</div>

<script>
function switchUserTripType(type) {
    const hiddenType = document.getElementById('user-book-trip-type');
    const returnBox = document.getElementById('user-book-return-box');
    const returnInput = document.getElementById('user-book-ret');
    const returnLabel = document.getElementById('user-book-return-label');
    const datesGrid = document.getElementById('user-book-dates-grid');
    const standardFields = document.getElementById('user-book-standard-fields');
    const multiFields = document.getElementById('user-book-multi-fields');
    const depInput = document.getElementById('user-book-dep');

    if (hiddenType) hiddenType.value = type;

    // Update pill buttons style
    ['oneway', 'roundtrip', 'multi'].forEach(t => {
        const btn = document.getElementById('user-tab-' + t);
        if (btn) {
            if (t === type) {
                btn.className = 'user-trip-pill px-4 py-2 rounded-lg text-xs font-bold transition-all bg-[#2D0A1E] text-white shadow-sm flex items-center gap-1.5 cursor-pointer';
            } else {
                btn.className = 'user-trip-pill px-4 py-2 rounded-lg text-xs font-bold transition-all text-[#181216] hover:bg-white flex items-center gap-1.5 cursor-pointer';
            }
        }
    });

    if (type === 'roundtrip') {
        if (standardFields) standardFields.classList.remove('hidden');
        if (multiFields) multiFields.classList.add('hidden');
        toggleUserMultiInputs(false);

        if (returnBox) returnBox.classList.remove('hidden');
        if (returnInput) {
            returnInput.disabled = false;
            returnInput.required = true;
            if (returnLabel) returnLabel.textContent = 'Return Date';
            if (depInput && depInput.value) returnInput.min = depInput.value;
        }
        if (datesGrid) datesGrid.className = 'grid grid-cols-1 lg:grid-cols-3 gap-4 items-center';
    } else if (type === 'multi') {
        if (standardFields) standardFields.classList.add('hidden');
        if (multiFields) multiFields.classList.remove('hidden');
        toggleUserMultiInputs(true);

        if (returnBox) returnBox.classList.add('hidden');
        if (returnInput) {
            returnInput.disabled = true;
            returnInput.required = false;
        }
    } else {
        // oneway
        if (standardFields) standardFields.classList.remove('hidden');
        if (multiFields) multiFields.classList.add('hidden');
        toggleUserMultiInputs(false);

        if (returnBox) returnBox.classList.add('hidden');
        if (returnInput) {
            returnInput.disabled = true;
            returnInput.required = false;
            returnInput.value = '';
        }
        if (datesGrid) datesGrid.className = 'grid grid-cols-1 lg:grid-cols-2 gap-4 items-center';
    }
}

function toggleUserMultiInputs(enable) {
    document.querySelectorAll('.user-multi-origin, .user-multi-dest, .user-multi-date').forEach(input => {
        input.disabled = !enable;
        if (enable && input.classList.contains('user-multi-date')) {
            input.min = new Date().toISOString().split('T')[0];
        }
    });
}

function updateUserSegmentIndices() {
    const rows = document.querySelectorAll('#user-book-multi-segments .user-multi-row');
    const counter = document.getElementById('user-flight-count-indicator');
    const addBtn = document.getElementById('user-add-flight-btn');

    rows.forEach((row, idx) => {
        const text = row.querySelector('.user-flight-num-text');
        if (text) text.textContent = 'Flight ' + (idx + 1);
        const remBtn = row.querySelector('.user-remove-leg-btn');
        if (remBtn) {
            if (rows.length > 2) {
                remBtn.classList.remove('hidden');
            } else {
                remBtn.classList.add('hidden');
            }
        }
    });

    if (counter) counter.textContent = `${rows.length} of 5 Flights`;
    if (addBtn) addBtn.style.display = rows.length >= 5 ? 'none' : 'inline-flex';
}

function addUserMultiSegment() {
    const container = document.getElementById('user-book-multi-segments');
    const rows = container.querySelectorAll('.user-multi-row');
    if (rows.length >= 5) return;

    const newIdx = rows.length + 1;
    const today = new Date().toISOString().split('T')[0];

    const row = document.createElement('div');
    row.className = 'user-multi-row bg-[#F8F6F2] border border-[#E2DDD5] rounded-xl p-3.5 transition-all';
    row.innerHTML = `
        <div class="flex items-center justify-between mb-2">
            <span class="flex items-center gap-1.5 text-xs font-bold text-[#2D0A1E]">
                <i class="bi bi-airplane-engines text-xs text-[#C59B27]"></i>
                <span class="user-flight-num-text">Flight ${newIdx}</span>
            </span>
            <button type="button" onclick="removeUserSegment(this)" class="user-remove-leg-btn text-rose-600 hover:text-rose-800 text-xs font-bold flex items-center gap-1 cursor-pointer">
                <i class="bi bi-trash3 text-xs"></i> Remove
            </button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <div class="bg-white px-3.5 py-2 rounded-xl flex items-center gap-2 border border-[#E2DDD5]">
                <i class="bi bi-geo-alt text-[#2D0A1E] text-xs"></i>
                <div class="w-full">
                    <span class="block text-[8px] font-bold uppercase text-[#4B4348]">From</span>
                    <input type="text" name="multi_origin[]" placeholder="City or Airport" class="user-multi-origin bg-transparent text-xs font-bold text-[#181216] outline-none w-full" required>
                </div>
            </div>
            <div class="bg-white px-3.5 py-2 rounded-xl flex items-center gap-2 border border-[#E2DDD5]">
                <i class="bi bi-geo-fill text-[#2D0A1E] text-xs"></i>
                <div class="w-full">
                    <span class="block text-[8px] font-bold uppercase text-[#4B4348]">To</span>
                    <input type="text" name="multi_destination[]" placeholder="Where to?" class="user-multi-dest bg-transparent text-xs font-bold text-[#181216] outline-none w-full" required>
                </div>
            </div>
            <div class="bg-white px-3.5 py-2 rounded-xl flex items-center gap-2 border border-[#E2DDD5]">
                <i class="bi bi-calendar-event text-[#2D0A1E] text-xs"></i>
                <div class="w-full">
                    <span class="block text-[8px] font-bold uppercase text-[#4B4348]">Departure Date</span>
                    <input type="date" name="multi_departure_date[]" min="${today}" class="user-multi-date bg-transparent text-xs font-bold text-[#181216] outline-none w-full cursor-pointer" required>
                </div>
            </div>
        </div>
    `;
    container.appendChild(row);
    updateUserSegmentIndices();
}

function removeUserSegment(btn) {
    const row = btn.closest('.user-multi-row');
    if (row) {
        row.remove();
        updateUserSegmentIndices();
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const today = new Date().toISOString().split('T')[0];
    const depInput = document.getElementById('user-book-dep');
    const retInput = document.getElementById('user-book-ret');

    if (depInput) {
        depInput.min = today;
        depInput.addEventListener('change', () => {
            if (retInput) {
                retInput.min = depInput.value || today;
                if (retInput.value && retInput.value < depInput.value) {
                    retInput.value = depInput.value;
                }
            }
        });
    }
    if (retInput) retInput.min = today;

    switchUserTripType('oneway');
});
</script>
@endsection