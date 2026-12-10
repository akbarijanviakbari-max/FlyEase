@extends('Layouts.admin')

@section('content')
<div class="space-y-6 animate-fadeIn">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-sm">
        <div>
            <h1 class="text-2xl font-serif font-black text-[#181216] tracking-tight">System Audit & Security Trail</h1>
            <p class="text-xs text-[#4B4348] mt-0.5">Immutable traceability logs, operational policy changes, and station access records</p>
        </div>
        <div class="flex items-center gap-3">
            <button onclick="window.print()" class="btn-secondary inline-flex items-center gap-2 text-xs">
                <i class="bi bi-printer"></i>
                <span>Print Audit Log</span>
            </button>
        </div>
    </div>

    <!-- Audit Log Table Card -->
    <div class="admin-card overflow-hidden">
        <div class="px-6 py-5 border-b border-[#EFECE6] bg-[#FAF8F5] flex justify-between items-center">
            <div>
                <h2 class="text-sm font-bold text-[#181216]">System Activity Log</h2>
                <p class="text-[11px] text-[#4B4348]">Chronological event sequence with verified IP signatures</p>
            </div>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#065F46]/10 text-[#065F46] border border-[#065F46]/20">
                <span class="w-1.5 h-1.5 rounded-full bg-[#065F46] animate-pulse"></span>
                Active Logging
            </span>
        </div>

        <div class="overflow-x-auto w-full">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="px-6 py-4">Timestamp</th>
                        <th class="px-6 py-4">Actor</th>
                        <th class="px-6 py-4">Action Category</th>
                        <th class="px-6 py-4">Event Description</th>
                        <th class="px-6 py-4 text-right">IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td class="px-6 py-4 font-mono text-xs text-[#4B4348]">
                            {{ \Carbon\Carbon::parse($log['created_at'])->format('d M Y • H:i') }}
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full {{ str_contains($log['actor'], 'Admin') ? 'bg-[#2D0A1E]' : 'bg-[#C59B27]' }}"></span>
                                <span class="text-xs font-bold text-[#181216]">{{ $log['actor'] }}</span>
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            @php
                                $badgeClass = match($log['action_category'] ?? '') {
                                    'SETTINGS_UPDATE' => 'badge-info',
                                    'MAINTENANCE' => 'badge-warning',
                                    'SECURITY' => 'badge-danger',
                                    default => 'badge-neutral',
                                };
                            @endphp
                            <span class="{{ $badgeClass }} text-[10px]">
                                {{ $log['action_category'] }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-xs text-[#181216] leading-relaxed">
                            {!! str_replace('AC-402', '<span class="text-[#2D0A1E] font-bold font-mono">AC-402</span>', e($log['description'])) !!}
                        </td>

                        <td class="px-6 py-4 font-mono text-xs text-[#7A7177] text-right">
                            {{ $log['ip_address'] }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-16 text-center text-[#7A7177] font-medium italic">
                            No system activity logs recorded.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
