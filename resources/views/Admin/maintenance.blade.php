@extends('Layouts.admin')

@section('content')
<div class="space-y-6 animate-fadeIn">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-[#E2DDD5]">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-[#C59B27]"></span>
                <span class="text-[11px] font-bold tracking-wider text-[#C59B27] uppercase">Airworthiness &amp; Technical Safety</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-bold font-serif-luxury text-[#181216]">Fleet Maintenance</h2>
            <p class="text-xs text-[#4B4348] mt-0.5">Airframe technical inspections, defect logging, technician dispatch, and AOG grounding orders</p>
        </div>
        <a href="{{ route('maintenance.create') }}" class="btn-crimson px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider shadow-sm flex items-center gap-2 self-start sm:self-auto cursor-pointer">
            <i class="bi bi-tools text-sm"></i>
            <span>Log Maintenance Order</span>
        </a>
    </div>

    <!-- Maintenance Table Card -->
    <div class="admin-card overflow-hidden">
        <div class="p-5 border-b border-[#E2DDD5] bg-[#F7F5F0]/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-bold text-[#181216]">Action Required Work Orders</h3>
                <p class="text-xs text-[#4B4348] mt-0.5">Queue of aircraft undergoing inspection, scheduled checks, or component replacement</p>
            </div>
            <span class="badge-neutral">
                {{ count($logs) }} Active Work Orders
            </span>
        </div>

        <div class="overflow-x-auto w-full">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="text-left">Aircraft Tail ID</th>
                        <th class="text-left">Technical Issue Description</th>
                        <th class="text-left">Assigned Technician</th>
                        <th class="text-center">Priority Urgency</th>
                        <th class="text-right">Logged At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <!-- Tail ID -->
                        <td>
                            <div class="flex items-center gap-2.5">
                                <span class="w-8 h-8 rounded-lg bg-[#2D0A1E]/10 text-[#2D0A1E] font-bold font-mono text-xs flex items-center justify-center border border-[#2D0A1E]/15">
                                    {{ substr($log['aircraft']['tail_id'] ?? 'AC', 0, 2) }}
                                </span>
                                <div>
                                    <p class="font-bold text-xs font-mono text-[#181216]">{{ $log['aircraft']['tail_id'] ?? 'N/A' }}</p>
                                    <span class="text-[10px] text-[#4B4348]">{{ $log['aircraft']['model'] ?? 'Airframe' }}</span>
                                </div>
                            </div>
                        </td>

                        <!-- Issue Description -->
                        <td class="max-w-xs">
                            <p class="text-xs font-medium text-[#181216] leading-relaxed">{{ $log['issue_description'] }}</p>
                        </td>

                        <!-- Tech -->
                        <td>
                            <div class="flex items-center gap-1.5 text-xs text-[#181216]">
                                <i class="bi bi-person-gear text-[#4B4348]"></i>
                                <span class="font-medium">{{ $log['assigned_tech'] }}</span>
                            </div>
                        </td>

                        <!-- Urgency -->
                        <td class="text-center">
                            @php
                                $urg = strtolower($log['urgency'] ?? 'low');
                            @endphp
                            @if($urg === 'high')
                                <span class="badge-danger inline-flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-600 animate-pulse"></span> High Priority
                                </span>
                            @elseif($urg === 'medium')
                                <span class="badge-warning inline-flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span> Medium Watch
                                </span>
                            @else
                                <span class="badge-info inline-flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span> Routine Check
                                </span>
                            @endif
                        </td>

                        <!-- Logged At -->
                        <td class="text-right">
                            <span class="text-xs text-[#4B4348] font-mono">
                                {{ isset($log['created_at']) ? \Carbon\Carbon::parse($log['created_at'])->format('d M, H:i') : 'Active' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-xs text-[#4B4348]">
                            <div class="w-12 h-12 rounded-full bg-emerald-50 text-emerald-700 flex items-center justify-center mx-auto mb-2 text-xl border border-emerald-200">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <h4 class="font-bold text-sm text-[#181216]">All Fleet Aircraft Airworthy</h4>
                            <p class="text-[11px] text-[#4B4348] mt-0.5">No open technical defects or grounding work orders logged.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
