@extends('Layouts.admin')

@section('content')
<div class="space-y-6 animate-fadeIn">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-[#E2DDD5]">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-[#C59B27]"></span>
                <span class="text-[11px] font-bold tracking-wider text-[#C59B27] uppercase">Airframe Logistics &amp; Readiness</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-bold font-serif-luxury text-[#181216]">Fleet Inventory</h2>
            <p class="text-xs text-[#4B4348] mt-0.5">Commercial passenger aircraft fleet, tail registrations, seating configs, and maintenance states</p>
        </div>
        <a href="{{ route('aircraft.create') }}" class="btn-crimson px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider shadow-sm flex items-center gap-2 self-start sm:self-auto cursor-pointer">
            <i class="bi bi-plus-circle-fill text-sm"></i>
            <span>Register New Aircraft</span>
        </a>
    </div>

    <!-- Fleet Status KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="admin-card p-5">
            <span class="text-[10px] font-bold uppercase tracking-wider text-[#4B4348]">Total Fleet Roster</span>
            <div class="flex items-center justify-between mt-2">
                <h3 class="text-2xl font-bold font-serif-luxury text-[#181216]">{{ count($aircraft) }} Units</h3>
                <div class="w-9 h-9 rounded-xl bg-[#2D0A1E]/10 text-[#2D0A1E] flex items-center justify-center text-base">
                    <i class="bi bi-airplane-fill"></i>
                </div>
            </div>
            <span class="inline-flex items-center gap-1.5 text-[10px] text-emerald-700 font-bold mt-2">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Commercial Readiness Active
            </span>
        </div>

        <div class="admin-card p-5">
            <span class="text-[10px] font-bold uppercase tracking-wider text-[#4B4348]">Airworthy Active</span>
            <div class="flex items-center justify-between mt-2">
                @php
                    $activeAircraft = collect($aircraft)->filter(function($a) {
                        return in_array(strtoupper($a['status']), ['AVAILABLE', 'ACTIVE', 'IN-FLIGHT', 'SCHEDULED']);
                    })->count();
                @endphp
                <h3 class="text-2xl font-bold font-serif-luxury text-emerald-700">{{ $activeAircraft }} Units</h3>
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center justify-center text-base">
                    <i class="bi bi-check2-circle"></i>
                </div>
            </div>
            <span class="text-[10px] text-[#4B4348] font-medium mt-2 block">Cleared for commercial scheduling</span>
        </div>

        <div class="admin-card p-5">
            <span class="text-[10px] font-bold uppercase tracking-wider text-[#4B4348]">Hangar / Maintenance</span>
            <div class="flex items-center justify-between mt-2">
                @php
                    $maintCount = collect($aircraft)->filter(function($a) {
                        return in_array(strtoupper($a['status']), ['MAINTENANCE', 'GROUNDED']);
                    })->count();
                @endphp
                <h3 class="text-2xl font-bold font-serif-luxury {{ $maintCount > 0 ? 'text-amber-800' : 'text-[#7A7177]' }}">{{ $maintCount }} Units</h3>
                <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-800 border border-amber-200 flex items-center justify-center text-base">
                    <i class="bi bi-tools"></i>
                </div>
            </div>
            <span class="text-[10px] text-[#4B4348] font-medium mt-2 block">C-Check &amp; overhaul operations</span>
        </div>
    </div>

    <!-- Inventory Table Card -->
    <div class="admin-card overflow-hidden">
        <div class="p-5 border-b border-[#E2DDD5] bg-[#F7F5F0]/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-bold text-[#181216]">Active Aircraft Fleet Units</h3>
                <p class="text-xs text-[#4B4348] mt-0.5">Showing registered partner airframes, tail numbers, and operational readiness</p>
            </div>
            <span class="badge-neutral">
                {{ count($aircraft) }} Fleet Records
            </span>
        </div>

        <div class="overflow-x-auto w-full">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="text-left">Operating Carrier</th>
                        <th class="text-left">Tail Registration</th>
                        <th class="text-left">Airframe Model</th>
                        <th class="text-left">Seating Capacity</th>
                        <th class="text-center">Airworthiness Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($aircraft as $a)
                    <tr>
                        <!-- Operating Carrier -->
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-[#2D0A1E]/10 text-[#2D0A1E] font-bold text-xs flex items-center justify-center border border-[#2D0A1E]/15">
                                    {{ strtoupper(substr($a['airline_name'] ?? 'FE', 0, 2)) }}
                                </div>
                                <div>
                                    <p class="font-bold text-xs text-[#181216]">{{ $a['airline_name'] ?? 'FlyEase Airways' }}</p>
                                    <span class="text-[10px] text-[#4B4348]">Aviation Carrier</span>
                                </div>
                            </div>
                        </td>

                        <!-- Tail ID -->
                        <td>
                            <span class="font-mono font-bold text-xs text-[#181216] px-2.5 py-1 bg-[#F7F5F0] border border-[#E2DDD5] rounded-md inline-block">
                                {{ $a['tail_id'] }}
                            </span>
                        </td>

                        <!-- Model -->
                        <td>
                            <p class="font-bold text-xs text-[#181216]">{{ $a['model'] }}</p>
                            <span class="text-[10px] text-[#7A7177]">Commercial Passenger Jet</span>
                        </td>

                        <!-- Capacity -->
                        <td>
                            <div class="flex items-center gap-1.5 text-xs text-[#181216] font-mono font-semibold">
                                <i class="bi bi-people text-[#4B4348]"></i>
                                <span>{{ $a['capacity'] }} Seats</span>
                            </div>
                        </td>

                        <!-- Status -->
                        <td class="text-center">
                            @php
                                $statusVal = strtoupper($a['status']);
                            @endphp
                            @if($statusVal == 'AVAILABLE' || $statusVal == 'ACTIVE')
                                <span class="badge-success inline-flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Available
                                </span>
                            @elseif($statusVal == 'MAINTENANCE')
                                <span class="badge-warning inline-flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span> In Hangar
                                </span>
                            @elseif($statusVal == 'IN-FLIGHT' || $statusVal == 'SCHEDULED')
                                <span class="badge-info inline-flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span> In Service
                                </span>
                            @else
                                <span class="badge-danger inline-flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span> Grounded
                                </span>
                            @endif
                        </td>

                        <!-- Actions -->
                        <td class="text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.editFleet', $a['id']) }}" class="p-2 rounded-lg bg-[#F7F5F0] hover:bg-[#E2DDD5] text-[#181216] text-xs font-semibold transition" title="Edit Airframe Specs">
                                    <i class="bi bi-pencil-square text-sm"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-xs text-[#4B4348]">
                            <i class="bi bi-airplane text-3xl text-[#7A7177] block mb-2"></i>
                            No aircraft registered in fleet inventory. Click <strong>Register New Aircraft</strong> to add planes.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
