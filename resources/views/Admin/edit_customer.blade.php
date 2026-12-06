@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-[#E2DDD5]">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-[#C59B27]"></span>
                <span class="text-[11px] font-bold tracking-wider text-[#C59B27] uppercase">Passenger Account Administration</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-bold font-serif-luxury text-[#181216]">Edit Passenger Profile</h2>
            <p class="text-xs text-[#4B4348] mt-0.5">Editing credentials &amp; wallet balance for Customer ID #{{ $customer->id }}</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="badge-neutral font-mono">USR-{{ str_pad($customer->id, 5, '0', STR_PAD_LEFT) }}</span>
            <a href="{{ route('admin.customers') }}" class="btn-secondary px-4 py-2 text-xs font-semibold flex items-center gap-1.5">
                <i class="bi bi-arrow-left"></i> Return to Directory
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Profile Update -->
        <div class="lg:col-span-2">
            <div class="admin-card p-6 sm:p-8">
                <div class="pb-4 mb-6 border-b border-[#E2DDD5]">
                    <h3 class="text-base font-bold text-[#181216]">Personal Credentials</h3>
                    <p class="text-xs text-[#4B4348]">Update registered passenger name, email, and contact phone</p>
                </div>

                <form action="{{ route('admin.updateCustomer', $customer->id) }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-[#181216] mb-1">Full Legal Name *</label>
                            <input type="text" name="name" value="{{ $customer->name }}" required
                                   class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none transition">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-[#181216] mb-1">Email Address *</label>
                            <input type="email" name="email" value="{{ $customer->email }}" required
                                   class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none transition">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-[#181216] mb-1">Contact Phone</label>
                            <input type="text" name="contact" value="{{ $customer->contact }}"
                                   class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none transition">
                        </div>
                    </div>

                    <div class="pt-5 border-t border-[#E2DDD5] flex items-center justify-end gap-3">
                        <a href="{{ route('admin.customers') }}" class="btn-secondary px-5 py-2.5 text-xs font-semibold">
                            Discard
                        </a>
                        <button type="submit" class="btn-crimson px-6 py-2.5 text-xs font-bold uppercase tracking-wider shadow">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Wallet Management -->
        <div>
            <div class="admin-card p-6 sm:p-7 bg-white">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 bg-emerald-50 text-emerald-700 rounded-xl flex items-center justify-center border border-emerald-200">
                        <i class="bi bi-wallet2 text-lg"></i>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-[#181216]">FlyEase Wallet</h4>
                        <p class="text-[10px] text-[#4B4348]">Stored Travel Credits</p>
                    </div>
                </div>

                <div class="p-4 bg-[#F7F5F0] rounded-xl border border-[#E2DDD5] mb-5">
                    <span class="text-[10px] text-[#4B4348] font-bold uppercase tracking-wider block mb-0.5">Available Balance</span>
                    <h3 class="text-2xl font-bold font-mono text-emerald-800">₹{{ number_format($customer->credits ?? 0, 2) }}</h3>
                </div>

                <!-- Wallet Adjustment Form -->
                <form action="{{ route('admin.updateCustomer', $customer->id) }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="name" value="{{ $customer->name }}">
                    <input type="hidden" name="email" value="{{ $customer->email }}">
                    
                    <div>
                        <label class="block text-xs font-bold text-[#181216] mb-1">Adjust Credit Amount (₹)</label>
                        <input type="number" name="credits" value="{{ $customer->credits }}" step="0.01" min="0"
                               class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-mono font-medium focus:border-[#C59B27] focus:bg-white outline-none transition">
                    </div>
                    
                    <button type="submit" class="w-full bg-[#2D0A1E] hover:bg-[#4A1030] text-[#D4AF37] border border-[#D4AF37]/30 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider transition cursor-pointer shadow-sm">
                        Update Wallet Balance
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
