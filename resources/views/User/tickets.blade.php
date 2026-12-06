@extends('Layouts.user')

@section('content')
<style>
    @media print {
        @page {
            size: auto;
            margin: 8mm;
        }
        body {
            background: #FFFFFF !important;
            color: #181216 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        aside, nav, header, footer, .no-print {
            display: none !important;
        }
        main {
            padding: 0 !important;
            margin: 0 !important;
            width: 100% !important;
        }
        .printable-area {
            width: 100% !important;
            max-width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        .boarding-pass-card {
            page-break-inside: avoid !important;
            break-inside: avoid !important;
            box-shadow: none !important;
            border: 1px solid #E2DDD5 !important;
            margin-bottom: 20px !important;
        }
    }
</style>

<div class="space-y-6 animate-fadeIn max-w-5xl mx-auto printable-area pb-12 select-none">
    
    {{-- TOP ACTION BAR --}}
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 no-print bg-white p-4 sm:p-5 rounded-2xl border border-[#E2DDD5] shadow-sm">
        <a href="{{ route('User.dashboard') }}" class="text-[#4B4348] hover:text-[#2D0A1E] font-bold text-xs flex items-center gap-2 transition-all">
            <div class="w-8 h-8 rounded-xl bg-[#F8F6F2] border border-[#E2DDD5] flex items-center justify-center text-[#2D0A1E]">
                <i class="bi bi-arrow-left"></i>
            </div>
            <span>Return to User Dashboard</span>
        </a>

        <div class="flex items-center gap-3">
            <span class="text-xs text-emerald-800 font-bold hidden md:inline-block bg-emerald-50 px-3.5 py-1 rounded-full border border-emerald-200">
                <i class="bi bi-check-circle-fill mr-1"></i> E-Ticket Confirmed &amp; Issued
            </span>
            <button onclick="window.print()" class="bg-[#DA291C] hover:bg-[#B91C1C] text-white font-bold text-xs uppercase tracking-wider px-6 py-3 rounded-xl shadow-md transition-all flex items-center gap-2 cursor-pointer">
                <i class="bi bi-printer-fill"></i>
                <span>Download / Print E-Ticket</span>
            </button>
        </div>
    </div>

    @if(session('msg'))
        <div class="no-print bg-emerald-50 border border-emerald-200 p-4 rounded-2xl text-emerald-900 font-bold text-sm flex items-center gap-3 animate-fadeIn">
            <i class="bi bi-check-circle-fill text-emerald-600 text-lg"></i>
            <div>{{ session('msg') }}</div>
        </div>
    @endif

    {{-- CONNECTING FLIGHT ITINERARY BANNER (IF CONNECTING) --}}
    @if($booking->is_connecting)
        <div class="no-print bg-white border border-[#C59B27]/40 p-5 rounded-2xl flex flex-wrap items-center justify-between gap-4 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#2D0A1E] text-[#D4AF37] flex items-center justify-center font-bold text-lg shadow-sm">
                    <i class="bi bi-diagram-3-fill"></i>
                </div>
                <div>
                    <h4 class="text-[#181216] font-bold text-sm uppercase tracking-wide">Multi-Leg Connecting Journey</h4>
                    <p class="text-xs text-[#4B4348]">
                        Single PNR <strong class="text-[#2D0A1E] font-mono">{{ $booking->pnr_code }}</strong> • Total Travel Time: <strong class="text-[#181216]">{{ $booking->total_journey_time ?? 'N/A' }}</strong>
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2 bg-[#2D0A1E]/8 border border-[#2D0A1E]/15 px-4 py-1.5 rounded-full text-[#2D0A1E] text-xs font-bold">
                <i class="bi bi-clock-history text-[#C59B27]"></i>
                <span>Layover: {{ $booking->layover_duration ?? 'N/A' }} at {{ $booking->layoverAirport->city ?? $booking->flight->arrivalAirport->city }} ({{ $booking->flight->arrivalAirport->icao_code }})</span>
            </div>
        </div>
    @endif

    @php
        $legs = [];

        // Leg 1
        $l1Dep = \Carbon\Carbon::parse($booking->flight->departure_time);
        $l1Arr = \Carbon\Carbon::parse($booking->flight->arrival_time);
        $l1DurationMins = $l1Dep->diffInMinutes($l1Arr);
        $l1DurationStr = floor($l1DurationMins / 60) . 'h ' . ($l1DurationMins % 60) . 'm';
        $l1Gate = $booking->flight->gate ?: ('G-' . (str_pad(($booking->flight->id % 12) + 1, 2, '0', STR_PAD_LEFT)));
        
        $legs[] = [
            'title' => $booking->is_connecting ? 'LEG 1 OF 2: ' . $booking->flight->departureAirport->icao_code . ' → ' . $booking->flight->arrivalAirport->icao_code : 'DIRECT FLIGHT',
            'flight' => $booking->flight,
            'seat' => $booking->seat_number,
            'gate' => $l1Gate,
            'dep_time' => $l1Dep,
            'arr_time' => $l1Arr,
            'duration' => $l1DurationStr,
            'baggage' => 'Cabin 7kg | Check-in ' . ($booking->extra_baggage && $booking->extra_baggage !== '0kg' ? '+ ' . $booking->extra_baggage : '') . ' (Allowance Included)',
            'leg_num' => 1
        ];

        // Leg 2 if connecting
        if ($booking->is_connecting && $booking->secondFlight) {
            $l2Dep = \Carbon\Carbon::parse($booking->secondFlight->departure_time);
            $l2Arr = \Carbon\Carbon::parse($booking->secondFlight->arrival_time);
            $l2DurationMins = $l2Dep->diffInMinutes($l2Arr);
            $l2DurationStr = floor($l2DurationMins / 60) . 'h ' . ($l2DurationMins % 60) . 'm';
            $l2Gate = $booking->secondFlight->gate ?: ('G-' . (str_pad(($booking->secondFlight->id % 12) + 1, 2, '0', STR_PAD_LEFT)));

            $legs[] = [
                'title' => 'LEG 2 OF 2: ' . $booking->secondFlight->departureAirport->icao_code . ' → ' . $booking->secondFlight->arrivalAirport->icao_code,
                'flight' => $booking->secondFlight,
                'seat' => $booking->second_seat_number,
                'gate' => $l2Gate,
                'dep_time' => $l2Dep,
                'arr_time' => $l2Arr,
                'duration' => $l2DurationStr,
                'baggage' => 'Cabin 7kg | Check-in Included',
                'leg_num' => 2
            ];
        }
    @endphp

    @foreach($legs as $leg)
        @php
            $legFlight = $leg['flight'];
            $seatStr = $leg['seat'];
            $gateStr = $leg['gate'];
            $depTime = $leg['dep_time'];
            $arrTime = $leg['arr_time'];
            $durationStr = $leg['duration'];
            $boardingTimeStr = $depTime->copy()->subMinutes(45)->format('h:i A');
        @endphp

        <div class="boarding-pass-card bg-white border border-[#E2DDD5] rounded-2xl shadow-[0_1px_4px_rgba(24,18,22,0.04)] overflow-hidden relative text-[#181216]">
            
            <div class="flex flex-col lg:flex-row items-stretch">
                
                {{-- LEFT / MAIN TICKET SECTION --}}
                <div class="flex-1 p-6 sm:p-8 flex flex-col justify-between relative">
                    
                    {{-- TOP BRANDING & PNR HEADER --}}
                    <div class="flex flex-wrap justify-between items-center pb-5 border-b border-[#E2DDD5] gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-[#2D0A1E] flex items-center justify-center text-[#D4AF37] font-bold text-2xl shadow-sm">
                                <i class="bi bi-airplane-fill"></i>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="text-xl font-bold font-serif-luxury tracking-tight text-[#181216]">
                                        FLYEASE <span class="text-[#C59B27]">AIRWAYS</span>
                                    </h3>
                                    <span class="px-2.5 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wider bg-[#2D0A1E]/8 text-[#2D0A1E] border border-[#2D0A1E]/15">
                                        {{ $booking->fare_tier ?? $booking->class ?? 'Value' }} Class
                                    </span>
                                </div>
                                <p class="text-[10px] text-[#4B4348] font-bold uppercase tracking-wider mt-0.5">
                                    {{ $leg['title'] }}
                                </p>
                            </div>
                        </div>

                        <div class="text-right">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-50 border border-emerald-200 text-emerald-800">
                                <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
                                {{ $booking->boarding_status ?? 'Confirmed' }}
                            </span>
                            <p class="text-xs text-[#4B4348] font-mono mt-1 font-bold">
                                PNR: <span class="text-[#2D0A1E] font-bold text-base tracking-wider">{{ $booking->pnr_code }}</span>
                            </p>
                        </div>
                    </div>

                    {{-- ROUTE HEADER & FLIGHT PATH GRAPHIC --}}
                    <div class="py-6 flex flex-col md:flex-row items-center justify-between gap-4 border-b border-[#E2DDD5]">
                        {{-- DEPARTURE AIRPORT --}}
                        <div class="text-center md:text-left flex-1">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#DA291C] block mb-0.5">Origin / Departure</span>
                            <h2 class="text-4xl md:text-5xl font-bold font-serif-luxury text-[#181216] tracking-tight">{{ $legFlight->departureAirport->icao_code }}</h2>
                            <p class="text-[#181216] text-sm font-bold uppercase mt-0.5">{{ $legFlight->departureAirport->city }}</p>
                            <p class="text-[#4B4348] text-xs truncate max-w-[220px]">{{ $legFlight->departureAirport->name }}</p>
                            <div class="mt-2 inline-block bg-[#F8F6F2] border border-[#E2DDD5] px-3 py-1.5 rounded-xl">
                                <span class="text-[#4B4348] text-[9px] font-bold uppercase block leading-none">Dep Time</span>
                                <span class="text-[#2D0A1E] font-bold text-sm">{{ $depTime->format('h:i A') }}</span>
                            </div>
                        </div>

                        {{-- FLIGHT PATH GRAPHIC --}}
                        <div class="flex-1 w-full md:w-auto px-4 flex flex-col items-center text-center py-2">
                            <div class="flex items-center gap-2 text-xs font-bold text-[#4B4348] uppercase tracking-wider mb-1">
                                <span>FLIGHT {{ $legFlight->flight_number }}</span>
                                <span>•</span>
                                <span class="text-[#DA291C]">{{ $durationStr }}</span>
                            </div>
                            <div class="w-full h-0.5 bg-[#E2DDD5] relative my-3">
                                <i class="bi bi-airplane-fill absolute -top-2.5 left-1/2 -translate-x-1/2 text-[#C59B27] text-base transform rotate-90"></i>
                            </div>
                            <span class="text-[10px] font-semibold text-[#4B4348]">Aircraft: {{ $legFlight->aircraft->model ?? 'Airbus A320neo' }}</span>
                        </div>

                        {{-- ARRIVAL AIRPORT --}}
                        <div class="text-center md:text-right flex-1">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#DA291C] block mb-0.5">Destination / Arrival</span>
                            <h2 class="text-4xl md:text-5xl font-bold font-serif-luxury text-[#181216] tracking-tight">{{ $legFlight->arrivalAirport->icao_code }}</h2>
                            <p class="text-[#181216] text-sm font-bold uppercase mt-0.5">{{ $legFlight->arrivalAirport->city }}</p>
                            <p class="text-[#4B4348] text-xs truncate max-w-[220px] ml-auto">{{ $legFlight->arrivalAirport->name }}</p>
                            <div class="mt-2 inline-block bg-[#F8F6F2] border border-[#E2DDD5] px-3 py-1.5 rounded-xl">
                                <span class="text-[#4B4348] text-[9px] font-bold uppercase block leading-none">Arr Time</span>
                                <span class="text-[#2D0A1E] font-bold text-sm">{{ $arrTime->format('h:i A') }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- DETAILED FLIGHT METRICS GRID --}}
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 py-5 border-b border-[#E2DDD5]">
                        <div class="bg-[#F8F6F2] p-3.5 rounded-xl border border-[#E2DDD5]">
                            <span class="text-[9px] font-bold uppercase tracking-wider text-[#4B4348] block mb-0.5">Passenger Name</span>
                            <p class="text-[#181216] font-bold text-xs truncate">{{ $booking->passenger_name }}</p>
                            <p class="text-[10px] text-[#4B4348] uppercase">{{ $booking->meal_preference ?? 'Standard Meal' }}</p>
                        </div>
                        <div class="bg-[#F8F6F2] p-3.5 rounded-xl border border-[#E2DDD5]">
                            <span class="text-[9px] font-bold uppercase tracking-wider text-[#4B4348] block mb-0.5">Flight Date</span>
                            <p class="text-[#181216] font-bold text-xs font-mono">{{ $depTime->format('d M Y') }}</p>
                            <p class="text-[10px] text-emerald-800 font-bold uppercase">Terminal {{ $legFlight->terminal ?? 'T2' }}</p>
                        </div>
                        <div class="bg-white p-3.5 rounded-xl border border-[#C59B27]/40">
                            <span class="text-[9px] font-bold uppercase tracking-wider text-[#2D0A1E] block mb-0.5">Boarding Time</span>
                            <p class="text-[#2D0A1E] font-bold text-sm font-mono">{{ $boardingTimeStr }}</p>
                            <p class="text-[10px] text-[#4B4348]">Gate closes 20m before</p>
                        </div>
                        <div class="bg-[#2D0A1E]/8 p-3.5 rounded-xl border border-[#2D0A1E]/15">
                            <span class="text-[9px] font-bold uppercase tracking-wider text-[#2D0A1E] block mb-0.5">Gate &amp; Assigned Seat</span>
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-[#181216] font-mono">{{ $gateStr }}</span>
                                <span class="px-2.5 py-0.5 bg-[#2D0A1E] text-[#D4AF37] font-mono font-bold text-sm rounded-lg shadow-sm">{{ $seatStr }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- BAGGAGE & 1D BARCODE + 2D QR CODE FOOTER --}}
                    <div class="pt-5 flex flex-col md:flex-row items-center justify-between gap-4">
                        <div class="space-y-1 text-left w-full md:w-auto">
                            <div class="flex items-center gap-2">
                                <i class="bi bi-bag-check text-[#DA291C] text-sm"></i>
                                <span class="text-xs text-[#4B4348] font-medium">Baggage Allowance: <strong class="text-[#181216]">{{ $leg['baggage'] }}</strong></span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="bi bi-ticket-perforated text-[#C59B27] text-sm"></i>
                                <span class="text-xs text-[#4B4348] font-medium">E-Ticket No: <strong class="text-[#2D0A1E] font-mono font-bold">{{ $booking->ticket_number ?? 'TK-' . rand(100000, 999999) }}</strong></span>
                            </div>
                        </div>

                        {{-- BARCODE & QR CODE CONTAINER --}}
                        <div class="flex items-center gap-4 bg-[#F8F6F2] p-3 rounded-xl border border-[#E2DDD5] w-full md:w-auto justify-center md:justify-end">
                            <div class="flex flex-col items-center px-2">
                                <div class="h-9 bg-white px-2 py-1 rounded flex items-center gap-0.5 border border-[#E2DDD5]">
                                    <div class="w-1 h-6 bg-slate-900"></div>
                                    <div class="w-0.5 h-6 bg-slate-900"></div>
                                    <div class="w-1.5 h-6 bg-slate-900"></div>
                                    <div class="w-0.5 h-6 bg-slate-900"></div>
                                    <div class="w-2 h-6 bg-slate-900"></div>
                                    <div class="w-1 h-6 bg-slate-900"></div>
                                    <div class="w-0.5 h-6 bg-slate-900"></div>
                                    <div class="w-1.5 h-6 bg-slate-900"></div>
                                    <div class="w-2 h-6 bg-slate-900"></div>
                                    <div class="w-0.5 h-6 bg-slate-900"></div>
                                    <div class="w-1.5 h-6 bg-slate-900"></div>
                                    <div class="w-1 h-6 bg-slate-900"></div>
                                </div>
                                <span class="text-[8px] font-mono text-[#4B4348] tracking-widest mt-1 uppercase font-bold">*{{ $booking->pnr_code }}-L{{ $leg['leg_num'] }}*</span>
                            </div>

                            <div class="bg-white p-1 rounded-lg flex-shrink-0 border border-[#E2DDD5]">
                                <i class="bi bi-qr-code text-4xl text-[#2D0A1E]"></i>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- DETACHABLE BOARDING PASS STUB (FLYEASE SIGNATURE STUB) --}}
                <div class="w-full lg:w-72 bg-[#F8F6F2] p-6 sm:p-8 flex flex-col justify-between border-t lg:border-t-0 lg:border-l border-[#E2DDD5] relative">
                    <div>
                        <div class="flex justify-between items-center pb-3 border-b border-[#E2DDD5]">
                            <div class="flex items-center gap-1.5">
                                <i class="bi bi-airplane-fill text-[#DA291C] text-sm"></i>
                                <span class="font-serif-luxury font-bold text-xs tracking-tight text-[#2D0A1E]">FLYEASE</span>
                            </div>
                            <span class="text-[9px] font-bold uppercase tracking-wider text-[#D4AF37] bg-[#2D0A1E] px-2 py-0.5 rounded">BOARDING STUB</span>
                        </div>

                        <div class="py-3 my-3 bg-white rounded-xl p-3 border border-[#E2DDD5] flex justify-between items-center text-center">
                            <div>
                                <span class="text-[8px] font-bold text-[#4B4348] uppercase block">FROM</span>
                                <span class="text-lg font-bold font-serif-luxury text-[#181216]">{{ $legFlight->departureAirport->icao_code }}</span>
                            </div>
                            <i class="bi bi-arrow-right text-[#DA291C] text-sm"></i>
                            <div>
                                <span class="text-[8px] font-bold text-[#4B4348] uppercase block">TO</span>
                                <span class="text-lg font-bold font-serif-luxury text-[#181216]">{{ $legFlight->arrivalAirport->icao_code }}</span>
                            </div>
                        </div>

                        <div class="space-y-2 text-left text-xs">
                            <div>
                                <span class="text-[8px] font-bold uppercase text-[#4B4348] block">Passenger Name</span>
                                <p class="font-bold text-[#181216] uppercase truncate text-xs">{{ $booking->passenger_name }}</p>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <span class="text-[8px] font-bold uppercase text-[#4B4348] block">Flight</span>
                                    <p class="font-mono font-bold text-[#2D0A1E] text-xs">{{ $legFlight->flight_number }}</p>
                                </div>
                                <div>
                                    <span class="text-[8px] font-bold uppercase text-[#4B4348] block">Date</span>
                                    <p class="font-mono font-bold text-[#181216] text-[10px]">{{ $depTime->format('d M') }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <span class="text-[8px] font-bold uppercase text-[#4B4348] block">Gate</span>
                                    <p class="font-mono font-bold text-[#181216] text-xs">{{ $gateStr }}</p>
                                </div>
                                <div>
                                    <span class="text-[8px] font-bold uppercase text-[#4B4348] block">Boarding</span>
                                    <p class="font-mono font-bold text-[#DA291C] text-xs">{{ $boardingTimeStr }}</p>
                                </div>
                            </div>

                            <div class="bg-[#2D0A1E]/8 border border-[#2D0A1E]/15 p-2.5 rounded-xl flex justify-between items-center mt-3">
                                <span class="text-[9px] font-bold uppercase text-[#2D0A1E]">Assigned Seat</span>
                                <span class="font-mono font-bold text-[#2D0A1E] text-base">{{ $seatStr }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-[#E2DDD5] flex flex-col items-center">
                        <i class="bi bi-qr-code text-3xl text-[#2D0A1E]"></i>
                        <span class="text-[9px] font-mono font-bold text-[#4B4348] mt-1 uppercase tracking-wider">PNR: {{ $booking->pnr_code }}</span>
                    </div>
                </div>

            </div>
        </div>
    @endforeach

</div>
@endsection
