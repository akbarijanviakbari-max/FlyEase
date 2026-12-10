@extends('Layouts.admin')

@section('content')
<div class="space-y-6 animate-fadeIn max-w-5xl mx-auto"> 
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-sm">
        <div>
            <h1 class="text-2xl font-serif font-black text-[#181216] tracking-tight">Global System Configuration</h1>
            <p class="text-xs text-[#4B4348] mt-0.5">Master control parameters, pricing multipliers, tax policies, and automated maintenance thresholds</p>
        </div>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- Pricing Engine Card -->
            <div class="admin-card p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3 pb-4 border-b border-[#EFECE6] mb-5">
                        <div class="w-10 h-10 rounded-xl bg-[#065F46]/10 flex items-center justify-center text-[#065F46]">
                            <i class="bi bi-graph-up-arrow text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-[#181216]">Dynamic Pricing Engine</h2>
                            <p class="text-[11px] text-[#4B4348]">Class multipliers calculated against base route nautical miles</p>
                        </div>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="grid grid-cols-3 gap-3">
                            <label class="block">
                                <span class="text-[11px] font-bold text-[#4B4348] block mb-1">Economy</span>
                                <div class="relative">
                                    <input type="number" step="0.1" name="settings[multiplier_economy]" value="{{ $settings['multiplier_economy'] ?? '1.0' }}" 
                                           class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl p-2.5 text-[#181216] font-mono font-bold text-xs focus:border-[#2D0A1E] focus:ring-1 focus:ring-[#2D0A1E] outline-none transition-all">
                                    <span class="absolute right-3 top-2.5 text-[#7A7177] font-bold text-xs">x</span>
                                </div>
                            </label>
                            <label class="block">
                                <span class="text-[11px] font-bold text-[#4B4348] block mb-1">Business</span>
                                <div class="relative">
                                    <input type="number" step="0.1" name="settings[multiplier_business]" value="{{ $settings['multiplier_business'] ?? '2.5' }}" 
                                           class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl p-2.5 text-[#181216] font-mono font-bold text-xs focus:border-[#2D0A1E] focus:ring-1 focus:ring-[#2D0A1E] outline-none transition-all">
                                    <span class="absolute right-3 top-2.5 text-[#7A7177] font-bold text-xs">x</span>
                                </div>
                            </label>
                            <label class="block">
                                <span class="text-[11px] font-bold text-[#4B4348] block mb-1">First Class</span>
                                <div class="relative">
                                    <input type="number" step="0.1" name="settings[multiplier_first]" value="{{ $settings['multiplier_first'] ?? '5.0' }}" 
                                           class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl p-2.5 text-[#181216] font-mono font-bold text-xs focus:border-[#2D0A1E] focus:ring-1 focus:ring-[#2D0A1E] outline-none transition-all">
                                    <span class="absolute right-3 top-2.5 text-[#7A7177] font-bold text-xs">x</span>
                                </div>
                            </label>
                        </div>

                        <label class="block">
                            <span class="text-[11px] font-bold text-[#4B4348] block mb-1">Base Rate per Kilometer</span>
                            <div class="relative">
                                <input type="number" name="settings[base_fare_km]" value="{{ $settings['base_fare_km'] ?? '12' }}" 
                                       class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl p-2.5 text-[#181216] font-mono font-bold text-xs focus:border-[#2D0A1E] focus:ring-1 focus:ring-[#2D0A1E] outline-none transition-all">
                                <span class="absolute right-3 top-2.5 text-[#7A7177] text-xs font-bold">INR</span>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Financial Protocol Card -->
            <div class="admin-card p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3 pb-4 border-b border-[#EFECE6] mb-5">
                        <div class="w-10 h-10 rounded-xl bg-[#2D0A1E]/10 flex items-center justify-center text-[#2D0A1E]">
                            <i class="bi bi-cash-stack text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-[#181216]">Financial & Taxation Rules</h2>
                            <p class="text-[11px] text-[#4B4348]">Statutory GST rates and passenger cancellation deductions</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <label class="block">
                            <span class="text-[11px] font-bold text-[#4B4348] block mb-1">Cancellation Refund Deduction Fee</span>
                            <div class="relative">
                                <input type="number" name="settings[refund_fee_pct]" value="{{ $settings['refund_fee_pct'] ?? '15' }}" 
                                       class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl p-2.5 text-[#181216] font-mono font-bold text-xs focus:border-[#2D0A1E] focus:ring-1 focus:ring-[#2D0A1E] outline-none transition-all">
                                <span class="absolute right-3 top-2.5 text-[#7A7177] font-bold text-xs">%</span>
                            </div>
                        </label>

                        <label class="block">
                            <span class="text-[11px] font-bold text-[#4B4348] block mb-1">Aviation Service Tax / GST Rate</span>
                            <div class="relative">
                                <input type="number" name="settings[service_tax]" value="{{ $settings['service_tax'] ?? '18' }}" 
                                       class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl p-2.5 text-[#181216] font-mono font-bold text-xs focus:border-[#2D0A1E] focus:ring-1 focus:ring-[#2D0A1E] outline-none transition-all">
                                <span class="absolute right-3 top-2.5 text-[#7A7177] font-bold text-xs">%</span>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Fleet Safety Protocol Card -->
            <div class="admin-card p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3 pb-4 border-b border-[#EFECE6] mb-5">
                        <div class="w-10 h-10 rounded-xl bg-[#92400E]/10 flex items-center justify-center text-[#92400E]">
                            <i class="bi bi-shield-check text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-[#181216]">Fleet Safety Protocol</h2>
                            <p class="text-[11px] text-[#4B4348]">Airworthiness inspection triggers and automated grounding</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="flex justify-between items-center bg-[#F7F5F0] p-3.5 rounded-xl border border-[#E2DDD5]">
                            <div>
                                <p class="text-[#181216] text-xs font-bold">Automated Grounding Logic</p>
                                <p class="text-[11px] text-[#4B4348]">Automatically flag aircraft when flight hours exceed limits</p>
                            </div>
                            <input type="checkbox" name="settings[auto_ground]" value="1" 
                                   {{ ($settings['auto_ground'] ?? '') == '1' ? 'checked' : '' }} class="w-5 h-5 accent-[#2D0A1E] cursor-pointer">
                        </div>

                        <label class="block">
                            <span class="text-[11px] font-bold text-[#4B4348] block mb-1">Maintenance Warning Threshold (Flight Hours)</span>
                            <input type="number" name="settings[maint_threshold]" value="{{ $settings['maint_threshold'] ?? '500' }}" 
                                   class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl p-2.5 text-[#181216] font-mono font-bold text-xs focus:border-[#2D0A1E] focus:ring-1 focus:ring-[#2D0A1E] outline-none transition-all">
                        </label>
                    </div>
                </div>
            </div>

            <!-- System Identity & Maintenance Mode Card -->
            <div class="admin-card p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3 pb-4 border-b border-[#EFECE6] mb-5">
                        <div class="w-10 h-10 rounded-xl bg-[#2D0A1E]/10 flex items-center justify-center text-[#2D0A1E]">
                            <i class="bi bi-sliders text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-[#181216]">System Support & Status</h2>
                            <p class="text-[11px] text-[#4B4348]">Administrative dispatch email and system maintenance switch</p>
                        </div>
                    </div>
                    
                    <label class="block mb-4">
                        <span class="text-[11px] font-bold text-[#4B4348] block mb-1">Operational Support Contact Email</span>
                        <input type="email" name="settings[support_email]" value="{{ $settings['support_email'] ?? 'ops@flyease.com' }}" 
                               class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl p-2.5 text-[#181216] font-mono text-xs focus:border-[#2D0A1E] focus:ring-1 focus:ring-[#2D0A1E] outline-none transition-all">
                    </label>
                </div>

                <div class="p-4 bg-[#FEF2F2] border border-[#FECACA] rounded-xl flex items-center justify-between">
                    <div>
                        <p class="text-[#991B1B] text-xs font-bold">Emergency Maintenance Lockdown</p>
                        <p class="text-[11px] text-[#4B4348]">Temporarily freeze public customer booking engines</p>
                    </div>
                    <input type="checkbox" name="settings[maintenance_mode]" value="1" 
                           {{ ($settings['maintenance_mode'] ?? '') == '1' ? 'checked' : '' }} class="w-5 h-5 accent-[#DA291C] cursor-pointer">
                </div>
            </div>
        </div>

        <div class="flex justify-center pt-4">
            <button type="submit" class="btn-crimson inline-flex items-center gap-2 px-8 py-3 text-xs tracking-wider shadow-md">
                <i class="bi bi-check2-circle text-base"></i>
                <span>Synchronize Global Settings</span>
            </button>
        </div>

    </form>
</div>
@endsection
