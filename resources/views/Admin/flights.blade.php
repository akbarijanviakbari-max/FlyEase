@extends('Layouts.admin')

@section('content')
<div class="space-y-8 animate-fadeIn max-w-7xl mx-auto">
    
    {{-- Header --}}
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-[#E2DDD5] shadow-[0_4px_20px_rgba(45,10,30,0.06)] flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#2D0A1E]/8 text-[#2D0A1E] text-xs font-bold uppercase tracking-wider mb-2">
                <i class="bi bi-airplane-fill text-[#D4AF37]"></i> Network Operations Control
            </div>
            <h2 class="text-2xl sm:text-3xl font-bold text-[#181216] font-serif-luxury tracking-tight">
                Scheduled Flight Inventory
            </h2>
            <p class="text-xs text-[#4B4348] mt-1 font-medium">
                Active commercial routes currently synchronized across FlyEase customer booking engine and airport terminals.
            </p>
        </div>
        <a href="{{ route('flight.create') }}" 
           class="bg-[#DA291C] hover:bg-[#B91C1C] text-white px-6 py-3 rounded-xl font-bold text-xs uppercase tracking-wider shadow-md transition-all active:scale-95 flex items-center gap-2 cursor-pointer">
            <i class="bi bi-plus-lg"></i>
            <span>Schedule New Flight</span>
        </a>
    </div>

    {{-- Flight Schedule Table Card --}}
    <div class="bg-white rounded-3xl border border-[#E2DDD5] shadow-[0_4px_25px_rgba(45,10,30,0.06)] overflow-hidden">
        <div class="p-6 border-b border-[#E2DDD5] flex justify-between items-center bg-[#FBF9F6]">
            <h3 class="font-bold text-sm text-[#181216] uppercase tracking-wider flex items-center gap-2">
                <i class="bi bi-list-check text-[#2D0A1E]"></i> Master Flight Timetable
            </h3>
            <span class="text-xs font-semibold text-[#4B4348]">{{ count($flights) }} Routes Active</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead class="bg-[#F7F5F0] text-[#4B4348] text-[10px] uppercase font-bold tracking-wider border-b border-[#E2DDD5]">
                    <tr>
                        <th class="px-6 py-4">Flight No.</th>
                        <th class="px-6 py-4">Route (Sector)</th>
                        <th class="px-6 py-4">Aircraft & Capacity</th>
                        <th class="px-6 py-4 text-center">Departure</th> 
                        <th class="px-6 py-4 text-center">Arrival</th>   
                        <th class="px-6 py-4 text-right">Base Fare</th>
                        <th class="px-6 py-4 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFECE6]">
                    @forelse($flights as $f)
                    <tr class="hover:bg-[#F7F5F0] transition-colors">
                        <td class="px-6 py-4">
                            <span class="font-mono font-bold text-sm text-[#2D0A1E] block">{{ $f['flight_number'] }}</span>
                            <span class="text-[9px] font-bold text-emerald-700 uppercase bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                                {{ $f['status'] ?? 'Scheduled' }}
                            </span>
                        </td>
                        
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-sm text-[#181216]">{{ $f['departure_airport']['icao_code'] ?? 'BOM' }}</span>
                                <i class="bi bi-arrow-right text-[#D4AF37]"></i>
                                <span class="font-bold text-sm text-[#181216]">{{ $f['arrival_airport']['icao_code'] ?? 'DEL' }}</span>
                            </div>
                            <p class="text-[10px] text-[#4B4348] mt-0.5">
                                {{ $f['departure_airport']['city'] ?? 'Mumbai' }} to {{ $f['arrival_airport']['city'] ?? 'Delhi' }}
                            </p>
                        </td>

                        <td class="px-6 py-4 text-[#181216]">
                            <span class="font-semibold block">{{ $f['aircraft']['airline_name'] ?? 'FlyEase' }}</span>
                            <span class="text-[10px] text-[#4B4348]">{{ $f['aircraft']['model'] ?? 'A320neo' }} ({{ $f['aircraft']['capacity'] ?? 180 }} seats)</span>
                        </td>

                        <td class="px-6 py-4 text-center">
                            <span class="font-bold text-sm text-[#2D0A1E] block font-mono">
                                {{ date('h:i A', strtotime($f['departure_time'])) }}
                            </span>
                            <span class="text-[10px] text-[#4B4348]">
                                {{ date('d M Y', strtotime($f['departure_time'])) }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-center">
                            <span class="font-bold text-sm text-[#2D0A1E] block font-mono">
                                {{ date('h:i A', strtotime($f['arrival_time'])) }}
                            </span>
                            <span class="text-[10px] text-[#4B4348]">
                                {{ date('d M Y', strtotime($f['arrival_time'])) }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-right font-bold text-sm text-[#181216]">
                            ₹{{ number_format($f['price'], 2) }}
                        </td>

                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center gap-2 justify-center">
                                {{-- EDIT --}}
                                <a href="{{ route('admin.editFlight', $f['id']) }}" 
                                   title="Edit Flight Schedule"
                                   class="p-2 bg-white border border-[#E2DDD5] hover:border-[#2D0A1E] hover:text-[#2D0A1E] rounded-xl text-[#4B4348] transition shadow-sm">
                                    <i class="bi bi-pencil-square text-xs"></i>
                                </a>

                                {{-- DELETE --}}
                                <form action="{{ route('admin.deleteFlight', $f['id']) }}" method="POST" onsubmit="return confirm('Delete flight {{ $f['flight_number'] }}? This will cancel all dependent bookings and free the route schedule.');">
                                    @csrf
                                    <button type="submit" 
                                            title="Delete Flight"
                                            class="p-2 bg-rose-50 border border-rose-200 hover:bg-rose-100 text-rose-700 rounded-xl transition shadow-sm cursor-pointer">
                                        <i class="bi bi-trash3 text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-16 text-center text-[#7A7177] italic">
                            No flights scheduled in the system. Click "+ Schedule New Flight" to create a new route.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
