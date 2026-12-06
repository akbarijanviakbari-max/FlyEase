@extends('Layouts.manager')

@section('content')
<div class="space-y-6 animate-fadeIn max-w-7xl mx-auto">
    
    <!-- Header -->
    <div class="bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-xs flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#2D0A1E]/8 text-[#2D0A1E] text-xs font-bold uppercase tracking-wider mb-2">
                <i class="bi bi-broadcast text-[#DA291C]"></i> Live Flight Operations Deck
            </div>
            <h1 class="text-2xl font-serif font-black text-[#181216] tracking-tight">
                Flight Operations &amp; Status Control
            </h1>
            <p class="text-xs text-[#4B4348] mt-1 font-medium">
                Monitor live gate assignments, boarding phases, departure statuses, and passenger loads.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('manager.manifest') }}" class="btn-secondary">
                <i class="bi bi-file-earmark-person text-[#B48A1E]"></i>
                <span>View Flight Manifests</span>
            </a>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="manager-card p-5">
        <form action="{{ route('manager.operations') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 items-end">
            <div>
                <label class="text-[11px] font-bold text-[#4B4348] uppercase tracking-wider block mb-1">Flight Number</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="e.g. AI-101" 
                       class="manager-input w-full font-mono uppercase font-bold">
            </div>

            <div>
                <label class="text-[11px] font-bold text-[#4B4348] uppercase tracking-wider block mb-1">Departure Date</label>
                <input type="date" name="date" value="{{ request('date') }}"
                       class="manager-input w-full font-semibold">
            </div>

            <div>
                <label class="text-[11px] font-bold text-[#4B4348] uppercase tracking-wider block mb-1">Status Filter</label>
                <select name="status" class="manager-select w-full font-semibold">
                    <option value="">All Flight Statuses</option>
                    <option value="On Time" {{ request('status') == 'On Time' ? 'selected' : '' }}>On Time</option>
                    <option value="Delayed" {{ request('status') == 'Delayed' ? 'selected' : '' }}>Delayed</option>
                    <option value="Boarding" {{ request('status') == 'Boarding' ? 'selected' : '' }}>Boarding</option>
                    <option value="Departed" {{ request('status') == 'Departed' ? 'selected' : '' }}>Departed</option>
                    <option value="Arrived" {{ request('status') == 'Arrived' ? 'selected' : '' }}>Arrived</option>
                    <option value="Cancelled" {{ request('status') == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                    <option value="Scheduled" {{ request('status') == 'Scheduled' ? 'selected' : '' }}>Scheduled</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="btn-aubergine flex-1">
                    <i class="bi bi-funnel"></i>
                    <span>Filter Flights</span>
                </button>
                <a href="{{ route('manager.operations') }}" class="btn-secondary px-3">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Active Flights Deck -->
    <div class="manager-card overflow-hidden">
        <div class="px-6 py-4 border-b border-[#EFECE6] bg-[#FAF8F5] flex items-center justify-between">
            <h2 class="font-bold text-xs text-[#181216] uppercase tracking-wider flex items-center gap-2">
                <i class="bi bi-airplane text-[#2D0A1E]"></i> Active Operational Dispatch Deck
            </h2>
            <span class="text-xs font-semibold text-[#4B4348]">{{ $flights->count() }} Flights Monitored</span>
        </div>

        <div class="overflow-x-auto">
            <table class="manager-table">
                <thead>
                    <tr>
                        <th class="px-5 py-3.5">Flight</th>
                        <th class="px-5 py-3.5">Departure</th>
                        <th class="px-5 py-3.5">Arrival Hub</th>
                        <th class="px-5 py-3.5">Seating Load</th>
                        <th class="px-5 py-3.5">Gate / Terminal</th>
                        <th class="px-5 py-3.5">Boarding Phase</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($flights as $f)
                    <tr>
                        <td class="px-5 py-3.5">
                            <span class="font-mono font-bold text-xs text-[#2D0A1E] block">{{ $f->flight_number }}</span>
                            <span class="text-[10px] text-[#7A7177] block">{{ $f->aircraft->airline_name ?? 'FlyEase' }} ({{ $f->aircraft->model ?? 'A320' }})</span>
                        </td>
                        <td class="px-5 py-3.5 font-mono">
                            <span class="font-bold text-[#181216] block text-xs">{{ date('h:i A', strtotime($f->departure_time)) }}</span>
                            <span class="text-[10px] text-[#7A7177] block">{{ date('d M Y', strtotime($f->departure_time)) }}</span>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="font-bold font-mono text-[#181216] block text-xs">{{ $f->arrivalAirport->icao_code ?? '--' }}</span>
                            <span class="text-[11px] text-[#4B4348] block truncate max-w-[130px]">{{ $f->arrivalAirport->city ?? '' }}</span>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-1.5 font-bold text-xs text-[#181216]">
                                <span>{{ $f->bookings->count() }}</span>
                                <span class="text-[#7A7177]">/</span>
                                <span class="text-[#4B4348]">{{ $f->aircraft->capacity ?? 180 }}</span>
                            </div>
                            <div class="w-20 bg-[#E2DDD5] h-1.5 mt-1.5 rounded-full overflow-hidden">
                                <div class="bg-[#2D0A1E] h-full rounded-full" style="width: {{ min(100, (($f->bookings->count() / max(1, $f->aircraft->capacity ?? 180)) * 100)) }}%"></div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="font-bold text-[#181216] block text-xs">Gate {{ $f->gate ?? 'TBA' }}</span>
                            <span class="text-[10px] text-[#7A7177] block">Terminal {{ $f->terminal ?? 'T2' }}</span>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="text-xs font-semibold text-[#181216]">{{ $f->flight_boarding_status ?? 'Scheduled' }}</span>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex flex-col gap-1">
                                @php
                                    $stBadge = match(strtolower($f->status ?? '')) {
                                        'on time', 'boarding', 'departed', 'arrived' => 'badge-success',
                                        'delayed' => 'badge-warning',
                                        'cancelled' => 'badge-danger',
                                        default => 'badge-info',
                                    };
                                @endphp
                                <span class="{{ $stBadge }}">
                                    {{ $f->status }}
                                </span>
                                @if($f->delay_status)
                                    <span class="text-[10px] text-[#92400E] font-bold">{{ $f->delay_status }}</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <button onclick="openOpsModal({{ json_encode([
                                'id' => $f->id,
                                'flight_number' => $f->flight_number,
                                'gate' => $f->gate,
                                'terminal' => $f->terminal,
                                'status' => $f->status,
                                'flight_boarding_status' => $f->flight_boarding_status,
                                'delay_status' => $f->delay_status,
                                'operational_notes' => $f->operational_notes,
                                'departure_time' => date('Y-m-d\TH:i', strtotime($f->departure_time)),
                                'arrival_time' => date('Y-m-d\TH:i', strtotime($f->arrival_time)),
                            ]) }})" 
                                class="btn-secondary text-[11px] py-1.5 px-3">
                                Update Status
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-8 py-12 text-center text-[#7A7177] font-medium italic">No active flights matching filters found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Logistics Dispatch Console Modal -->
<div id="opsModal" class="fixed inset-0 bg-black/60 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-xl p-6 sm:p-8 rounded-2xl border border-[#E2DDD5] shadow-xl relative text-[#181216]">
        <button onclick="closeOpsModal()" class="absolute top-6 right-6 text-[#7A7177] hover:text-[#181216] text-lg transition cursor-pointer">✕</button>
        
        <div class="mb-5">
            <span class="text-[#B48A1E] text-[10px] font-bold uppercase tracking-wider block">Flight Dispatch Control</span>
            <h2 id="modalFlightNumber" class="text-xl font-serif font-black text-[#181216] tracking-tight mt-1">Flight Status Update</h2>
        </div>

        <form id="opsForm" method="POST" class="space-y-4">
            @csrf
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="text-xs font-bold text-[#181216] block mb-1">Departure Gate</label>
                    <input type="text" name="gate" id="formGate" placeholder="e.g. G-04"
                           class="manager-input w-full uppercase font-bold">
                </div>

                <div>
                    <label class="text-xs font-bold text-[#181216] block mb-1">Terminal</label>
                    <input type="text" name="terminal" id="formTerminal" placeholder="e.g. T2"
                           class="manager-input w-full uppercase font-bold">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="text-xs font-bold text-[#181216] block mb-1">Operational Status</label>
                    <select name="status" id="formStatus" class="manager-select w-full font-bold">
                        <option value="Scheduled">Scheduled</option>
                        <option value="On Time">On Time</option>
                        <option value="Delayed">Delayed</option>
                        <option value="Boarding">Boarding</option>
                        <option value="Departed">Departed</option>
                        <option value="Arrived">Arrived</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>

                <div>
                    <label class="text-xs font-bold text-[#181216] block mb-1">Boarding Phase</label>
                    <select name="flight_boarding_status" id="formBoardingStatus" class="manager-select w-full font-bold">
                        <option value="Scheduled">Scheduled</option>
                        <option value="Awaiting Checkin">Awaiting Checkin</option>
                        <option value="Gate Open">Gate Open</option>
                        <option value="Boarding Started">Boarding Started</option>
                        <option value="Final Call">Final Call</option>
                        <option value="Boarding Closed">Boarding Closed</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="text-xs font-bold text-[#181216] block mb-1">Delay Notice (If Delayed)</label>
                <input type="text" name="delay_status" id="formDelay" placeholder="e.g. 30 Mins Due to Weather"
                       class="manager-input w-full">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="text-xs font-bold text-[#181216] block mb-1">Departure Date &amp; Time</label>
                    <input type="datetime-local" name="departure_time" id="formDepTime" required
                           class="manager-input w-full">
                </div>
                <div>
                    <label class="text-xs font-bold text-[#181216] block mb-1">Arrival Date &amp; Time</label>
                    <input type="datetime-local" name="arrival_time" id="formArrTime" required
                           class="manager-input w-full">
                </div>
            </div>

            <div class="pt-4 border-t border-[#EFECE6] flex justify-end gap-3">
                <button type="button" onclick="closeOpsModal()" class="btn-secondary">
                    Cancel
                </button>
                <button type="submit" class="btn-crimson">
                    Commit Status Update
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openOpsModal(flight) {
    document.getElementById('modalFlightNumber').innerText = 'Flight ' + flight.flight_number;
    document.getElementById('opsForm').action = '/update-status/' + flight.id;
    
    document.getElementById('formGate').value = flight.gate || '';
    document.getElementById('formTerminal').value = flight.terminal || '';
    document.getElementById('formStatus').value = flight.status || 'Scheduled';
    document.getElementById('formBoardingStatus').value = flight.flight_boarding_status || 'Scheduled';
    document.getElementById('formDelay').value = flight.delay_status || '';
    document.getElementById('formDepTime').value = flight.departure_time || '';
    document.getElementById('formArrTime').value = flight.arrival_time || '';
    
    document.getElementById('opsModal').classList.remove('hidden');
}

function closeOpsModal() {
    document.getElementById('opsModal').classList.add('hidden');
}
</script>
@endsection
