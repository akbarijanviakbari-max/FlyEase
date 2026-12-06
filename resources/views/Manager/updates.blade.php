@extends('Layouts.manager')

@section('content')
<div class="max-w-6xl mx-auto space-y-6 animate-fadeIn">
    <!-- Header -->
    <div class="bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-xs flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#2D0A1E]/8 text-[#2D0A1E] text-xs font-bold uppercase tracking-wider mb-2">
                <i class="bi bi-broadcast text-[#DA291C]"></i> Communications Dispatch
            </div>
            <h1 class="text-2xl font-serif font-black text-[#181216] tracking-tight">Status Broadcasts &amp; Passenger Alerts</h1>
            <p class="text-xs text-[#4B4348] mt-1 font-medium">Broadcast live gate changes, boarding calls, and flight delay advisories directly to passengers.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Broadcast Form -->
        <div class="lg:col-span-2 manager-card p-6">
            <h2 class="text-xs font-bold text-[#181216] uppercase tracking-wider mb-5 pb-3 border-b border-[#EFECE6]">Dispatch New Broadcast</h2>
            
            <form action="{{ route('manager.send_alert') }}" method="POST" class="space-y-4">
                @csrf
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="text-[11px] font-bold text-[#4B4348] uppercase tracking-wider block mb-1">Target Flight</label>
                        <select name="flight_id" required class="manager-select w-full font-semibold">
                            <option value="">Select Flight</option>
                            @foreach($flights as $f)
                                <option value="{{ $f->id }}">{{ $f->flight_number }} - {{ $f->departureAirport->icao_code ?? '???' }} → {{ $f->arrivalAirport->icao_code ?? '???' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-[11px] font-bold text-[#4B4348] uppercase tracking-wider block mb-1">Alert Classification</label>
                        <select name="type" required class="manager-select w-full font-semibold">
                            <option value="Information">General Information</option>
                            <option value="Boarding">Gate &amp; Boarding Call</option>
                            <option value="Emergency">Operational Delay / Advisory</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="text-[11px] font-bold text-[#4B4348] uppercase tracking-wider block mb-1">Broadcast Announcement Message</label>
                    <textarea name="message" id="broadcastMessageInput" rows="4" placeholder="Enter passenger announcement text..." required 
                              class="manager-input w-full resize-none leading-relaxed text-xs"></textarea>
                </div>

                <input type="hidden" name="priority" value="1">

                <button type="submit" class="btn-crimson w-full py-3">
                    <i class="bi bi-broadcast"></i>
                    <span>Push Live Announcement</span>
                </button>
            </form>
        </div>

        <!-- Presets Box -->
        <div class="space-y-4">
            <h2 class="text-xs font-bold text-[#181216] uppercase tracking-wider px-1">Quick Broadcast Presets</h2>
            
            <button type="button" onclick="document.getElementById('broadcastMessageInput').value='Boarding has commenced for this flight. All confirmed passengers holding boarding passes please report to Gate at this time.';" 
                    class="w-full text-left bg-white p-4 rounded-xl border border-[#E2DDD5] border-l-4 border-l-[#B48A1E] hover:border-[#2D0A1E] transition-all shadow-xs group">
                <span class="text-[10px] font-bold text-[#B48A1E] uppercase tracking-wider block mb-0.5">Boarding Announcement</span>
                <p class="text-xs text-[#181216] font-medium leading-snug">"Boarding has commenced. Please report to departure gate."</p>
            </button>

            <button type="button" onclick="document.getElementById('broadcastMessageInput').value='Attention passengers: Departure gate for this flight has been reassigned. Please verify updated monitors and proceed to the designated gate.';" 
                    class="w-full text-left bg-white p-4 rounded-xl border border-[#E2DDD5] border-l-4 border-l-[#2D0A1E] hover:border-[#2D0A1E] transition-all shadow-xs group">
                <span class="text-[10px] font-bold text-[#2D0A1E] uppercase tracking-wider block mb-0.5">Gate Reassignment</span>
                <p class="text-xs text-[#181216] font-medium leading-snug">"Flight gate has been reassigned. Please check updated monitors."</p>
            </button>

            <button type="button" onclick="document.getElementById('broadcastMessageInput').value='Flight status updated to Delayed. Adverse weather conditions at destination have halted standard departure operations.';" 
                    class="w-full text-left bg-white p-4 rounded-xl border border-[#E2DDD5] border-l-4 border-l-[#DA291C] hover:border-[#2D0A1E] transition-all shadow-xs group">
                <span class="text-[10px] font-bold text-[#DA291C] uppercase tracking-wider block mb-0.5">Weather Delay Notice</span>
                <p class="text-xs text-[#181216] font-medium leading-snug">"Flight delayed due to adverse destination weather conditions."</p>
            </button>
        </div>
    </div>

    <!-- Activity Log table of Broadcasts -->
    <div class="manager-card overflow-hidden">
        <div class="px-6 py-4 bg-[#FAF8F5] border-b border-[#EFECE6] flex items-center justify-between">
            <h2 class="text-xs font-bold text-[#181216] uppercase tracking-wider">Recent Broadcast Logs</h2>
            <span class="text-[11px] text-[#4B4348] font-medium">{{ $alerts->count() }} logged</span>
        </div>
        <div class="overflow-x-auto">
            <table class="manager-table">
                <thead>
                    <tr>
                        <th class="px-6 py-3.5">Timestamp</th>
                        <th class="px-6 py-3.5">Flight</th>
                        <th class="px-6 py-3.5">Classification</th>
                        <th class="px-6 py-3.5">Alert Message</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alerts as $alert)
                    <tr>
                        <td class="px-6 py-3.5 text-[#7A7177] font-mono text-xs">{{ $alert->created_at->format('d M H:i') }}</td>
                        <td class="px-6 py-3.5 text-[#2D0A1E] font-bold font-mono tracking-wider text-xs">{{ $alert->flight->flight_number ?? '??' }}</td>
                        <td class="px-6 py-3.5">
                            @php
                                $clsBadge = match(strtolower($alert->type ?? '')) {
                                    'boarding' => 'badge-warning',
                                    'emergency' => 'badge-danger',
                                    default => 'badge-info',
                                };
                            @endphp
                            <span class="{{ $clsBadge }}">
                                {{ $alert->type }}
                            </span>
                        </td>
                        <td class="px-6 py-3.5 text-[#181216] font-medium text-xs leading-relaxed max-w-md">{{ $alert->message }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-[#7A7177] italic font-medium text-xs">No active passenger broadcasts recorded.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
