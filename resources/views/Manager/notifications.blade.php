@extends('Layouts.manager')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 animate-fadeIn">
    <!-- Header -->
    <div class="bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-xs flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#2D0A1E]/8 text-[#2D0A1E] text-xs font-bold uppercase tracking-wider mb-2">
                <i class="bi bi-bell text-[#B48A1E]"></i> Operational Alert Hub
            </div>
            <h1 class="text-2xl font-serif font-black text-[#181216] tracking-tight">System Notifications &amp; Alerts</h1>
            <p class="text-xs text-[#4B4348] mt-1 font-medium">Real-time status change broadcasts, airframe maintenance alerts, and flight dispatch updates.</p>
        </div>
        @if($notifications->where('is_read', false)->isNotEmpty())
            <form action="{{ route('manager.notifications.read_all') }}" method="POST">
                @csrf
                <button type="submit" class="btn-aubergine text-xs">
                    <i class="bi bi-check2-all"></i>
                    <span>Mark All as Read</span>
                </button>
            </form>
        @endif
    </div>

    <!-- Notification Feed -->
    <div class="space-y-3">
        @forelse($notifications as $notif)
        <div class="p-5 rounded-2xl border transition-all flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 shadow-xs
            {{ !$notif->is_read ? 'bg-[#FDFBF7] border-[#E2DDD5] border-l-4 border-l-[#B48A1E]' : 'bg-white border-[#EFECE6]' }}">
            <div class="space-y-1.5 flex-1 min-w-0">
                <div class="flex items-center gap-3">
                    @php
                        $nBadge = match(strtolower($notif->type ?? '')) {
                            'cancellation' => 'badge-danger',
                            'delay', 'warning' => 'badge-warning',
                            'booking', 'payment' => 'badge-success',
                            default => 'badge-info',
                        };
                    @endphp
                    <span class="{{ $nBadge }} text-[10px]">
                        {{ $notif->type }}
                    </span>
                    <span class="text-[11px] text-[#7A7177] font-mono">{{ $notif->created_at->diffForHumans() }}</span>
                </div>
                <h2 class="text-sm font-bold text-[#181216]">{{ $notif->title }}</h2>
                <p class="text-xs text-[#4B4348] leading-relaxed">{{ $notif->message }}</p>
            </div>
            
            <div class="flex-shrink-0 self-end sm:self-center">
                @if(!$notif->is_read)
                    <form action="{{ route('manager.notification.read', $notif->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-secondary py-1.5 px-3 text-xs">
                            <i class="bi bi-check2"></i>
                            <span>Acknowledge</span>
                        </button>
                    </form>
                @else
                    <span class="text-[11px] text-[#7A7177] font-bold uppercase tracking-wider flex items-center gap-1">
                        <i class="bi bi-check2-all text-[#065F46]"></i> Read
                    </span>
                @endif
            </div>
        </div>
        @empty
        <div class="manager-card p-12 text-center text-[#7A7177] italic font-medium text-xs">
            <i class="bi bi-bell-slash text-3xl opacity-40 block mb-2"></i>
            No operational notifications logged.
        </div>
        @endforelse
    </div>
</div>
@endsection
