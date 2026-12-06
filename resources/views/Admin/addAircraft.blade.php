@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between pb-4 border-b border-[#E2DDD5]">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-[#C59B27]"></span>
                <span class="text-[11px] font-bold tracking-wider text-[#C59B27] uppercase">Fleet Logistics</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-bold font-serif-luxury text-[#181216]">Register New Aircraft</h2>
            <p class="text-xs text-[#4B4348] mt-0.5">Enroll an airframe into the official commercial fleet registry</p>
        </div>
        <a href="{{ route('admin.fleet') }}" class="btn-secondary px-4 py-2 text-xs font-semibold flex items-center gap-1.5">
            <i class="bi bi-arrow-left"></i> Return to Fleet
        </a>
    </div>

    <!-- Form Card -->
    <div class="admin-card p-6 sm:p-8">
        <form action="{{ route('aircraft.store') }}" method="POST" class="space-y-5">
            @csrf 
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Tail ID -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1">Tail Registration ID *</label>
                    <input type="text" name="tail_id" required 
                           placeholder="e.g. VT-FEA or AI-254"
                           pattern="^[A-Z0-9]{2,5}-[A-Z0-9]{3,5}$"
                           title="Tail ID format XX-YYYY (e.g. VT-FEA)"
                           oninput="this.value = this.value.toUpperCase()"
                           class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-mono font-bold focus:border-[#C59B27] focus:bg-white outline-none transition uppercase">
                </div>

                <!-- Operating Carrier -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1">Operating Airline Carrier *</label>
                    <select name="airline_name" required 
                            class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none cursor-pointer transition">
                        <option value="" disabled selected>-- Select Carrier --</option>
                        <option value="FlyEase Premium">FlyEase Premium (FP)</option>
                        <option value="FlyEase Express">FlyEase Express (FX)</option>
                        <option value="FlyEase Air">FlyEase Air (FE)</option>
                        <option value="FlyEase Prime">FlyEase Prime (FPR)</option>
                        <option value="FlyEase Global">FlyEase Global (FG)</option>
                    </select>
                </div>

                <!-- Model -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1">Aircraft Model *</label>
                    <input type="text" name="model" required placeholder="e.g. Airbus A320neo or Boeing 787-9" 
                           class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none transition">
                </div>

                <!-- Seating Capacity -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1">Seating Capacity (Max Pax) *</label>
                    <input type="number" name="capacity" min="10" max="850" required placeholder="180" 
                           class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-mono font-bold focus:border-[#C59B27] focus:bg-white outline-none transition">
                </div>

                <!-- Status -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-[#181216] mb-1">Initial Airworthiness Status</label>
                    <select name="status" class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none cursor-pointer transition">
                        <option value="AVAILABLE">AVAILABLE - Operational Clearance</option>
                        <option value="SCHEDULED">SCHEDULED - Assigned to Timetable</option>
                        <option value="IN-FLIGHT">IN-FLIGHT - Airborne Service</option>
                        <option value="MAINTENANCE">MAINTENANCE - Routine Hangar Check</option>
                        <option value="GROUNDED">GROUNDED - Inactive / AOG</option>
                    </select>
                </div>
            </div>

            <div class="pt-5 border-t border-[#E2DDD5] flex items-center justify-end gap-3">
                <a href="{{ route('admin.fleet') }}" class="btn-secondary px-5 py-2.5 text-xs font-semibold">
                    Discard
                </a>
                <button type="submit" class="btn-crimson px-7 py-2.5 text-xs font-bold uppercase tracking-wider shadow">
                    Enroll Aircraft
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
