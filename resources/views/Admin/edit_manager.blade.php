@extends('Layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between pb-4 border-b border-[#E2DDD5]">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-[#C59B27]"></span>
                <span class="text-[11px] font-bold tracking-wider text-[#C59B27] uppercase">Station Personnel</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-bold font-serif-luxury text-[#181216]">Edit Station Commander</h2>
            <p class="text-xs text-[#4B4348] mt-0.5">Updating official record for Commander ID #{{ $manager->id }}</p>
        </div>
        <a href="{{ route('admin.managers') }}" class="btn-secondary px-4 py-2 text-xs font-semibold flex items-center gap-1.5">
            <i class="bi bi-arrow-left"></i> Return to Managers
        </a>
    </div>

    <!-- Form Card -->
    <div class="admin-card p-6 sm:p-8">
        <form action="{{ route('admin.updateManager', $manager->id) }}" method="POST" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Full Name -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1.5">Full Name *</label>
                    <div class="flex items-center bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-3.5 py-2.5 focus-within:border-[#C59B27] focus-within:bg-white transition">
                        <i class="bi bi-person text-[#4B4348] mr-2.5 text-sm"></i>
                        <input type="text" name="name" value="{{ $manager->name }}" required
                               class="bg-transparent w-full text-xs font-medium text-[#181216] outline-none">
                    </div>
                </div>

                <!-- Email Address -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1.5">Official Email *</label>
                    <div class="flex items-center bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-3.5 py-2.5 focus-within:border-[#C59B27] focus-within:bg-white transition">
                        <i class="bi bi-envelope text-[#4B4348] mr-2.5 text-sm"></i>
                        <input type="email" name="email" value="{{ $manager->email }}" required
                               class="bg-transparent w-full text-xs font-medium text-[#181216] outline-none">
                    </div>
                </div>

                <!-- Contact Number -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1.5">Operations Contact</label>
                    <div class="flex items-center bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-3.5 py-2.5 focus-within:border-[#C59B27] focus-within:bg-white transition">
                        <i class="bi bi-telephone text-[#4B4348] mr-2.5 text-sm"></i>
                        <input type="text" name="contact" value="{{ $manager->contact ?? '+91' }}" 
                               class="bg-transparent w-full text-xs font-medium text-[#181216] outline-none">
                    </div>
                </div>

                <!-- Station Hub -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1.5">Assigned Station Hub</label>
                    <div class="flex items-center bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-3.5 py-2.5 focus-within:border-[#C59B27] focus-within:bg-white transition">
                        <i class="bi bi-geo-alt text-[#4B4348] mr-2.5 text-sm"></i>
                        <select name="hub" class="bg-transparent w-full text-xs font-medium text-[#181216] outline-none cursor-pointer">
                            <option value="Global HQ" {{ $manager->hub == 'Global HQ' ? 'selected' : '' }}>Global HQ (Central Command)</option>
                            <option value="BOM" {{ $manager->hub == 'BOM' || $manager->hub == 'Mumbai BOM' ? 'selected' : '' }}>Mumbai (BOM)</option>
                            <option value="DEL" {{ $manager->hub == 'DEL' || $manager->hub == 'Delhi DEL' ? 'selected' : '' }}>Delhi (DEL)</option>
                            <option value="BLR" {{ $manager->hub == 'BLR' ? 'selected' : '' }}>Bengaluru (BLR)</option>
                            <option value="AMD" {{ $manager->hub == 'AMD' ? 'selected' : '' }}>Ahmedabad (AMD)</option>
                            <option value="HYD" {{ $manager->hub == 'HYD' ? 'selected' : '' }}>Hyderabad (HYD)</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="pt-5 border-t border-[#E2DDD5] flex items-center justify-end gap-3">
                <a href="{{ route('admin.managers') }}" class="btn-secondary px-5 py-2.5 text-xs font-semibold">
                    Discard &amp; Return
                </a>
                <button type="submit" class="btn-crimson px-6 py-2.5 text-xs font-bold uppercase tracking-wider shadow">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
