@extends('Layouts.manager')

@section('content')
<div class="space-y-6 animate-fadeIn max-w-7xl mx-auto">
    <!-- Header Block -->
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-xs">
        <div>
            <span class="text-[10px] font-bold uppercase tracking-widest text-[#B48A1E] block mb-0.5">Station Command Center</span>
            <h1 class="text-2xl font-serif font-black text-[#181216] tracking-tight">Operations Hub</h1>
            <p class="text-xs text-[#4B4348] mt-0.5">Real-time aircraft movement, passenger manifest &amp; logistics control.</p>
        </div>
        <div class="text-left sm:text-right bg-[#FAF8F5] px-4 py-2.5 rounded-xl border border-[#E2DDD5]">
            <span class="text-[#7A7177] text-[10px] uppercase font-bold tracking-wider block">Station Local Time</span>
            <span id="dashClock" class="font-mono text-base text-[#2D0A1E] font-bold">00:00:00</span>
        </div>
    </div>

    <!-- 10 Stat Cards Grid: Crisp White (#FFFFFF) with 1px border #E2DDD5 -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
        <!-- 1. Today's Flights -->
        <div class="manager-card p-4 rounded-xl flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider">Today's Flights</span>
                <span class="w-2 h-2 rounded-full bg-[#B48A1E]"></span>
            </div>
            <div class="flex items-end justify-between mt-3">
                <h2 class="text-2xl font-black font-mono {{ ($stats['today_flights'] ?? 0) > 0 ? 'text-[#181216]' : 'text-[#7A7177]' }}">
                    {{ $stats['today_flights'] ?? 0 }}
                </h2>
                <div class="w-8 h-8 rounded-lg bg-[#2D0A1E]/8 text-[#2D0A1E] flex items-center justify-center text-sm">
                    <i class="bi bi-airplane-engines"></i>
                </div>
            </div>
        </div>

        <!-- 2. Scheduled Flights (Total) -->
        <div class="manager-card p-4 rounded-xl flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider">Scheduled Total</span>
                <span class="w-2 h-2 rounded-full bg-[#2D0A1E]"></span>
            </div>
            <div class="flex items-end justify-between mt-3">
                <h2 class="text-2xl font-black font-mono {{ ($stats['scheduled'] ?? 0) > 0 ? 'text-[#181216]' : 'text-[#7A7177]' }}">
                    {{ $stats['scheduled'] ?? 0 }}
                </h2>
                <div class="w-8 h-8 rounded-lg bg-[#2D0A1E]/8 text-[#2D0A1E] flex items-center justify-center text-sm">
                    <i class="bi bi-calendar-check"></i>
                </div>
            </div>
        </div>

        <!-- 3. Active Flights -->
        <div class="manager-card p-4 rounded-xl flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider">Active Airborne</span>
                <span class="w-2 h-2 rounded-full bg-[#065F46]"></span>
            </div>
            <div class="flex items-end justify-between mt-3">
                <h2 class="text-2xl font-black font-mono {{ ($stats['active_flights'] ?? 0) > 0 ? 'text-[#181216]' : 'text-[#7A7177]' }}">
                    {{ $stats['active_flights'] ?? 0 }}
                </h2>
                <div class="w-8 h-8 rounded-lg bg-[#ECFDF5] text-[#065F46] flex items-center justify-center text-sm">
                    <i class="bi bi-activity"></i>
                </div>
            </div>
        </div>

        <!-- 4. Delayed Flights -->
        <div class="manager-card p-4 rounded-xl flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider">Delayed Flights</span>
                <span class="w-2 h-2 rounded-full {{ ($stats['delayed'] ?? 0) > 0 ? 'bg-[#92400E]' : 'bg-[#E2DDD5]' }}"></span>
            </div>
            <div class="flex items-end justify-between mt-3">
                <h2 class="text-2xl font-black font-mono {{ ($stats['delayed'] ?? 0) > 0 ? 'text-[#92400E]' : 'text-[#7A7177]' }}">
                    {{ $stats['delayed'] ?? 0 }}
                </h2>
                <div class="w-8 h-8 rounded-lg bg-[#FFFBEB] text-[#92400E] flex items-center justify-center text-sm">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>
        </div>

        <!-- 5. Cancelled Flights -->
        <div class="manager-card p-4 rounded-xl flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider">Cancelled Flights</span>
                <span class="w-2 h-2 rounded-full {{ ($stats['cancelled'] ?? 0) > 0 ? 'bg-[#991B1B]' : 'bg-[#E2DDD5]' }}"></span>
            </div>
            <div class="flex items-end justify-between mt-3">
                <h2 class="text-2xl font-black font-mono {{ ($stats['cancelled'] ?? 0) > 0 ? 'text-[#991B1B]' : 'text-[#7A7177]' }}">
                    {{ $stats['cancelled'] ?? 0 }}
                </h2>
                <div class="w-8 h-8 rounded-lg bg-[#FEF2F2] text-[#991B1B] flex items-center justify-center text-sm">
                    <i class="bi bi-x-circle"></i>
                </div>
            </div>
        </div>

        <!-- 6. Active Bookings -->
        <div class="manager-card p-4 rounded-xl flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider">Active Bookings</span>
                <span class="w-2 h-2 rounded-full bg-[#B48A1E]"></span>
            </div>
            <div class="flex items-end justify-between mt-3">
                <h2 class="text-2xl font-black font-mono {{ ($stats['active_bookings'] ?? 0) > 0 ? 'text-[#181216]' : 'text-[#7A7177]' }}">
                    {{ $stats['active_bookings'] ?? 0 }}
                </h2>
                <div class="w-8 h-8 rounded-lg bg-[#2D0A1E]/8 text-[#2D0A1E] flex items-center justify-center text-sm">
                    <i class="bi bi-ticket-detailed"></i>
                </div>
            </div>
        </div>

        <!-- 7. Today's Passengers -->
        <div class="manager-card p-4 rounded-xl flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider">Passengers Today</span>
                <span class="w-2 h-2 rounded-full bg-[#2D0A1E]"></span>
            </div>
            <div class="flex items-end justify-between mt-3">
                <h2 class="text-2xl font-black font-mono {{ ($stats['today_passengers'] ?? 0) > 0 ? 'text-[#181216]' : 'text-[#7A7177]' }}">
                    {{ $stats['today_passengers'] ?? 0 }}
                </h2>
                <div class="w-8 h-8 rounded-lg bg-[#2D0A1E]/8 text-[#2D0A1E] flex items-center justify-center text-sm">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>

        <!-- 8. Checked-in Passengers -->
        <div class="manager-card p-4 rounded-xl flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider">Checked-In Total</span>
                <span class="w-2 h-2 rounded-full bg-[#B48A1E]"></span>
            </div>
            <div class="flex items-end justify-between mt-3">
                <h2 class="text-2xl font-black font-mono {{ ($stats['checked_in'] ?? 0) > 0 ? 'text-[#181216]' : 'text-[#7A7177]' }}">
                    {{ $stats['checked_in'] ?? 0 }}
                </h2>
                <div class="w-8 h-8 rounded-lg bg-[#B48A1E]/12 text-[#B48A1E] flex items-center justify-center text-sm">
                    <i class="bi bi-person-check-fill"></i>
                </div>
            </div>
        </div>

        <!-- 9. Revenue Today -->
        <div class="manager-card p-4 rounded-xl flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider">Revenue Today</span>
                <span class="w-2 h-2 rounded-full bg-[#B48A1E]"></span>
            </div>
            <div class="flex items-end justify-between mt-3">
                <h2 class="text-xl font-black font-mono {{ !empty($stats['revenue_today']) && $stats['revenue_today'] != '0' ? 'text-[#181216]' : 'text-[#7A7177]' }}">
                    ₹{{ !empty($stats['revenue_today']) ? $stats['revenue_today'] : '0.00' }}
                </h2>
                <div class="w-8 h-8 rounded-lg bg-[#2D0A1E]/8 text-[#B48A1E] flex items-center justify-center text-sm">
                    <i class="bi bi-currency-rupee"></i>
                </div>
            </div>
        </div>

        <!-- 10. Available Seats Today -->
        <div class="manager-card p-4 rounded-xl flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider">Available Seats</span>
                <span class="w-2 h-2 rounded-full bg-[#065F46]"></span>
            </div>
            <div class="flex items-end justify-between mt-3">
                <h2 class="text-2xl font-black font-mono {{ ($stats['available_seats'] ?? 0) > 0 ? 'text-[#181216]' : 'text-[#7A7177]' }}">
                    {{ $stats['available_seats'] ?? 0 }}
                </h2>
                <div class="w-8 h-8 rounded-lg bg-[#ECFDF5] text-[#065F46] flex items-center justify-center text-sm">
                    <i class="bi bi-person-workspace"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Feeds Sections -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Left Side (Schedules & Bookings) -->
        <div class="lg:col-span-8 space-y-6">
            
            <!-- Today's Schedules -->
            <div class="admin-card overflow-hidden">
                <div class="px-6 py-4 bg-[#FAF8F5] border-b border-[#EFECE6] flex items-center justify-between">
                    <div>
                        <h2 class="text-xs font-bold text-[#181216] uppercase tracking-wider">Today's Station Departures</h2>
                        <p class="text-[11px] text-[#4B4348]">Active flight status and gate manifests</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#065F46]/10 text-[#065F46] border border-[#065F46]/20">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#065F46] animate-pulse"></span>
                        Live Feed
                    </span>
                </div>
                <div class="overflow-x-auto">
                    <table class="manager-table">
                        <thead>
                            <tr>
                                <th class="px-6 py-3.5">Time</th>
                                <th class="px-6 py-3.5">Flight</th>
                                <th class="px-6 py-3.5">Route</th>
                                <th class="px-6 py-3.5">Gate</th>
                                <th class="px-6 py-3.5">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($todaySchedules as $flight)
                            <tr>
                                <td class="px-6 py-3.5 font-mono font-bold text-[#181216]">{{ date('H:i', strtotime($flight->departure_time)) }}</td>
                                <td class="px-6 py-3.5 text-[#2D0A1E] font-bold tracking-wider font-mono">{{ $flight->flight_number }}</td>
                                <td class="px-6 py-3.5 text-[#4B4348] font-medium">{{ $flight->departureAirport->name ?? '' }} → {{ $flight->arrivalAirport->name ?? '' }}</td>
                                <td class="px-6 py-3.5">
                                    <span class="bg-[#F7F5F0] border border-[#E2DDD5] px-2 py-0.5 rounded font-mono font-bold text-xs text-[#181216]">{{ $flight->gate ?? '--' }}</span>
                                </td>
                                <td class="px-6 py-3.5">
                                    @php
                                        $badge = match(strtolower($flight->status ?? '')) {
                                            'on time', 'departed' => 'badge-success',
                                            'delayed' => 'badge-warning',
                                            'cancelled' => 'badge-danger',
                                            default => 'badge-info',
                                        };
                                    @endphp
                                    <span class="{{ $badge }}">
                                        {{ $flight->status }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-[#7A7177] italic font-medium text-xs">No flights departing today from this station.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Upcoming Flights -->
            <div class="admin-card overflow-hidden">
                <div class="px-6 py-4 bg-[#FAF8F5] border-b border-[#EFECE6] flex items-center justify-between">
                    <div>
                        <h2 class="text-xs font-bold text-[#181216] uppercase tracking-wider">Upcoming Scheduled Flights</h2>
                        <p class="text-[11px] text-[#4B4348]">Forward timetable overview</p>
                    </div>
                    <span class="text-[10px] font-bold text-[#7A7177] uppercase tracking-wider">Network Timetable</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="manager-table">
                        <thead>
                            <tr>
                                <th class="px-6 py-3.5">Departure</th>
                                <th class="px-6 py-3.5">Flight</th>
                                <th class="px-6 py-3.5">Destination / Terminal</th>
                                <th class="px-6 py-3.5">Gate</th>
                                <th class="px-6 py-3.5">Standard Fare</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($upcomingFlights as $flight)
                            <tr>
                                <td class="px-6 py-3.5 font-mono text-[#4B4348]">
                                    <div class="font-bold text-[#181216]">{{ date('d M Y', strtotime($flight->departure_time)) }}</div>
                                    <span class="text-[10px] text-[#7A7177]">{{ date('H:i', strtotime($flight->departure_time)) }}</span>
                                </td>
                                <td class="px-6 py-3.5 text-[#2D0A1E] font-bold tracking-wider font-mono">{{ $flight->flight_number }}</td>
                                <td class="px-6 py-3.5">
                                    <div class="text-[#181216] font-semibold">{{ $flight->arrivalAirport->name ?? '' }}</div>
                                    <span class="text-[10px] font-bold text-[#7A7177] uppercase">Terminal: {{ $flight->terminal ?? '--' }}</span>
                                </td>
                                <td class="px-6 py-3.5">
                                    <span class="bg-[#F7F5F0] border border-[#E2DDD5] px-2.5 py-0.5 rounded font-mono font-bold text-xs text-[#181216]">{{ $flight->gate ?? '--' }}</span>
                                </td>
                                <td class="px-6 py-3.5">
                                    <span class="text-[#181216] font-bold font-mono">₹{{ number_format($flight->price) }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-[#7A7177] italic font-medium text-xs">No upcoming departures scheduled.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recent Bookings Log -->
            <div class="admin-card p-6">
                <h2 class="text-xs font-bold text-[#181216] uppercase tracking-wider mb-5 pb-3 border-b border-[#EFECE6]">Recent Passenger Reservations</h2>
                <div class="space-y-3">
                    @forelse($recentBookings as $booking)
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between p-4 bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl hover:border-[#B48A1E] transition-all gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-[#2D0A1E]/8 text-[#2D0A1E] flex items-center justify-center flex-shrink-0">
                                <i class="bi bi-person-fill"></i>
                            </div>
                            <div class="min-w-0">
                                <h3 class="text-xs font-bold text-[#181216] truncate">{{ $booking->passenger_name }}</h3>
                                <p class="text-[10px] text-[#4B4348] font-mono truncate">{{ $booking->passenger_email }}</p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between sm:justify-end gap-6 flex-shrink-0">
                            <div class="text-left sm:text-right">
                                <span class="text-[#DA291C] font-bold font-mono tracking-wider text-xs">{{ $booking->pnr_code }}</span>
                                <p class="text-[10px] text-[#4B4348]">Flight: {{ $booking->flight->flight_number ?? '--' }} (Seat {{ $booking->seat_number }})</p>
                            </div>
                            <div class="text-right min-w-[90px]">
                                @php
                                    $bStatus = match(strtolower($booking->boarding_status ?? '')) {
                                        'boarded' => 'badge-success',
                                        'cancelled' => 'badge-danger',
                                        'checked in' => 'badge-info',
                                        default => 'badge-warning',
                                    };
                                @endphp
                                <span class="{{ $bStatus }} text-[10px]">
                                    {{ $booking->boarding_status }}
                                </span>
                                <p class="text-xs text-[#181216] font-bold font-mono mt-1">₹{{ number_format($booking->price_paid) }}</p>
                            </div>
                        </div>
                    </div>
                    @empty
                    <p class="text-center text-[#7A7177] text-xs py-4 italic font-medium">No booking entries recorded.</p>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- Right Side (Activities & Notifications) -->
        <div class="lg:col-span-4 space-y-6">
            
            <!-- Real-time Activity Log Feed -->
            <div class="admin-card p-6">
                <h2 class="text-xs font-bold text-[#181216] uppercase tracking-wider mb-5 pb-3 border-b border-[#EFECE6]">Station Activity Feed</h2>
                <div class="relative pl-5 border-l-2 border-[#E2DDD5] space-y-5">
                    @forelse($recentActivities as $act)
                    <div class="relative">
                        <!-- Circle icon -->
                        <span class="absolute -left-[27px] top-0 w-3.5 h-3.5 rounded-full bg-white border-2 border-[#2D0A1E] flex items-center justify-center text-[6px] text-[#B48A1E] font-black">
                            •
                        </span>
                        <div>
                            <span class="text-[9px] text-[#7A7177] font-mono block">{{ $act->created_at->diffForHumans() }}</span>
                            <h3 class="text-xs font-bold text-[#181216] mt-0.5">{{ $act->action }}</h3>
                            <p class="text-[11px] text-[#4B4348] leading-relaxed mt-0.5">{{ $act->details }}</p>
                            <span class="text-[9px] font-bold text-[#B48A1E] uppercase tracking-wider block mt-1">Logged by: {{ $act->user->name ?? 'Ops' }}</span>
                        </div>
                    </div>
                    @empty
                    <p class="text-[#7A7177] text-xs italic py-2 font-medium">No activity logs recorded today.</p>
                    @endforelse
                </div>
            </div>

            <!-- Notifications Center Quick Feed -->
            <div class="admin-card p-6">
                <div class="flex justify-between items-center mb-5 pb-3 border-b border-[#EFECE6]">
                    <h2 class="text-xs font-bold text-[#181216] uppercase tracking-wider">Operational Alerts</h2>
                    <a href="{{ route('manager.notifications') }}" class="text-[10px] text-[#2D0A1E] hover:text-[#DA291C] font-bold uppercase tracking-wider">View All</a>
                </div>
                <div class="space-y-3">
                    @forelse($notifications as $notif)
                    <div class="p-3.5 bg-[#FAF8F5] border border-[#E2DDD5] rounded-xl relative">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-[9px] text-[#B48A1E] uppercase font-bold tracking-wider">{{ $notif->type }} • {{ $notif->created_at->diffForHumans() }}</span>
                            <span class="w-1.5 h-1.5 rounded-full {{ $notif->is_read ? 'bg-[#D5CEC3]' : 'bg-[#DA291C]' }}"></span>
                        </div>
                        <h3 class="text-xs font-bold text-[#181216]">{{ $notif->title }}</h3>
                        <p class="text-[11px] text-[#4B4348] mt-0.5 leading-relaxed">{{ $notif->message }}</p>
                    </div>
                    @empty
                    <p class="text-[#7A7177] text-xs italic py-2 font-medium">No active operational alerts.</p>
                    @endforelse
                </div>
            </div>

        </div>

    </div>
</div>

<script>
    setInterval(() => {
        const el = document.getElementById('dashClock');
        if (el) el.innerText = new Date().toLocaleTimeString('en-GB');
    }, 1000);
</script>
@endsection
