@extends('Layouts.admin')

@section('content')
<div class="space-y-6 animate-fadeIn">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-[#E2DDD5]">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-[#C59B27]"></span>
                <span class="text-[11px] font-bold tracking-wider text-[#C59B27] uppercase">Commercial Agent Terminal</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-bold font-serif-luxury text-[#181216]">Agent Booking Terminal</h2>
            <p class="text-xs text-[#4B4348] mt-0.5">Direct reservations terminal, VIP passenger ticketing, and inventory reservation</p>
        </div>
        <div class="badge-neutral flex items-center gap-2 self-start sm:self-auto">
            <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
            <span>GDS Live Agent Terminal</span>
        </div>
    </div>

    <!-- Booking Tool Card -->
    <div class="admin-card p-6 sm:p-8">
        <div class="pb-4 mb-6 border-b border-[#E2DDD5]">
            <h3 class="text-base font-bold text-[#181216]">Query Scheduled Flights</h3>
            <p class="text-xs text-[#4B4348]">Specify origin and destination sector, travel date, and preferred airline partner</p>
        </div>

        <form action="{{ route('admin.book.searchResults') }}" method="GET" class="space-y-5">
            <!-- Source & Destination Selection -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Departure Airport -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1.5">Origin Gateway (Departure) *</label>
                    <div class="flex items-center bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-3.5 py-2.5 focus-within:border-[#C59B27] focus-within:bg-white transition">
                        <i class="bi bi-geo-alt-fill text-[#2D0A1E] mr-2.5 text-sm"></i>
                        <select name="origin" required class="bg-transparent text-xs font-semibold text-[#181216] outline-none w-full cursor-pointer">
                            <option value="" disabled selected>-- Select Departure Airport --</option>
                            @foreach($airports as $ap)
                                <option value="{{ $ap->city }} ({{ $ap->icao_code }})">
                                    {{ $ap->city }} · {{ $ap->name }} ({{ $ap->icao_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Arrival Airport -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1.5">Destination Gateway (Arrival) *</label>
                    <div class="flex items-center bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-3.5 py-2.5 focus-within:border-[#C59B27] focus-within:bg-white transition">
                        <i class="bi bi-geo-fill text-[#C59B27] mr-2.5 text-sm"></i>
                        <select name="destination" required class="bg-transparent text-xs font-semibold text-[#181216] outline-none w-full cursor-pointer">
                            <option value="" disabled selected>-- Select Arrival Airport --</option>
                            @foreach($airports as $ap)
                                <option value="{{ $ap->city }} ({{ $ap->icao_code }})">
                                    {{ $ap->city }} · {{ $ap->name }} ({{ $ap->icao_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Carrier, Date, Action -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <!-- Carrier select -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1.5">Airline Carrier</label>
                    <div class="flex items-center bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-3.5 py-2.5 focus-within:border-[#C59B27] focus-within:bg-white transition">
                        <i class="bi bi-airplane-engines text-[#4B4348] mr-2.5 text-sm"></i>
                        <select name="carrier" class="bg-transparent text-xs font-medium text-[#181216] outline-none w-full cursor-pointer">
                            <option value="">All FlyEase Fleet</option>
                            <option value="FlyEase Premium">FlyEase Premium</option>
                            <option value="FlyEase Express">FlyEase Express</option>
                            <option value="FlyEase Air">FlyEase Air</option>
                            <option value="FlyEase Prime">FlyEase Prime</option>
                            <option value="FlyEase Global">FlyEase Global</option>
                        </select>
                    </div>
                </div>

                <!-- Departure date -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1.5">Departure Date *</label>
                    <div class="flex items-center bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-3.5 py-2.5 focus-within:border-[#C59B27] focus-within:bg-white transition">
                        <i class="bi bi-calendar-check text-[#4B4348] mr-2.5 text-sm"></i>
                        <input type="date" name="departure_date" required min="{{ date('Y-m-d') }}"
                               class="bg-transparent text-xs font-medium text-[#181216] outline-none w-full cursor-pointer">
                    </div>
                </div>

                <!-- Action Button -->
                <div class="flex items-end">
                    <button type="submit" class="btn-crimson w-full py-2.5 px-6 rounded-xl text-xs font-bold uppercase tracking-wider shadow flex items-center justify-center gap-2 cursor-pointer">
                        <span>Search Network Flights</span>
                        <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Active Schedules Grid (Preview) -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-bold text-[#181216]">Active Network Timetable (Today)</h3>
            <span class="text-xs text-[#4B4348]">Sample commercial departures</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse($flights->take(4) as $fl)
                <div class="admin-card p-5 flex justify-between items-center hover:border-[#C59B27] transition">
                    <div class="flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-[#2D0A1E]/10 text-[#2D0A1E] flex items-center justify-center text-lg border border-[#2D0A1E]/15">
                            <i class="bi bi-airplane-fill"></i>
                        </div>
                        <div>
                            <span class="text-[10px] text-[#C59B27] font-bold uppercase tracking-wider block">{{ $fl->aircraft->airline_name ?? 'FlyEase' }}</span>
                            <span class="text-sm font-bold text-[#181216]">{{ $fl->flight_number }}</span>
                            <p class="text-[11px] text-[#4B4348] mt-0.5">
                                {{ $fl->departureAirport->icao_code ?? 'DEP' }} → {{ $fl->arrivalAirport->icao_code ?? 'ARR' }}
                            </p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="text-sm font-bold font-mono text-[#181216] block">₹{{ number_format($fl->price) }}</span>
                        <span class="text-[10px] text-[#4B4348] font-mono">{{ \Carbon\Carbon::parse($fl->departure_time)->format('H:i') }} hrs</span>
                    </div>
                </div>
            @empty
                <div class="col-span-2 admin-card p-8 text-center text-xs text-[#4B4348]">
                    No departures currently active for today.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
