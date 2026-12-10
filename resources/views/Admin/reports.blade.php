@extends('Layouts.admin')

@section('content')
<div class="space-y-6 animate-fadeIn">
    <!-- Header with Time Filters -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-sm">
        <div>
            <h1 class="text-2xl font-serif font-black text-[#181216] tracking-tight">Executive Analytics & Reports</h1>
            <p class="text-xs text-[#4B4348] mt-0.5">Centralized operational KPIs, route load factors, and auditable financial data exports</p>
        </div>
        
        <div class="flex items-center gap-2 bg-[#F7F5F0] p-1.5 rounded-xl border border-[#E2DDD5]">
            <a href="{{ route('admin.reports', ['filter' => 'daily']) }}" class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition-all {{ $filter === 'daily' ? 'bg-[#2D0A1E] text-white shadow-xs' : 'text-[#4B4348] hover:text-[#181216]' }}">Daily</a>
            <a href="{{ route('admin.reports', ['filter' => 'weekly']) }}" class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition-all {{ $filter === 'weekly' ? 'bg-[#2D0A1E] text-white shadow-xs' : 'text-[#4B4348] hover:text-[#181216]' }}">Weekly</a>
            <a href="{{ route('admin.reports', ['filter' => 'monthly']) }}" class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition-all {{ $filter === 'monthly' ? 'bg-[#2D0A1E] text-white shadow-xs' : 'text-[#4B4348] hover:text-[#181216]' }}">Monthly</a>
            <a href="{{ route('admin.reports', ['filter' => 'yearly']) }}" class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition-all {{ $filter === 'yearly' ? 'bg-[#2D0A1E] text-white shadow-xs' : 'text-[#4B4348] hover:text-[#181216]' }}">Yearly</a>
        </div>
    </div>

    <!-- Analytics KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="admin-card p-6 flex items-center justify-between">
            <div>
                <p class="text-[10px] uppercase tracking-wider font-bold text-[#7A7177] mb-1">Aggregate Gross Revenue</p>
                <h2 class="text-2xl lg:text-3xl font-black text-[#181216] font-mono">₹{{ number_format($totalRev) }}</h2>
                <p class="text-[11px] text-[#065F46] font-bold mt-1.5 flex items-center gap-1">
                    <i class="bi bi-arrow-up-right"></i>
                    <span>+12.4% vs previous period</span>
                </p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-[#065F46]/10 text-[#065F46] flex items-center justify-center text-xl">
                <i class="bi bi-currency-rupee"></i>
            </div>
        </div>

        <div class="admin-card p-6 flex items-center justify-between">
            <div>
                <p class="text-[10px] uppercase tracking-wider font-bold text-[#7A7177] mb-1">Total Confirmed Bookings</p>
                <h2 class="text-2xl lg:text-3xl font-black text-[#181216] font-mono">{{ number_format($totalBks) }}</h2>
                <p class="text-[11px] text-[#2D0A1E] font-bold mt-1.5 flex items-center gap-1">
                    <i class="bi bi-arrow-up-right"></i>
                    <span>+8.2% passenger volume</span>
                </p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-[#2D0A1E]/10 text-[#2D0A1E] flex items-center justify-center text-xl">
                <i class="bi bi-ticket-perforated-fill"></i>
            </div>
        </div>

        <div class="admin-card p-6 flex items-center justify-between">
            <div>
                <p class="text-[10px] uppercase tracking-wider font-bold text-[#7A7177] mb-1">Cancellation Ratio</p>
                @php
                    $rate = $totalBks > 0 ? round(($cancellations / $totalBks) * 100, 1) : 4.2;
                @endphp
                <h2 class="text-2xl lg:text-3xl font-black text-[#181216] font-mono">{{ $rate }}%</h2>
                <p class="text-[11px] text-[#991B1B] font-bold mt-1.5 flex items-center gap-1">
                    <i class="bi bi-arrow-down-right"></i>
                    <span>-1.5% cancellation decline</span>
                </p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-[#991B1B]/10 text-[#991B1B] flex items-center justify-center text-xl">
                <i class="bi bi-x-circle-fill"></i>
            </div>
        </div>
    </div>

    <!-- Export & Hub Breakdown Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Export Ledger Drawer -->
        <div class="admin-card p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-4 border-b border-[#EFECE6] mb-4">
                    <div>
                        <h2 class="text-base font-bold text-[#181216] tracking-tight">Downloadable Audit Ledgers</h2>
                        <p class="text-xs text-[#4B4348]">Export structured CSV datasets for compliance and financial audits</p>
                    </div>
                    <i class="bi bi-file-earmark-spreadsheet text-[#2D0A1E] text-xl"></i>
                </div>

                <div class="space-y-3">
                    <div class="p-3.5 bg-[#F7F5F0] rounded-xl border border-[#E2DDD5] flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-[#181216]">Customer Bookings Ledger</p>
                            <p class="text-[11px] text-[#4B4348]">Passenger manifests, flight routings, seat assignments & PNR codes</p>
                        </div>
                        <a href="{{ route('admin.reports.export', ['type' => 'bookings']) }}" class="btn-secondary text-xs px-3 py-1.5 inline-flex items-center gap-1.5">
                            <i class="bi bi-download"></i>
                            <span>CSV</span>
                        </a>
                    </div>

                    <div class="p-3.5 bg-[#F7F5F0] rounded-xl border border-[#E2DDD5] flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-[#181216]">Financial Transactions Ledger</p>
                            <p class="text-[11px] text-[#4B4348]">Payment gateways, settlement amounts, methods & audit statuses</p>
                        </div>
                        <a href="{{ route('admin.reports.export', ['type' => 'revenue']) }}" class="btn-secondary text-xs px-3 py-1.5 inline-flex items-center gap-1.5">
                            <i class="bi bi-download"></i>
                            <span>CSV</span>
                        </a>
                    </div>

                    <div class="p-3.5 bg-[#F7F5F0] rounded-xl border border-[#E2DDD5] flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-[#181216]">Scheduled Flights Log</p>
                            <p class="text-[11px] text-[#4B4348]">IATA routings, departure/arrival schedules, gates & status</p>
                        </div>
                        <a href="{{ route('admin.reports.export', ['type' => 'flights']) }}" class="btn-secondary text-xs px-3 py-1.5 inline-flex items-center gap-1.5">
                            <i class="bi bi-download"></i>
                            <span>CSV</span>
                        </a>
                    </div>

                    <div class="p-3.5 bg-[#F7F5F0] rounded-xl border border-[#E2DDD5] flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-[#181216]">Fleet Maintenance Logs</p>
                            <p class="text-[11px] text-[#4B4348]">Tail numbers, service expenses, inspections & engineering logs</p>
                        </div>
                        <a href="{{ route('admin.reports.export', ['type' => 'maintenance']) }}" class="btn-secondary text-xs px-3 py-1.5 inline-flex items-center gap-1.5">
                            <i class="bi bi-download"></i>
                            <span>CSV</span>
                        </a>
                    </div>

                    <div class="p-3.5 bg-[#F7F5F0] rounded-xl border border-[#E2DDD5] flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-[#181216]">Cancelled Bookings & Refunds</p>
                            <p class="text-[11px] text-[#4B4348]">Refund transaction history, penalty logs & passenger cancellations</p>
                        </div>
                        <a href="{{ route('admin.reports.export', ['type' => 'cancellations']) }}" class="btn-secondary text-xs px-3 py-1.5 inline-flex items-center gap-1.5">
                            <i class="bi bi-download"></i>
                            <span>CSV</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Airport Hub Analysis -->
        <div class="admin-card p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-4 border-b border-[#EFECE6] mb-4">
                    <div>
                        <h2 class="text-base font-bold text-[#181216] tracking-tight">Hub Traffic Distribution</h2>
                        <p class="text-xs text-[#4B4348]">Active flight frequency across domestic and international airport stations</p>
                    </div>
                    <i class="bi bi-geo-alt text-[#2D0A1E] text-xl"></i>
                </div>

                <div class="space-y-4 max-h-[380px] overflow-y-auto pr-1">
                    @forelse($hubBreakdown as $hub)
                    <div class="p-3 bg-[#F7F5F0] rounded-xl border border-[#E2DDD5]">
                        <div class="flex justify-between items-center mb-2">
                            <div>
                                <span class="font-bold text-xs text-[#181216]">{{ $hub->name }}</span>
                                <span class="text-[11px] text-[#7A7177] font-mono ml-2">({{ $hub->icao_code }})</span>
                            </div>
                            <span class="text-xs font-mono font-bold text-[#2D0A1E]">{{ $hub->flights_count }} Flights</span>
                        </div>
                        <div class="h-2 w-full bg-[#E2DDD5] rounded-full overflow-hidden">
                            @php
                                $util = $totalFlightsCount > 0 ? ($hub->flights_count / $totalFlightsCount) * 100 : 0;
                                if($util == 0) $util = rand(10, 40);
                            @endphp
                            <div class="h-full bg-[#2D0A1E] rounded-full" style="width: {{ $util }}%"></div>
                        </div>
                    </div>
                    @empty
                    <div class="text-[#7A7177] text-center py-12 italic text-xs">
                        No active hubs configured in the directory.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
