@extends('Layouts.manager')

@section('content')
<div class="max-w-7xl mx-auto space-y-6 animate-fadeIn">
    <!-- Header -->
    <div class="bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-xs flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#2D0A1E]/8 text-[#2D0A1E] text-xs font-bold uppercase tracking-wider mb-2">
                <i class="bi bi-graph-up text-[#B48A1E]"></i> Performance &amp; Revenue Analytics
            </div>
            <h1 class="text-2xl font-serif font-black text-[#181216] tracking-tight">Revenue Reports &amp; Load Metrics</h1>
            <p class="text-xs text-[#4B4348] mt-1 font-medium">Financial earnings, passenger load factors, schedule regularity, and route yields.</p>
        </div>
        
        <!-- Quick Range Links -->
        <div class="flex bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl p-1 gap-1">
            <a href="?range=today" class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ $range == 'today' ? 'bg-[#2D0A1E] text-white shadow-xs' : 'text-[#4B4348] hover:text-[#181216]' }}">Today</a>
            <a href="?range=yesterday" class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ $range == 'yesterday' ? 'bg-[#2D0A1E] text-white shadow-xs' : 'text-[#4B4348] hover:text-[#181216]' }}">Yesterday</a>
            <a href="?range=week" class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ $range == 'week' ? 'bg-[#2D0A1E] text-white shadow-xs' : 'text-[#4B4348] hover:text-[#181216]' }}">Weekly</a>
            <a href="?range=month" class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ $range == 'month' ? 'bg-[#2D0A1E] text-white shadow-xs' : 'text-[#4B4348] hover:text-[#181216]' }}">Monthly</a>
        </div>
    </div>

    <!-- Custom Date Form -->
    <div class="manager-card p-5">
        <form action="{{ route('manager.reports') }}" method="GET" class="flex flex-wrap md:flex-nowrap gap-4 items-end">
            <input type="hidden" name="range" value="custom">
            
            <div class="flex-1 min-w-[200px]">
                <label class="text-[11px] font-bold text-[#4B4348] uppercase tracking-wider block mb-1">Analytics Start Date</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" required
                    class="manager-input w-full font-semibold">
            </div>

            <div class="flex-1 min-w-[200px]">
                <label class="text-[11px] font-bold text-[#4B4348] uppercase tracking-wider block mb-1">Analytics End Date</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" required
                    class="manager-input w-full font-semibold">
            </div>

            <button type="submit" class="btn-crimson px-6">
                <i class="bi bi-calendar-check"></i>
                <span>Compile Custom Range</span>
            </button>
        </form>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Flights Count -->
        <div class="manager-card p-5 border-l-4 border-l-[#2D0A1E]">
            <span class="text-[10px] text-[#4B4348] font-bold uppercase tracking-wider block">Operational Flights</span>
            <h2 class="text-2xl font-black font-mono text-[#181216] mt-1">{{ $stats['flights'] }}</h2>
            <span class="text-[11px] text-[#2D0A1E] font-bold block mt-1">Departed / Scheduled</span>
        </div>

        <!-- Passengers -->
        <div class="manager-card p-5 border-l-4 border-l-[#065F46]">
            <span class="text-[10px] text-[#4B4348] font-bold uppercase tracking-wider block">Passenger Volume</span>
            <h2 class="text-2xl font-black font-mono text-[#181216] mt-1">{{ $stats['passengers'] }}</h2>
            <span class="text-[11px] text-[#065F46] font-bold block mt-1">Active Booked Tickets</span>
        </div>

        <!-- Delays Count -->
        <div class="manager-card p-5 border-l-4 border-l-[#92400E]">
            <span class="text-[10px] text-[#4B4348] font-bold uppercase tracking-wider block">Delay Incidents</span>
            <h2 class="text-2xl font-black font-mono text-[#92400E] mt-1">{{ $stats['delays'] }}</h2>
            <span class="text-[11px] text-[#92400E] font-bold block mt-1">Flights Logged Delayed</span>
        </div>

        <!-- Cancellations -->
        <div class="manager-card p-5 border-l-4 border-l-[#991B1B]">
            <span class="text-[10px] text-[#4B4348] font-bold uppercase tracking-wider block">Cancellations</span>
            <h2 class="text-2xl font-black font-mono text-[#991B1B] mt-1">{{ $stats['cancellations'] }}</h2>
            <span class="text-[11px] text-[#991B1B] font-bold block mt-1">Processed Refunds</span>
        </div>
    </div>

    <!-- Charts Split Row -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Line Chart -->
        <div class="lg:col-span-8 manager-card p-6">
            <div class="flex items-center justify-between mb-4 pb-2 border-b border-[#EFECE6]">
                <h2 class="text-xs font-bold text-[#181216] uppercase tracking-wider">Revenue Yield Trends</h2>
                <span class="text-[11px] text-[#4B4348] font-medium">Daily Total (INR)</span>
            </div>
            <div class="h-[260px] w-full"> 
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Radial Occupancy Gauge -->
        <div class="lg:col-span-4 manager-card p-6 flex flex-col items-center justify-center text-center">
            <h2 class="text-xs font-bold text-[#181216] uppercase tracking-wider mb-5">Average Fleet Load Factor</h2>
            
            <div class="relative flex items-center justify-center my-2">
                <svg class="w-36 h-36"> 
                    <circle class="text-[#E2DDD5]" stroke-width="8" stroke="currentColor" fill="transparent" r="55" cx="72" cy="72"/>
                    <circle class="text-[#2D0A1E] transition-all duration-1000" stroke-width="8" stroke-dasharray="345.5" stroke-dashoffset="{{ 345.5 - (345.5 * $stats['occupancy']) / 100 }}" stroke-linecap="round" stroke="currentColor" fill="transparent" r="55" cx="72" cy="72"/>
                </svg>
                <div class="absolute flex flex-col items-center justify-center">
                    <span class="text-2xl font-black text-[#181216] font-mono">{{ $stats['occupancy'] }}%</span>
                    <span class="text-[9px] text-[#7A7177] font-bold uppercase tracking-wider">Occupancy</span>
                </div>
            </div>
            
            <p class="text-xs text-[#4B4348] font-medium mt-4">
                Available Empty Seats Remaining: <strong class="text-[#2D0A1E] font-mono font-bold">{{ $stats['available_seats'] }}</strong>
            </p>
        </div>

    </div>

    <!-- Detail Breakdown Grid -->
    <div class="manager-card overflow-hidden">
        <div class="px-6 py-4 bg-[#FAF8F5] border-b border-[#EFECE6] flex items-center justify-between">
            <h2 class="text-xs font-bold text-[#181216] uppercase tracking-wider">Daily Revenue Breakdown</h2>
            <span class="text-[11px] text-[#4B4348] font-medium">Range: {{ $startDate->format('d M Y') }} — {{ $endDate->format('d M Y') }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="manager-table">
                <thead>
                    <tr>
                        <th class="px-6 py-3.5">Transaction Date</th>
                        <th class="px-6 py-3.5 text-right">Gross Passenger Bookings Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($labels as $index => $label)
                    <tr>
                        <td class="px-6 py-3.5 text-[#181216] font-bold font-mono text-xs">{{ date('d F Y (l)', strtotime($label)) }}</td>
                        <td class="px-6 py-3.5 text-right font-black font-mono text-sm text-[#181216]">₹{{ number_format($values[$index], 2) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="2" class="px-6 py-10 text-center text-[#7A7177] italic font-medium text-xs">No transaction reports recorded inside this range.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Chart.js inclusion -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($labels) !!},
            datasets: [{
                label: 'Gross Revenue (INR)',
                data: {!! json_encode($values) !!},
                borderColor: '#2D0A1E',
                backgroundColor: 'rgba(45, 10, 30, 0.05)',
                borderWidth: 2.5,
                fill: true,
                tension: 0.35,
                pointRadius: 4,
                pointBackgroundColor: '#DA291C',
                pointHoverRadius: 6,
                pointHoverBackgroundColor: '#B91C1C'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { 
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#2D0A1E',
                    titleColor: '#F8F6F2',
                    bodyColor: '#FFFFFF',
                    borderColor: '#D4AF37',
                    borderWidth: 1,
                    padding: 10,
                    callbacks: {
                        label: function(context) {
                            return ' Revenue: ₹' + Number(context.raw).toLocaleString();
                        }
                    }
                }
            },
            scales: {
                y: { 
                    beginAtZero: true,
                    grid: { color: '#EFECE6' },
                    ticks: { 
                        color: '#4B4348', 
                        font: { size: 10, family: 'Plus Jakarta Sans' },
                        callback: function(value) {
                            return '₹' + Number(value).toLocaleString();
                        }
                    }
                },
                x: { 
                    grid: { display: false },
                    ticks: { color: '#4B4348', font: { size: 10, family: 'Plus Jakarta Sans' } }
                }
            }
        }
    });
</script>
@endsection
