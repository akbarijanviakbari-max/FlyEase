@extends('Layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between pb-4 border-b border-[#E2DDD5]">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-[#C59B27]"></span>
                <span class="text-[11px] font-bold tracking-wider text-[#C59B27] uppercase">Technical Operations</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-bold font-serif-luxury text-[#181216]">Report Technical Issue</h2>
            <p class="text-xs text-[#4B4348] mt-0.5">Submit maintenance work order and assign aviation technician team</p>
        </div>
        <a href="{{ route('admin.maintenance') }}" class="btn-secondary px-4 py-2 text-xs font-semibold flex items-center gap-1.5">
            <i class="bi bi-arrow-left"></i> Return to Maintenance
        </a>
    </div>

    <!-- Form Card -->
    <div class="admin-card p-6 sm:p-8">
        <form action="{{ route('maintenance.store') }}" method="POST" class="space-y-5">
            @csrf
            
            <div>
                <label class="block text-xs font-bold text-[#181216] mb-1">Select Aircraft Airframe *</label>
                <select name="aircraft_id" required 
                        class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none cursor-pointer transition">
                    <option value="" disabled selected>-- Choose Aircraft --</option>
                    @foreach($aircrafts as $a)
                        <option value="{{ $a['id'] }}">
                            {{ $a['tail_id'] }} · {{ $a['model'] }} ({{ $a['airline_name'] ?? 'FlyEase' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#181216] mb-1">Technical Issue Description *</label>
                <textarea name="issue" required minlength="5" rows="3" placeholder="Describe the mechanical, avionics, or cabin maintenance defect (e.g. Hydraulic actuator leak in landing gear assembly)..." 
                          class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl p-3 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none transition"></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1">Assigned Technician / Hangar Crew *</label>
                    <input type="text" name="tech" required minlength="3" placeholder="e.g. Tech Alpha Wing Crew" 
                           class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none transition">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1">Inspection Urgency *</label>
                    <select name="urgency" required 
                            class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none cursor-pointer transition">
                        <option value="Low">Low - Scheduled Routine Inspection</option>
                        <option value="Medium" selected>Medium - Defect Requires Rectification</option>
                        <option value="High">High - Mandatory Grounding (AOG)</option>
                    </select>
                </div>
            </div>

            <div class="pt-5 border-t border-[#E2DDD5] flex items-center justify-end gap-3">
                <a href="{{ route('admin.maintenance') }}" class="btn-secondary px-5 py-2.5 text-xs font-semibold">
                    Discard
                </a>
                <button type="submit" class="btn-crimson px-7 py-2.5 text-xs font-bold uppercase tracking-wider shadow">
                    Submit Maintenance Order
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
