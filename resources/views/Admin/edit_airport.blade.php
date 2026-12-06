@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between pb-4 border-b border-[#E2DDD5]">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-[#C59B27]"></span>
                <span class="text-[11px] font-bold tracking-wider text-[#C59B27] uppercase">Station Infrastructure</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-bold font-serif-luxury text-[#181216]">Edit Hub Configuration</h2>
            <p class="text-xs text-[#4B4348] mt-0.5">Updating parameters for Airport Node: <strong class="text-[#181216]">{{ $airport->icao_code }}</strong> ({{ $airport->name }})</p>
        </div>
        <a href="{{ route('admin.directory') }}" class="btn-secondary px-4 py-2 text-xs font-semibold flex items-center gap-1.5">
            <i class="bi bi-arrow-left"></i> Return to Directory
        </a>
    </div>

    <!-- Form Card -->
    <div class="admin-card p-6 sm:p-8">
        <form action="{{ route('admin.updateAirport', $airport->id) }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Airport Name -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1">Official Airport Name *</label>
                    <input type="text" name="name" value="{{ $airport->name }}" required
                           class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none transition">
                </div>

                <!-- ICAO Code -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1">ICAO / IATA Code *</label>
                    <input type="text" name="icao_code" value="{{ $airport->icao_code }}" required
                           class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-mono font-bold focus:border-[#C59B27] focus:bg-white outline-none transition uppercase">
                </div>

                <!-- City -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1">City *</label>
                    <input type="text" name="city" value="{{ $airport->city }}" required
                           class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none transition">
                </div>

                <!-- Country -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1">Country *</label>
                    <input type="text" name="country" value="{{ $airport->country }}" required
                           class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none transition">
                </div>

                <!-- Region -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1">Region</label>
                    <select name="region" class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none cursor-pointer transition">
                        <option value="Asia Pacific" {{ $airport->region == 'Asia Pacific' ? 'selected' : '' }}>Asia Pacific</option>
                        <option value="Europe" {{ $airport->region == 'Europe' ? 'selected' : '' }}>Europe</option>
                        <option value="North America" {{ $airport->region == 'North America' ? 'selected' : '' }}>North America</option>
                        <option value="Middle East" {{ $airport->region == 'Middle East' ? 'selected' : '' }}>Middle East</option>
                    </select>
                </div>

                <!-- Timezone -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1">Operating Time Zone</label>
                    <select name="timezone" class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none cursor-pointer transition">
                        <option value="UTC+05:30" {{ ($airport->timezone ?? '') === 'UTC+05:30' ? 'selected' : '' }}>India (UTC+05:30)</option>
                        <option value="UTC+04:00" {{ ($airport->timezone ?? '') === 'UTC+04:00' ? 'selected' : '' }}>GST (UTC+04:00)</option>
                        <option value="UTC+00:00" {{ ($airport->timezone ?? '') === 'UTC+00:00' ? 'selected' : '' }}>GMT (UTC+00:00)</option>
                        <option value="UTC+01:00" {{ ($airport->timezone ?? '') === 'UTC+01:00' ? 'selected' : '' }}>CET (UTC+01:00)</option>
                        <option value="UTC+08:00" {{ ($airport->timezone ?? '') === 'UTC+08:00' ? 'selected' : '' }}>SGT (UTC+08:00)</option>
                        <option value="UTC-05:00" {{ ($airport->timezone ?? '') === 'UTC-05:00' ? 'selected' : '' }}>EST (UTC-05:00)</option>
                    </select>
                </div>

                <!-- Terminals -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1">Total Terminals</label>
                    <input type="number" name="terminals" value="{{ $airport->terminals }}" required
                           class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-mono focus:border-[#C59B27] focus:bg-white outline-none transition">
                </div>

                <!-- Daily Departures -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1">Daily Flight Capacity</label>
                    <input type="number" name="daily_flights" value="{{ $airport->daily_flights }}"
                           class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-mono focus:border-[#C59B27] focus:bg-white outline-none transition">
                </div>

                <!-- Operational Status -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-[#181216] mb-1">Airport Operating Status</label>
                    <select name="status" class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none cursor-pointer transition">
                        <option value="Active" {{ ($airport->status ?? 'Active') === 'Active' ? 'selected' : '' }}>Active Operational</option>
                        <option value="Inactive" {{ ($airport->status ?? 'Active') === 'Inactive' ? 'selected' : '' }}>Inactive / Suspended</option>
                    </select>
                </div>
            </div>

            <!-- Hub Classification -->
            <div>
                <label class="block text-xs font-bold text-[#181216] mb-2">Hub Classification Category</label>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    @php $types = ['Primary International Hub', 'Regional Hub', 'Tourism Hub']; @endphp
                    @foreach($types as $type)
                        <label class="p-3 bg-[#F7F5F0] hover:bg-[#E2DDD5]/50 border border-[#E2DDD5] rounded-xl cursor-pointer flex items-center gap-2.5 transition">
                            <input type="radio" name="hub_type" value="{{ $type }}" class="text-[#2D0A1E] focus:ring-[#C59B27]" {{ $airport->hub_type == $type ? 'checked' : '' }}>
                            <span class="text-xs font-semibold text-[#181216]">{{ $type }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="pt-5 border-t border-[#E2DDD5] flex items-center justify-end gap-3">
                <a href="{{ route('admin.directory') }}" class="btn-secondary px-5 py-2.5 text-xs font-semibold">
                    Discard Changes
                </a>
                <button type="submit" class="btn-crimson px-7 py-2.5 text-xs font-bold uppercase tracking-wider shadow">
                    Update Hub Infrastructure
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
