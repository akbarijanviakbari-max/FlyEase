@extends('Layouts.user')

@section('content')
<style>
    .time-picker-input::-webkit-calendar-picker-indicator {
        cursor: pointer;
        opacity: 0.8;
    }
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
        height: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #D5CEC3;
        border-radius: 10px;
    }
</style>

<div class="space-y-8 animate-fadeIn max-w-7xl mx-auto">
    {{-- WELCOME HEADER & ACTIONS --}}
    <header class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 pb-2">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#2D0A1E]/8 text-[#2D0A1E] text-xs font-bold uppercase tracking-wider mb-2">
                <i class="bi bi-airplane-fill text-[#C59B27]"></i> FlyEase Royal Concierge Portal
            </div>
            <h2 class="text-3xl sm:text-4xl font-bold text-[#181216] font-serif-luxury tracking-tight">
                Welcome back, <span class="text-[#2D0A1E]">{{ $user->name }}</span>
            </h2>
            <p class="text-[#4B4348] text-xs font-medium mt-1">
                Manage your journeys, travel wallet, boarding passes, and bespoke reservations.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('User.book') }}" class="bg-[#DA291C] hover:bg-[#B91C1C] text-white font-bold text-xs uppercase tracking-wider px-6 py-3 rounded-xl shadow-md transition-all active:scale-95 flex items-center gap-2">
                <i class="bi bi-airplane-engines"></i> Book Flight
            </a>
            <a href="{{ route('user.checkin') }}" class="bg-white hover:bg-[#F8F6F2] text-[#181216] border border-[#E2DDD5] hover:border-[#2D0A1E] font-bold text-xs uppercase tracking-wider px-6 py-3 rounded-xl transition-all shadow-sm flex items-center gap-2">
                <i class="bi bi-pass text-[#C59B27]"></i> Web Check-in
            </a>
        </div>
    </header>

    {{-- METRIC CARDS GRID --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
        {{-- Active Bookings --}}
        <div class="bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)] hover:-translate-y-0.5 hover:shadow-md transition-all">
            <div class="flex justify-between items-center">
                <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider">Active Bookings</span>
                <div class="w-10 h-10 rounded-xl bg-[#2D0A1E]/8 text-[#2D0A1E] flex items-center justify-center">
                    <i class="bi bi-ticket-detailed text-lg"></i>
                </div>
            </div>
            <h3 class="text-3xl font-bold tracking-tight mt-3 {{ $activeBookingsCount > 0 ? 'text-[#181216]' : 'text-[#7A7177]' }}">
                {{ $activeBookingsCount }}
            </h3>
            <p class="text-[10px] text-[#4B4348] font-medium mt-1">Confirmed Future Trips</p>
        </div>

        {{-- Total Bookings --}}
        <div class="bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)] hover:-translate-y-0.5 hover:shadow-md transition-all">
            <div class="flex justify-between items-center">
                <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider">Total Bookings</span>
                <div class="w-10 h-10 rounded-xl bg-[#C59B27]/12 text-[#C59B27] flex items-center justify-center">
                    <i class="bi bi-journal-check text-lg"></i>
                </div>
            </div>
            <h3 class="text-3xl font-bold tracking-tight mt-3 {{ $totalBookingsCount > 0 ? 'text-[#181216]' : 'text-[#7A7177]' }}">
                {{ $totalBookingsCount }}
            </h3>
            <p class="text-[10px] text-[#4B4348] font-medium mt-1">Lifetime Travel Record</p>
        </div>

        {{-- Cancelled Trips --}}
        <div class="bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)] hover:-translate-y-0.5 hover:shadow-md transition-all">
            <div class="flex justify-between items-center">
                <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider">Cancelled Trips</span>
                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                    <i class="bi bi-x-circle text-lg"></i>
                </div>
            </div>
            <h3 class="text-3xl font-bold tracking-tight mt-3 {{ $cancelledBookingsCount > 0 ? 'text-[#181216]' : 'text-[#7A7177]' }}">
                {{ $cancelledBookingsCount }}
            </h3>
            <p class="text-[10px] text-[#4B4348] font-medium mt-1">Refunded to Wallet</p>
        </div>

        {{-- Wallet Credits --}}
        <div class="bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)] hover:-translate-y-0.5 hover:shadow-md transition-all">
            <div class="flex justify-between items-center">
                <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider">Wallet Credits</span>
                <div class="w-10 h-10 rounded-xl bg-[#2D0A1E]/8 text-[#C59B27] flex items-center justify-center">
                    <i class="bi bi-wallet2 text-lg"></i>
                </div>
            </div>
            <h3 class="text-3xl font-bold tracking-tight mt-3 {{ ($user->credits ?? 0) > 0 ? 'text-[#181216]' : 'text-[#7A7177]' }}">
                ₹{{ number_format($user->credits ?? 0, 0) }}
            </h3>
            <p class="text-[10px] text-[#C59B27] font-bold mt-1">Available Balance</p>
        </div>
    </div>

    {{-- FLIGHT SEARCH FORM CARD --}}
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)]">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-5 pb-4 border-b border-[#E2DDD5]">
            <div>
                <h3 class="text-lg font-bold text-[#181216] font-serif-luxury flex items-center gap-2">
                    <i class="bi bi-search text-[#C59B27]"></i> Search Flights &amp; Check Availability
                </h3>
                <p class="text-xs text-[#4B4348] font-medium mt-0.5">Real-time routes, seat availability, and guaranteed confirmed PNRs</p>
            </div>
            
            {{-- Crisp High-Contrast Segmented Trip Type Selector --}}
            <div class="inline-flex p-1 bg-[#F8F6F2] border border-[#E2DDD5] rounded-xl gap-1" id="dash-trip-selector">
                <button type="button" onclick="switchDashboardTripType('oneway')" id="dash-tab-oneway" class="dash-trip-pill px-4 py-2 rounded-lg text-xs font-bold transition-all bg-[#2D0A1E] text-white shadow-sm flex items-center gap-1.5 cursor-pointer">
                    <i class="bi bi-arrow-right text-xs"></i> One Way
                </button>
                <button type="button" onclick="switchDashboardTripType('roundtrip')" id="dash-tab-roundtrip" class="dash-trip-pill px-4 py-2 rounded-lg text-xs font-bold transition-all text-[#181216] hover:bg-white flex items-center gap-1.5 cursor-pointer">
                    <i class="bi bi-arrow-left-right text-xs"></i> Round Trip
                </button>
                <button type="button" onclick="switchDashboardTripType('multi')" id="dash-tab-multi" class="dash-trip-pill px-4 py-2 rounded-lg text-xs font-bold transition-all text-[#181216] hover:bg-white flex items-center gap-1.5 cursor-pointer">
                    <i class="bi bi-diagram-3-fill text-xs text-[#C59B27]"></i> Multi-City
                </button>
            </div>
        </div>

        <form action="{{ route('user.searchFlights') }}" method="GET" id="dash-search-form" class="space-y-4">
            <input type="hidden" name="trip_type" id="dash_trip_type" value="oneway">

            {{-- STANDARD CONTAINER (ONE WAY & ROUND TRIP) --}}
            <div id="dash-standard-fields" class="space-y-4">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                    <div class="bg-white px-4 py-3 rounded-xl flex items-center gap-3 border border-[#E2DDD5] focus-within:border-[#2D0A1E] focus-within:ring-1 focus-within:ring-[#2D0A1E] transition-all">
                        <i class="bi bi-geo-alt text-[#2D0A1E] text-base"></i>
                        <div class="w-full">
                            <span class="block text-[9px] font-bold uppercase tracking-wider text-[#4B4348]">From / Origin</span>
                            <input type="text" name="origin" id="dash-origin" placeholder="From (e.g. Mumbai / BOM)" class="bg-transparent text-xs font-bold text-[#181216] outline-none w-full placeholder:text-[#7A7177]">
                        </div>
                    </div>
                    <div class="bg-white px-4 py-3 rounded-xl flex items-center gap-3 border border-[#E2DDD5] focus-within:border-[#2D0A1E] focus-within:ring-1 focus-within:ring-[#2D0A1E] transition-all">
                        <i class="bi bi-geo-fill text-[#2D0A1E] text-base"></i>
                        <div class="w-full">
                            <span class="block text-[9px] font-bold uppercase tracking-wider text-[#4B4348]">To / Destination</span>
                            <input type="text" name="destination" id="dash-destination" placeholder="Where to? (e.g. Delhi / DEL)" class="bg-transparent text-xs font-bold text-[#181216] outline-none w-full placeholder:text-[#7A7177]">
                        </div>
                    </div>
                    <div class="bg-white px-4 py-3 rounded-xl flex items-center gap-3 border border-[#E2DDD5] focus-within:border-[#2D0A1E] focus-within:ring-1 focus-within:ring-[#2D0A1E] transition-all">
                        <i class="bi bi-airplane-engines text-[#2D0A1E] text-base"></i>
                        <div class="w-full">
                            <span class="block text-[9px] font-bold uppercase tracking-wider text-[#4B4348]">Airline Partner</span>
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

                {{-- Dates, Passengers, Time & Search CTA --}}
                <div id="dash-dates-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-center">
                    <div class="bg-white px-4 py-2.5 rounded-xl flex flex-col border border-[#E2DDD5] focus-within:border-[#2D0A1E] focus-within:ring-1 focus-within:ring-[#2D0A1E] transition-all">
                        <span class="text-[9px] uppercase font-bold text-[#4B4348] tracking-wider mb-0.5">Departure Date</span>
                        <div class="flex items-center gap-2 w-full">
                            <i class="bi bi-calendar-event text-[#2D0A1E] text-xs"></i>
                            <input type="date" name="departure_date" id="dash-dep-date" class="bg-transparent text-xs font-bold text-[#181216] outline-none w-full cursor-pointer">
                        </div>
                    </div>

                    {{-- Return Date: Dynamically shown next to Departure Date when Round Trip is active --}}
                    <div id="dash-return-box" class="bg-white px-4 py-2.5 rounded-xl flex flex-col border border-[#E2DDD5] focus-within:border-[#2D0A1E] focus-within:ring-1 focus-within:ring-[#2D0A1E] transition-all hidden">
                        <span class="text-[9px] uppercase font-bold text-[#4B4348] tracking-wider mb-0.5">Return Date</span>
                        <div class="flex items-center gap-2 w-full">
                            <i class="bi bi-calendar-check text-[#2D0A1E] text-xs"></i>
                            <input type="date" name="return_date" id="dash-ret-date" class="bg-transparent text-xs font-bold text-[#181216] outline-none w-full cursor-pointer" disabled>
                        </div>
                    </div>

                    <div class="bg-white px-4 py-2.5 rounded-xl flex flex-col border border-[#E2DDD5] focus-within:border-[#2D0A1E] focus-within:ring-1 focus-within:ring-[#2D0A1E] transition-all">
                        <span class="text-[9px] uppercase font-bold text-[#4B4348] tracking-wider mb-0.5">Travellers &amp; Class</span>
                        <div class="flex items-center gap-2 w-full">
                            <i class="bi bi-people text-[#2D0A1E] text-xs"></i>
                            <select name="passengers_class" class="bg-transparent text-xs font-bold text-[#181216] outline-none w-full cursor-pointer">
                                <option value="1_economy">1 Passenger • Economy</option>
                                <option value="2_economy">2 Passengers • Economy</option>
                                <option value="1_business">1 Passenger • Business</option>
                                <option value="2_business">2 Passengers • Business</option>
                                <option value="1_first">1 Passenger • First Class</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="bg-[#DA291C] hover:bg-[#B91C1C] text-white rounded-xl text-xs font-bold uppercase tracking-wider shadow-md transition-all py-3.5 px-6 active:scale-95 flex items-center justify-center gap-2 cursor-pointer h-full">
                        <i class="bi bi-search"></i>
                        <span>Find Available Flights</span>
                    </button>
                </div>
            </div>

            {{-- MULTI-CITY CONTAINER --}}
            <div id="dash-multi-fields" class="space-y-3 hidden">
                <div id="dash-multi-segments" class="space-y-3">
                    {{-- Leg 1 --}}
                    <div class="dash-multi-row bg-[#F8F6F2] border border-[#E2DDD5] rounded-xl p-3.5 transition-all">
                        <div class="flex items-center justify-between mb-2">
                            <span class="flex items-center gap-1.5 text-xs font-bold text-[#2D0A1E]">
                                <i class="bi bi-airplane-engines text-xs text-[#C59B27]"></i>
                                <span class="dash-flight-num-text">Flight 1</span>
                            </span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <div class="bg-white px-3.5 py-2 rounded-xl flex items-center gap-2 border border-[#E2DDD5]">
                                <i class="bi bi-geo-alt text-[#2D0A1E] text-xs"></i>
                                <div class="w-full">
                                    <span class="block text-[8px] font-bold uppercase text-[#4B4348]">From</span>
                                    <input type="text" name="multi_origin[]" placeholder="City or Airport (e.g. Mumbai)" class="dash-multi-origin bg-transparent text-xs font-bold text-[#181216] outline-none w-full" disabled>
                                </div>
                            </div>
                            <div class="bg-white px-3.5 py-2 rounded-xl flex items-center gap-2 border border-[#E2DDD5]">
                                <i class="bi bi-geo-fill text-[#2D0A1E] text-xs"></i>
                                <div class="w-full">
                                    <span class="block text-[8px] font-bold uppercase text-[#4B4348]">To</span>
                                    <input type="text" name="multi_destination[]" placeholder="Where to? (e.g. Delhi)" class="dash-multi-dest bg-transparent text-xs font-bold text-[#181216] outline-none w-full" disabled>
                                </div>
                            </div>
                            <div class="bg-white px-3.5 py-2 rounded-xl flex items-center gap-2 border border-[#E2DDD5]">
                                <i class="bi bi-calendar-event text-[#2D0A1E] text-xs"></i>
                                <div class="w-full">
                                    <span class="block text-[8px] font-bold uppercase text-[#4B4348]">Departure Date</span>
                                    <input type="date" name="multi_departure_date[]" class="dash-multi-date bg-transparent text-xs font-bold text-[#181216] outline-none w-full cursor-pointer" disabled>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Leg 2 --}}
                    <div class="dash-multi-row bg-[#F8F6F2] border border-[#E2DDD5] rounded-xl p-3.5 transition-all">
                        <div class="flex items-center justify-between mb-2">
                            <span class="flex items-center gap-1.5 text-xs font-bold text-[#2D0A1E]">
                                <i class="bi bi-airplane-engines text-xs text-[#C59B27]"></i>
                                <span class="dash-flight-num-text">Flight 2</span>
                            </span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <div class="bg-white px-3.5 py-2 rounded-xl flex items-center gap-2 border border-[#E2DDD5]">
                                <i class="bi bi-geo-alt text-[#2D0A1E] text-xs"></i>
                                <div class="w-full">
                                    <span class="block text-[8px] font-bold uppercase text-[#4B4348]">From</span>
                                    <input type="text" name="multi_origin[]" placeholder="City or Airport (e.g. Delhi)" class="dash-multi-origin bg-transparent text-xs font-bold text-[#181216] outline-none w-full" disabled>
                                </div>
                            </div>
                            <div class="bg-white px-3.5 py-2 rounded-xl flex items-center gap-2 border border-[#E2DDD5]">
                                <i class="bi bi-geo-fill text-[#2D0A1E] text-xs"></i>
                                <div class="w-full">
                                    <span class="block text-[8px] font-bold uppercase text-[#4B4348]">To</span>
                                    <input type="text" name="multi_destination[]" placeholder="Where to? (e.g. Bengaluru)" class="dash-multi-dest bg-transparent text-xs font-bold text-[#181216] outline-none w-full" disabled>
                                </div>
                            </div>
                            <div class="bg-white px-3.5 py-2 rounded-xl flex items-center gap-2 border border-[#E2DDD5]">
                                <i class="bi bi-calendar-event text-[#2D0A1E] text-xs"></i>
                                <div class="w-full">
                                    <span class="block text-[8px] font-bold uppercase text-[#4B4348]">Departure Date</span>
                                    <input type="date" name="multi_departure_date[]" class="dash-multi-date bg-transparent text-xs font-bold text-[#181216] outline-none w-full cursor-pointer" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Multi-city Actions & Submit --}}
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-2">
                    <button type="button" onclick="addDashMultiSegment()" id="dash-add-flight-btn" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-[#2D0A1E] bg-[#2D0A1E]/8 hover:bg-[#2D0A1E]/15 border border-[#2D0A1E]/20 transition-all cursor-pointer">
                        <i class="bi bi-plus-circle text-xs text-[#C59B27]"></i> + Add Another City
                    </button>
                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        <span id="dash-flight-count-indicator" class="text-[9px] font-bold uppercase tracking-wider text-[#4B4348]">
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

    {{-- MAIN CONTENT GRID --}}
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <div class="lg:col-span-3 space-y-8">
            
            {{-- UPCOMING FLIGHT / FEATURED CARD --}}
            @if($upcomingBooking && $upcomingBooking->flight)
                <div class="bg-white p-6 sm:p-8 rounded-2xl border border-[#E2DDD5] border-l-4 border-l-[#2D0A1E] shadow-[0_1px_4px_rgba(24,18,22,0.04)] relative overflow-hidden">
                    <div class="flex justify-between items-center mb-5">
                        <span class="px-3 py-1 bg-[#2D0A1E]/8 text-[#2D0A1E] border border-[#2D0A1E]/15 rounded-full text-[9px] font-bold uppercase tracking-wider flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-[#DA291C]"></span> Next Scheduled Flight
                        </span>
                        <span class="text-xs font-mono font-bold text-[#4B4348]">PNR: <strong class="text-[#181216]">{{ $upcomingBooking->pnr_code }}</strong></span>
                    </div>

                    <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-[#2D0A1E] text-[#D4AF37] flex items-center justify-center text-xl shadow-sm">
                                <i class="bi bi-airplane-fill"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-[#181216] text-xl tracking-tight font-serif-luxury">{{ $upcomingBooking->flight->flight_number }}</h4>
                                <p class="text-[10px] text-[#4B4348] font-medium tracking-wide">Seat: <strong class="text-[#181216]">{{ $upcomingBooking->seat_number }}</strong> • {{ $upcomingBooking->class }} Class</p>
                            </div>
                        </div>

                        <div class="flex-1 flex items-center justify-between px-6 w-full text-center">
                            <div>
                                <p class="text-2xl font-bold text-[#181216] tracking-tight">{{ $upcomingBooking->flight->departureAirport->icao_code }}</p>
                                <p class="text-[10px] text-[#4B4348] font-medium">{{ $upcomingBooking->flight->departureAirport->city }}</p>
                                <p class="text-xs font-bold text-[#2D0A1E] mt-1">{{ \Carbon\Carbon::parse($upcomingBooking->flight->departure_time)->format('H:i, d M') }}</p>
                            </div>
                            <div class="flex-1 flex flex-col items-center px-4">
                                <div class="w-full h-px bg-[#E2DDD5] relative mb-1">
                                    <i class="bi bi-airplane-fill absolute -top-2.5 left-1/2 -translate-x-1/2 text-[#C59B27] text-xs"></i>
                                </div>
                                <span class="text-[8px] font-bold text-[#4B4348] uppercase tracking-wider">Confirmed</span>
                            </div>
                            <div>
                                <p class="text-2xl font-bold text-[#181216] tracking-tight">{{ $upcomingBooking->flight->arrivalAirport->icao_code }}</p>
                                <p class="text-[10px] text-[#4B4348] font-medium">{{ $upcomingBooking->flight->arrivalAirport->city }}</p>
                                <p class="text-xs font-bold text-[#4B4348] mt-1">{{ \Carbon\Carbon::parse($upcomingBooking->flight->arrival_time)->format('H:i, d M') }}</p>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-2 border-t md:border-t-0 md:border-l border-[#E2DDD5] pt-4 md:pt-0 md:pl-6 w-full md:w-auto">
                            <a href="{{ route('user.viewTicket', $upcomingBooking->id) }}" class="bg-[#DA291C] hover:bg-[#B91C1C] text-white px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider shadow-sm transition-all text-center">
                                View Ticket
                            </a>
                            <a href="{{ route('user.checkin') }}" class="bg-white hover:bg-[#F8F6F2] text-[#181216] border border-[#E2DDD5] px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition-all text-center">
                                Check-in
                            </a>
                        </div>
                    </div>
                </div>
            @elseif($featuredFlight)
                <div class="bg-white p-6 sm:p-8 rounded-2xl border border-[#E2DDD5] border-l-4 border-l-[#C59B27] shadow-[0_1px_4px_rgba(24,18,22,0.04)] flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-[#2D0A1E] text-[#D4AF37] flex items-center justify-center text-xl shadow-sm">
                            <i class="bi bi-airplane-fill"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-[#181216] text-xl tracking-tight font-serif-luxury">{{ $featuredFlight->flight_number }}</h4>
                            <p class="text-[10px] text-[#C59B27] font-bold uppercase tracking-wider">Featured Route</p>
                        </div>
                    </div>
                    <div class="flex-1 flex items-center justify-between px-6 w-full text-center">
                        <div>
                            <p class="text-xl font-bold text-[#181216]">{{ $featuredFlight->departureAirport->icao_code }}</p>
                            <p class="text-[10px] text-[#4B4348]">{{ \Carbon\Carbon::parse($featuredFlight->departure_time)->format('H:i') }}</p>
                        </div>
                        <div class="flex-1 flex flex-col items-center px-4">
                            <div class="w-full h-px bg-[#E2DDD5] relative mb-1">
                                <i class="bi bi-airplane-fill absolute -top-2.5 left-1/2 -translate-x-1/2 text-[#C59B27] text-xs"></i>
                            </div>
                            <span class="text-[8px] font-bold text-[#4B4348] uppercase tracking-wider">Direct Flight</span>
                        </div>
                        <div>
                            <p class="text-xl font-bold text-[#181216]">{{ $featuredFlight->arrivalAirport->icao_code }}</p>
                            <p class="text-[10px] text-[#4B4348]">{{ \Carbon\Carbon::parse($featuredFlight->arrival_time)->format('H:i') }}</p>
                        </div>
                    </div>
                    <div class="text-center md:text-right border-t md:border-t-0 md:border-l border-[#E2DDD5] pt-4 md:pt-0 md:pl-6">
                        <p class="text-2xl font-bold text-[#181216] mb-2 tracking-tight">₹{{ number_format($featuredFlight->price) }}</p>
                        <a href="{{ route('user.seatSelection', $featuredFlight->id) }}" class="inline-block bg-[#DA291C] hover:bg-[#B91C1C] text-white px-6 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider shadow-sm transition-all">
                            Book Route
                        </a>
                    </div>
                </div>
            @endif

            {{-- RECENT BOOKING HISTORY --}}
            <div id="history" class="bg-white rounded-2xl p-6 sm:p-8 border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)]">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-base font-bold text-[#181216] font-serif-luxury flex items-center gap-2">
                        <i class="bi bi-clock-history text-[#C59B27]"></i> Recent Passenger Bookings
                    </h3>
                    <a href="{{ route('User.history') }}" class="text-xs font-bold text-[#2D0A1E] hover:text-[#DA291C] uppercase tracking-wider transition">
                        View All History <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="overflow-x-auto custom-scrollbar">
                    <table class="w-full text-left text-xs font-medium">
                        <thead class="text-[9px] uppercase font-bold text-[#4B4348] tracking-wider bg-[#F8F6F2] border-b border-[#E2DDD5]">
                            <tr>
                                <th class="px-4 py-3.5 rounded-l-xl">Flight / Route</th>
                                <th class="px-4 py-3.5">PNR</th>
                                <th class="px-4 py-3.5 text-center">Status</th>
                                <th class="px-4 py-3.5 text-center">Check-In</th>
                                <th class="px-4 py-3.5 text-right">Fare</th>
                                <th class="px-4 py-3.5 text-right rounded-r-xl">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2DDD5]">
                            @forelse($recentBookings as $booking)
                            <tr class="hover:bg-[#F8F6F2] transition-colors">
                                <td class="px-4 py-4 text-[#181216]">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-[#2D0A1E]/8 text-[#2D0A1E] flex items-center justify-center flex-shrink-0">
                                            <i class="bi bi-airplane-fill text-xs"></i>
                                        </div>
                                        <div>
                                            <p class="font-bold uppercase text-xs text-[#181216]">
                                                {{ $booking->flight->departureAirport->icao_code }} 
                                                <i class="bi bi-arrow-right text-[#C59B27] mx-1"></i> 
                                                {{ $booking->flight->arrivalAirport->icao_code }}
                                            </p>
                                            <p class="text-[9px] text-[#4B4348] mt-0.5">
                                                Flight {{ $booking->flight->flight_number }} • Seat <strong class="text-[#181216]">{{ $booking->seat_number }}</strong> • {{ $booking->fare_tier ?? $booking->class }} • {{ \Carbon\Carbon::parse($booking->flight->departure_time)->format('d M, H:i') }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 font-mono text-xs font-bold text-[#2D0A1E]">
                                    {{ $booking->pnr_code }}
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <span class="{{ $booking->boarding_status === 'Cancelled' ? 'text-rose-700 bg-rose-50 border-rose-200' : 'text-emerald-800 bg-emerald-50 border-emerald-200' }} px-2.5 py-1 rounded-full text-[9px] font-bold uppercase tracking-wider border">
                                        {{ $booking->boarding_status ?? 'Confirmed' }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-center">
                                    @if($booking->boarding_status === 'Cancelled')
                                        <span class="text-[9px] text-[#7A7177] uppercase font-bold">Cancelled</span>
                                    @elseif(in_array(strtolower(str_replace('-', ' ', $booking->checkin_status ?? '')), ['checked in']))
                                        <span class="text-[9px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            ✓ Boarding Pass Ready
                                        </span>
                                    @else
                                        <form action="{{ route('user.checkin.process') }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="pnr_code" value="{{ $booking->pnr_code }}">
                                            <button type="submit" class="px-3 py-1 rounded-lg bg-[#2D0A1E] hover:bg-[#4A1030] text-[#D4AF37] text-[10px] font-bold uppercase tracking-wider transition shadow-sm cursor-pointer">
                                                Web Check-in
                                            </button>
                                        </form>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-right font-bold text-[#181216] text-xs">
                                    ₹{{ number_format($booking->price_paid) }}
                                </td>
                                <td class="px-4 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('user.viewTicket', $booking->id) }}" class="px-2.5 py-1 rounded-lg bg-white border border-[#E2DDD5] hover:border-[#DA291C] hover:text-[#DA291C] text-[#181216] text-[10px] font-bold uppercase tracking-wider transition shadow-sm">
                                            Boarding Pass
                                        </a>

                                        @if($booking->boarding_status !== 'Cancelled' && \Carbon\Carbon::parse($booking->flight->departure_time)->isFuture())
                                            <form action="{{ route('user.cancelBooking', $booking->id) }}" method="POST" onsubmit="return confirm('Cancel flight reservation for PNR {{ $booking->pnr_code }}? Applicable refund will be credited directly to your FlyEase Wallet.');">
                                                @csrf
                                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 hover:bg-rose-100 text-[10px] font-bold uppercase tracking-wider transition cursor-pointer">
                                                    Cancel
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-[#4B4348] italic text-xs">
                                    No travel bookings found. <a href="{{ route('User.book') }}" class="text-[#DA291C] font-semibold underline ml-1">Book your first flight</a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- AVAILABLE FLIGHT OFFERS --}}
            <div class="bg-white rounded-2xl p-6 sm:p-8 border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)]">
                <h3 class="text-base font-bold text-[#181216] font-serif-luxury mb-5 flex items-center gap-2">
                    <i class="bi bi-tag-fill text-[#C59B27]"></i> Curated Special Fares
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @forelse($availableOffers as $offer)
                    <div class="bg-[#FFFFFF] p-5 rounded-xl border border-[#E2DDD5] hover:border-[#C59B27] transition-all flex justify-between items-center shadow-sm">
                        <div>
                            <span class="text-[9px] font-bold uppercase tracking-wider text-[#C59B27] block">{{ $offer->aircraft->airline_name ?? 'FlyEase' }} • {{ $offer->flight_number }}</span>
                            <h4 class="text-base font-bold text-[#181216] mt-1 font-serif-luxury">
                                {{ $offer->departureAirport->city }} <i class="bi bi-arrow-right text-[#C59B27] text-xs mx-1"></i> {{ $offer->arrivalAirport->city }}
                            </h4>
                            <p class="text-[10px] text-[#4B4348] font-medium mt-1">
                                {{ \Carbon\Carbon::parse($offer->departure_time)->format('d M, H:i') }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-xl font-bold text-[#181216]">₹{{ number_format($offer->price) }}</p>
                            <a href="{{ route('user.seatSelection', $offer->id) }}" class="inline-block mt-2 bg-[#DA291C] hover:bg-[#B91C1C] text-white px-4 py-1.5 rounded-lg text-[10px] font-bold uppercase tracking-wider transition-all shadow-sm">
                                Select
                            </a>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-2 text-center py-6 text-[#7A7177] text-xs font-medium">
                        No active flight offers available right now.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- SIDEBAR: TRAVEL WALLET & QUICK SHORTCUTS --}}
        <div class="lg:col-span-1 space-y-6">
            {{-- Travel Wallet Executive Card: Royal Aubergine --}}
            <div id="wallet" class="rounded-2xl p-6 text-white shadow-lg relative overflow-hidden bg-gradient-to-br from-[#2D0A1E] to-[#4A1030] border border-[#D4AF37]/30">
                <div class="flex items-center justify-between mb-5">
                    <span class="text-[9px] font-bold uppercase tracking-widest text-[#D4AF37] flex items-center gap-1.5">
                        <i class="bi bi-wallet2"></i> Travel Wallet
                    </span>
                    <span class="text-[8px] font-bold bg-[#D4AF37]/20 text-[#D4AF37] px-2 py-0.5 rounded-full">Club Card</span>
                </div>

                <div class="space-y-4">
                    <div>
                        <p class="text-white/70 text-[9px] font-bold uppercase tracking-wider mb-1">Total Available Credits</p>
                        <h2 class="text-3xl font-bold tracking-tight text-white font-serif-luxury">
                            ₹{{ number_format($user->credits ?? 0, 0) }}
                        </h2>
                    </div>

                    <div class="bg-black/25 p-3.5 rounded-xl border border-white/10 flex justify-between items-center">
                        <div>
                            <p class="text-[8px] text-[#D4AF37] font-bold uppercase tracking-wider">Refund Ledger</p>
                            <p class="text-[10px] text-white/80">Automatic Deposit</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-bold text-white">₹{{ number_format($user->refund_balance ?? 0, 0) }}</p>
                            <span class="text-[7px] text-[#D4AF37] font-bold uppercase tracking-widest">Instant</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Quick Shortcuts Card --}}
            <div class="bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)]">
                <h4 class="text-xs font-bold text-[#181216] uppercase tracking-wider mb-4 pb-2 border-b border-[#E2DDD5]">Quick Services</h4>
                <div class="space-y-2">
                    <a href="{{ route('user.checkin') }}" class="w-full flex items-center justify-between p-3 rounded-xl bg-[#F8F6F2] hover:bg-[#2D0A1E] hover:text-white border border-[#E2DDD5] transition-all text-xs font-semibold text-[#181216] group">
                        <span class="flex items-center gap-2"><i class="bi bi-pass text-[#C59B27]"></i> Web Check-in</span>
                        <i class="bi bi-chevron-right text-[#7A7177] group-hover:text-white text-xs"></i>
                    </a>
                    <a href="{{ route('User.modifications') }}" class="w-full flex items-center justify-between p-3 rounded-xl bg-[#F8F6F2] hover:bg-[#2D0A1E] hover:text-white border border-[#E2DDD5] transition-all text-xs font-semibold text-[#181216] group">
                        <span class="flex items-center gap-2"><i class="bi bi-pencil-square text-[#C59B27]"></i> Modify Seat / Name</span>
                        <i class="bi bi-chevron-right text-[#7A7177] group-hover:text-white text-xs"></i>
                    </a>
                    <a href="{{ route('user.notifications') }}" class="w-full flex items-center justify-between p-3 rounded-xl bg-[#F8F6F2] hover:bg-[#2D0A1E] hover:text-white border border-[#E2DDD5] transition-all text-xs font-semibold text-[#181216] group">
                        <span class="flex items-center gap-2"><i class="bi bi-bell text-[#C59B27]"></i> Notifications Log</span>
                        <i class="bi bi-chevron-right text-[#7A7177] group-hover:text-white text-xs"></i>
                    </a>
                    <a href="{{ route('User.profile') }}" class="w-full flex items-center justify-between p-3 rounded-xl bg-[#F8F6F2] hover:bg-[#2D0A1E] hover:text-white border border-[#E2DDD5] transition-all text-xs font-semibold text-[#181216] group">
                        <span class="flex items-center gap-2"><i class="bi bi-person-badge text-[#C59B27]"></i> Profile &amp; Preferences</span>
                        <i class="bi bi-chevron-right text-[#7A7177] group-hover:text-white text-xs"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function switchDashboardTripType(type) {
    const hiddenType = document.getElementById('dash_trip_type');
    const returnBox = document.getElementById('dash-return-box');
    const returnInput = document.getElementById('dash-ret-date');
    const standardFields = document.getElementById('dash-standard-fields');
    const multiFields = document.getElementById('dash-multi-fields');
    const depInput = document.getElementById('dash-dep-date');

    if (hiddenType) hiddenType.value = type;

    // Update pill buttons style
    ['oneway', 'roundtrip', 'multi'].forEach(t => {
        const btn = document.getElementById('dash-tab-' + t);
        if (btn) {
            if (t === type) {
                btn.className = 'dash-trip-pill px-4 py-2 rounded-lg text-xs font-bold transition-all bg-[#2D0A1E] text-white shadow-sm flex items-center gap-1.5 cursor-pointer';
            } else {
                btn.className = 'dash-trip-pill px-4 py-2 rounded-lg text-xs font-bold transition-all text-[#181216] hover:bg-white flex items-center gap-1.5 cursor-pointer';
            }
        }
    });

    if (type === 'roundtrip') {
        if (standardFields) standardFields.classList.remove('hidden');
        if (multiFields) multiFields.classList.add('hidden');
        toggleDashMultiInputs(false);

        if (returnBox) returnBox.classList.remove('hidden');
        if (returnInput) {
            returnInput.disabled = false;
            returnInput.required = true;
            if (depInput && depInput.value) returnInput.min = depInput.value;
        }
    } else if (type === 'multi') {
        if (standardFields) standardFields.classList.add('hidden');
        if (multiFields) multiFields.classList.remove('hidden');
        toggleDashMultiInputs(true);

        if (returnBox) returnBox.classList.add('hidden');
        if (returnInput) {
            returnInput.disabled = true;
            returnInput.required = false;
        }
    } else {
        // oneway
        if (standardFields) standardFields.classList.remove('hidden');
        if (multiFields) multiFields.classList.add('hidden');
        toggleDashMultiInputs(false);

        if (returnBox) returnBox.classList.add('hidden');
        if (returnInput) {
            returnInput.disabled = true;
            returnInput.required = false;
            returnInput.value = '';
        }
    }
}

function toggleDashMultiInputs(enable) {
    document.querySelectorAll('.dash-multi-origin, .dash-multi-dest, .dash-multi-date').forEach(input => {
        input.disabled = !enable;
        if (enable && input.classList.contains('dash-multi-date')) {
            input.min = new Date().toISOString().split('T')[0];
        }
    });
}

function updateDashSegmentIndices() {
    const rows = document.querySelectorAll('#dash-multi-segments .dash-multi-row');
    const counter = document.getElementById('dash-flight-count-indicator');
    const addBtn = document.getElementById('dash-add-flight-btn');

    rows.forEach((row, idx) => {
        const text = row.querySelector('.dash-flight-num-text');
        if (text) text.textContent = 'Flight ' + (idx + 1);
        const remBtn = row.querySelector('.dash-remove-leg-btn');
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

function addDashMultiSegment() {
    const container = document.getElementById('dash-multi-segments');
    const rows = container.querySelectorAll('.dash-multi-row');
    if (rows.length >= 5) return;

    const newIdx = rows.length + 1;
    const today = new Date().toISOString().split('T')[0];

    const row = document.createElement('div');
    row.className = 'dash-multi-row bg-[#F8F6F2] border border-[#E2DDD5] rounded-xl p-3.5 transition-all';
    row.innerHTML = `
        <div class="flex items-center justify-between mb-2">
            <span class="flex items-center gap-1.5 text-xs font-bold text-[#2D0A1E]">
                <i class="bi bi-airplane-engines text-xs text-[#C59B27]"></i>
                <span class="dash-flight-num-text">Flight ${newIdx}</span>
            </span>
            <button type="button" onclick="removeDashSegment(this)" class="dash-remove-leg-btn text-rose-600 hover:text-rose-800 text-xs font-bold flex items-center gap-1 cursor-pointer">
                <i class="bi bi-trash3 text-xs"></i> Remove
            </button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <div class="bg-white px-3.5 py-2 rounded-xl flex items-center gap-2 border border-[#E2DDD5]">
                <i class="bi bi-geo-alt text-[#2D0A1E] text-xs"></i>
                <div class="w-full">
                    <span class="block text-[8px] font-bold uppercase text-[#4B4348]">From</span>
                    <input type="text" name="multi_origin[]" placeholder="City or Airport" class="dash-multi-origin bg-transparent text-xs font-bold text-[#181216] outline-none w-full" required>
                </div>
            </div>
            <div class="bg-white px-3.5 py-2 rounded-xl flex items-center gap-2 border border-[#E2DDD5]">
                <i class="bi bi-geo-fill text-[#2D0A1E] text-xs"></i>
                <div class="w-full">
                    <span class="block text-[8px] font-bold uppercase text-[#4B4348]">To</span>
                    <input type="text" name="multi_destination[]" placeholder="Where to?" class="dash-multi-dest bg-transparent text-xs font-bold text-[#181216] outline-none w-full" required>
                </div>
            </div>
            <div class="bg-white px-3.5 py-2 rounded-xl flex items-center gap-2 border border-[#E2DDD5]">
                <i class="bi bi-calendar-event text-[#2D0A1E] text-xs"></i>
                <div class="w-full">
                    <span class="block text-[8px] font-bold uppercase text-[#4B4348]">Departure Date</span>
                    <input type="date" name="multi_departure_date[]" min="${today}" class="dash-multi-date bg-transparent text-xs font-bold text-[#181216] outline-none w-full cursor-pointer" required>
                </div>
            </div>
        </div>
    `;
    container.appendChild(row);
    updateDashSegmentIndices();
}

function removeDashSegment(btn) {
    const row = btn.closest('.dash-multi-row');
    if (row) {
        row.remove();
        updateDashSegmentIndices();
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const today = new Date().toISOString().split('T')[0];
    const dep = document.getElementById('dash-dep-date');
    const ret = document.getElementById('dash-ret-date');

    if (dep) {
        dep.min = today;
        dep.addEventListener('change', () => {
            if (ret) {
                ret.min = dep.value || today;
                if (ret.value && ret.value < dep.value) ret.value = dep.value;
            }
        });
    }
    if (ret) ret.min = today;

    switchDashboardTripType('oneway');
});
</script>
@endsection