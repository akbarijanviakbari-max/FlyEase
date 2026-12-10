@extends('Layouts.admin')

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
            border: 1.5px solid #2D0A1E !important;
            margin-bottom: 24px !important;
            background: #FFFFFF !important;
            color: #181216 !important;
        }
        .print-dark-text {
            color: #181216 !important;
        }
        .print-sub-text {
            color: #4B4348 !important;
        }
        .print-border {
            border-color: #E2DDD5 !important;
        }
    }
</style>

<div class="space-y-6 animate-fadeIn max-w-5xl mx-auto printable-area pb-12">
    
    {{-- TOP ACTION BAR --}}
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 no-print bg-white p-5 rounded-2xl border border-[#E2DDD5] shadow-sm">
        <div>
            <a href="{{ route('admin.bookings') }}" class="text-xs text-[#2D0A1E] font-bold hover:text-[#DA291C] inline-flex items-center gap-1.5 transition-colors mb-1">
                <i class="bi bi-arrow-left"></i> Return to Manage Bookings
            </a>
            <h1 class="text-xl font-serif font-black text-[#181216] tracking-tight">Official E-Ticket & Boarding Pass</h1>
            <p class="text-xs text-[#4B4348]">FlyEase official passenger manifest coupon and verified IATA boarding credentials</p>
        </div>

        <div class="flex items-center gap-3">
            <button onclick="window.print()" class="bg-[#DA291C] hover:bg-[#B91C1C] text-white font-bold text-xs uppercase tracking-wider px-5 py-2.5 rounded-xl shadow-md transition-all flex items-center gap-2">
                <i class="bi bi-printer-fill text-sm"></i>
                <span>Print Official Pass</span>
            </button>
        </div>
    </div>

    @php
        $legs = [];
        $l1Dep = \Carbon\Carbon::parse($booking->flight->departure_time);
        $l1Arr = \Carbon\Carbon::parse($booking->flight->arrival_time);
        $l1DurationMins = $l1Dep->diffInMinutes($l1Arr);
        $l1DurationStr = floor($l1DurationMins / 60) . 'h ' . ($l1DurationMins % 60) . 'm';
        $l1Gate = $booking->flight->gate ?: ('Gate ' . chr(65 + ($booking->flight->id % 4)) . '-' . (str_pad(($booking->flight->id % 12) + 1, 2, '0', STR_PAD_LEFT)));
        
        $legs[] = [
            'title' => $booking->is_connecting ? 'Leg 1 of 2 • ' . $booking->flight->departureAirport->icao_code . ' → ' . $booking->flight->arrivalAirport->icao_code : 'Non-Stop Direct Flight',
            'flight' => $booking->flight,
            'seat' => $booking->seat_number,
            'gate' => $l1Gate,
            'dep_time' => $l1Dep,
            'arr_time' => $l1Arr,
            'duration' => $l1DurationStr,
            'baggage' => 'Cabin 7kg | Check-in ' . (strtolower($booking->class ?? '') == 'business' ? '30kg' : (strtolower($booking->class ?? '') == 'first' ? '40kg' : '15kg')),
            'leg_num' => 1
        ];

        if ($booking->is_connecting && $booking->secondFlight) {
            $l2Dep = \Carbon\Carbon::parse($booking->secondFlight->departure_time);
            $l2Arr = \Carbon\Carbon::parse($booking->secondFlight->arrival_time);
            $l2DurationMins = $l2Dep->diffInMinutes($l2Arr);
            $l2DurationStr = floor($l2DurationMins / 60) . 'h ' . ($l2DurationMins % 60) . 'm';
            $l2Gate = $booking->secondFlight->gate ?: ('Gate ' . chr(65 + ($booking->secondFlight->id % 4)) . '-' . (str_pad(($booking->secondFlight->id % 12) + 1, 2, '0', STR_PAD_LEFT)));

            $legs[] = [
                'title' => 'Leg 2 of 2 • ' . $booking->secondFlight->departureAirport->icao_code . ' → ' . $booking->secondFlight->arrivalAirport->icao_code,
                'flight' => $booking->secondFlight,
                'seat' => $booking->second_seat_number,
                'gate' => $l2Gate,
                'dep_time' => $l2Dep,
                'arr_time' => $l2Arr,
                'duration' => $l2DurationStr,
                'baggage' => 'Cabin 7kg | Check-in ' . (strtolower($booking->class ?? '') == 'business' ? '30kg' : (strtolower($booking->class ?? '') == 'first' ? '40kg' : '15kg')),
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
            $boardingTimeStr = $depTime->copy()->subMinutes(45)->format('H:i');
        @endphp

        <div class="boarding-pass-card bg-white border border-[#E2DDD5] rounded-3xl shadow-sm overflow-hidden text-[#181216] transition-all relative">
            
            {{-- TOP BRAND HEADER STRIP --}}
            <div class="bg-[#2D0A1E] text-white px-6 py-4 flex flex-wrap justify-between items-center gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-[#C59B27] to-[#F3E5AB] flex items-center justify-center text-[#2D0A1E] font-black text-xl shadow">
                        <i class="bi bi-airplane-fill"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-serif font-bold text-lg tracking-tight text-[#F8F6F2]">FLYEASE</span>
                            <span class="text-[10px] font-bold text-[#D4AF37] tracking-widest uppercase">Airways</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-white/10 text-white border border-white/20 ml-2">
                                {{ ucfirst($booking->class ?? 'Economy') }} Class
                            </span>
                        </div>
                        <p class="text-white/70 text-[11px] font-medium">
                            {{ $leg['title'] }}
                        </p>
                    </div>
                </div>

                <div class="text-right flex items-center gap-4">
                    <div class="text-right">
                        <span class="text-[10px] uppercase font-bold text-white/60 tracking-wider block">Booking Reference</span>
                        <span class="text-white font-mono font-bold text-base tracking-widest">{{ $booking->pnr_code }}</span>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-[#065F46]/30 text-[#A7F3D0] border border-[#065F46]/50">
                        {{ $booking->boarding_status ?? 'Confirmed' }}
                    </span>
                </div>
            </div>

            <div class="flex flex-col lg:flex-row items-stretch">
                
                {{-- LEFT / MAIN TICKET BODY --}}
                <div class="flex-1 p-6 md:p-8 flex flex-col justify-between relative">
                    
                    {{-- ROUTE & FLIGHT PATH SECTION --}}
                    <div class="py-4 flex flex-col md:flex-row items-center justify-between gap-6 border-b border-[#EFECE6]">
                        {{-- ORIGIN --}}
                        <div class="text-center md:text-left flex-1">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#7A7177] block mb-1">Origin / Departure</span>
                            <h2 class="text-4xl md:text-5xl font-black text-[#181216] tracking-tight font-mono">{{ $legFlight->departureAirport->icao_code }}</h2>
                            <p class="text-sm font-bold text-[#181216] mt-0.5">{{ $legFlight->departureAirport->city }}</p>
                            <p class="text-[11px] text-[#4B4348] truncate max-w-[220px]">{{ $legFlight->departureAirport->name }}</p>
                            <div class="mt-3 inline-flex items-center gap-2 bg-[#F7F5F0] border border-[#E2DDD5] px-3 py-1.5 rounded-xl">
                                <span class="text-[10px] font-bold uppercase text-[#4B4348]">Dept Time:</span>
                                <span class="text-sm font-mono font-bold text-[#181216]">{{ $depTime->format('H:i') }}</span>
                            </div>
                        </div>

                        {{-- FLIGHT PATH GRAPHIC --}}
                        <div class="flex-1 w-full md:w-auto px-4 flex flex-col items-center text-center py-2">
                            <div class="flex items-center gap-2 text-xs font-bold text-[#4B4348] mb-1">
                                <span class="text-[#2D0A1E] font-mono font-extrabold">{{ $legFlight->flight_number }}</span>
                                <span>•</span>
                                <span class="text-[#DA291C] font-semibold">{{ $durationStr }}</span>
                            </div>
                            <div class="w-full h-0.5 bg-[#E2DDD5] relative my-4">
                                <div class="absolute left-0 top-1/2 -translate-y-1/2 w-2 h-2 rounded-full bg-[#2D0A1E]"></div>
                                <i class="bi bi-airplane-fill absolute -top-2.5 left-1/2 -translate-x-1/2 text-[#DA291C] text-base transform rotate-90"></i>
                                <div class="absolute right-0 top-1/2 -translate-y-1/2 w-2 h-2 rounded-full bg-[#2D0A1E]"></div>
                            </div>
                            <span class="text-[11px] font-medium text-[#7A7177]">{{ $legFlight->aircraft->model ?? 'Airbus A321 Neo' }}</span>
                        </div>

                        {{-- DESTINATION --}}
                        <div class="text-center md:text-right flex-1">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#7A7177] block mb-1">Destination / Arrival</span>
                            <h2 class="text-4xl md:text-5xl font-black text-[#181216] tracking-tight font-mono">{{ $legFlight->arrivalAirport->icao_code }}</h2>
                            <p class="text-sm font-bold text-[#181216] mt-0.5">{{ $legFlight->arrivalAirport->city }}</p>
                            <p class="text-[11px] text-[#4B4348] truncate max-w-[220px] ml-auto">{{ $legFlight->arrivalAirport->name }}</p>
                            <div class="mt-3 inline-flex items-center gap-2 bg-[#F7F5F0] border border-[#E2DDD5] px-3 py-1.5 rounded-xl">
                                <span class="text-[10px] font-bold uppercase text-[#4B4348]">Arr Time:</span>
                                <span class="text-sm font-mono font-bold text-[#181216]">{{ $arrTime->format('H:i') }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- PASSENGER & BOARDING DETAILS GRID --}}
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 py-5 border-b border-[#EFECE6]">
                        <div class="bg-[#F7F5F0] p-3.5 rounded-xl border border-[#E2DDD5]">
                            <span class="text-[10px] font-bold uppercase text-[#7A7177] block mb-0.5">Passenger Name</span>
                            <p class="font-bold text-[#181216] text-xs truncate">{{ $booking->passenger_name }}</p>
                        </div>
                        <div class="bg-[#F7F5F0] p-3.5 rounded-xl border border-[#E2DDD5]">
                            <span class="text-[10px] font-bold uppercase text-[#7A7177] block mb-0.5">Departure Date</span>
                            <p class="font-mono font-bold text-[#181216] text-xs">{{ $depTime->format('d M Y') }}</p>
                        </div>
                        <div class="bg-[#FEF3C7] p-3.5 rounded-xl border border-[#FDE68A]">
                            <span class="text-[10px] font-bold uppercase text-[#92400E] block mb-0.5">Boarding Time</span>
                            <p class="font-mono font-black text-[#92400E] text-sm">{{ $boardingTimeStr }}</p>
                        </div>
                        <div class="bg-[#FEF2F2] p-3.5 rounded-xl border border-[#FECACA]">
                            <span class="text-[10px] font-bold uppercase text-[#991B1B] block mb-0.5">Gate / Seat</span>
                            <div class="flex items-center justify-between">
                                <span class="font-mono font-bold text-[#181216] text-xs">{{ $gateStr }}</span>
                                <span class="px-2 py-0.5 bg-[#DA291C] text-white font-mono font-black text-xs rounded">
                                    {{ $seatStr }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- BAGGAGE ALLOWANCE & BARCODE ROW --}}
                    <div class="pt-5 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="space-y-1 text-left w-full sm:w-auto">
                            <div class="flex items-center gap-2 text-xs text-[#4B4348]">
                                <i class="bi bi-bag-check-fill text-[#2D0A1E]"></i>
                                <span>Baggage: <strong class="text-[#181216] font-semibold">{{ $leg['baggage'] }}</strong></span>
                            </div>
                            <div class="flex items-center gap-2 text-xs text-[#4B4348]">
                                <i class="bi bi-upc text-[#DA291C]"></i>
                                <span>Ticket No: <strong class="text-[#181216] font-mono font-bold">{{ $booking->ticket_number ?? 'TK-' . rand(100000, 999999) }}</strong></span>
                            </div>
                        </div>

                        {{-- REALISTIC BARCODE & QR CODE --}}
                        <div class="flex items-center gap-4 bg-[#F7F5F0] p-3 rounded-2xl border border-[#E2DDD5] w-full sm:w-auto justify-center sm:justify-end">
                            <div class="flex flex-col items-center px-2">
                                <div class="h-9 bg-white px-2 py-1 rounded border border-[#E2DDD5] flex items-center gap-0.5">
                                    <div class="w-1 h-6 bg-[#181216]"></div>
                                    <div class="w-0.5 h-6 bg-[#181216]"></div>
                                    <div class="w-1.5 h-6 bg-[#181216]"></div>
                                    <div class="w-0.5 h-6 bg-[#181216]"></div>
                                    <div class="w-2 h-6 bg-[#181216]"></div>
                                    <div class="w-1 h-6 bg-[#181216]"></div>
                                    <div class="w-0.5 h-6 bg-[#181216]"></div>
                                    <div class="w-1.5 h-6 bg-[#181216]"></div>
                                    <div class="w-1 h-6 bg-[#181216]"></div>
                                    <div class="w-2 h-6 bg-[#181216]"></div>
                                    <div class="w-0.5 h-6 bg-[#181216]"></div>
                                    <div class="w-1.5 h-6 bg-[#181216]"></div>
                                    <div class="w-1 h-6 bg-[#181216]"></div>
                                    <div class="w-2 h-6 bg-[#181216]"></div>
                                    <div class="w-0.5 h-6 bg-[#181216]"></div>
                                    <div class="w-1 h-6 bg-[#181216]"></div>
                                </div>
                                <span class="text-[9px] font-mono text-[#7A7177] tracking-widest mt-1 uppercase">*{{ $booking->pnr_code }}-L{{ $leg['leg_num'] }}*</span>
                            </div>

                            <div class="bg-white p-1 rounded-lg border border-[#E2DDD5] flex-shrink-0">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data=FLYEASE-PNR-{{ $booking->pnr_code }}-LEG-{{ $leg['leg_num'] }}-SEAT-{{ $seatStr }}" alt="Gate QR" class="w-11 h-11">
                            </div>
                        </div>
                    </div>

                </div>

                {{-- PERFORATED TEAR-OFF DIVIDER --}}
                <div class="hidden lg:flex flex-col justify-between items-center relative w-0 border-r-2 border-dashed border-[#D4AF37]">
                    <div class="absolute -top-3.5 -left-3 w-6 h-6 bg-[#F7F5F0] border border-[#E2DDD5] rounded-full z-20 no-print"></div>
                    <div class="absolute -bottom-3.5 -left-3 w-6 h-6 bg-[#F7F5F0] border border-[#E2DDD5] rounded-full z-20 no-print"></div>
                </div>

                {{-- RIGHT / DETACHABLE PASSENGER STUB --}}
                <div class="w-full lg:w-72 bg-[#FAF8F5] p-6 flex flex-col justify-between border-t lg:border-t-0 lg:border-l border-[#E2DDD5] relative">
                    <div>
                        <div class="flex justify-between items-center pb-3 border-b border-[#E2DDD5]">
                            <div class="flex items-center gap-1.5">
                                <i class="bi bi-airplane-fill text-[#DA291C] text-xs"></i>
                                <span class="text-xs font-serif font-black tracking-tight text-[#181216]">FLYEASE</span>
                            </div>
                            <span class="text-[9px] font-bold uppercase tracking-wider text-[#7A7177]">Boarding Stub</span>
                        </div>

                        <div class="py-3 my-3 bg-white rounded-xl p-3 border border-[#E2DDD5] flex justify-between items-center text-center shadow-xs">
                            <div>
                                <span class="text-[8px] font-bold text-[#7A7177] uppercase block">From</span>
                                <span class="text-sm font-black font-mono text-[#181216]">{{ $legFlight->departureAirport->icao_code }}</span>
                            </div>
                            <i class="bi bi-arrow-right text-[#C59B27] text-xs"></i>
                            <div>
                                <span class="text-[8px] font-bold text-[#7A7177] uppercase block">To</span>
                                <span class="text-sm font-black font-mono text-[#181216]">{{ $legFlight->arrivalAirport->icao_code }}</span>
                            </div>
                        </div>

                        <div class="space-y-2.5 text-left text-xs">
                            <div>
                                <span class="text-[9px] font-bold uppercase text-[#7A7177] block">Passenger</span>
                                <p class="font-bold text-[#181216] uppercase truncate text-xs">{{ $booking->passenger_name }}</p>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <span class="text-[9px] font-bold uppercase text-[#7A7177] block">Flight</span>
                                    <p class="font-mono font-bold text-[#DA291C] text-xs">{{ $legFlight->flight_number }}</p>
                                </div>
                                <div>
                                    <span class="text-[9px] font-bold uppercase text-[#7A7177] block">Date</span>
                                    <p class="font-mono font-bold text-[#181216] text-[11px]">{{ $depTime->format('d M Y') }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <span class="text-[9px] font-bold uppercase text-[#7A7177] block">Gate</span>
                                    <p class="font-mono font-bold text-[#181216] text-xs">{{ $gateStr }}</p>
                                </div>
                                <div>
                                    <span class="text-[9px] font-bold uppercase text-[#7A7177] block">Boarding</span>
                                    <p class="font-mono font-bold text-[#92400E] text-xs">{{ $boardingTimeStr }}</p>
                                </div>
                            </div>

                            <div class="bg-[#FEF2F2] border border-[#FECACA] p-2.5 rounded-xl flex justify-between items-center mt-2">
                                <span class="text-[10px] font-bold uppercase text-[#991B1B]">Seat</span>
                                <span class="font-mono font-black text-[#DA291C] text-base">{{ $seatStr }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-[#E2DDD5] flex flex-col items-center">
                        <div class="bg-white p-1 rounded-lg border border-[#E2DDD5]">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=70x70&data=FLYEASE-STUB-{{ $booking->pnr_code }}-SEAT-{{ $seatStr }}" alt="Stub QR" class="w-12 h-12">
                        </div>
                        <span class="text-[10px] font-mono font-bold text-[#4B4348] mt-1.5 uppercase tracking-wider">PNR: {{ $booking->pnr_code }}</span>
                    </div>
                </div>

            </div>
        </div>
    @endforeach

</div>
@endsection
