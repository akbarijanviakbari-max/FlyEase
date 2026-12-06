@extends('layouts.admin')

@section('content')
<div class="space-y-6 animate-fadeIn max-w-5xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-sm">
        <div>
            <h1 class="text-2xl font-serif font-black text-[#181216] tracking-tight">System Notification Center</h1>
            <p class="text-xs text-[#4B4348] mt-0.5">Real-time flight status alerts, booking transactions, and airworthiness warnings</p>
        </div>
        
        <form action="{{ route('admin.notifications.clear') }}" method="POST" onsubmit="return confirm('Clear all notification logs from the system?');">
            @csrf
            <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#FEF2F2] border border-[#FECACA] hover:bg-[#DA291C] hover:text-white text-[#991B1B] font-bold text-xs rounded-xl transition-all shadow-xs">
                <i class="bi bi-trash3"></i>
                <span>Clear All Logs</span>
            </button>
        </form>
    </div>

    <!-- Notification Feed Card -->
    <div class="admin-card overflow-hidden">
        <div class="p-5 border-b border-[#EFECE6] bg-[#FAF8F5] flex items-center justify-between">
            <h2 class="text-sm font-bold text-[#181216]">Operational Notification Feed</h2>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#065F46]/10 text-[#065F46] border border-[#065F46]/20">
                <span class="w-1.5 h-1.5 rounded-full bg-[#065F46] animate-pulse"></span>
                Live Feed
            </span>
        </div>
        
        <div class="divide-y divide-[#EFECE6]">
            @forelse($notifications as $notif)
            <div class="p-5 flex items-start gap-4 hover:bg-[#FAF8F5] transition {{ $notif->is_read ? 'opacity-70 bg-[#FBF9F6]' : 'bg-white' }}">
                <div class="mt-0.5 flex-shrink-0">
                    @if($notif->type === 'Booking')
                        <div class="w-10 h-10 rounded-xl bg-[#2D0A1E]/10 text-[#2D0A1E] flex items-center justify-center text-lg">
                            <i class="bi bi-ticket-detailed-fill"></i>
                        </div>
                    @elseif($notif->type === 'Payment')
                        <div class="w-10 h-10 rounded-xl bg-[#065F46]/10 text-[#065F46] flex items-center justify-center text-lg">
                            <i class="bi bi-currency-rupee"></i>
                        </div>
                    @elseif($notif->type === 'Cancellation')
                        <div class="w-10 h-10 rounded-xl bg-[#991B1B]/10 text-[#991B1B] flex items-center justify-center text-lg">
                            <i class="bi bi-x-circle-fill"></i>
                        </div>
                    @elseif($notif->type === 'Warning')
                        <div class="w-10 h-10 rounded-xl bg-[#92400E]/10 text-[#92400E] flex items-center justify-center text-lg">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                        </div>
                    @else
                        <div class="w-10 h-10 rounded-xl bg-[#7A7177]/10 text-[#4B4348] flex items-center justify-center text-lg">
                            <i class="bi bi-info-circle-fill"></i>
                        </div>
                    @endif
                </div>

                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-xs font-bold text-[#181216] truncate">{{ $notif->title }}</h3>
                        <span class="text-[11px] text-[#7A7177] font-mono flex-shrink-0">{{ $notif->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-xs text-[#4B4348] mt-1 leading-relaxed">{{ $notif->message }}</p>
                </div>

                @if(!$notif->is_read)
                <div class="flex-shrink-0">
                    <form action="{{ route('admin.notifications.read', $notif->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="text-xs font-bold text-[#2D0A1E] hover:text-[#DA291C] bg-[#F7F5F0] hover:bg-[#EFECE6] px-3 py-1.5 rounded-lg border border-[#E2DDD5] transition-all">
                            Mark Read
                        </button>
                    </form>
                </div>
                @endif
            </div>
            @empty
            <div class="py-16 text-center text-[#7A7177] italic font-medium">
                <i class="bi bi-bell-slash text-3xl opacity-40 block mb-2"></i>
                No operational notifications currently logged.
            </div>
            @endforelse
        </div>

        @if($notifications->hasPages())
        <div class="px-6 py-4 border-t border-[#EFECE6] bg-[#FAF8F5]">
            {{ $notifications->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
