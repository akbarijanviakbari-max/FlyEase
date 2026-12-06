@extends('Layouts.manager')

@section('content')
<div class="max-w-2xl mx-auto space-y-6 animate-fadeIn">
    <!-- Header -->
    <div class="bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-xs flex justify-between items-center">
        <div>
            <span class="text-[10px] font-bold uppercase tracking-wider text-[#B48A1E] block mb-0.5">Baggage Allowance Policy</span>
            <h1 class="text-xl font-serif font-black text-[#181216] tracking-tight">Edit Class Policy: {{ $policy->class_name }}</h1>
        </div>
        <a href="{{ route('manager.baggage') }}" class="btn-secondary text-xs">
            <i class="bi bi-arrow-left"></i>
            <span>Back to Baggage</span>
        </a>
    </div>

    <!-- Edit Form Card -->
    <div class="manager-card p-6">
        <form action="{{ route('admin.updateBaggage', $policy->id) }}" method="POST" class="space-y-4">
            @csrf
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Cabin Weight -->
                <div>
                    <label class="text-xs font-bold text-[#181216] block mb-1">Allowed Cabin Baggage (kg)</label>
                    <input type="number" step="0.1" name="cabin_weight" value="{{ $policy->cabin_weight }}" required
                        class="manager-input w-full font-mono font-bold">
                </div>

                <!-- Checked Weight -->
                <div>
                    <label class="text-xs font-bold text-[#181216] block mb-1">Allowed Check-in Baggage (kg)</label>
                    <input type="number" step="0.1" name="checkin_weight" value="{{ $policy->checkin_weight }}" required
                        class="manager-input w-full font-mono font-bold">
                </div>
            </div>

            <!-- Excess Fee -->
            <div>
                <label class="text-xs font-bold text-[#181216] block mb-1">Excess Weight Surcharge (₹ per kg)</label>
                <input type="number" step="1" name="excess_fee_per_kg" value="{{ $policy->excess_fee_per_kg }}" required
                    class="manager-input w-full font-mono font-bold">
            </div>

            <div class="pt-4 border-t border-[#EFECE6] flex justify-end gap-3">
                <a href="{{ route('manager.baggage') }}" class="btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn-crimson">
                    Commit Policy Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
