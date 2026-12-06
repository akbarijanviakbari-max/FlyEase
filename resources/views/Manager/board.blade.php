@extends('Layouts.manager')

@section('content')
<div class="max-w-7xl mx-auto space-y-6 animate-fadeIn">
    <!-- Header FIDS Panel -->
    <div class="bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-xs flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#2D0A1E]/8 text-[#2D0A1E] text-xs font-bold uppercase tracking-wider mb-2">
                <i class="bi bi-display text-[#B48A1E]"></i> FIDS Station Display Deck
            </div>
            <h1 class="text-2xl font-serif font-black text-[#181216] tracking-tight">International &amp; Domestic Departures</h1>
            <p class="text-xs text-[#4B4348] mt-1 font-medium">Terminal 01 • Real-time passenger gate and boarding announcements</p>
        </div>
        <div class="text-left sm:text-right bg-[#FAF8F5] px-4 py-2.5 rounded-xl border border-[#E2DDD5]">
            <p class="text-[#2D0A1E] font-mono text-2xl font-black" id="liveClock">00:00:00</p>
            <p class="text-[#7A7177] font-bold text-[10px] uppercase tracking-wider" id="liveDate"></p>
        </div>
    </div>

    <!-- Search Tool -->
    <div class="manager-card p-5">
        <form action="{{ route('manager.board') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
            <div class="relative flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by flight number (e.g. AI-204)..."
                    class="manager-input w-full font-mono uppercase font-bold">
            </div>
            <div class="w-full sm:w-56">
                <select name="status" class="manager-select w-full font-semibold">
                    <option value="">All Flight Statuses</option>
                    <option value="On Time" {{ request('status') == 'On Time' ? 'selected' : '' }}>On Time</option>
                    <option value="Delayed" {{ request('status') == 'Delayed' ? 'selected' : '' }}>Delayed</option>
                    <option value="Boarding" {{ request('status') == 'Boarding' ? 'selected' : '' }}>Boarding</option>
                    <option value="Departed" {{ request('status') == 'Departed' ? 'selected' : '' }}>Departed</option>
                    <option value="Cancelled" {{ request('status') == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <button type="submit" class="btn-aubergine px-6">
                <i class="bi bi-funnel"></i>
                <span>Filter Board</span>
            </button>
            @if(request('search') || request('status'))
            <a href="{{ route('manager.board') }}" class="btn-secondary px-4">
                Reset
            </a>
            @endif
        </form>
    </div>

    <!-- Board Display Container -->
    <div class="manager-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="manager-table">
                <thead>
                    <tr>
                        <th class="px-6 py-4 w-[15%]">Departure</th>
                        <th class="px-6 py-4 w-[15%]">Flight</th>
                        <th class="px-6 py-4 w-[25%]">Destination</th>
                        <th class="px-6 py-4 w-[15%] text-center">Gate / Terminal</th>
                        <th class="px-6 py-4 w-[30%]">Status &amp; Remarks</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFECE6]">
                    @forelse($flights as $f)
                    <tr class="hover:bg-[#FAF8F5] transition-colors">
                        <td class="px-6 py-5">
                            <span class="text-xl font-bold font-mono text-[#181216]">
                                {{ date('H:i', strtotime($f->departure_time)) }}
                            </span>
                            <span class="text-[10px] text-[#7A7177] font-mono block">{{ date('d M Y', strtotime($f->departure_time)) }}</span>
                        </td>

                        <td class="px-6 py-5">
                            <span class="text-[#2D0A1E] font-black font-mono tracking-wider text-base">
                                {{ $f->flight_number }} 
                            </span>
                            <span class="text-[10px] text-[#7A7177] block font-sans">{{ $f->aircraft->model ?? 'Airbus A320' }}</span>
                        </td>

                        <td class="px-6 py-5">
                            <span class="text-[#181216] font-bold text-sm block">
                               {{ $f->arrivalAirport->name ?? 'Hub ID: ' . $f->arrival_airport_id }}
                            </span>
                            <span class="text-[10px] text-[#4B4348] font-bold uppercase tracking-wider font-mono">
                                {{ $f->arrivalAirport->city ?? '' }} ({{ $f->arrivalAirport->icao_code ?? '--' }})
                            </span>
                        </td>

                        <td class="px-6 py-5 text-center">
                            <div class="inline-block bg-[#FAF8F5] border border-[#E2DDD5] px-3.5 py-1.5 rounded-xl">
                                <span class="text-[#181216] font-mono font-bold text-base block">{{ $f->gate ?? 'TBA' }}</span>
                                <span class="text-[9px] text-[#7A7177] block uppercase font-bold tracking-wider">Terminal {{ $f->terminal ?? 'T1' }}</span>
                            </div>
                        </td>

                        <td class="px-6 py-5">
                            <div class="flex flex-col gap-1.5">
                                @php
                                    $bBadge = match(strtolower($f->status ?? '')) {
                                        'on time', 'boarding', 'departed', 'arrived' => 'badge-success',
                                        'delayed' => 'badge-warning',
                                        'cancelled' => 'badge-danger',
                                        default => 'badge-info',
                                    };
                                @endphp
                                <span class="{{ $bBadge }}">
                                    ● {{ $f->status }}
                                </span>
                                
                                @if($f->delay_status)
                                    <p class="text-[#92400E] text-xs font-semibold">
                                        {{ $f->delay_status }}
                                    </p>
                                @elseif($f->alerts->isNotEmpty())
                                    <p class="text-[#4B4348] text-xs italic">
                                        "{{ $f->alerts->first()->message }}"
                                    </p>
                                @else
                                    <p class="text-[#7A7177] text-[11px] font-medium">Proceed to gate on announcement</p>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center text-[#7A7177] italic font-medium text-xs">No departures scheduled for today.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    setInterval(() => {
        const el = document.getElementById('liveClock');
        if (el) el.innerText = new Date().toLocaleTimeString('en-GB');
    }, 1000);

    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const dateEl = document.getElementById('liveDate');
    if (dateEl) dateEl.innerText = new Date().toLocaleDateString('en-US', options);
</script>
@endsection
