@extends('Layouts.manager')

@section('content')
<div class="space-y-6 animate-fadeIn max-w-7xl mx-auto">
    <!-- Header -->
    <div class="bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-xs flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#2D0A1E]/8 text-[#2D0A1E] text-xs font-bold uppercase tracking-wider mb-2">
                <i class="bi bi-activity text-[#B48A1E]"></i> Compliance &amp; Traceability
            </div>
            <h1 class="text-2xl font-serif font-black text-[#181216] tracking-tight">Station Operational Audit Logs</h1>
            <p class="text-xs text-[#4B4348] mt-1 font-medium">Traceability records for flight status shifts, baggage tags, check-in actions, and gate operations.</p>
        </div>
    </div>

    <!-- Activities Table -->
    <div class="manager-card overflow-hidden">
        <div class="px-6 py-4 bg-[#FAF8F5] border-b border-[#EFECE6] flex items-center justify-between">
            <h2 class="text-xs font-bold text-[#181216] uppercase tracking-wider">Station Activity Log</h2>
            <span class="text-xs font-semibold text-[#4B4348]">{{ $activities->count() }} events logged</span>
        </div>

        <div class="overflow-x-auto">
            <table class="manager-table">
                <thead>
                    <tr>
                        <th class="px-5 py-3.5">Actor</th>
                        <th class="px-5 py-3.5">Action Category</th>
                        <th class="px-5 py-3.5">Reference Data</th>
                        <th class="px-5 py-3.5">Event Description</th>
                        <th class="px-5 py-3.5">IP Address</th>
                        <th class="px-5 py-3.5">Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activities as $act)
                    <tr>
                        <td class="px-5 py-4">
                            <span class="text-[#181216] font-bold text-xs block">{{ $act->user->name ?? 'System Dispatch' }}</span>
                        </td>
                        <td class="px-5 py-4">
                            <span class="badge-neutral text-[10px] font-mono">
                                {{ $act->action }}
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            <div class="space-y-0.5">
                                @if($act->flight)
                                    <span class="text-xs text-[#2D0A1E] font-bold font-mono block">Flight: {{ $act->flight->flight_number }}</span>
                                @endif
                                @if($act->booking)
                                    <span class="text-[11px] text-[#DA291C] font-mono font-bold block">PNR: {{ $act->booking->pnr_code }}</span>
                                @endif
                                @if(!$act->flight && !$act->booking)
                                    <span class="text-[#7A7177] text-xs">--</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <p class="text-[#181216] text-xs leading-relaxed max-w-sm">{{ $act->details }}</p>
                        </td>
                        <td class="px-5 py-4 font-mono text-xs text-[#7A7177]">{{ $act->ip_address }}</td>
                        <td class="px-5 py-4 text-[#4B4348] font-mono text-xs">{{ $act->created_at->format('d M Y H:i:s') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-[#7A7177] italic font-medium text-xs">No operational logs recorded.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
