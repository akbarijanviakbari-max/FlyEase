@extends('Layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between pb-4 border-b border-[#E2DDD5]">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-[#C59B27]"></span>
                <span class="text-[11px] font-bold tracking-wider text-[#C59B27] uppercase">Hub Infrastructure Registry</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-bold font-serif-luxury text-[#181216]">Register New Airport Hub</h2>
            <p class="text-xs text-[#4B4348] mt-0.5">Integrate domestic or international destination coordinates into FlyEase flight network</p>
        </div>
        <a href="{{ route('admin.directory') }}" class="btn-secondary px-4 py-2 text-xs font-semibold flex items-center gap-1.5">
            <i class="bi bi-arrow-left"></i> Return to Directory
        </a>
    </div>

    <!-- Form Card -->
    <div class="admin-card p-6 sm:p-8">
        <form action="{{ route('airport.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Hub Identity -->
                <div class="space-y-4">
                    <h3 class="text-xs font-bold text-[#181216] uppercase tracking-wider pb-2 border-b border-[#E2DDD5]">1. Airport Identity</h3>
                    
                    <div>
                        <label class="block text-xs font-bold text-[#181216] mb-1">Official Airport Name *</label>
                        <input type="text" name="name" placeholder="e.g. Chhatrapati Shivaji Maharaj International" required 
                               class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#181216] mb-1">ICAO / IATA Code (3 or 4 Letters) *</label>
                        <input type="text" name="icao_code" placeholder="e.g. BOM" required 
                               minlength="3" maxlength="4" pattern="^[A-Z]{3,4}$"
                               title="ICAO / IATA Code must be 3 or 4 uppercase letters"
                               oninput="this.value = this.value.toUpperCase()"
                               class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-mono font-bold focus:border-[#C59B27] focus:bg-white outline-none transition uppercase">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#181216] mb-1">Hub Type Classification *</label>
                        <input type="text" name="hub_type" placeholder="e.g. Primary Commercial Gateway" required 
                               class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none transition">
                    </div>
                </div>

                <!-- Location Details -->
                <div class="space-y-4">
                    <h3 class="text-xs font-bold text-[#181216] uppercase tracking-wider pb-2 border-b border-[#E2DDD5]">2. Geographical Location</h3>
                    
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-[#181216] mb-1">City *</label>
                            <input type="text" name="city" placeholder="Mumbai" required 
                                   class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#181216] mb-1">Country *</label>
                            <input type="text" name="country" placeholder="India" required 
                                   class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#181216] mb-1">Aviation Region</label>
                        <select name="region" class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none cursor-pointer transition">
                            <option value="Asia Pacific">Asia Pacific (India / Far East)</option>
                            <option value="Middle East">Middle East (Gulf Region)</option>
                            <option value="Europe">Europe (EU / UK)</option>
                            <option value="North America">North America</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-[#181216] mb-1">Timezone</label>
                            <select name="timezone" class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none cursor-pointer transition">
                                <option value="UTC+05:30">IST (UTC+05:30)</option>
                                <option value="UTC+04:00">GST (UTC+04:00)</option>
                                <option value="UTC+00:00">GMT (UTC+00:00)</option>
                                <option value="UTC+01:00">CET (UTC+01:00)</option>
                                <option value="UTC+08:00">SGT (UTC+08:00)</option>
                                <option value="UTC-05:00">EST (UTC-05:00)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#181216] mb-1">Operating Status</label>
                            <select name="status" class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none cursor-pointer transition">
                                <option value="Active">Active Operational</option>
                                <option value="Inactive">Inactive / Suspended</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Capacity Details -->
                <div class="md:col-span-2 pt-4 border-t border-[#E2DDD5]">
                    <h3 class="text-xs font-bold text-[#181216] uppercase tracking-wider mb-4">3. Terminal Capacity &amp; Traffic Baseline</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-[#181216] mb-1">Operational Terminals</label>
                            <input type="number" name="terminals" value="1" min="1" max="10" required 
                                   class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-mono focus:border-[#C59B27] focus:bg-white outline-none transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#181216] mb-1">Estimated Daily Departures</label>
                            <input type="number" name="daily_flights" value="10" min="0" max="3000" required
                                   class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-mono focus:border-[#C59B27] focus:bg-white outline-none transition">
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-5 border-t border-[#E2DDD5] flex items-center justify-end gap-3">
                <a href="{{ route('admin.directory') }}" class="btn-secondary px-5 py-2.5 text-xs font-semibold">
                    Discard
                </a>
                <button type="submit" class="btn-crimson px-7 py-2.5 text-xs font-bold uppercase tracking-wider shadow">
                    Register Airport Hub
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
