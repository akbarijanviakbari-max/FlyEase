@extends('Layouts.manager')

@section('content')
<div class="space-y-6 animate-fadeIn max-w-7xl mx-auto">
    <!-- Header -->
    <div class="bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-xs flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#2D0A1E]/8 text-[#2D0A1E] text-xs font-bold uppercase tracking-wider mb-2">
                <i class="bi bi-people text-[#B48A1E]"></i> Ground Manifest Operations
            </div>
            <h1 class="text-2xl font-serif font-black text-[#181216] tracking-tight">Passenger Manifest &amp; Special Care</h1>
            <p class="text-xs text-[#4B4348] mt-1 font-medium">Station traveler roster, special assistance requirements, check-in records, and boarding clearances.</p>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="manager-card p-5">
        <form action="{{ route('manager.passengers') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 items-end">
            <!-- Search Name/PNR -->
            <div>
                <label class="text-[11px] font-bold text-[#4B4348] uppercase tracking-wider block mb-1">Search Passenger</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Passenger name or PNR..."
                    class="manager-input w-full uppercase font-bold">
            </div>

            <!-- Checkin Filter -->
            <div>
                <label class="text-[11px] font-bold text-[#4B4348] uppercase tracking-wider block mb-1">Check-in Status</label>
                <select name="checkin_filter" class="manager-select w-full font-semibold">
                    <option value="">All Check-in Statuses</option>
                    <option value="Awaiting" {{ request('checkin_filter') == 'Awaiting' ? 'selected' : '' }}>Awaiting Check-in</option>
                    <option value="Checked-in" {{ request('checkin_filter') == 'Checked-in' ? 'selected' : '' }}>Checked-in</option>
                </select>
            </div>

            <!-- Boarding Filter -->
            <div>
                <label class="text-[11px] font-bold text-[#4B4348] uppercase tracking-wider block mb-1">Boarding Status</label>
                <select name="boarding_filter" class="manager-select w-full font-semibold">
                    <option value="">All Boarding Statuses</option>
                    <option value="Awaiting" {{ request('boarding_filter') == 'Awaiting' ? 'selected' : '' }}>Awaiting Boarding</option>
                    <option value="Boarded" {{ request('boarding_filter') == 'Boarded' ? 'selected' : '' }}>Boarded</option>
                </select>
            </div>

            <!-- Action -->
            <div class="flex gap-2">
                <button type="submit" class="btn-aubergine flex-1">
                    <i class="bi bi-funnel"></i>
                    <span>Filter</span>
                </button>
                @if(request('search') || request('checkin_filter') || request('boarding_filter'))
                <a href="{{ route('manager.passengers') }}" class="btn-secondary px-3">
                    Reset
                </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Passengers Grid Table -->
    <div class="manager-card overflow-hidden">
        <div class="px-6 py-4 bg-[#FAF8F5] border-b border-[#EFECE6] flex items-center justify-between">
            <h2 class="text-xs font-bold text-[#181216] uppercase tracking-wider">Passenger Manifest Load</h2>
            <span class="text-xs font-semibold text-[#4B4348]">{{ $passengers->count() }} Records Monitored</span>
        </div>

        <div class="overflow-x-auto">
            <table class="manager-table">
                <thead>
                    <tr>
                        <th class="px-5 py-3.5">Passenger Details</th>
                        <th class="px-5 py-3.5">PNR Code</th>
                        <th class="px-5 py-3.5">Flight Routing</th>
                        <th class="px-5 py-3.5">Seat &amp; Class</th>
                        <th class="px-5 py-3.5 text-center">Special Care</th>
                        <th class="px-5 py-3.5">Check-In</th>
                        <th class="px-5 py-3.5">Boarding</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($passengers as $p)
                    <tr>
                        <!-- Passenger Details -->
                        <td class="px-5 py-4">
                            <span class="font-bold text-xs text-[#181216] block">{{ $p->passenger_name }}</span>
                            <span class="text-[10px] text-[#4B4348] block font-mono">{{ $p->passenger_email }}</span>
                        </td>
                        <!-- PNR -->
                        <td class="px-5 py-4 font-mono">
                            <span class="text-[#DA291C] font-black text-xs tracking-wider">{{ $p->pnr_code }}</span>
                        </td>
                        <!-- Flight Routing -->
                        <td class="px-5 py-4">
                            <span class="text-[#2D0A1E] font-bold font-mono text-xs block">{{ $p->flight->flight_number ?? '??' }}</span>
                            <span class="text-[10px] text-[#4B4348] block font-medium">{{ $p->flight->departureAirport->icao_code ?? '' }} → {{ $p->flight->arrivalAirport->icao_code ?? '' }}</span>
                        </td>
                        <!-- Seat & Class -->
                        <td class="px-5 py-4">
                            <span class="text-[#181216] font-bold font-mono text-xs block">Seat {{ $p->seat_number }}</span>
                            <span class="text-[10px] text-[#7A7177] block uppercase font-bold">{{ $p->class }} Class</span>
                        </td>
                        <!-- Special Assistance -->
                        <td class="px-5 py-4 text-center">
                            @if($p->special_assistance)
                                <span class="badge-danger text-[10px]">
                                    <i class="bi bi-heart-pulse"></i> {{ $p->special_assistance }}
                                </span>
                            @else
                                <span class="text-[#7A7177] text-xs font-medium">Standard</span>
                            @endif
                        </td>
                        <!-- Checkin Status -->
                        <td class="px-5 py-4">
                            @php
                                $chkBadge = match(strtolower($p->checkin_status ?? '')) {
                                    'checked-in' => 'badge-success',
                                    default => 'badge-warning',
                                };
                            @endphp
                            <span class="{{ $chkBadge }} text-[10px]">
                                {{ $p->checkin_status }}
                            </span>
                        </td>
                        <!-- Boarding Status -->
                        <td class="px-5 py-4">
                            @php
                                $brdBadge = match(strtolower($p->boarding_status ?? '')) {
                                    'boarded' => 'badge-success',
                                    default => 'badge-warning',
                                };
                            @endphp
                            <span class="{{ $brdBadge }} text-[10px]">
                                {{ $p->boarding_status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-[#7A7177] italic font-medium text-xs">No active passenger logs match parameters.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
