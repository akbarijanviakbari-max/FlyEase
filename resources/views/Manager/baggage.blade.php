@extends('Layouts.manager')

@section('content')
<div class="max-w-7xl mx-auto space-y-6 animate-fadeIn">
    <!-- Header -->
    <div class="bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-xs flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#2D0A1E]/8 text-[#2D0A1E] text-xs font-bold uppercase tracking-wider mb-2">
                <i class="bi bi-box-seam text-[#B48A1E]"></i> Ground Cargo &amp; Baggage
            </div>
            <h1 class="text-2xl font-serif font-black text-[#181216] tracking-tight">Baggage Operations &amp; Excess Fares</h1>
            <p class="text-xs text-[#4B4348] mt-1 font-medium">Log passenger baggage, verify cabin &amp; check-in allowances, and calculate excess baggage fees.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Record Baggage Form -->
        <div class="lg:col-span-2 manager-card p-6">
            <h2 class="text-xs font-bold text-[#181216] uppercase tracking-wider mb-5 pb-3 border-b border-[#EFECE6]">Log Passenger Baggage</h2>
            
            <form action="{{ route('manager.baggage.register') }}" method="POST" class="space-y-4">
                @csrf
                
                <!-- Select Passenger Booking -->
                <div>
                    <label class="text-[11px] font-bold text-[#4B4348] uppercase tracking-wider block mb-1">Passenger Booking Record</label>
                    <select name="booking_id" required class="manager-select w-full font-semibold">
                        <option value="">Select Passenger PNR</option>
                        @foreach($activeBookings as $b)
                            <option value="{{ $b->id }}">
                                {{ $b->passenger_name }} (PNR: {{ $b->pnr_code }}) — Flight: {{ $b->flight->flight_number }} [Class: {{ $b->class }}]
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <!-- Baggage Weight -->
                    <div>
                        <label class="text-[11px] font-bold text-[#4B4348] uppercase tracking-wider block mb-1">Total Weight (kg)</label>
                        <input type="number" step="0.1" name="weight" min="0.1" max="150" placeholder="e.g. 18.5" required
                            class="manager-input w-full font-mono font-bold">
                    </div>

                    <!-- Number of Bags -->
                    <div>
                        <label class="text-[11px] font-bold text-[#4B4348] uppercase tracking-wider block mb-1">Number of Bags</label>
                        <input type="number" name="number_of_bags" value="1" min="1" max="15" required
                            class="manager-input w-full font-mono font-bold">
                    </div>

                    <!-- Initial Baggage Status -->
                    <div>
                        <label class="text-[11px] font-bold text-[#4B4348] uppercase tracking-wider block mb-1">Tracking Status</label>
                        <select name="status" required class="manager-select w-full font-semibold">
                            <option value="Pending">Pending</option>
                            <option value="Checked-in" selected>Checked-in</option>
                            <option value="Loaded">Loaded</option>
                            <option value="Unloaded">Unloaded</option>
                            <option value="Issue">Issue Flagged</option>
                            <option value="Lost">Lost</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Optional Specific Tag -->
                    <div>
                        <label class="text-[11px] font-bold text-[#4B4348] uppercase tracking-wider block mb-1">Bag Tag Number (Optional)</label>
                        <input type="text" name="tag_number" placeholder="Leave empty for auto-tag"
                            class="manager-input w-full font-mono uppercase">
                    </div>

                    <!-- Issues Notes -->
                    <div>
                        <label class="text-[11px] font-bold text-[#4B4348] uppercase tracking-wider block mb-1">Operational Notes / Issue Remarks</label>
                        <input type="text" name="issues" placeholder="e.g. Fragile, oversize carton"
                            class="manager-input w-full">
                    </div>
                </div>

                <button type="submit" class="btn-crimson w-full py-3">
                    <i class="bi bi-box-seam"></i>
                    <span>Register Baggage &amp; Check Limits</span>
                </button>
            </form>
        </div>

        <!-- Limits Policy Sidebar Cards -->
        <div class="space-y-4">
            <h2 class="text-xs font-bold text-[#181216] uppercase tracking-wider px-1">Cabin &amp; Checked Baggage Rules</h2>
            
            @foreach($policies as $policy)
            <div class="manager-card p-4 relative overflow-hidden">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-[#181216] uppercase font-serif">{{ $policy->class_name }} Class</span>
                    <a href="{{ route('admin.editBaggage', $policy->id) }}" class="text-[10px] text-[#B48A1E] hover:text-[#2D0A1E] font-bold uppercase">
                        Edit
                    </a>
                </div>
                <div class="grid grid-cols-2 gap-2 text-xs text-[#4B4348] py-1">
                    <p>Cabin: <strong class="text-[#181216]">{{ $policy->cabin_weight }} kg</strong></p>
                    <p>Checked: <strong class="text-[#181216]">{{ $policy->checkin_weight }} kg</strong></p>
                </div>
                <p class="text-[11px] text-[#DA291C] font-semibold mt-1">Excess Surcharge: ₹{{ number_format($policy->excess_fee_per_kg) }} / kg</p>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Active Baggage Registry -->
    <div class="manager-card overflow-hidden">
        <div class="px-6 py-4 bg-[#FAF8F5] border-b border-[#EFECE6] flex items-center justify-between">
            <h2 class="text-xs font-bold text-[#181216] uppercase tracking-wider">Baggage Manifest Registry</h2>
            <span class="text-xs font-semibold text-[#4B4348]">{{ $baggages->count() }} bags logged</span>
        </div>

        <div class="overflow-x-auto">
            <table class="manager-table">
                <thead>
                    <tr>
                        <th class="px-5 py-3.5">Passenger Details</th>
                        <th class="px-5 py-3.5">Flight Info</th>
                        <th class="px-5 py-3.5">Tag Number</th>
                        <th class="px-5 py-3.5">Pcs &amp; Weight</th>
                        <th class="px-5 py-3.5">Excess Fee</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Quick Update</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($baggages as $bag)
                    <tr>
                        <td class="px-5 py-3.5">
                            <span class="font-bold text-xs text-[#181216] block">{{ $bag->booking->passenger_name ?? 'Anonymous' }}</span>
                            <span class="text-[10px] text-[#DA291C] font-mono font-bold">PNR: {{ $bag->booking->pnr_code ?? '??' }} ({{ $bag->booking->class ?? '--' }})</span>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="text-[#2D0A1E] font-bold font-mono tracking-wider text-xs block">{{ $bag->booking->flight->flight_number ?? '??' }}</span>
                            <span class="text-[10px] text-[#4B4348] block">{{ $bag->booking->flight->departureAirport->icao_code ?? '' }} → {{ $bag->booking->flight->arrivalAirport->icao_code ?? '' }}</span>
                        </td>
                        <td class="px-5 py-3.5 font-mono text-[#181216] text-xs font-bold">{{ $bag->tag_number }}</td>
                        <td class="px-5 py-3.5">
                            <span class="text-[#181216] font-bold font-mono text-xs">{{ $bag->weight }} kg</span>
                            <span class="text-[10px] text-[#7A7177] block">{{ $bag->number_of_bags }} bag(s)</span>
                        </td>
                        <td class="px-5 py-3.5">
                            @if($bag->excess_fee > 0)
                                <span class="badge-danger font-mono text-[10px]">₹{{ number_format($bag->excess_fee) }} Due</span>
                            @else
                                <span class="text-[#7A7177] text-xs font-bold font-mono">₹0.00</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            @php
                                $bagBadge = match(strtolower($bag->status ?? '')) {
                                    'loaded', 'checked-in' => 'badge-success',
                                    'pending', 'unloaded' => 'badge-warning',
                                    default => 'badge-danger',
                                };
                            @endphp
                            <span class="{{ $bagBadge }}">
                                {{ $bag->status }}
                            </span>
                            @if($bag->issues)
                                <p class="text-[10px] text-[#991B1B] mt-1 italic">Remarks: "{{ $bag->issues }}"</p>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <form action="{{ route('manager.baggage.issue', $bag->id) }}" method="POST" class="inline-flex items-center gap-1.5 justify-end">
                                @csrf
                                <input type="text" name="issues" value="{{ $bag->issues }}" placeholder="Remarks..." 
                                       class="manager-input py-1 px-2 text-[11px] w-28">
                                <select name="status" class="manager-select py-1 px-2 text-[11px] font-bold">
                                    <option value="Pending" {{ $bag->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="Checked-in" {{ $bag->status == 'Checked-in' ? 'selected' : '' }}>Checked-in</option>
                                    <option value="Loaded" {{ $bag->status == 'Loaded' ? 'selected' : '' }}>Loaded</option>
                                    <option value="Unloaded" {{ $bag->status == 'Unloaded' ? 'selected' : '' }}>Unloaded</option>
                                    <option value="Issue" {{ $bag->status == 'Issue' ? 'selected' : '' }}>Issue</option>
                                    <option value="Lost" {{ $bag->status == 'Lost' ? 'selected' : '' }}>Lost</option>
                                </select>
                                <button type="submit" class="btn-aubergine py-1 px-2.5 text-[10px]">Save</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-[#7A7177] italic font-medium text-xs">No luggage logs registered yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
