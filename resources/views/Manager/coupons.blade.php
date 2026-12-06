@extends('Layouts.manager')

@section('content')
<div class="max-w-6xl mx-auto space-y-6 animate-fadeIn">
    <!-- Header -->
    <div class="bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-xs flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#2D0A1E]/8 text-[#2D0A1E] text-xs font-bold uppercase tracking-wider mb-2">
                <i class="bi bi-percent text-[#B48A1E]"></i> Fare Incentives
            </div>
            <h1 class="text-2xl font-serif font-black text-[#181216] tracking-tight">Promotional Campaigns &amp; Vouchers</h1>
            <p class="text-xs text-[#4B4348] mt-1 font-medium">Active discount code registries, passenger redemption rates, and marketing yield data.</p>
        </div>
        <span class="badge-neutral text-xs">
            Read-Only Operations
        </span>
    </div>

    <!-- Info Notice -->
    <div class="bg-[#FAF8F5] border border-[#E2DDD5] p-5 rounded-2xl flex items-center gap-4">
        <div class="w-10 h-10 rounded-xl bg-[#2D0A1E]/8 border border-[#2D0A1E]/15 flex items-center justify-center text-[#2D0A1E] flex-shrink-0 text-lg">
            <i class="bi bi-shield-lock-fill"></i>
        </div>
        <div>
            <h2 class="text-xs font-bold text-[#181216] uppercase tracking-wider">Operational Policy Authorization</h2>
            <p class="text-[11px] text-[#4B4348] leading-relaxed mt-0.5">Station managers maintain view-only visibility into active voucher registries. Contact System Administration for coupon code creation or quota modifications.</p>
        </div>
    </div>

    <!-- Grid List -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($coupons as $coupon)
        <div class="manager-card p-6 relative overflow-hidden flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[10px] text-[#7A7177] font-mono font-bold tracking-widest uppercase">PROMO CODE</span>
                    @if($coupon->is_active)
                        <span class="badge-success text-[10px]">Active</span>
                    @else
                        <span class="badge-danger text-[10px]">Inactive</span>
                    @endif
                </div>
                
                <h3 class="text-2xl font-black font-mono text-[#2D0A1E] tracking-wider uppercase">{{ $coupon->code }}</h3>
                <p class="text-[#DA291C] font-bold text-xs mt-1">{{ $coupon->discount_percentage }}% Instant Discount</p>
            </div>
            
            <div class="mt-6 border-t border-[#EFECE6] pt-4">
                <div class="flex justify-between items-center mb-1 text-xs">
                    <span class="text-[#4B4348] font-medium">Redemptions:</span>
                    <span class="text-[#181216] font-bold font-mono">{{ $coupon->used_count }} / {{ $coupon->usage_limit ?? '100+' }}</span>
                </div>
                <div class="w-full bg-[#E2DDD5] h-1.5 rounded-full overflow-hidden mb-2">
                    <div class="bg-[#2D0A1E] h-full rounded-full" style="width: {{ min(100, (($coupon->used_count / max(1, $coupon->usage_limit)) * 100)) }}%"></div>
                </div>
                <span class="text-[10px] text-[#7A7177] block text-right italic">
                    Managed by Central Finance
                </span>
            </div>
        </div>
        @empty
        <div class="col-span-3 manager-card p-12 text-center text-[#7A7177] italic font-medium text-xs">
            <i class="bi bi-ticket-perforated text-3xl opacity-40 block mb-2"></i>
            No active promotional campaigns loaded.
        </div>
        @endforelse
    </div>
</div>
@endsection
