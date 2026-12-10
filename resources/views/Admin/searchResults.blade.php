@extends('Layouts.admin')

@section('content')
<div class="space-y-6 animate-fadeIn">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-[#E2DDD5]">
        <div>
            <a href="{{ route('admin.book.search') }}" class="text-xs text-[#C59B27] font-bold uppercase tracking-wider hover:underline flex items-center gap-1 mb-1.5">
                <i class="bi bi-arrow-left"></i> Return to Terminal
            </a>
            <h2 class="text-2xl sm:text-3xl font-bold font-serif-luxury text-[#181216]">Available Flights</h2>
            <p class="text-xs text-[#4B4348] mt-0.5">
                Found {{ $flights->count() }} matching commercial services for sector: <strong class="text-[#181216]">{{ $origin }}</strong> ➔ <strong class="text-[#181216]">{{ $destination }}</strong>
            </p>
        </div>
        <span class="badge-neutral">
            {{ $flights->count() }} Services Matched
        </span>
    </div>

    <!-- Results List -->
    <div class="space-y-4">
        @forelse($flights as $fl)
            @php
                $aircraftStatus = $fl->aircraft->status ?? 'Active';
                $isIssues = in_array(strtolower($aircraftStatus), ['grounded', 'maintenance']);
            @endphp
            <div class="admin-card p-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 hover:border-[#C59B27] transition">
                <!-- Flight Meta Info -->
                <div class="flex items-center gap-4 w-full md:w-auto">
                    <div class="w-12 h-12 rounded-xl bg-[#2D0A1E]/10 text-[#2D0A1E] flex items-center justify-center text-2xl border border-[#2D0A1E]/15">
                        <i class="bi bi-airplane-engines"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h4 class="text-base font-bold text-[#181216] uppercase">{{ $fl->flight_number }}</h4>
                            <span class="text-xs font-semibold text-[#4B4348]">· {{ $fl->aircraft->airline_name ?? 'FlyEase' }}</span>
                        </div>
                        <p class="text-[11px] text-[#7A7177] mt-0.5">
                            Airframe: {{ $fl->aircraft->model ?? 'Airbus A320neo' }} ({{ $fl->aircraft->tail_id ?? 'VT-FEA' }})
                        </p>
                        @if($isIssues)
                            <span class="mt-1.5 badge-danger inline-flex items-center gap-1">
                                <i class="bi bi-exclamation-circle-fill"></i> Aircraft {{ $aircraftStatus }}
                            </span>
                        @else
                            <span class="mt-1.5 badge-success inline-flex items-center gap-1">
                                <i class="bi bi-check-circle-fill"></i> Airworthy Cleared
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Path Progress Bar -->
                <div class="flex-1 flex items-center justify-between px-4 md:px-8 w-full">
                    <div class="text-left">
                        <p class="text-xl font-bold font-serif-luxury text-[#181216] uppercase">{{ $fl->departureAirport->icao_code }}</p>
                        <p class="text-[11px] text-[#4B4348]">{{ $fl->departureAirport->city }}</p>
                        <p class="text-xs font-bold text-[#2D0A1E] mt-0.5 font-mono">{{ date('H:i', strtotime($fl->departure_time)) }} hrs</p>
                    </div>

                    <!-- Progress Flight Icon -->
                    <div class="flex-1 px-4 sm:px-8 flex flex-col items-center">
                        <span class="text-[9px] font-bold uppercase tracking-wider text-[#7A7177] mb-1">Non-Stop</span>
                        <div class="w-full h-px bg-[#E2DDD5] relative mb-1">
                            <i class="bi bi-airplane-fill absolute -top-2 left-1/2 -translate-x-1/2 text-[#C59B27] text-xs"></i>
                        </div>
                        <span class="text-[9px] text-[#4B4348] font-mono">Direct Sector</span>
                    </div>

                    <div class="text-right">
                        <p class="text-xl font-bold font-serif-luxury text-[#181216] uppercase">{{ $fl->arrivalAirport->icao_code }}</p>
                        <p class="text-[11px] text-[#4B4348]">{{ $fl->arrivalAirport->city }}</p>
                        <p class="text-xs font-bold text-[#2D0A1E] mt-0.5 font-mono">{{ date('H:i', strtotime($fl->arrival_time)) }} hrs</p>
                    </div>
                </div>

                <!-- Pricing & Seat Selection -->
                <div class="w-full md:w-auto text-left md:text-right md:pl-6 md:border-l border-[#E2DDD5] pt-4 md:pt-0">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#4B4348] block mb-0.5">Base Economy</span>
                    <p class="text-2xl font-bold text-[#181216] font-mono mb-3">₹{{ number_format($fl->price) }}</p>
                    
                    @if($isIssues)
                        <button disabled class="w-full bg-[#F7F5F0] text-[#7A7177] border border-[#E2DDD5] cursor-not-allowed px-5 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider">
                            Aircraft Grounded
                        </button>
                    @else
                        <a href="{{ route('admin.book.seats', $fl->id) }}" class="btn-crimson inline-block w-full text-center px-6 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider shadow cursor-pointer">
                            Select Seats &rarr;
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <div class="admin-card p-12 text-center">
                <i class="bi bi-search text-3xl text-[#7A7177] mb-3 block"></i>
                <h3 class="text-base font-bold text-[#181216] font-serif-luxury">No Scheduled Flights Found</h3>
                <p class="text-xs text-[#4B4348] max-w-md mx-auto mt-1 mb-6">No active flights matched your exact origin, destination, or date inputs.</p>
                <a href="{{ route('admin.book.search') }}" class="btn-secondary px-6 py-2.5 text-xs font-semibold">
                    Change Search Parameters
                </a>
            </div>
        @endforelse
    </div>
</div>
@endsection
