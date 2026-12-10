@extends('Layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between pb-4 border-b border-[#E2DDD5]">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-[#C59B27]"></span>
                <span class="text-[11px] font-bold tracking-wider text-[#C59B27] uppercase">Fleet Logistics</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-bold font-serif-luxury text-[#181216]">Edit Aircraft Profile</h2>
            <p class="text-xs text-[#4B4348] mt-0.5">Airframe Tail: <strong class="text-[#181216]">{{ $aircraft->tail_id }}</strong> ({{ $aircraft->model }})</p>
        </div>
        <a href="{{ route('admin.fleet') }}" class="btn-secondary px-4 py-2 text-xs font-semibold flex items-center gap-1.5">
            <i class="bi bi-arrow-left"></i> Return to Fleet
        </a>
    </div>

    <!-- Form Card -->
    <div class="admin-card p-6 sm:p-8">
        <form action="{{ route('admin.updateFleet', $aircraft->id) }}" method="POST" class="space-y-5">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Tail ID -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1">Tail Registration ID *</label>
                    <input type="text" name="tail_id" value="{{ $aircraft->tail_id }}" required
                           class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-mono font-bold focus:border-[#C59B27] focus:bg-white outline-none transition uppercase">
                </div>

                <!-- Carrier -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1">Operating Carrier *</label>
                    <input type="text" name="carrier_name" value="{{ $aircraft->airline_name ?? $aircraft->carrier_name }}" required
                           class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none transition">
                </div>

                <!-- Model -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1">Aircraft Model *</label>
                    <input type="text" name="model" value="{{ $aircraft->model }}" required
                           class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none transition">
                </div>

                <!-- Capacity -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1">Seating Capacity *</label>
                    <input type="number" name="capacity" value="{{ $aircraft->capacity }}" required min="10" max="850"
                           class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-mono font-bold focus:border-[#C59B27] focus:bg-white outline-none transition">
                </div>

                <!-- Status -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-[#181216] mb-1">Operational Airworthiness Status</label>
                    <select name="status" class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none cursor-pointer transition">
                        <option value="AVAILABLE" {{ strtoupper($aircraft->status) == 'AVAILABLE' ? 'selected' : '' }}>AVAILABLE - Ready for service</option>
                        <option value="SCHEDULED" {{ strtoupper($aircraft->status) == 'SCHEDULED' ? 'selected' : '' }}>SCHEDULED - Active rotation</option>
                        <option value="IN-FLIGHT" {{ strtoupper($aircraft->status) == 'IN-FLIGHT' ? 'selected' : '' }}>IN-FLIGHT - Airborne</option>
                        <option value="MAINTENANCE" {{ strtoupper($aircraft->status) == 'MAINTENANCE' ? 'selected' : '' }}>MAINTENANCE - Hangar check</option>
                        <option value="GROUNDED" {{ strtoupper($aircraft->status) == 'GROUNDED' ? 'selected' : '' }}>GROUNDED - AOG</option>
                    </select>
                </div>
            </div>

            <div class="pt-5 border-t border-[#E2DDD5] flex items-center justify-end gap-3">
                <a href="{{ route('admin.fleet') }}" class="btn-secondary px-5 py-2.5 text-xs font-semibold">
                    Discard Changes
                </a>
                <button type="submit" class="btn-crimson px-7 py-2.5 text-xs font-bold uppercase tracking-wider shadow">
                    Update Airframe
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
