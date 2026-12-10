@extends('Layouts.manager')

@section('content')
<style>
    @media print {
        body * { visibility: hidden; background: transparent !important; color: #181216 !important; }
        #manifestPrintArea, #manifestPrintArea * { visibility: visible; }
        #manifestPrintArea { position: absolute; left: 0; top: 0; width: 100%; padding: 15px; }
        .no-print { display: none !important; }
        .print-only { display: block !important; }
        .manager-card { box-shadow: none !important; border: 1px solid #ccc !important; }
    }
    .print-only { display: none; }
</style>

<div class="space-y-6 animate-fadeIn max-w-7xl mx-auto">
    <!-- Header (No Print) -->
    <div class="bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-xs flex flex-col md:flex-row justify-between items-start md:items-center gap-4 no-print">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#2D0A1E]/8 text-[#2D0A1E] text-xs font-bold uppercase tracking-wider mb-2">
                <i class="bi bi-file-earmark-person text-[#B48A1E]"></i> ICAO Flight Dispatch Manifest
            </div>
            <h1 class="text-2xl font-serif font-black text-[#181216] tracking-tight">Passenger Manifest Registry</h1>
            <p class="text-xs text-[#4B4348] mt-1 font-medium">Export passenger loads, verify seat allocations, meal preferences, and generate ICAO-compliant gate manifests.</p>
        </div>
        @if($selectedFlight)
        <div class="flex items-center gap-2.5">
            <button onclick="window.print()" class="btn-aubergine text-xs">
                <i class="bi bi-printer"></i>
                <span>Print Official Manifest</span>
            </button>
            <a href="{{ request()->fullUrlWithQuery(['export' => 1]) }}" class="btn-secondary text-xs">
                <i class="bi bi-file-earmark-spreadsheet text-[#065F46]"></i>
                <span>Export GDS CSV</span>
            </a>
        </div>
        @endif
    </div>

    <!-- Selection Bar (No Print) -->
    <div class="manager-card p-5 no-print">
        <form action="{{ route('manager.manifest') }}" method="GET" class="flex flex-col md:flex-row flex-wrap gap-4 items-stretch md:items-center justify-between">
            <div class="flex flex-wrap gap-3 items-center flex-1">
                <div class="relative min-w-[280px]">
                    <i class="bi bi-airplane absolute left-3.5 top-1/2 -translate-y-1/2 text-[#B48A1E]"></i>
                    <select name="flight_id" onchange="this.form.submit()" class="manager-select w-full pl-9 font-semibold">
                        <option value="">-- Choose Flight to Load Manifest --</option>
                        @foreach($flights as $f)
                            <option value="{{ $f->id }}" {{ $selected_id == $f->id ? 'selected' : '' }}>
                                Flight {{ $f->flight_number }} ({{ $f->departureAirport->icao_code ?? 'DEP' }} → {{ $f->arrivalAirport->icao_code ?? 'ARR' }}) - {{ \Carbon\Carbon::parse($f->departure_time)->format('d M, H:i') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                @if($selectedFlight)
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Passenger or PNR..." 
                            class="manager-input text-xs uppercase font-medium">
                    </div>
                    
                    <select name="checkin_status" onchange="this.form.submit()" class="manager-select text-xs font-medium">
                        <option value="">All Check-In Status</option>
                        <option value="Awaiting" {{ request('checkin_status') == 'Awaiting' ? 'selected' : '' }}>Awaiting Check-in</option>
                        <option value="Checked-in" {{ request('checkin_status') == 'Checked-in' ? 'selected' : '' }}>Checked-in Only</option>
                    </select>

                    <button type="submit" class="btn-aubergine py-2 px-4 text-xs">
                        Filter
                    </button>
                    @if(request('search') || request('checkin_status'))
                        <a href="{{ route('manager.manifest', ['flight_id' => $selected_id]) }}" class="text-xs text-[#7A7177] hover:text-[#DA291C] font-semibold underline px-1">Reset</a>
                    @endif
                @endif
            </div>
        </form>
    </div>

    @if($selectedFlight)
    <!-- Main Print-ready Manifest Block -->
    <div id="manifestPrintArea" class="space-y-6">
        
        <!-- Official Airline Header -->
        <div class="bg-gradient-to-r from-[#2D0A1E] to-[#4A1030] text-white p-6 rounded-2xl border border-[#D4AF37]/30 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-white/10 border border-[#D4AF37]/30 flex items-center justify-center text-[#D4AF37] text-2xl font-bold font-serif-luxury">
                    FE
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold uppercase tracking-widest text-[#D4AF37]">FlyEase Operations Manifest</span>
                        <span class="text-[10px] bg-white/10 px-2 py-0.5 rounded text-white/80 uppercase font-mono">IATA Format</span>
                    </div>
                    <h2 class="text-2xl font-serif font-black tracking-tight text-[#F8F6F2]">Flight {{ $selectedFlight->flight_number }} Passenger Manifest</h2>
                    <p class="text-xs text-white/80 mt-0.5">
                        Route: <strong class="text-white">{{ $selectedFlight->departureAirport->name ?? $selectedFlight->departureAirport->icao_code }} ({{ $selectedFlight->departureAirport->icao_code ?? 'DEP' }})</strong> → 
                        <strong class="text-white">{{ $selectedFlight->arrivalAirport->name ?? $selectedFlight->arrivalAirport->icao_code }} ({{ $selectedFlight->arrivalAirport->icao_code ?? 'ARR' }})</strong>
                    </p>
                </div>
            </div>

            <div class="text-left md:text-right text-xs text-white/80 font-mono space-y-1">
                <div>DEPARTURE: <strong class="text-[#D4AF37]">{{ \Carbon\Carbon::parse($selectedFlight->departure_time)->format('d M Y, H:i') }} hrs</strong></div>
                <div>AIRCRAFT: <strong class="text-white">{{ $selectedFlight->aircraft->name ?? 'Airbus A320neo' }} ({{ $selectedFlight->aircraft->tail_id ?? 'VT-FEA' }})</strong></div>
                <div>GATE / TERMINAL: <strong class="text-white">Gate {{ $selectedFlight->gate ?? 'TBA' }} / T{{ $selectedFlight->terminal ?? '1' }}</strong></div>
            </div>
        </div>

        <!-- Flight Stats Summary Cards -->
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <!-- Capacity -->
            <div class="manager-card p-4">
                <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider block">Total Capacity</span>
                <h3 class="text-2xl font-black font-mono text-[#181216] mt-1">{{ $totalSeats }}</h3>
                <span class="text-[10px] text-[#7A7177] font-medium block uppercase mt-0.5">Airframe Seats</span>
            </div>

            <!-- Booked / Available -->
            <div class="manager-card p-4">
                <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider block">Booked / Available</span>
                <h3 class="text-2xl font-black font-mono text-[#181216] mt-1">{{ $bookedSeats }} <span class="text-xs text-[#7A7177] font-normal font-sans">/</span> {{ $availSeats }}</h3>
                @php $loadFactor = round(($bookedSeats / max(1, $totalSeats)) * 100); @endphp
                <span class="text-[10px] font-bold block uppercase mt-0.5 {{ $loadFactor >= 80 ? 'text-[#065F46]' : 'text-[#B48A1E]' }}">
                    Load Factor: {{ $loadFactor }}%
                </span>
            </div>

            <!-- Checked-in -->
            <div class="manager-card p-4">
                <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider block">Checked-in</span>
                <h3 class="text-2xl font-black font-mono text-[#065F46] mt-1">{{ $checkedInCount }}</h3>
                <span class="text-[10px] text-[#7A7177] font-medium block uppercase mt-0.5">Pending: {{ max(0, $bookedSeats - $checkedInCount) }} pax</span>
            </div>

            <!-- Boarded -->
            <div class="manager-card p-4">
                <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider block">Boarded</span>
                <h3 class="text-2xl font-black font-mono text-[#2D0A1E] mt-1">{{ $boardedCount }}</h3>
                <span class="text-[10px] text-[#7A7177] font-medium block uppercase mt-0.5">Boarded at Gate</span>
            </div>

            <!-- Baggage Pieces -->
            <div class="manager-card p-4">
                <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider block">Baggage Logged</span>
                @php
                    $allBagsCount = $bookings->sum(function($b) { return $b->baggages ? $b->baggages->count() : 0; });
                    $allBagsWeight = $bookings->sum(function($b) { return $b->baggages ? $b->baggages->sum('weight') : 0; });
                @endphp
                <h3 class="text-2xl font-black font-mono text-[#181216] mt-1">{{ $allBagsCount }} <span class="text-xs text-[#7A7177] font-sans font-normal">pcs</span></h3>
                <span class="text-[10px] text-[#7A7177] font-medium block uppercase mt-0.5">{{ $allBagsWeight }} kg gross</span>
            </div>
        </div>

        <!-- Passengers Registry Sheet Table -->
        <div class="manager-card overflow-hidden">
            <div class="p-5 border-b border-[#EFECE6] flex justify-between items-center bg-[#FAF8F5]">
                <div>
                    <h3 class="text-xs font-bold text-[#181216] uppercase tracking-wider">Manifest Passenger Roster</h3>
                    <p class="text-[11px] text-[#4B4348] mt-0.5">Showing {{ $bookings->count() }} manifested passengers</p>
                </div>
                <div class="text-[11px] text-[#7A7177] font-mono">
                    GENERATED: {{ now()->format('d M Y H:i') }} UTC
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="manager-table">
                    <thead>
                        <tr>
                            <th class="px-5 py-3.5">Seat</th>
                            <th class="px-5 py-3.5">Passenger Details</th>
                            <th class="px-5 py-3.5">PNR Reference</th>
                            <th class="px-5 py-3.5">Cabin &amp; Tier</th>
                            <th class="px-5 py-3.5">Meal &amp; Extras</th>
                            <th class="px-5 py-3.5">Check-In</th>
                            <th class="px-5 py-3.5">Boarding</th>
                            <th class="px-5 py-3.5">Baggage</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                        <tr>
                            <!-- Seat Number -->
                            <td class="px-5 py-3.5 font-mono font-bold text-xs text-[#2D0A1E]">
                                <span class="px-2 py-0.5 bg-[#FAF8F5] border border-[#E2DDD5] rounded font-mono font-black text-xs">
                                    {{ $booking->seat_number ?: 'TBA' }}
                                </span>
                            </td>
                            
                            <!-- Passenger Name & Contact -->
                            <td class="px-5 py-3.5">
                                <span class="font-bold text-[#181216] uppercase text-xs block">{{ $booking->passenger_name }}</span>
                                <span class="text-[10px] text-[#4B4348] font-mono block mt-0.5">{{ $booking->passenger_email }}</span>
                            </td>
                            
                            <!-- PNR Code -->
                            <td class="px-5 py-3.5 font-mono text-[#DA291C] font-bold tracking-wider uppercase text-xs">
                                {{ $booking->pnr_code }}
                            </td>
                            
                            <!-- Class & Fare Tier -->
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <span class="font-bold uppercase text-[10px] text-[#181216]">{{ $booking->class }}</span>
                                    @php
                                        $tier = strtolower($booking->fare_tier ?? 'classic');
                                    @endphp
                                    @if($tier === 'flex')
                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase bg-[#FEF3C7] text-[#92400E] border border-[#FDE68A]">Flex</span>
                                    @elseif($tier === 'value')
                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase bg-[#F7F5F0] text-[#4B4348] border border-[#E2DDD5]">Value</span>
                                    @else
                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase bg-[#2D0A1E]/8 text-[#2D0A1E] border border-[#2D0A1E]/15">Classic</span>
                                    @endif
                                </div>
                            </td>

                            <!-- Meal Preference & Extras -->
                            <td class="px-5 py-3.5">
                                <div class="text-[11px] font-medium text-[#181216]">
                                    @if($booking->meal_preference && $booking->meal_preference != 'Standard')
                                        <span class="inline-flex items-center gap-1 text-[#2D0A1E] font-semibold">
                                            <i class="bi bi-egg-fried text-[#B48A1E]"></i>
                                            {{ $booking->meal_preference }}
                                        </span>
                                    @else
                                        <span class="text-[#7A7177]">Standard</span>
                                    @endif
                                    @if($booking->extra_baggage && $booking->extra_baggage != '+0kg')
                                        <span class="block text-[10px] text-[#B48A1E] font-bold mt-0.5">
                                            <i class="bi bi-briefcase"></i> +{{ $booking->extra_baggage }}
                                        </span>
                                    @endif
                                </div>
                            </td>
                            
                            <!-- Check-in Status -->
                            <td class="px-5 py-3.5">
                                @if(in_array(strtolower(str_replace('-', ' ', $booking->checkin_status ?? '')), ['checked in']))
                                    <span class="badge-success text-[10px]">
                                        Checked-in
                                    </span>
                                @else
                                    <span class="badge-warning text-[10px]">
                                        Awaiting
                                    </span>
                                @endif
                            </td>
                            
                            <!-- Boarding Status -->
                            <td class="px-5 py-3.5">
                                @if($booking->boarding_status == 'Boarded')
                                    <span class="badge-success text-[10px]">
                                        Boarded
                                    </span>
                                @elseif($booking->boarding_status == 'Cancelled')
                                    <span class="badge-danger text-[10px]">
                                        Cancelled
                                    </span>
                                @else
                                    <span class="badge-info text-[10px]">
                                        Gate Open
                                    </span>
                                @endif
                            </td>
                            
                            <!-- Checked Baggage Load -->
                            <td class="px-5 py-3.5 font-mono text-xs">
                                @php
                                    $bags = $booking->baggages;
                                @endphp
                                @if($bags && $bags->isNotEmpty())
                                    <span class="bg-[#FAF8F5] text-[#2D0A1E] text-[10px] font-bold px-2 py-0.5 rounded border border-[#E2DDD5] uppercase tracking-wider inline-block">
                                        {{ $bags->count() }} pcs ({{ $bags->sum('weight') }} kg)
                                    </span>
                                @else
                                    <span class="text-[#7A7177] text-[11px] font-sans">Cabin Only</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-[#7A7177] italic font-medium text-xs">
                                No passenger records matched your manifest criteria for this flight.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Manifest Summary Footer -->
            <div class="p-6 border-t border-[#EFECE6] bg-[#FAF8F5] flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div class="text-xs text-[#4B4348]">
                    <p>Total Manifested Passengers: <strong class="text-[#181216]">{{ $bookings->count() }}</strong></p>
                    <p class="text-[10px] text-[#7A7177] mt-0.5">FlyEase Flight Dispatch Operations Manual Manifest</p>
                </div>
                <div class="flex gap-8 text-xs text-[#4B4348]">
                    <div class="text-center">
                        <div class="h-8 border-b border-[#D5CEC3] min-w-[140px] mb-1"></div>
                        <span class="text-[9px] uppercase tracking-wider font-bold">Duty Manager Signature</span>
                    </div>
                    <div class="text-center">
                        <div class="h-8 border-b border-[#D5CEC3] min-w-[140px] mb-1"></div>
                        <span class="text-[9px] uppercase tracking-wider font-bold">Flight Commander</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    <!-- No flight loaded splash instruction -->
    <div class="manager-card p-12 text-center text-[#4B4348] no-print">
        <div class="w-14 h-14 rounded-2xl bg-[#FAF8F5] border border-[#E2DDD5] flex items-center justify-center mx-auto mb-3 text-[#B48A1E] text-2xl">
            <i class="bi bi-airplane-engines"></i>
        </div>
        <h2 class="text-lg font-serif font-black text-[#181216]">No Flight Manifest Selected</h2>
        <p class="text-xs text-[#4B4348] max-w-md mx-auto mt-1 mb-4">
            Please choose an operational flight from the dropdown menu above to compile passenger manifest records, verify check-in loads, and print airline documentation.
        </p>
    </div>
    @endif
</div>
@endsection
