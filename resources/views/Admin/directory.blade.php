@extends('Layouts.admin')

@section('content')
<div class="space-y-6 animate-fadeIn">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-[#E2DDD5]">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-[#C59B27]"></span>
                <span class="text-[11px] font-bold tracking-wider text-[#C59B27] uppercase">Global Network Infrastructure</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-bold font-serif-luxury text-[#181216]">Airport Directory</h2>
            <p class="text-xs text-[#4B4348] mt-0.5">Commercial hub destinations, ICAO/IATA gateways, terminal facilities, and runway traffic</p>
        </div>
        <a href="{{ route('airport.create') }}" class="btn-crimson px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider shadow-sm flex items-center gap-2 self-start sm:self-auto cursor-pointer">
            <i class="bi bi-plus-circle-fill text-sm"></i>
            <span>Register Airport Hub</span>
        </a>
    </div>

    <!-- Search & Filter Controls -->
    <form method="GET" action="{{ route('admin.directory') }}" class="admin-card p-4 flex flex-col sm:flex-row gap-3 items-center">
        <div class="flex-1 w-full flex items-center bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-3.5 py-2.5 focus-within:border-[#C59B27] focus-within:bg-white transition">
            <i class="bi bi-search text-[#4B4348] mr-2.5 text-xs"></i>
            <input type="text" name="query" value="{{ $search ?? '' }}" placeholder="Search by airport name, ICAO code, city, country..." 
                   class="bg-transparent text-xs text-[#181216] w-full outline-none placeholder:text-[#7A7177] font-medium">
        </div>
        
        <div class="flex items-center bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-3.5 py-2.5 focus-within:border-[#C59B27] focus-within:bg-white transition w-full sm:w-auto">
            <i class="bi bi-funnel text-[#4B4348] mr-2 text-xs"></i>
            <select name="status" class="bg-transparent text-xs text-[#181216] font-medium outline-none cursor-pointer" onchange="this.form.submit()">
                <option value="">All Operating Status</option>
                <option value="Active" {{ ($status ?? '') === 'Active' ? 'selected' : '' }}>Active Only</option>
                <option value="Inactive" {{ ($status ?? '') === 'Inactive' ? 'selected' : '' }}>Inactive / Closed</option>
            </select>
        </div>

        <button type="submit" class="btn-secondary px-5 py-2.5 text-xs font-bold uppercase tracking-wider w-full sm:w-auto cursor-pointer">
            Filter
        </button>
        @if(($search ?? '') || ($status ?? ''))
            <a href="{{ route('admin.directory') }}" class="text-xs text-[#4B4348] hover:text-[#DA291C] font-semibold underline px-2">
                Reset
            </a>
        @endif
    </form>

    <!-- Table Card -->
    <div class="admin-card overflow-hidden">
        <div class="p-5 border-b border-[#E2DDD5] bg-[#F7F5F0]/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-bold text-[#181216]">Active Station Gateways</h3>
                <p class="text-xs text-[#4B4348] mt-0.5">Showing registered commercial domestic and international aviation facilities</p>
            </div>
            <span class="badge-neutral">
                {{ count($airport) }} Station Hubs
            </span>
        </div>

        <div class="overflow-x-auto w-full">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="text-left">Hub Gateway</th>
                        <th class="text-left">Location &amp; Region</th>
                        <th class="text-left">Traffic Capacity</th>
                        <th class="text-center">Operational Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($airport as $ap)
                    <tr>
                        <!-- Hub Gateway -->
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-[#2D0A1E]/10 text-[#2D0A1E] font-bold text-xs flex items-center justify-center border border-[#2D0A1E]/15 font-mono">
                                    {{ $ap['icao_code'] ?? 'HUB' }}
                                </div>
                                <div>
                                    <p class="font-bold text-xs text-[#181216]">{{ $ap['name'] }}</p>
                                    <p class="text-[11px] text-[#4B4348] font-medium">{{ $ap['city'] }}, {{ $ap['country'] }} • {{ $ap['terminals'] ?? 1 }} Terminals</p>
                                </div>
                            </div>
                        </td>

                        <!-- Location & Region -->
                        <td>
                            <p class="text-xs font-semibold text-[#181216]">{{ $ap['region'] ?? 'India Domestic' }}</p>
                            <span class="text-[10px] text-[#4B4348] font-mono">{{ $ap['timezone'] ?? 'UTC+05:30' }} • {{ $ap['hub_type'] ?? 'Major Hub' }}</span>
                        </td>

                        <!-- Traffic Capacity -->
                        <td>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-[#181216] font-mono">{{ $ap['daily_flights'] ?? 0 }}</span>
                                <span class="text-[11px] text-[#4B4348]">Daily Departures</span>
                            </div>
                        </td>

                        <!-- Operational Status -->
                        <td class="text-center">
                            @if(($ap['status'] ?? 'Active') === 'Active')
                                <span class="badge-success inline-flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Active
                                </span>
                            @else
                                <span class="badge-danger inline-flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span> Inactive
                                </span>
                            @endif
                        </td>

                        <!-- Actions -->
                        <td class="text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.editAirport', $ap['id']) }}" class="p-2 rounded-lg bg-[#F7F5F0] hover:bg-[#E2DDD5] text-[#181216] text-xs font-semibold transition" title="Edit Hub Configuration">
                                    <i class="bi bi-pencil-square text-sm"></i>
                                </a>

                                <form action="{{ route('admin.deleteAirport', $ap['id']) }}" method="POST" class="inline" onsubmit="confirmDelete(event, this)">
                                    @csrf
                                    <button type="submit" class="p-2 rounded-lg bg-[#FEF2F2] hover:bg-red-100 text-[#991B1B] text-xs font-semibold transition" title="Decommission Hub">
                                        <i class="bi bi-trash3 text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-xs text-[#4B4348]">
                            <i class="bi bi-geo-alt text-3xl text-[#7A7177] block mb-2"></i>
                            No airport stations matched your search parameters.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
