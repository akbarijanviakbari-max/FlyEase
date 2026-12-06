@extends('Layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto space-y-8 animate-fadeIn">
    
    {{-- Header --}}
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-[#E2DDD5] shadow-[0_4px_20px_rgba(45,10,30,0.06)] flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#2D0A1E]/8 text-[#2D0A1E] text-xs font-bold uppercase tracking-wider mb-2">
                <i class="bi bi-plus-circle text-[#D4AF37]"></i> FlyEase Network Dispatch
            </div>
            <h2 class="text-2xl sm:text-3xl font-bold text-[#181216] font-serif-luxury tracking-tight">
                Schedule New Commercial Flight
            </h2>
            <p class="text-xs text-[#4B4348] mt-1 font-medium">
                Add an operational flight service. It will instantly reflect in live customer booking and manifest dispatch consoles.
            </p>
        </div>
        <a href="{{ route('admin.flights') }}" class="px-5 py-2.5 rounded-xl border border-[#E2DDD5] hover:border-[#2D0A1E] text-[#181216] text-xs font-bold uppercase tracking-wider transition bg-white shadow-sm">
            ← Flight Schedule
        </a>
    </div>

    {{-- Form Container --}}
    <div class="bg-white p-8 sm:p-10 rounded-3xl border border-[#E2DDD5] shadow-[0_4px_25px_rgba(45,10,30,0.06)]">
        <form action="{{ route('flight.store') }}" method="POST" onsubmit="return validateFlightForm(event)" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                {{-- Flight Number --}}
                <div>
                    <label class="block text-xs font-bold text-[#181216] uppercase tracking-wider mb-2">
                        Flight Number *
                    </label>
                    <input type="text" name="flight_number" placeholder="e.g. AI-204 or FE-101" required 
                           pattern="^[A-Z]{2,4}-[0-9]{3,5}$"
                           title="Flight number must be formatted like AI-101 or FE-204"
                           oninput="this.value = this.value.toUpperCase()"
                           class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-3 text-sm text-[#181216] font-bold font-mono focus:border-[#DA291C] outline-none">
                    <span class="text-[10px] text-[#4B4348] mt-1 block">Standard IATA prefix followed by hyphen and route digits.</span>
                </div>

                {{-- Aircraft Assignment --}}
                <div>
                    <label class="block text-xs font-bold text-[#181216] uppercase tracking-wider mb-2">
                        Assign Aircraft & Capacity *
                    </label>
                    <select name="aircraft_id" required class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-3 text-xs font-bold text-[#181216] outline-none focus:border-[#DA291C]">
                        @foreach($aircrafts as $plane)
                            <option value="{{ $plane->id }}">
                                {{ $plane->airline_name ?? 'FlyEase' }} - {{ $plane->model }} (Tail: {{ $plane->tail_id }} | {{ $plane->capacity ?? 180 }} Seats)
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Origin Airport --}}
                <div>
                    <label class="block text-xs font-bold text-[#181216] uppercase tracking-wider mb-2">
                        Origin Departure Hub *
                    </label>
                    <select name="departure_airport_id" id="departure_airport_id" required class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-3 text-xs font-bold text-[#181216] outline-none focus:border-[#DA291C]">
                        @foreach($airports as $hub)
                            <option value="{{ $hub->id }}">
                                {{ $hub->city }} ({{ $hub->icao_code }}) - {{ $hub->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Destination Airport --}}
                <div>
                    <label class="block text-xs font-bold text-[#181216] uppercase tracking-wider mb-2">
                        Destination Arrival Hub *
                    </label>
                    <select name="arrival_airport_id" id="arrival_airport_id" required class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-3 text-xs font-bold text-[#181216] outline-none focus:border-[#DA291C]">
                        @foreach($airports as $hub)
                            <option value="{{ $hub->id }}" {{ $loop->iteration == 2 ? 'selected' : '' }}>
                                {{ $hub->city }} ({{ $hub->icao_code }}) - {{ $hub->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Departure Time --}}
                <div>
                    <label class="block text-xs font-bold text-[#181216] uppercase tracking-wider mb-2">
                        Departure Date & Time *
                    </label>
                    <input type="datetime-local" name="departure_time" id="departure_time" required 
                           class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-3 text-xs font-bold text-[#181216] outline-none focus:border-[#DA291C]">
                </div>

                {{-- Arrival Time --}}
                <div>
                    <label class="block text-xs font-bold text-[#181216] uppercase tracking-wider mb-2">
                        Arrival Date & Time *
                    </label>
                    <input type="datetime-local" name="arrival_time" id="arrival_time" required 
                           class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-3 text-xs font-bold text-[#181216] outline-none focus:border-[#DA291C]">
                </div>

                {{-- Base Price (Economy) --}}
                <div>
                    <label class="block text-xs font-bold text-[#181216] uppercase tracking-wider mb-2">
                        Base Economy Fare (INR ₹) *
                    </label>
                    <input type="number" name="price" placeholder="e.g. 4500" min="500" max="500000" step="50" required 
                           class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-3 text-sm font-bold text-[#181216] outline-none focus:border-[#DA291C]">
                    <span class="text-[10px] text-[#4B4348] mt-1 block">Classic (+25%) & Flex (+75%) tiers are calculated automatically.</span>
                </div>

                {{-- Status & Location --}}
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#181216] uppercase tracking-wider mb-2">Gate</label>
                        <input type="text" name="gate" placeholder="e.g. G-04" value="G-04"
                               class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-3 py-3 text-xs font-bold text-[#181216] outline-none uppercase">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#181216] uppercase tracking-wider mb-2">Terminal</label>
                        <input type="text" name="terminal" placeholder="e.g. T2" value="T2"
                               class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-3 py-3 text-xs font-bold text-[#181216] outline-none uppercase">
                    </div>
                </div>

            </div>

            {{-- Submit CTA --}}
            <div class="pt-6 border-t border-[#E2DDD5] flex flex-col sm:flex-row justify-between items-center gap-4">
                <span class="text-xs text-[#4B4348] font-medium">
                    <i class="bi bi-shield-check text-[#D4AF37] mr-1"></i> Changes will immediately sync to user booking engine and airport flight boards.
                </span>
                <button type="submit" 
                        class="w-full sm:w-auto bg-[#DA291C] hover:bg-[#B91C1C] text-white font-bold text-xs uppercase tracking-wider px-8 py-3.5 rounded-xl shadow-md transition-all active:scale-95 flex items-center justify-center gap-2 cursor-pointer">
                    <i class="bi bi-check2-circle text-base"></i>
                    <span>Authorize &amp; Schedule Route</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function validateFlightForm(e) {
    const dep = document.getElementById('departure_airport_id').value;
    const arr = document.getElementById('arrival_airport_id').value;
    const depTimeStr = document.getElementById('departure_time').value;
    const arrTimeStr = document.getElementById('arrival_time').value;
    
    if (dep === arr) {
        e.preventDefault();
        alert('Route Error: Origin and Destination hubs cannot be the same airport.');
        return false;
    }
    
    if (depTimeStr && arrTimeStr) {
        const depTime = new Date(depTimeStr);
        const arrTime = new Date(arrTimeStr);
        if (arrTime <= depTime) {
            e.preventDefault();
            alert('Scheduling Error: Arrival time must be after the departure time.');
            return false;
        }
    }
    return true;
}
</script>
@endsection
