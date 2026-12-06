@extends('Layouts.user')

@section('content')
<div class="space-y-8 animate-fadeIn max-w-7xl mx-auto">
    
    {{-- Header & Search Recap --}}
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)] flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#2D0A1E]/8 text-[#2D0A1E] text-xs font-bold uppercase tracking-wider mb-2">
                <i class="bi bi-airplane-fill text-[#C59B27]"></i> Scheduled Flight Inventory
            </div>
            <h2 class="text-2xl sm:text-3xl font-bold text-[#181216] font-serif-luxury tracking-tight">
                Available Flights 
                @if(!empty($origin) || !empty($destination))
                    : {{ $origin ?: 'All Origins' }} <i class="bi bi-arrow-right text-[#C59B27] mx-1"></i> {{ $destination ?: 'All Destinations' }}
                @endif
            </h2>
            <p class="text-xs text-[#4B4348] mt-1 font-medium">
                Found {{ $flights->count() }} direct @if(isset($connectingJourneys) && $connectingJourneys->count() > 0) &amp; {{ $connectingJourneys->count() }} connecting @endif options with flexible fare tiers.
            </p>
        </div>
        <a href="{{ route('User.book') }}" class="px-5 py-2.5 rounded-xl border border-[#E2DDD5] hover:border-[#2D0A1E] bg-white text-[#181216] text-xs font-bold uppercase tracking-wider transition-all shadow-sm flex items-center gap-2">
            <i class="bi bi-sliders text-[#DA291C]"></i> Modify Search
        </a>
    </div>

    {{-- DIRECT FLIGHTS SECTION --}}
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h3 class="text-xs font-bold uppercase tracking-wider text-[#4B4348] flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-[#2D0A1E]"></span>
                Direct Non-Stop Flights ({{ $flights->count() }})
            </h3>
            <span class="text-xs text-[#4B4348] font-medium">All fares in Indian Rupees (₹)</span>
        </div>

        @forelse($flights as $flight)
            @php
                $dep = \Carbon\Carbon::parse($flight->departure_time);
                $arr = \Carbon\Carbon::parse($flight->arrival_time);
                $diffHours = (int) $dep->diffInHours($arr);
                $diffMins = (int) ($dep->diffInMinutes($arr) % 60);
                $durationStr = "{$diffHours}h {$diffMins}m";
                $basePrice = $flight->price;
                $availSeats = $flight->available_seats;
            @endphp

            <div class="bg-white rounded-2xl border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)] overflow-hidden transition-all hover:shadow-md">
                
                {{-- Flight Header Bar --}}
                <div class="bg-[#F8F6F2] p-6 border-b border-[#E2DDD5] flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="flex items-center gap-4 w-full md:w-auto">
                        <div class="w-12 h-12 rounded-xl bg-[#2D0A1E] text-[#D4AF37] flex items-center justify-center text-xl flex-shrink-0 shadow-sm">
                            <i class="bi bi-airplane-engines-fill"></i>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-sm text-[#181216]">{{ $flight->aircraft->airline_name ?? 'FlyEase' }}</span>
                                <span class="text-xs font-mono font-bold text-[#DA291C] bg-[#DA291C]/8 px-2 py-0.5 rounded">{{ $flight->flight_number }}</span>
                            </div>
                            <p class="text-[11px] text-[#4B4348] mt-0.5">
                                Aircraft: <span class="text-[#181216] font-semibold">{{ $flight->aircraft->model ?? 'Airbus A320neo' }}</span> • 
                                <span class="text-emerald-800 font-bold">{{ $availSeats }} seats available</span>
                            </p>
                        </div>
                    </div>

                    {{-- Flight Route Timeline --}}
                    <div class="flex-1 max-w-lg w-full flex items-center justify-between text-center px-4">
                        <div class="text-left">
                            <span class="text-2xl font-bold font-serif-luxury text-[#181216] tracking-tight block">
                                {{ $flight->departureAirport->icao_code }}
                            </span>
                            <span class="text-xs font-bold text-[#2D0A1E]">{{ $dep->format('h:i A') }}</span>
                            <span class="text-[10px] text-[#4B4348] block">{{ $flight->departureAirport->city }}</span>
                        </div>

                        <div class="flex-1 px-4 flex flex-col items-center">
                            <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider mb-1">{{ $durationStr }}</span>
                            <div class="w-full h-0.5 bg-[#E2DDD5] relative mb-1">
                                <i class="bi bi-airplane-fill absolute -top-2 left-1/2 -translate-x-1/2 text-[#C59B27] text-xs"></i>
                            </div>
                            <span class="text-[9px] font-bold text-[#DA291C] uppercase tracking-widest bg-[#DA291C]/8 px-2 py-0.5 rounded-full">Non-Stop</span>
                        </div>

                        <div class="text-right">
                            <span class="text-2xl font-bold font-serif-luxury text-[#181216] tracking-tight block">
                                {{ $flight->arrivalAirport->icao_code }}
                            </span>
                            <span class="text-xs font-bold text-[#2D0A1E]">{{ $arr->format('h:i A') }}</span>
                            <span class="text-[10px] text-[#4B4348] block">{{ $flight->arrivalAirport->city }}</span>
                        </div>
                    </div>
                </div>

                {{-- FlyEase Flexible Fare Tier Cards (Value, Classic, Flex) --}}
                <div class="p-6 sm:p-8 bg-white grid grid-cols-1 md:grid-cols-3 gap-6">
                    
                    {{-- 1. Value Tier --}}
                    <div class="rounded-xl border border-[#E2DDD5] p-5 flex flex-col justify-between hover:border-[#2D0A1E] transition-all bg-white relative">
                        <div>
                            <div class="flex justify-between items-center mb-3">
                                <span class="text-xs font-bold uppercase tracking-wider text-[#4B4348]">Value Fare</span>
                                <span class="text-[9px] font-bold uppercase tracking-wider px-2 py-0.5 bg-[#F8F6F2] text-[#2D0A1E] rounded-full border border-[#E2DDD5]">Standard</span>
                            </div>
                            <div class="mb-4">
                                <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider block">Total Fare</span>
                                <p class="text-2xl font-bold text-[#181216]">₹{{ number_format($basePrice) }}</p>
                            </div>
                            <ul class="space-y-2 text-xs text-[#4B4348] border-t border-[#E2DDD5] pt-3">
                                <li class="flex items-center gap-2">
                                    <i class="bi bi-check2 text-emerald-700 font-bold"></i>
                                    <span><strong>7 kg</strong> Hand Baggage</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="bi bi-check2 text-emerald-700 font-bold"></i>
                                    <span><strong>15 kg</strong> Check-in Baggage</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="bi bi-info-circle text-[#C59B27]"></i>
                                    <span>Seat Selection from ₹150</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="bi bi-info-circle text-[#7A7177]"></i>
                                    <span>Date Change fee applies</span>
                                </li>
                            </ul>
                        </div>
                        <div class="pt-5 mt-4 border-t border-[#E2DDD5]">
                            <a href="{{ route('user.seatSelection', ['id' => $flight->id, 'fare_tier' => 'Value']) }}" 
                               class="w-full py-3 rounded-xl bg-white hover:bg-[#2D0A1E] text-[#2D0A1E] hover:text-white border border-[#2D0A1E] text-xs font-bold uppercase tracking-wider transition-all block text-center shadow-sm">
                                Select Value
                            </a>
                        </div>
                    </div>

                    {{-- 2. Classic Tier --}}
                    <div class="rounded-xl border-2 border-[#C59B27] p-5 flex flex-col justify-between hover:shadow-md transition-all bg-white relative">
                        <div class="absolute -top-3 right-4 bg-[#C59B27] text-[#2D0A1E] text-[9px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full shadow-sm">
                            Extra Baggage
                        </div>
                        <div>
                            <div class="flex justify-between items-center mb-3">
                                <span class="text-xs font-bold uppercase tracking-wider text-[#2D0A1E]">Classic Fare</span>
                            </div>
                            <div class="mb-4">
                                <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider block">Total Fare</span>
                                <p class="text-2xl font-bold text-[#181216]">₹{{ number_format(round($basePrice * 1.25)) }}</p>
                            </div>
                            <ul class="space-y-2 text-xs text-[#4B4348] border-t border-[#E2DDD5] pt-3">
                                <li class="flex items-center gap-2">
                                    <i class="bi bi-check2 text-emerald-700 font-bold"></i>
                                    <span><strong>7 kg</strong> Hand Baggage</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="bi bi-check2 text-emerald-700 font-bold"></i>
                                    <span><strong>25 kg</strong> Check-in (+10kg free!)</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="bi bi-check2 text-emerald-700 font-bold"></i>
                                    <span><strong>1 Free</strong> Date Change</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="bi bi-check2 text-emerald-700 font-bold"></i>
                                    <span>Free Standard Seat selection</span>
                                </li>
                            </ul>
                        </div>
                        <div class="pt-5 mt-4 border-t border-[#E2DDD5]">
                            <a href="{{ route('user.seatSelection', ['id' => $flight->id, 'fare_tier' => 'Classic']) }}" 
                               class="w-full py-3 rounded-xl bg-[#2D0A1E] hover:bg-[#4A1030] text-white text-xs font-bold uppercase tracking-wider transition-all block text-center shadow-md">
                                Select Classic
                            </a>
                        </div>
                    </div>

                    {{-- 3. Flex / Business Tier --}}
                    <div class="rounded-xl border border-[#2D0A1E] p-5 flex flex-col justify-between hover:shadow-lg transition-all bg-white relative">
                        <div class="absolute -top-3 right-4 bg-[#DA291C] text-white text-[9px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full shadow-sm">
                            FlyEase Royal Flex
                        </div>
                        <div>
                            <div class="flex justify-between items-center mb-3">
                                <span class="text-xs font-bold uppercase tracking-wider text-[#2D0A1E]">Flex / Business</span>
                            </div>
                            <div class="mb-4">
                                <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider block">Total Fare</span>
                                <p class="text-2xl font-bold text-[#181216]">₹{{ number_format(round($basePrice * 1.75)) }}</p>
                            </div>
                            <ul class="space-y-2 text-xs text-[#4B4348] border-t border-[#E2DDD5] pt-3">
                                <li class="flex items-center gap-2">
                                    <i class="bi bi-check2 text-emerald-700 font-bold"></i>
                                    <span><strong>10 kg</strong> Hand + <strong>35 kg</strong> Check-in</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="bi bi-check2 text-emerald-700 font-bold"></i>
                                    <span><strong>Free Preferred &amp; Legroom Seat</strong></span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="bi bi-check2 text-emerald-700 font-bold"></i>
                                    <span><strong>Zero Fee</strong> Cancellation &amp; Changes</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="bi bi-stars text-[#C59B27]"></i>
                                    <span>Priority Boarding &amp; Dining Privileges</span>
                                </li>
                            </ul>
                        </div>
                        <div class="pt-5 mt-4 border-t border-[#E2DDD5]">
                            <a href="{{ route('user.seatSelection', ['id' => $flight->id, 'fare_tier' => 'Flex']) }}" 
                               class="w-full py-3 rounded-xl bg-[#DA291C] hover:bg-[#B91C1C] text-white text-xs font-bold uppercase tracking-wider transition-all block text-center shadow-md">
                                Select Flex
                            </a>
                        </div>
                    </div>

                </div>

            </div>
        @empty
            <div class="bg-white p-12 rounded-2xl border border-[#E2DDD5] text-center shadow-sm">
                <i class="bi bi-airplane text-4xl text-[#C59B27] mb-3 block"></i>
                <h4 class="text-lg font-bold text-[#181216] font-serif-luxury">No Direct Flights Matching Filters</h4>
                <p class="text-xs text-[#4B4348] mt-1">Try modifying your dates or search for another destination airport.</p>
                <a href="{{ route('User.book') }}" class="inline-block mt-5 px-6 py-2.5 rounded-xl bg-[#2D0A1E] text-white text-xs font-bold uppercase tracking-wider">
                    Browse All Scheduled Routes
                </a>
            </div>
        @endforelse
    </div>

    {{-- RETURN FLIGHTS SECTION (FOR ROUND TRIP) --}}
    @if(isset($tripType) && $tripType === 'roundtrip')
    <div class="space-y-6 pt-6 border-t border-[#E2DDD5]">
        <div class="flex items-center justify-between">
            <div>
                <span class="px-3 py-1 rounded-full bg-[#2D0A1E]/8 text-[#2D0A1E] text-[10px] font-bold uppercase tracking-wider">
                    <i class="bi bi-arrow-return-left text-[#C59B27]"></i> Return Journey
                </span>
                <h3 class="text-lg font-bold text-[#181216] font-serif-luxury mt-1 flex items-center gap-2">
                    Return Flights: {{ $destination ?: 'Destination' }} <i class="bi bi-arrow-right text-[#C59B27] mx-1"></i> {{ $origin ?: 'Origin' }} ({{ $returnFlights->count() }})
                </h3>
            </div>
            @if(!empty($returnDate))
                <span class="text-xs font-bold text-[#2D0A1E] bg-[#F8F6F2] px-3.5 py-1.5 rounded-full border border-[#E2DDD5]">
                    <i class="bi bi-calendar-check text-[#C59B27] mr-1"></i> {{ \Carbon\Carbon::parse($returnDate)->format('d M, Y') }}
                </span>
            @endif
        </div>

        @forelse($returnFlights as $flight)
            @php
                $dep = \Carbon\Carbon::parse($flight->departure_time);
                $arr = \Carbon\Carbon::parse($flight->arrival_time);
                $diffHours = (int) $dep->diffInHours($arr);
                $diffMins = (int) ($dep->diffInMinutes($arr) % 60);
                $durationStr = "{$diffHours}h {$diffMins}m";
                $basePrice = $flight->price;
                $availSeats = $flight->available_seats;
            @endphp

            <div class="bg-white rounded-2xl border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)] overflow-hidden transition-all hover:shadow-md">
                
                {{-- Flight Header Bar --}}
                <div class="bg-[#F8F6F2] p-6 border-b border-[#E2DDD5] flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="flex items-center gap-4 w-full md:w-auto">
                        <div class="w-12 h-12 rounded-xl bg-[#2D0A1E] text-[#D4AF37] flex items-center justify-center text-xl flex-shrink-0 shadow-sm">
                            <i class="bi bi-airplane-engines-fill"></i>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-sm text-[#181216]">{{ $flight->aircraft->airline_name ?? 'FlyEase' }}</span>
                                <span class="text-xs font-mono font-bold text-[#DA291C] bg-[#DA291C]/8 px-2 py-0.5 rounded">{{ $flight->flight_number }}</span>
                            </div>
                            <p class="text-[11px] text-[#4B4348] mt-0.5">
                                Aircraft: <span class="text-[#181216] font-semibold">{{ $flight->aircraft->model ?? 'Airbus A320neo' }}</span> • 
                                <span class="text-emerald-800 font-bold">{{ $availSeats }} seats available</span>
                            </p>
                        </div>
                    </div>

                    {{-- Flight Route Timeline --}}
                    <div class="flex-1 max-w-lg w-full flex items-center justify-between text-center px-4">
                        <div class="text-left">
                            <span class="text-2xl font-bold font-serif-luxury text-[#181216] tracking-tight block">
                                {{ $flight->departureAirport->icao_code }}
                            </span>
                            <span class="text-xs font-bold text-[#2D0A1E]">{{ $dep->format('h:i A') }}</span>
                            <span class="text-[10px] text-[#4B4348] block">{{ $flight->departureAirport->city }}</span>
                        </div>

                        <div class="flex-1 px-4 flex flex-col items-center">
                            <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider mb-1">{{ $durationStr }}</span>
                            <div class="w-full h-0.5 bg-[#E2DDD5] relative mb-1">
                                <i class="bi bi-airplane-fill absolute -top-2 left-1/2 -translate-x-1/2 text-[#C59B27] text-xs"></i>
                            </div>
                            <span class="text-[9px] font-bold text-[#DA291C] uppercase tracking-widest bg-[#DA291C]/8 px-2 py-0.5 rounded-full">Return Leg</span>
                        </div>

                        <div class="text-right">
                            <span class="text-2xl font-bold font-serif-luxury text-[#181216] tracking-tight block">
                                {{ $flight->arrivalAirport->icao_code }}
                            </span>
                            <span class="text-xs font-bold text-[#2D0A1E]">{{ $arr->format('h:i A') }}</span>
                            <span class="text-[10px] text-[#4B4348] block">{{ $flight->arrivalAirport->city }}</span>
                        </div>
                    </div>
                </div>

                {{-- FlyEase Flexible Fare Tier Cards (Value, Classic, Flex) --}}
                <div class="p-6 sm:p-8 bg-white grid grid-cols-1 md:grid-cols-3 gap-6">
                    
                    {{-- 1. Value Tier --}}
                    <div class="rounded-xl border border-[#E2DDD5] p-5 flex flex-col justify-between hover:border-[#2D0A1E] transition-all bg-white relative">
                        <div>
                            <div class="flex justify-between items-center mb-3">
                                <span class="text-xs font-bold uppercase tracking-wider text-[#4B4348]">Value Fare</span>
                                <span class="text-[9px] font-bold uppercase tracking-wider px-2 py-0.5 bg-[#F8F6F2] text-[#2D0A1E] rounded-full border border-[#E2DDD5]">Standard</span>
                            </div>
                            <div class="mb-4">
                                <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider block">Total Fare</span>
                                <p class="text-2xl font-bold text-[#181216]">₹{{ number_format($basePrice) }}</p>
                            </div>
                            <ul class="space-y-2 text-xs text-[#4B4348] border-t border-[#E2DDD5] pt-3">
                                <li class="flex items-center gap-2">
                                    <i class="bi bi-check2 text-emerald-700 font-bold"></i>
                                    <span><strong>7 kg</strong> Hand Baggage</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="bi bi-check2 text-emerald-700 font-bold"></i>
                                    <span><strong>15 kg</strong> Check-in Baggage</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="bi bi-info-circle text-[#C59B27]"></i>
                                    <span>Seat Selection from ₹150</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="bi bi-info-circle text-[#7A7177]"></i>
                                    <span>Date Change fee applies</span>
                                </li>
                            </ul>
                        </div>
                        <div class="pt-5 mt-4 border-t border-[#E2DDD5]">
                            <a href="{{ route('user.seatSelection', ['id' => $flight->id, 'fare_tier' => 'Value']) }}" 
                               class="w-full py-3 rounded-xl bg-white hover:bg-[#2D0A1E] text-[#2D0A1E] hover:text-white border border-[#2D0A1E] text-xs font-bold uppercase tracking-wider transition-all block text-center shadow-sm">
                                Select Return Value
                            </a>
                        </div>
                    </div>

                    {{-- 2. Classic Tier --}}
                    <div class="rounded-xl border-2 border-[#C59B27] p-5 flex flex-col justify-between hover:shadow-md transition-all bg-white relative">
                        <div class="absolute -top-3 right-4 bg-[#C59B27] text-[#2D0A1E] text-[9px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full shadow-sm">
                            Extra Baggage
                        </div>
                        <div>
                            <div class="flex justify-between items-center mb-3">
                                <span class="text-xs font-bold uppercase tracking-wider text-[#2D0A1E]">Classic Fare</span>
                            </div>
                            <div class="mb-4">
                                <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider block">Total Fare</span>
                                <p class="text-2xl font-bold text-[#181216]">₹{{ number_format(round($basePrice * 1.25)) }}</p>
                            </div>
                            <ul class="space-y-2 text-xs text-[#4B4348] border-t border-[#E2DDD5] pt-3">
                                <li class="flex items-center gap-2">
                                    <i class="bi bi-check2 text-emerald-700 font-bold"></i>
                                    <span><strong>7 kg</strong> Hand Baggage</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="bi bi-check2 text-emerald-700 font-bold"></i>
                                    <span><strong>25 kg</strong> Check-in (+10kg free!)</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="bi bi-check2 text-emerald-700 font-bold"></i>
                                    <span><strong>1 Free</strong> Date Change</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="bi bi-check2 text-emerald-700 font-bold"></i>
                                    <span>Free Standard Seat selection</span>
                                </li>
                            </ul>
                        </div>
                        <div class="pt-5 mt-4 border-t border-[#E2DDD5]">
                            <a href="{{ route('user.seatSelection', ['id' => $flight->id, 'fare_tier' => 'Classic']) }}" 
                               class="w-full py-3 rounded-xl bg-[#2D0A1E] hover:bg-[#4A1030] text-white text-xs font-bold uppercase tracking-wider transition-all block text-center shadow-md">
                                Select Return Classic
                            </a>
                        </div>
                    </div>

                    {{-- 3. Flex / Business Tier --}}
                    <div class="rounded-xl border border-[#2D0A1E] p-5 flex flex-col justify-between hover:shadow-lg transition-all bg-white relative">
                        <div class="absolute -top-3 right-4 bg-[#DA291C] text-white text-[9px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full shadow-sm">
                            FlyEase Royal Flex
                        </div>
                        <div>
                            <div class="flex justify-between items-center mb-3">
                                <span class="text-xs font-bold uppercase tracking-wider text-[#2D0A1E]">Flex / Business</span>
                            </div>
                            <div class="mb-4">
                                <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider block">Total Fare</span>
                                <p class="text-2xl font-bold text-[#181216]">₹{{ number_format(round($basePrice * 1.75)) }}</p>
                            </div>
                            <ul class="space-y-2 text-xs text-[#4B4348] border-t border-[#E2DDD5] pt-3">
                                <li class="flex items-center gap-2">
                                    <i class="bi bi-check2 text-emerald-700 font-bold"></i>
                                    <span><strong>10 kg</strong> Hand + <strong>35 kg</strong> Check-in</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="bi bi-check2 text-emerald-700 font-bold"></i>
                                    <span><strong>Free Preferred &amp; Legroom Seat</strong></span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="bi bi-check2 text-emerald-700 font-bold"></i>
                                    <span><strong>Zero Fee</strong> Cancellation &amp; Changes</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="bi bi-stars text-[#C59B27]"></i>
                                    <span>Priority Boarding &amp; Dining Privileges</span>
                                </li>
                            </ul>
                        </div>
                        <div class="pt-5 mt-4 border-t border-[#E2DDD5]">
                            <a href="{{ route('user.seatSelection', ['id' => $flight->id, 'fare_tier' => 'Flex']) }}" 
                               class="w-full py-3 rounded-xl bg-[#DA291C] hover:bg-[#B91C1C] text-white text-xs font-bold uppercase tracking-wider transition-all block text-center shadow-md">
                                Select Return Flex
                            </a>
                        </div>
                    </div>

                </div>

            </div>
        @empty
            <div class="bg-white p-8 rounded-2xl border border-[#E2DDD5] text-center shadow-sm">
                <i class="bi bi-arrow-return-left text-3xl text-[#C59B27] mb-2 block"></i>
                <h4 class="text-base font-bold text-[#181216] font-serif-luxury">No Direct Return Flights Found on Selected Date</h4>
                <p class="text-xs text-[#4B4348] mt-1">You may select your outbound flight above or modify your return date.</p>
            </div>
        @endforelse
    </div>
    @endif

    {{-- CONNECTING FLIGHTS SECTION (IF ANY) --}}
    @if(isset($connectingJourneys) && $connectingJourneys->count() > 0)
    <div class="space-y-6 pt-6">
        <h3 class="text-xs font-bold uppercase tracking-wider text-[#4B4348] flex items-center gap-2">
            <i class="bi bi-diagram-3-fill text-[#C59B27]"></i>
            Connecting 2-Leg Journeys (Single PNR Guaranteed)
        </h3>

        @foreach($connectingJourneys as $cj)
            @php
                $l1Dep = \Carbon\Carbon::parse($cj->leg1->departure_time);
                $l1Arr = \Carbon\Carbon::parse($cj->leg1->arrival_time);
                $l2Dep = \Carbon\Carbon::parse($cj->leg2->departure_time);
                $l2Arr = \Carbon\Carbon::parse($cj->leg2->arrival_time);
            @endphp
            <div class="bg-white rounded-2xl border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)] p-6 sm:p-8 space-y-6">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between pb-4 border-b border-[#E2DDD5] gap-4">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="px-3 py-1 rounded-full bg-[#C59B27]/20 border border-[#C59B27]/40 text-[#2D0A1E] text-[10px] font-bold uppercase tracking-wider">
                            2-Leg Journey
                        </span>
                        <span class="text-xs text-[#4B4348]">Layover: <strong class="text-[#181216]">{{ $cj->layover_duration }}</strong> at {{ $cj->layover_airport->city }}</span>
                        <span class="text-xs text-[#4B4348]">• Total Time: <strong class="text-[#181216]">{{ $cj->total_journey_time }}</strong></span>
                    </div>
                    <span class="text-xs font-bold text-emerald-800 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200">
                        {{ $cj->available_seats }} Seats Left
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="p-4 rounded-xl bg-[#F8F6F2] border border-[#E2DDD5]">
                        <span class="text-[10px] font-bold text-[#DA291C] uppercase tracking-wider block mb-1">Leg 1: {{ $cj->leg1->flight_number }}</span>
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-2xl font-bold font-serif-luxury text-[#181216]">{{ $cj->leg1->departureAirport->icao_code }}</p>
                                <p class="text-xs font-bold text-[#2D0A1E]">{{ $l1Dep->format('h:i A') }}</p>
                            </div>
                            <i class="bi bi-arrow-right text-[#C59B27] text-lg"></i>
                            <div class="text-right">
                                <p class="text-2xl font-bold font-serif-luxury text-[#181216]">{{ $cj->leg1->arrivalAirport->icao_code }}</p>
                                <p class="text-xs font-bold text-[#2D0A1E]">{{ $l1Arr->format('h:i A') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 rounded-xl bg-[#F8F6F2] border border-[#E2DDD5]">
                        <span class="text-[10px] font-bold text-[#DA291C] uppercase tracking-wider block mb-1">Leg 2: {{ $cj->leg2->flight_number }}</span>
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-2xl font-bold font-serif-luxury text-[#181216]">{{ $cj->leg2->departureAirport->icao_code }}</p>
                                <p class="text-xs font-bold text-[#2D0A1E]">{{ $l2Dep->format('h:i A') }}</p>
                            </div>
                            <i class="bi bi-arrow-right text-[#C59B27] text-lg"></i>
                            <div class="text-right">
                                <p class="text-2xl font-bold font-serif-luxury text-[#181216]">{{ $cj->leg2->arrivalAirport->icao_code }}</p>
                                <p class="text-xs font-bold text-[#2D0A1E]">{{ $l2Arr->format('h:i A') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row justify-between items-center pt-4 border-t border-[#E2DDD5] gap-4">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#4B4348]">Combined Journey Fare (Taxes Included)</span>
                        <p class="text-2xl font-bold text-[#181216]">₹{{ number_format($cj->total_fare) }}</p>
                    </div>
                    <a href="{{ route('booking.connectingSeats', ['leg1_id' => $cj->leg1->id, 'leg2_id' => $cj->leg2->id]) }}" 
                       class="px-8 py-3 rounded-xl bg-[#DA291C] hover:bg-[#B91C1C] text-white text-xs font-bold uppercase tracking-wider shadow-md transition-all">
                        Select Journey Seats
                    </a>
                </div>
            </div>
        @endforeach
    </div>
    @endif

</div>
@endsection