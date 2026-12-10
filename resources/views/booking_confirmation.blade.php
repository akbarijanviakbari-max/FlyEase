<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation - {{ $booking->pnr_code }} | FlyEase</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --brand-plum: #2D0A1E;
            --brand-plum-deep: #230717;
            --brand-plum-mid: #4A1030;
            --brand-gold: #C59B27;
            --brand-gold-light: #D4AF37;
            --brand-crimson: #DA291C;
            --canvas-bg: #F8F6F2;
            --card-border: #E8E2D9;
            --text-heading: #1E1118;
            --text-muted: #64585E;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--canvas-bg);
            color: var(--text-heading);
        }
        .font-serif-luxury {
            font-family: 'Cinzel', serif;
            letter-spacing: 0.04em;
        }
        .eticket-card {
            background: #FFFFFF;
            border: 1px solid var(--card-border);
            box-shadow: 0 8px 30px rgba(45, 10, 30, 0.06);
        }
        .perforated-divider {
            background-image: radial-gradient(circle, #E8E2D9 3px, transparent 3.5px);
            background-size: 14px 10px;
            background-repeat: repeat-x;
            height: 10px;
        }
        @media print {
            body { background: #FFFFFF !important; color: #000000 !important; }
            .no-print { display: none !important; }
            .eticket-card { box-shadow: none !important; border: 1px solid #CCCCCC !important; }
            .print-text-dark { color: #000000 !important; }
            .bg-\[\#2D0A1E\] { background: #2D0A1E !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body class="min-h-screen py-8 px-4 md:px-8">
    <div class="max-w-4xl mx-auto space-y-6">
        
        {{-- Navigation Bar / Back button --}}
        <div class="flex items-center justify-between no-print pb-2">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-[#D4AF37] to-[#C59B27] flex items-center justify-center text-[#2D0A1E] shadow-sm">
                    <i class="bi bi-airplane-fill text-lg"></i>
                </div>
                <div class="flex flex-col leading-none">
                    <span class="font-serif-luxury text-xl font-bold tracking-widest text-[#2D0A1E]">
                        FLY<span class="text-[#D4AF37]">EASE</span>
                    </span>
                    <span class="text-[9px] uppercase tracking-[0.22em] text-[#64585E] font-medium">Maharaja Service</span>
                </div>
            </a>
            
            <div class="flex items-center gap-3">
                <button onclick="window.print()" class="px-4 py-2 rounded-xl bg-white border border-[#E8E2D9] hover:border-[#D4AF37] text-[#1E1118] text-xs font-bold uppercase tracking-wider flex items-center gap-2 transition-all shadow-sm">
                    <i class="bi bi-printer text-[#DA291C]"></i> Print E-Ticket
                </button>
                <a href="{{ route('home') }}" class="px-5 py-2 rounded-xl bg-[#2D0A1E] hover:bg-[#4A1030] text-white text-xs font-bold uppercase tracking-wider flex items-center gap-1.5 transition-all shadow-sm">
                    <i class="bi bi-house-door text-[#D4AF37]"></i> Home
                </a>
            </div>
        </div>

        {{-- Success Banner --}}
        <div class="eticket-card p-6 sm:p-8 rounded-3xl border-l-4 border-l-[#D4AF37] flex flex-col sm:flex-row items-center justify-between gap-5">
            <div class="flex items-center gap-4 text-center sm:text-left">
                <div class="w-14 h-14 rounded-2xl bg-[#2D0A1E]/5 border border-[#D4AF37]/40 flex items-center justify-center text-[#DA291C] text-2xl flex-shrink-0">
                    <i class="bi bi-check2-circle"></i>
                </div>
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-[0.25em] text-[#D4AF37] block">Official Flight Confirmation</span>
                    <h1 class="font-serif-luxury text-2xl sm:text-3xl font-bold text-[#1E1118] tracking-tight">Your Flight is Confirmed</h1>
                    <p class="text-xs text-[#64585E] mt-1">
                        E-ticket and tax invoice receipt dispatched to <strong class="text-[#1E1118]">{{ $booking->passenger_email }}</strong>
                    </p>
                </div>
            </div>
            
            <div class="text-center sm:text-right bg-[#FBF9F6] p-4 rounded-2xl border border-[#E8E2D9] flex-shrink-0">
                <span class="text-[10px] font-bold uppercase tracking-wider text-[#64585E] block mb-1">Booking Reference (PNR)</span>
                <span class="inline-block px-4 py-1.5 rounded-xl bg-[#2D0A1E] text-[#D4AF37] font-mono font-bold text-xl tracking-widest shadow-inner">
                    {{ $booking->pnr_code }}
                </span>
            </div>
        </div>

        {{-- Main E-Ticket Card --}}
        <div class="eticket-card rounded-3xl overflow-hidden">
            
            {{-- Ticket Header: Royal Aubergine Banner --}}
            <div class="p-6 md:p-8 bg-gradient-to-r from-[#230717] via-[#2D0A1E] to-[#4A1030] text-white flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-white/10 border border-[#D4AF37]/30 flex items-center justify-center text-[#D4AF37] text-2xl">
                        <i class="bi bi-airplane-engines-fill"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-[#D4AF37]">
                            {{ $booking->flight->aircraft->airline_name ?? 'FlyEase Airways' }}
                        </p>
                        <p class="text-sm font-semibold text-white/90">
                            Flight <span class="font-bold text-white">{{ $booking->flight->flight_number ?? 'FE-101' }}</span> • Aircraft: {{ $booking->flight->aircraft->model ?? 'Airbus A320neo' }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <span class="px-3.5 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-white/10 text-white border border-white/20">
                        {{ $booking->boarding_status }}
                    </span>
                    <span class="px-3.5 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#D4AF37] text-[#2D0A1E] font-extrabold shadow-sm">
                        {{ $booking->class }} Class
                    </span>
                </div>
            </div>

            {{-- Flight Route & Timing --}}
            <div class="p-6 md:p-8 bg-white border-b border-[#E8E2D9]">
                @php
                    $depTime = \Carbon\Carbon::parse($booking->flight->departure_time);
                    $arrTime = \Carbon\Carbon::parse($booking->flight->arrival_time);
                    $diffHours = (int) $depTime->diffInHours($arrTime);
                    $diffMins = (int) ($depTime->diffInMinutes($arrTime) % 60);
                @endphp
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-center">
                    
                    {{-- Origin --}}
                    <div class="text-left">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-[#DA291C] block mb-1">Departure</span>
                        <h2 class="font-serif-luxury text-4xl sm:text-5xl font-bold text-[#1E1118] tracking-tight">
                            {{ $booking->flight->departureAirport->icao_code ?? 'DEL' }}
                        </h2>
                        <p class="text-sm font-bold text-[#1E1118] mt-1">{{ $booking->flight->departureAirport->city ?? 'Delhi' }}</p>
                        <p class="text-xs text-[#64585E]">{{ $booking->flight->departureAirport->name ?? 'Indira Gandhi International Airport' }}</p>
                        <div class="mt-3 inline-block px-3 py-1.5 rounded-lg bg-[#F8F6F2] border border-[#E8E2D9] text-xs font-bold text-[#2D0A1E]">
                            <i class="bi bi-clock text-[#DA291C] mr-1"></i> {{ $depTime->format('h:i A, D, d M Y') }}
                        </div>
                    </div>

                    {{-- Center Duration & Flight Indicator --}}
                    <div class="text-center px-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#64585E] block">
                            {{ $diffHours }}h {{ $diffMins }}m Duration
                        </span>
                        
                        <div class="relative flex items-center justify-center my-4">
                            <div class="w-full h-0.5 bg-[#E8E2D9]"></div>
                            <div class="w-7 h-7 rounded-full bg-[#2D0A1E] text-white flex items-center justify-center text-xs absolute shadow-sm">
                                <i class="bi bi-airplane-fill rotate-90 text-[#D4AF37]"></i>
                            </div>
                        </div>

                        <span class="inline-block px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#F8F6F2] text-[#2D0A1E] border border-[#E8E2D9]">
                            Non-Stop Direct
                        </span>
                        
                        <div class="mt-3 text-xs text-[#64585E]">
                            Terminal: <strong class="text-[#1E1118]">{{ $booking->flight->terminal ?? 'T3' }}</strong> • Gate: <strong class="text-[#1E1118]">{{ $booking->flight->gate ?? 'G-12' }}</strong>
                        </div>
                    </div>

                    {{-- Destination --}}
                    <div class="text-left md:text-right">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-[#DA291C] block mb-1">Arrival</span>
                        <h2 class="font-serif-luxury text-4xl sm:text-5xl font-bold text-[#1E1118] tracking-tight">
                            {{ $booking->flight->arrivalAirport->icao_code ?? 'BOM' }}
                        </h2>
                        <p class="text-sm font-bold text-[#1E1118] mt-1">{{ $booking->flight->arrivalAirport->city ?? 'Mumbai' }}</p>
                        <p class="text-xs text-[#64585E]">{{ $booking->flight->arrivalAirport->name ?? 'Chhatrapati Shivaji Maharaj International' }}</p>
                        <div class="mt-3 inline-block px-3 py-1.5 rounded-lg bg-[#F8F6F2] border border-[#E8E2D9] text-xs font-bold text-[#2D0A1E]">
                            <i class="bi bi-clock text-[#DA291C] mr-1"></i> {{ $arrTime->format('h:i A, D, d M Y') }}
                        </div>
                    </div>

                </div>
            </div>

            {{-- Passenger & Booking Info Grid --}}
            <div class="p-6 md:p-8 grid grid-cols-2 sm:grid-cols-4 gap-6 bg-[#FBF9F6] border-b border-[#E8E2D9]">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#64585E] block mb-1">Passenger Name</span>
                    <p class="text-sm font-bold text-[#1E1118]">{{ $booking->passenger_name }}</p>
                    <p class="text-[11px] text-[#64585E] uppercase mt-0.5">{{ $booking->gender ?? 'Adult' }} • {{ $booking->nationality ?? 'Indian' }}</p>
                </div>
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#64585E] block mb-1">Assigned Seat</span>
                    <p class="text-2xl font-black text-[#2D0A1E] font-serif-luxury">{{ $booking->seat_number }}</p>
                    <p class="text-[11px] text-[#64585E] uppercase mt-0.5">Confirmed Seat</p>
                </div>
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#64585E] block mb-1">E-Ticket Number</span>
                    <p class="text-xs font-mono font-bold text-[#1E1118]">{{ $booking->ticket_number }}</p>
                    <span class="inline-block mt-1 text-[10px] font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                        Confirmed & Issued
                    </span>
                </div>
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#64585E] block mb-1">Fare Paid</span>
                    <p class="text-2xl font-bold text-[#1E1118]">₹{{ number_format($booking->price_paid, 2) }}</p>
                    <p class="text-[11px] text-[#64585E] uppercase mt-0.5">All Taxes Included</p>
                </div>
            </div>

            {{-- Perforated Boarding Pass Divider --}}
            <div class="perforated-divider bg-white"></div>

            {{-- Check-in & Barcode Section --}}
            <div class="p-6 md:p-8 bg-white flex flex-col md:flex-row items-center justify-between gap-6">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#2D0A1E]">Web Check-In Status:</span>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ in_array(strtolower(str_replace('-', ' ', $booking->checkin_status ?? '')), ['checked in']) ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-amber-100 text-amber-800 border border-amber-200' }}">
                            {{ $booking->checkin_status }}
                        </span>
                    </div>
                    <p class="text-xs text-[#64585E] max-w-lg leading-relaxed">
                        Please arrive at least 2 hours before scheduled domestic departure. Please carry a valid government-issued photo ID that matches the passenger name on this e-ticket.
                    </p>
                </div>

                {{-- QR Code / Barcode Block --}}
                <div class="flex items-center gap-4 bg-[#F8F6F2] p-4 rounded-2xl border border-[#E8E2D9] flex-shrink-0">
                    <div class="text-center font-mono">
                        <i class="bi bi-qr-code text-4xl text-[#2D0A1E] block"></i>
                        <span class="text-[9px] font-bold text-[#64585E] tracking-widest uppercase mt-1 block">{{ $booking->pnr_code }}</span>
                    </div>
                </div>
            </div>

        </div>

        {{-- Next Steps / Actions --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 no-print pt-2">
            <a href="{{ route('home') }}#checkin-tab" onclick="openHomeTab('checkin', '{{ $booking->pnr_code }}')" 
               class="eticket-card p-5 rounded-2xl hover:border-[#D4AF37] transition-all flex items-center gap-4 group">
                <div class="w-11 h-11 rounded-xl bg-[#2D0A1E]/5 border border-[#D4AF37]/30 flex items-center justify-center text-[#2D0A1E] text-xl group-hover:scale-105 transition-transform">
                    <i class="bi bi-pass"></i>
                </div>
                <div>
                    <h4 class="text-xs font-bold uppercase text-[#1E1118] tracking-wider">Web Check-In</h4>
                    <p class="text-[11px] text-[#64585E]">Initiate boarding pass with PNR</p>
                </div>
            </a>

            <a href="{{ route('home') }}#manage-tab" onclick="openHomeTab('manage', '{{ $booking->pnr_code }}')" 
               class="eticket-card p-5 rounded-2xl hover:border-[#D4AF37] transition-all flex items-center gap-4 group">
                <div class="w-11 h-11 rounded-xl bg-[#2D0A1E]/5 border border-[#D4AF37]/30 flex items-center justify-center text-[#DA291C] text-xl group-hover:scale-105 transition-transform">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <div>
                    <h4 class="text-xs font-bold uppercase text-[#1E1118] tracking-wider">Manage Booking</h4>
                    <p class="text-[11px] text-[#64585E]">View itinerary or modify meal & baggage</p>
                </div>
            </a>

            <a href="{{ route('home') }}" 
               class="eticket-card p-5 rounded-2xl hover:border-[#D4AF37] transition-all flex items-center gap-4 group">
                <div class="w-11 h-11 rounded-xl bg-[#2D0A1E]/5 border border-[#D4AF37]/30 flex items-center justify-center text-[#2D0A1E] text-xl group-hover:scale-105 transition-transform">
                    <i class="bi bi-search"></i>
                </div>
                <div>
                    <h4 class="text-xs font-bold uppercase text-[#1E1118] tracking-wider">Book Flights</h4>
                    <p class="text-[11px] text-[#64585E]">Explore additional routes & offers</p>
                </div>
            </a>
        </div>
    </div>

    <script>
        function openHomeTab(tab, pnr) {
            sessionStorage.setItem('flyease_active_tab', tab);
            sessionStorage.setItem('flyease_pnr', pnr);
            window.location.href = "{{ route('home') }}";
        }
    </script>
</body>
</html>
