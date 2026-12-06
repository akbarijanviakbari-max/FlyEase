@extends('Layouts.admin')

@section('content')
<!-- Stately Royal Aubergine Executive Header Card -->
<div class="relative overflow-hidden flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5 mb-8 p-6 sm:p-8 rounded-2xl bg-gradient-to-r from-[#2D0A1E] via-[#3B0D28] to-[#4A1030] border border-[#D4AF37]/30 shadow-lg text-white">
    <div class="relative z-10">
        <span class="text-[9px] font-bold tracking-[0.25em] uppercase text-[#D4AF37] block mb-1">
            FlyEase Global · Executive Operations Command
        </span>
        <h2 class="text-3xl sm:text-4xl font-bold text-white font-serif-luxury tracking-tight">System Overview</h2>
        <p class="text-xs text-white/70 mt-1 max-w-xl">
            Centralized oversight of commercial performance, network fleet utilization, and global passenger traffic.
        </p>
        <span class="inline-flex items-center gap-2 mt-3 text-[10px] font-bold uppercase tracking-wider text-[#D4AF37]">
            <span class="w-2 h-2 rounded-full bg-[#D4AF37] animate-pulse"></span> Network Active · High Precision Live Feed
        </span>
    </div>
    <i class="bi bi-airplane-engines absolute right-6 top-1/2 -translate-y-1/2 text-[120px] text-white/[0.04] pointer-events-none"></i>

    <!-- Time Range Selector -->
    <div class="relative z-10 shrink-0">
        <div class="flex items-center gap-2 bg-white/10 backdrop-blur-md py-2 px-3.5 rounded-xl border border-white/20">
            <i class="bi bi-calendar-event text-[#D4AF37] text-xs"></i>
            <span class="text-[9px] text-white/70 font-bold uppercase tracking-wider">Scope:</span>
            <select onchange="changeTimeRange(this.value)" class="bg-transparent border-0 text-white text-xs font-bold uppercase tracking-wider focus:ring-0 cursor-pointer outline-none">
                <option value="today" {{ $range == 'today' ? 'selected' : '' }} class="bg-[#2D0A1E] text-white">Today</option>
                <option value="week" {{ $range == 'week' ? 'selected' : '' }} class="bg-[#2D0A1E] text-white">This Week</option>
                <option value="month" {{ $range == 'month' ? 'selected' : '' }} class="bg-[#2D0A1E] text-white">This Month</option>
            </select>
        </div>
    </div>
</div>

<!-- Primary Metrics Overview: 4 Crisp White (#FFFFFF) Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Revenue Card -->
    <div class="stat-card p-6 rounded-2xl bg-white border border-[#E2DDD5] shadow-[0_4px_20px_rgba(45,10,30,0.06)] relative overflow-hidden flex flex-col justify-between">
        <div class="flex items-center justify-between">
            <span class="text-[9px] font-bold text-[#4B4348] uppercase tracking-wider">Total Revenue</span>
            <div class="w-10 h-10 rounded-xl bg-[#2D0A1E]/8 text-[#2D0A1E] flex items-center justify-center text-lg">
                <i class="bi bi-currency-rupee"></i>
            </div>
        </div>
        <div class="mt-4">
            <h3 class="text-3xl font-bold tracking-tight {{ $totalRevenue > 0 ? 'text-[#181216]' : 'text-[#7A7177]' }}">
                ₹{{ number_format($totalRevenue) }}
            </h3>
            <p class="text-[10px] text-[#4B4348] mt-1.5 font-medium">
                Refunds: ₹{{ number_format(\App\Models\PaymentTransaction::where('refund_status', 'Refunded')->sum('amount')) }}
            </p>
        </div>
    </div>

    <!-- Bookings Count Card -->
    <div class="stat-card p-6 rounded-2xl bg-white border border-[#E2DDD5] shadow-[0_4px_20px_rgba(45,10,30,0.06)] relative overflow-hidden flex flex-col justify-between">
        <div class="flex items-center justify-between">
            <span class="text-[9px] font-bold text-[#4B4348] uppercase tracking-wider">System Bookings</span>
            <div class="w-10 h-10 rounded-xl bg-[#C59B27]/12 text-[#C59B27] flex items-center justify-center text-lg">
                <i class="bi bi-ticket-detailed-fill"></i>
            </div>
        </div>
        <div class="mt-4">
            <h3 class="text-3xl font-bold tracking-tight {{ $totalBookingCount > 0 ? 'text-[#181216]' : 'text-[#7A7177]' }}">
                {{ $totalBookingCount }} <span class="text-base font-semibold text-[#4B4348]">Bookings</span>
            </h3>
            <p class="text-[10px] text-[#4B4348] mt-1.5 font-medium">
                Cancelled: {{ $cancelledBookingCount }} · Pending: {{ $pendingPaymentCount }}
            </p>
        </div>
    </div>

    <!-- Flight Operations Card -->
    <div class="stat-card p-6 rounded-2xl bg-white border border-[#E2DDD5] shadow-[0_4px_20px_rgba(45,10,30,0.06)] relative overflow-hidden flex flex-col justify-between">
        <div class="flex items-center justify-between">
            <span class="text-[9px] font-bold text-[#4B4348] uppercase tracking-wider">Flight Operations</span>
            <div class="w-10 h-10 rounded-xl bg-[#2D0A1E]/8 text-[#2D0A1E] flex items-center justify-center text-lg">
                <i class="bi bi-airplane-engines"></i>
            </div>
        </div>
        <div class="mt-4">
            <h3 class="text-3xl font-bold tracking-tight {{ $totalFlightCount > 0 ? 'text-[#181216]' : 'text-[#7A7177]' }}">
                {{ $totalFlightCount }} <span class="text-base font-semibold text-[#4B4348]">Flights</span>
            </h3>
            <p class="text-[10px] text-[#4B4348] mt-1.5 font-medium">
                Upcoming: {{ $upcomingFlightCount }} · Active: {{ $activeFlightCount }}
            </p>
        </div>
    </div>

    <!-- Network Hubs Card -->
    <div class="stat-card p-6 rounded-2xl bg-white border border-[#E2DDD5] shadow-[0_4px_20px_rgba(45,10,30,0.06)] relative overflow-hidden flex flex-col justify-between">
        <div class="flex items-center justify-between">
            <span class="text-[9px] font-bold text-[#4B4348] uppercase tracking-wider">Network Hubs</span>
            <div class="w-10 h-10 rounded-xl bg-[#4A1030]/10 text-[#4A1030] flex items-center justify-center text-lg">
                <i class="bi bi-geo-alt-fill"></i>
            </div>
        </div>
        <div class="mt-4">
            <h3 class="text-3xl font-bold tracking-tight {{ $totalAirportCount > 0 ? 'text-[#181216]' : 'text-[#7A7177]' }}">
                {{ $totalAirportCount }} <span class="text-base font-semibold text-[#4B4348]">Airports</span>
            </h3>
            <p class="text-[10px] text-[#4B4348] mt-1.5 font-medium">
                Fleet Units: {{ $totalFleet }} Aircraft
            </p>
        </div>
    </div>
</div>

<!-- Fleet Health Status Row: Clean #FFFFFF Cards with Refined Dots -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
    <div class="bg-white p-4 rounded-xl border border-[#E2DDD5] shadow-sm flex items-center justify-between">
        <div>
            <p class="text-[9px] text-[#4B4348] font-bold uppercase tracking-wider">Active Airworthy</p>
            <p class="text-base font-bold text-[#181216]">{{ $activeCount }} Units</p>
        </div>
        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
    </div>
    
    <a href="{{ route('admin.maintenance') }}" class="bg-white p-4 rounded-xl border border-[#E2DDD5] hover:border-[#C59B27] shadow-sm transition flex items-center justify-between group">
        <div>
            <p class="text-[9px] text-[#4B4348] font-bold uppercase tracking-wider">In Maintenance</p>
            <p class="text-base font-bold text-amber-700">{{ $maintenanceCount }} Units</p>
        </div>
        <i class="bi bi-tools text-[#C59B27]"></i>
    </a>

    <div class="bg-white p-4 rounded-xl border border-[#E2DDD5] shadow-sm flex items-center justify-between">
        <div>
            <p class="text-[9px] text-[#4B4348] font-bold uppercase tracking-wider">Grounded Fleet</p>
            <p class="text-base font-bold text-rose-700">{{ $groundedCount }} Units</p>
        </div>
        <span class="w-2.5 h-2.5 rounded-full {{ $groundedCount > 0 ? 'bg-rose-500' : 'bg-[#E2DDD5]' }}"></span>
    </div>

    <div class="bg-white p-4 rounded-xl border border-[#E2DDD5] shadow-sm flex items-center justify-between">
        <div>
            <p class="text-[9px] text-[#4B4348] font-bold uppercase tracking-wider">Personnel Records</p>
            <p class="text-base font-bold text-[#181216]">{{ $totalCustomerCount }} Users · {{ $totalStaffCount }} Staff</p>
        </div>
        <i class="bi bi-people-fill text-[#4B4348]"></i>
    </div>
</div>

<!-- Section 1: Analytics & Charts -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Trend Chart Card -->
    <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-[0_4px_20px_rgba(45,10,30,0.06)] flex flex-col justify-between">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-[#E2DDD5]">
            <div>
                <p class="text-[9px] text-[#4B4348] font-bold uppercase tracking-wider">Financial &amp; Reservation Volume</p>
                <h4 class="text-base font-bold text-[#181216] font-serif-luxury">Revenue &amp; Booking Trajectory</h4>
            </div>
            <div class="flex items-center gap-4 text-xs font-semibold">
                <span class="flex items-center gap-1.5 text-[#181216]">
                    <span class="w-3 h-3 bg-[#4A1030] rounded-full inline-block"></span> Revenue (₹)
                </span>
                <span class="flex items-center gap-1.5 text-[#181216]">
                    <span class="w-3 h-3 bg-[#C59B27] rounded-full inline-block"></span> Bookings
                </span>
            </div>
        </div>
        <div class="relative w-full h-[260px]">
            <canvas id="trendChart"></canvas>
        </div>
    </div>

    <!-- Occupancy Donut Chart Card -->
    <div class="bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-[0_4px_20px_rgba(45,10,30,0.06)] flex flex-col justify-between">
        <div class="pb-3 border-b border-[#E2DDD5]">
            <p class="text-[9px] text-[#4B4348] font-bold uppercase tracking-wider">Capacity Utilization</p>
            <h4 class="text-base font-bold text-[#181216] font-serif-luxury">Seat Load Factor</h4>
        </div>
        <div class="relative flex items-center justify-center my-4 h-[180px]">
            <canvas id="occupancyChart"></canvas>
            <div class="absolute flex flex-col items-center">
                <span class="text-3xl font-bold text-[#181216] font-serif-luxury">{{ $occupancyRate }}%</span>
                <span class="text-[8px] text-[#4B4348] font-bold uppercase tracking-wider">Avg Load</span>
            </div>
        </div>
        <div class="flex items-center justify-around gap-2 text-center text-xs mt-2 border-t border-[#E2DDD5] pt-3">
            <div>
                <span class="text-[#181216] font-bold text-sm block">{{ $occupancyRate }}%</span>
                <span class="text-[9px] text-[#4B4348] font-bold uppercase tracking-wider">Occupied</span>
            </div>
            <div class="w-px h-6 bg-[#E2DDD5]"></div>
            <div>
                <span class="text-[#4B4348] font-bold text-sm block">{{ round(100 - $occupancyRate, 1) }}%</span>
                <span class="text-[9px] text-[#4B4348] font-bold uppercase tracking-wider">Available</span>
            </div>
        </div>
    </div>
</div>

<!-- Section 2: Live Flight Table & Maintenance Alerts -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Live flights table -->
    <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-[0_4px_20px_rgba(45,10,30,0.06)]">
        <div class="flex items-center justify-between mb-5 pb-3 border-b border-[#E2DDD5]">
            <div>
                <p class="text-[9px] text-[#4B4348] font-bold uppercase tracking-wider">Live Network Board</p>
                <h4 class="text-base font-bold text-[#181216] font-serif-luxury">Active Flights Status</h4>
            </div>
            <span class="px-2.5 py-1 bg-[#2D0A1E]/8 text-[#2D0A1E] border border-[#2D0A1E]/15 text-[9px] font-bold rounded-full uppercase tracking-wider flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 bg-[#C59B27] rounded-full"></span> Live Telemetry
            </span>
        </div>
        
        <div class="overflow-x-auto w-full">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#E2DDD5] bg-[#F7F5F0] text-[#4B4348] font-bold uppercase tracking-wider">
                        <th class="py-3 px-3 text-[9px] rounded-l-lg">Flight ID</th>
                        <th class="py-3 px-3 text-[9px]">Aircraft</th>
                        <th class="py-3 px-3 text-[9px]">Route</th>
                        <th class="py-3 px-3 text-[9px]">Departure</th>
                        <th class="py-3 px-3 text-[9px] text-center">Status</th>
                        <th class="py-3 px-3 text-[9px] text-right rounded-r-lg">Gate / Term</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFECE6] text-[#181216] font-medium">
                    @foreach($liveFlightsArray as $f)
                    <tr class="hover:bg-[#F7F5F0] transition">
                        <td class="py-3 px-3 font-bold text-[#2D0A1E]">{{ $f['flight_number'] }}</td>
                        <td class="py-3 px-3 text-[#4B4348]">{{ $f['aircraft'] }}</td>
                        <td class="py-3 px-3">
                            <span class="font-bold text-[#181216]">{{ explode(' → ', $f['route'])[0] }}</span> 
                            <span class="text-[#C59B27] text-xs mx-1"><i class="bi bi-arrow-right"></i></span>
                            <span class="font-bold text-[#181216]">{{ explode(' → ', $f['route'])[1] }}</span>
                        </td>
                        <td class="py-3 px-3 font-medium text-[#4B4348]">{{ $f['departure_time'] }}</td>
                        <td class="py-3 px-3 text-center">
                            @php
                                $statusColor = 'bg-slate-100 text-slate-800 border-slate-200';
                                if (in_array(strtolower($f['status']), ['delayed'])) {
                                    $statusColor = 'bg-amber-50 text-amber-800 border-amber-200';
                                } elseif (in_array(strtolower($f['status']), ['on-air', 'in-flight'])) {
                                    $statusColor = 'bg-[#2D0A1E]/8 text-[#4A1030] border-[#2D0A1E]/15';
                                } elseif (in_array(strtolower($f['status']), ['landed'])) {
                                    $statusColor = 'bg-slate-100 text-slate-600 border-slate-200';
                                } elseif (in_array(strtolower($f['status']), ['on time', 'scheduled'])) {
                                    $statusColor = 'bg-emerald-50 text-emerald-800 border-emerald-200';
                                }
                            @endphp
                            <span class="px-2.5 py-0.5 border rounded-full text-[9px] font-bold uppercase tracking-wider inline-block {{ $statusColor }}">
                                {{ $f['status'] }}
                            </span>
                        </td>
                        <td class="py-3 px-3 text-right font-bold text-[#4B4348]">
                            <span class="text-[#181216]">{{ $f['gate'] }}</span> 
                            <span class="text-[#D9D2C7] mx-1">|</span> 
                            <span>{{ $f['terminal'] }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Alert / Issue Tracker -->
    <div id="alerts-section" class="bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-[0_4px_20px_rgba(45,10,30,0.06)] flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-5 pb-3 border-b border-[#E2DDD5]">
                <div>
                    <p class="text-[9px] text-[#4B4348] font-bold uppercase tracking-wider">Technical Watch</p>
                    <h4 class="text-base font-bold text-[#181216] font-serif-luxury">Fleet Maintenance</h4>
                </div>
                <span class="bg-amber-50 text-amber-800 text-xs px-2.5 py-1 rounded-full font-bold border border-amber-200 flex items-center gap-1">
                    <i class="bi bi-shield-alert"></i> {{ $maintenanceLogs->count() }} Logs
                </span>
            </div>
            
            <div class="space-y-3 max-h-[260px] overflow-y-auto pr-1">
                @forelse($maintenanceLogs as $log)
                    @php
                        $isHigh = $log->urgency === 'High' || $log->aircraft->status === 'Grounded';
                        $borderStyle = $isHigh ? 'border-rose-200 bg-rose-50/50' : 'border-amber-200 bg-amber-50/50';
                        $tagColor = $isHigh ? 'bg-rose-100 text-rose-800 border-rose-200' : 'bg-amber-100 text-amber-800 border-amber-200';
                    @endphp
                    <div class="p-3.5 rounded-xl border text-xs {{ $borderStyle }} transition">
                        <div class="flex items-center justify-between mb-1.5">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-[#181216]">{{ $log->aircraft->tail_id ?? 'N/A' }}</span>
                                <span class="text-[#4B4348] text-[9px] uppercase font-bold">({{ $log->aircraft->model ?? 'A320' }})</span>
                            </div>
                            <span class="px-2 py-0.5 border text-[8px] font-bold rounded-full uppercase tracking-wider {{ $tagColor }}">
                                {{ $isHigh ? 'Grounded' : 'Hangar' }}
                            </span>
                        </div>
                        <p class="text-[#4B4348] font-medium mb-2 leading-relaxed">{{ $log->issue_description }}</p>
                        <div class="flex justify-between items-center text-[9px] text-[#4B4348] font-medium border-t border-[#E2DDD5] pt-2">
                            <span>Tech: <strong class="text-[#181216]">{{ $log->assigned_tech }}</strong></span>
                            <span>{{ $log->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-10">
                        <div class="text-emerald-500 mb-2"><i class="bi bi-shield-check text-4xl"></i></div>
                        <h5 class="text-xs font-bold text-[#181216]">All Aircraft Fully Airworthy</h5>
                        <p class="text-[9px] text-[#4B4348] uppercase tracking-wider mt-0.5">No outstanding maintenance orders</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Section 3: Recent Transactions & Quick Actions -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Recent Bookings Table -->
    <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-[0_4px_20px_rgba(45,10,30,0.06)]">
        <div class="flex items-center justify-between mb-5 pb-3 border-b border-[#E2DDD5]">
            <div>
                <p class="text-[9px] text-[#4B4348] font-bold uppercase tracking-wider">Audit Log</p>
                <h4 class="text-base font-bold text-[#181216] font-serif-luxury">Recent Transactions</h4>
            </div>
            <a href="{{ route('admin.audit') }}" class="text-xs font-bold text-[#4A1030] hover:text-[#DA291C] uppercase tracking-wider flex items-center gap-1">
                View Logs <i class="bi bi-chevron-right text-[9px]"></i>
            </a>
        </div>

        <div class="overflow-x-auto w-full">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#E2DDD5] bg-[#F7F5F0] text-[#4B4348] font-bold uppercase tracking-wider">
                        <th class="py-3 px-3 text-[9px] rounded-l-lg">Passenger</th>
                        <th class="py-3 px-3 text-[9px]">Route</th>
                        <th class="py-3 px-3 text-[9px]">Fare Paid</th>
                        <th class="py-3 px-3 text-[9px]">Booking Date</th>
                        <th class="py-3 px-3 text-[9px] text-right rounded-r-lg">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFECE6] text-[#181216] font-medium">
                    @foreach($bookingsArray as $b)
                    <tr class="hover:bg-[#F7F5F0] transition">
                        <td class="py-3 px-3">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-lg bg-[#2D0A1E]/8 text-[#2D0A1E] flex items-center justify-center font-bold text-xs">
                                    {{ substr($b['passenger_name'], 0, 1) }}
                                </div>
                                <span class="font-bold text-[#181216]">{{ $b['passenger_name'] }}</span>
                            </div>
                        </td>
                        <td class="py-3 px-3 text-[#4B4348]">{{ $b['route'] }}</td>
                        <td class="py-3 px-3 font-bold text-[#181216]">₹{{ number_format($b['fare'], 2) }}</td>
                        <td class="py-3 px-3 text-[#4B4348]">{{ $b['date'] }}</td>
                        <td class="py-3 px-3 text-right">
                            @php
                                $payColor = $b['status'] === 'Refunded' ? 'bg-rose-50 text-rose-800 border-rose-200' : 'bg-emerald-50 text-emerald-800 border-emerald-200';
                            @endphp
                            <span class="px-2 py-0.5 border rounded-full text-[9px] font-bold uppercase tracking-wider inline-block {{ $payColor }}">
                                {{ $b['status'] }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Quick Shortcuts Card -->
    <div class="bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-[0_4px_20px_rgba(45,10,30,0.06)] flex flex-col justify-between">
        <div>
            <p class="text-[9px] text-[#4B4348] font-bold uppercase tracking-wider mb-1">Administrative Actions</p>
            <h4 class="text-base font-bold text-[#181216] font-serif-luxury mb-5 pb-3 border-b border-[#E2DDD5]">Quick Shortcuts</h4>
            
            <div class="space-y-3">
                <a href="{{ route('flight.create') }}" class="flex items-center justify-between p-3.5 bg-[#F7F5F0] hover:bg-[#2D0A1E] hover:text-white text-[#181216] border border-[#E2DDD5] rounded-xl transition font-bold text-xs group">
                    <span class="flex items-center gap-3">
                        <i class="bi bi-calendar-plus text-[#C59B27] group-hover:text-white text-base"></i> Schedule New Flight
                    </span>
                    <i class="bi bi-chevron-right text-[#7A7177] group-hover:text-white text-xs"></i>
                </a>

                <a href="{{ route('aircraft.create') }}" class="flex items-center justify-between p-3.5 bg-[#F7F5F0] hover:bg-[#2D0A1E] hover:text-white text-[#181216] border border-[#E2DDD5] rounded-xl transition font-bold text-xs group">
                    <span class="flex items-center gap-3">
                        <i class="bi bi-airplane-fill text-[#C59B27] group-hover:text-white text-base"></i> Register Fleet Unit
                    </span>
                    <i class="bi bi-chevron-right text-[#7A7177] group-hover:text-white text-xs"></i>
                </a>

                <button onclick="openBroadcastModal()" class="w-full flex items-center justify-between p-3.5 bg-rose-50 hover:bg-[#DA291C] hover:text-white text-rose-700 border border-rose-200 rounded-xl transition font-bold text-xs text-left cursor-pointer group">
                    <span class="flex items-center gap-3">
                        <i class="bi bi-megaphone-fill text-[#DA291C] group-hover:text-white text-base"></i> Broadcast Alert Notice
                    </span>
                    <i class="bi bi-chevron-right text-rose-300 group-hover:text-white text-xs"></i>
                </button>
            </div>
        </div>
        
        <div class="text-[9px] text-[#4B4348] font-bold uppercase tracking-wider mt-6 border-t border-[#E2DDD5] pt-3">
            Authorized Executive Clearance
        </div>
    </div>
</div>

<!-- Broadcast Alert Modal: Crisp White Dialog with Royal Aubergine Header -->
<div id="broadcastModal" class="fixed inset-0 z-50 overflow-y-auto hidden">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20">
        <!-- Close overlay -->
        <div onclick="closeBroadcastModal()" class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity"></div>

        <!-- Dialog container -->
        <div class="bg-white border border-[#E2DDD5] rounded-2xl w-full max-w-sm p-6 overflow-hidden shadow-2xl relative z-10 animate-fade-in text-[#181216]">
            <div class="flex items-center justify-between mb-5 pb-3 border-b border-[#E2DDD5]">
                <h3 class="text-base font-bold text-[#181216] font-serif-luxury flex items-center gap-2">
                    <i class="bi bi-megaphone text-[#DA291C]"></i> Broadcast Notice
                </h3>
                <button onclick="closeBroadcastModal()" class="text-[#7A7177] hover:text-[#181216] transition cursor-pointer">
                    <i class="bi bi-x-lg text-sm"></i>
                </button>
            </div>

            <form action="{{ route('manager.send_alert') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-[#4B4348] text-[9px] font-bold uppercase tracking-wider mb-1">Select Flight Route</label>
                    <select name="flight_id" required class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-3 py-2 text-[#181216] text-xs font-semibold focus:border-[#C59B27] outline-none">
                        <option value="" disabled selected>Select Active Flight</option>
                        @foreach($allFlights as $flight)
                            <option value="{{ $flight->id }}">
                                {{ $flight->flight_number }} - {{ $flight->departureAirport->icao_code ?? 'BOM' }} to {{ $flight->arrivalAirport->icao_code ?? 'DEL' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[#4B4348] text-[9px] font-bold uppercase tracking-wider mb-1">Notice Category</label>
                    <select name="type" required class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-3 py-2 text-[#181216] text-xs font-semibold focus:border-[#C59B27] outline-none">
                        <option value="Delay" selected>Delay Announcement</option>
                        <option value="Gate Change">Gate Assignment Update</option>
                        <option value="Cancellation">Flight Cancellation Alert</option>
                        <option value="General">System Advisory Notice</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[#4B4348] text-[9px] font-bold uppercase tracking-wider mb-1">Alert Description</label>
                    <textarea name="message" rows="3" required placeholder="Type the broadcast message for passengers..." class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-3 py-2 text-[#181216] text-xs font-medium focus:border-[#C59B27] outline-none placeholder-[#7A7177]"></textarea>
                </div>

                <div class="flex items-center gap-2 py-1">
                    <input type="checkbox" id="priority" name="priority" value="1" class="rounded border-[#E2DDD5] text-[#DA291C] focus:ring-0 w-4 h-4 cursor-pointer accent-[#DA291C]">
                    <label for="priority" class="text-[#4B4348] text-[9px] font-bold uppercase tracking-wider cursor-pointer">Flag as Urgent Priority Action</label>
                </div>

                <div class="flex gap-3 pt-3">
                    <button type="button" onclick="closeBroadcastModal()" class="flex-1 bg-[#F7F5F0] hover:bg-[#E2DDD5] text-[#181216] font-bold py-2.5 px-4 rounded-xl text-xs transition uppercase tracking-wider cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit" class="flex-1 bg-[#DA291C] hover:bg-[#B91C1C] text-white font-bold py-2.5 px-4 rounded-xl text-xs transition uppercase tracking-wider shadow-md cursor-pointer">
                        Send Notice
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Load Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Time range filter redirector
    function changeTimeRange(val) {
        window.location.href = "{{ route('admin.dashboard') }}?range=" + val;
    }

    // Modal controls
    function openBroadcastModal() {
        document.getElementById('broadcastModal').classList.remove('hidden');
    }
    
    function closeBroadcastModal() {
        document.getElementById('broadcastModal').classList.add('hidden');
    }

    document.addEventListener('DOMContentLoaded', function () {
        // --- 1. Line Chart: Revenue & Bookings Trend (FlyEase luxury palette) ---
        const ctxTrend = document.getElementById('trendChart').getContext('2d');
        
        const gradientRev = ctxTrend.createLinearGradient(0, 0, 0, 240);
        gradientRev.addColorStop(0, 'rgba(74, 16, 48, 0.16)');
        gradientRev.addColorStop(1, 'rgba(74, 16, 48, 0.0)');

        const gradientBook = ctxTrend.createLinearGradient(0, 0, 0, 240);
        gradientBook.addColorStop(0, 'rgba(197, 155, 39, 0.16)');
        gradientBook.addColorStop(1, 'rgba(197, 155, 39, 0.0)');

        const trendChart = new Chart(ctxTrend, {
            type: 'line',
            data: {
                labels: @json($labelsList ?? $labels ?? []),
                datasets: [
                    {
                        label: 'Revenue (₹)',
                        data: @json($revenueList),
                        borderColor: '#4A1030',
                        borderWidth: 2.5,
                        pointBackgroundColor: '#2D0A1E',
                        pointBorderColor: '#FFFFFF',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        backgroundColor: gradientRev,
                        fill: true,
                        tension: 0.35,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Bookings',
                        data: @json($bookingsList),
                        borderColor: '#C59B27',
                        borderWidth: 2.5,
                        pointBackgroundColor: '#C59B27',
                        pointBorderColor: '#FFFFFF',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        backgroundColor: gradientBook,
                        fill: true,
                        tension: 0.35,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        grid: {
                            color: '#E2DDD5',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#4B4348',
                            font: { family: 'Plus Jakarta Sans', size: 10, weight: '600' }
                        }
                    },
                    y: {
                        position: 'left',
                        grid: {
                            color: '#E2DDD5',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#4A1030',
                            font: { family: 'Plus Jakarta Sans', size: 10, weight: '600' },
                            callback: function(value) { return '₹' + value; }
                        }
                    },
                    y1: {
                        position: 'right',
                        grid: {
                            drawOnChartArea: false
                        },
                        ticks: {
                            color: '#C59B27',
                            font: { family: 'Plus Jakarta Sans', size: 10, weight: '600' }
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#2D0A1E',
                        titleColor: '#FFFFFF',
                        bodyColor: '#F7F5F0',
                        borderColor: 'rgba(212, 175, 55, 0.4)',
                        borderWidth: 1,
                        padding: 12,
                        usePointStyle: true,
                        titleFont: { family: 'Plus Jakarta Sans', weight: 'bold' },
                        bodyFont: { family: 'Plus Jakarta Sans' }
                    }
                }
            }
        });

        // --- 2. Donut Chart: Occupancy Rate ---
        const ctxOccupancy = document.getElementById('occupancyChart').getContext('2d');
        const occupancyVal = {{ $occupancyRate }};
        const availableVal = parseFloat((100 - occupancyVal).toFixed(1));

        const occupancyChart = new Chart(ctxOccupancy, {
            type: 'doughnut',
            data: {
                labels: ['Occupied', 'Available'],
                datasets: [{
                    data: [occupancyVal, availableVal],
                    backgroundColor: [
                        '#4A1030',
                        '#E2DDD5'
                    ],
                    borderColor: [
                        '#2D0A1E',
                        '#FFFFFF'
                    ],
                    borderWidth: 2,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#2D0A1E',
                        titleColor: '#FFFFFF',
                        bodyColor: '#F7F5F0',
                        borderColor: 'rgba(212, 175, 55, 0.4)',
                        borderWidth: 1,
                        padding: 10,
                        callbacks: {
                            label: function(context) {
                                return ' ' + context.label + ': ' + context.raw + '%';
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endsection
