@extends('Layouts.user')

@section('content')
<div class="space-y-8 animate-fadeIn max-w-5xl mx-auto">
    {{-- PAGE HEADER --}}
    <header class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#2D0A1E]/8 text-[#2D0A1E] text-xs font-bold uppercase tracking-wider mb-2">
                <i class="bi bi-bell-fill text-[#C59B27]"></i> Flight Communications &amp; Alerts
            </div>
            <h2 class="text-3xl sm:text-4xl font-bold text-[#181216] font-serif-luxury tracking-tight">
                Flight &amp; Booking Notifications
            </h2>
            <p class="text-[#4B4348] text-xs font-medium mt-1">
                Real-time updates regarding booking confirmations, gate assignments, check-in alerts, and schedules.
            </p>
        </div>
        
        <form action="{{ route('user.notifications.read_all') }}" method="POST">
            @csrf
            <button type="submit" class="bg-white hover:bg-[#2D0A1E] text-[#181216] hover:text-white border border-[#E2DDD5] hover:border-[#2D0A1E] font-bold text-xs uppercase tracking-wider px-5 py-2.5 rounded-xl transition shadow-sm flex items-center gap-2 cursor-pointer">
                <i class="bi bi-check2-all text-[#C59B27]"></i> Mark All as Read
            </button>
        </form>
    </header>

    {{-- NOTIFICATIONS LIST CARD --}}
    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)]">
        <div class="space-y-4">
            @forelse($notifications as $n)
                @php
                    $iconClass = match($n->type) {
                        'Booking' => 'bi-ticket-perforated text-[#2D0A1E] bg-[#C59B27]/15 border-[#C59B27]/30',
                        'Payment' => 'bi-wallet2 text-[#C59B27] bg-[#2D0A1E]/8 border-[#2D0A1E]/15',
                        'Check-in' => 'bi-pass text-[#2D0A1E] bg-[#2D0A1E]/8 border-[#2D0A1E]/15',
                        'Cancellation' => 'bi-x-circle text-[#DA291C] bg-rose-50 border-rose-200',
                        'Delay' => 'bi-clock-history text-[#B48A1E] bg-amber-50 border-amber-200',
                        default => 'bi-bell text-[#2D0A1E] bg-[#2D0A1E]/8 border-[#2D0A1E]/15'
                    };
                @endphp
                <div class="p-5 sm:p-6 rounded-xl border transition-all flex flex-col md:flex-row justify-between items-start md:items-center gap-4 {{ $n->is_read ? 'bg-[#F8F6F2] border-[#E2DDD5] opacity-80' : 'bg-white border-l-4 border-l-[#C59B27] border-[#E2DDD5] shadow-sm' }}">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl border text-xl flex items-center justify-center flex-shrink-0 {{ $iconClass }}">
                            <i class="bi {{ strtok($iconClass, ' ') }}"></i>
                        </div>
                        <div>
                            <div class="flex items-center gap-2.5">
                                <span class="text-[9px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-white border border-[#E2DDD5] text-[#4B4348]">
                                    {{ $n->type }}
                                </span>
                                <span class="text-[10px] text-[#4B4348] font-semibold uppercase">
                                    {{ \Carbon\Carbon::parse($n->created_at)->diffForHumans() }}
                                </span>
                                @if(!$n->is_read)
                                    <span class="w-2 h-2 rounded-full bg-[#DA291C] animate-pulse" title="Unread"></span>
                                @endif
                            </div>
                            <h4 class="text-[#181216] font-bold text-sm uppercase tracking-tight mt-1.5">{{ $n->title }}</h4>
                            <p class="text-[#4B4348] text-xs font-medium leading-relaxed mt-1">{{ $n->message }}</p>
                        </div>
                    </div>

                    @if(!$n->is_read)
                        <form action="{{ route('user.notification.read', $n->id) }}" method="POST" class="flex-shrink-0">
                            @csrf
                            <button type="submit" class="text-[10px] font-bold uppercase tracking-wider text-[#2D0A1E] hover:text-white px-3.5 py-1.5 bg-white hover:bg-[#2D0A1E] rounded-lg border border-[#E2DDD5] hover:border-[#2D0A1E] transition shadow-sm cursor-pointer">
                                Mark as Read
                            </button>
                        </form>
                    @endif
                </div>
            @empty
                <div class="py-16 text-center text-[#4B4348] italic text-xs">
                    <i class="bi bi-bell-slash text-3xl text-[#7A7177] mb-2 block"></i>
                    No notifications recorded.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection