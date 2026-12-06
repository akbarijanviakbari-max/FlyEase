@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between pb-4 border-b border-[#E2DDD5]">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-[#C59B27]"></span>
                <span class="text-[11px] font-bold tracking-wider text-[#C59B27] uppercase">Flight Timetable Operations</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-bold font-serif-luxury text-[#181216]">Edit Flight Service</h2>
            <p class="text-xs text-[#4B4348] mt-0.5">Updating schedule &amp; route parameters for Service #<strong class="text-[#181216]">{{ $flight->flight_number }}</strong></p>
        </div>
        <a href="{{ route('admin.flights') }}" class="btn-secondary px-4 py-2 text-xs font-semibold flex items-center gap-1.5">
            <i class="bi bi-arrow-left"></i> Return to Flights
        </a>
    </div>

    <!-- Form Card -->
    <div class="admin-card p-6 sm:p-8">
        <form action="{{ route('admin.updateFlight', $flight->id) }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Flight Number -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1">Flight Number *</label>
                    <input type="text" name="flight_number" value="{{ $flight->flight_number }}" required
                           class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-mono font-bold focus:border-[#C59B27] focus:bg-white outline-none transition uppercase">
                </div>

                <!-- Aircraft Selection -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1">Assigned Aircraft Tail *</label>
                    <select name="aircraft_id" required 
                            class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none cursor-pointer transition">
                        @foreach($fleet as $plane)
                            <option value="{{ $plane->id }}" {{ $flight->aircraft_id == $plane->id ? 'selected' : '' }}>
                                {{ $plane->tail_id }} ({{ $plane->model }} · {{ $plane->capacity }} Pax)
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Departure Airport -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1">Origin Gateway (From) *</label>
                    <select name="departure_id" required 
                            class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none cursor-pointer transition">
                        @foreach($airports as $airport)
                            <option value="{{ $airport->id }}" {{ $flight->departure_airport_id == $airport->id ? 'selected' : '' }}>
                                {{ $airport->icao_code }} · {{ $airport->name }} ({{ $airport->city }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Arrival Airport -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1">Destination Gateway (To) *</label>
                    <select name="arrival_id" required 
                            class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none cursor-pointer transition">
                        @foreach($airports as $airport)
                            <option value="{{ $airport->id }}" {{ $flight->arrival_airport_id == $airport->id ? 'selected' : '' }}>
                                {{ $airport->icao_code }} · {{ $airport->name }} ({{ $airport->city }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Departure Time -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1">Scheduled Departure Time *</label>
                    <input type="datetime-local" name="departure_time" 
                           value="{{ date('Y-m-d\TH:i', strtotime($flight->departure_time)) }}" required
                           class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-mono focus:border-[#C59B27] focus:bg-white outline-none transition">
                </div>

                <!-- Arrival Time -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1">Scheduled Arrival Time *</label>
                    <input type="datetime-local" name="arrival_time" 
                           value="{{ date('Y-m-d\TH:i', strtotime($flight->arrival_time)) }}" required
                           class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-mono focus:border-[#C59B27] focus:bg-white outline-none transition">
                </div>

                <!-- Base Fare -->
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1">Base Economy Fare (₹) *</label>
                    <input type="number" name="price" value="{{ $flight->price }}" required min="500" step="50"
                           class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-mono font-bold focus:border-[#C59B27] focus:bg-white outline-none transition">
                </div>
            </div>

            <div class="pt-5 border-t border-[#E2DDD5] flex items-center justify-end gap-3">
                <a href="{{ route('admin.flights') }}" class="btn-secondary px-5 py-2.5 text-xs font-semibold">
                    Discard Changes
                </a>
                <button type="submit" class="btn-crimson px-7 py-2.5 text-xs font-bold uppercase tracking-wider shadow">
                    Update Flight Timetable
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
