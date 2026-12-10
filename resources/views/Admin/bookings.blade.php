@extends('Layouts.admin')

@section('content')
<div class="space-y-6 animate-fadeIn">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-sm">
        <div>
            <h1 class="text-2xl font-serif font-black text-[#181216] tracking-tight">Passenger Bookings & Manifest</h1>
            <p class="text-xs text-[#4B4348] mt-0.5">Centralized GDS reservation ledger, electronic boarding issuance, and booking management</p>
        </div>
        <a href="{{ route('admin.book.search') }}" class="btn-crimson inline-flex items-center gap-2">
            <i class="bi bi-plus-lg"></i>
            <span>Agent Booking Terminal</span>
        </a>
    </div>

    <!-- Booking Ledger Listings -->
    <div class="admin-card overflow-hidden">
        <div class="p-6 border-b border-[#EFECE6] bg-[#FAF8F5] flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="text-base font-bold text-[#181216] tracking-tight">Active Passenger Ledger</h2>
                <p class="text-xs text-[#4B4348] mt-0.5">Audit issued tickets, retrieve boarding passes, or process cancellations</p>
            </div>
            
            <!-- Real-time Manifest Filter -->
            <div class="relative w-full md:w-80">
                <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-[#7A7177] text-xs"></i>
                <input type="text" id="manifestSearch" placeholder="Search by PNR, passenger, route..." 
                       class="w-full bg-white text-xs text-[#181216] placeholder:text-[#7A7177] pl-9 pr-4 py-2.5 rounded-xl border border-[#E2DDD5] focus:border-[#2D0A1E] focus:ring-1 focus:ring-[#2D0A1E] outline-none transition-all shadow-xs">
            </div>
        </div>

        <div class="overflow-x-auto w-full">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="px-6 py-4">PNR / Ticket</th>
                        <th class="px-6 py-4">Passenger & Contact</th>
                        <th class="px-6 py-4">Route & Carrier</th>
                        <th class="px-6 py-4">Class & Seat</th>
                        <th class="px-6 py-4">Fare Paid</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $b)
                        <tr>
                            <!-- Ticket details -->
                            <td class="px-6 py-4">
                                <span class="text-[#DA291C] font-black font-mono tracking-wider block text-sm">{{ $b->pnr_code }}</span>
                                <span class="text-[#7A7177] text-[11px] font-mono block mt-0.5">{{ $b->ticket_number }}</span>
                            </td>

                            <!-- Passenger name & email -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-[#2D0A1E]/5 border border-[#2D0A1E]/15 flex items-center justify-center font-bold text-xs text-[#2D0A1E] flex-shrink-0">
                                        {{ strtoupper(substr($b->passenger_name, 0, 2)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[#181216] font-bold text-xs truncate">{{ $b->passenger_name }}</p>
                                        <p class="text-[#4B4348] text-[11px] truncate mt-0.5">{{ $b->passenger_email }}</p>
                                    </div>
                                </div>
                            </td>

                            <!-- Route details -->
                            <td class="px-6 py-4">
                                <p class="text-[#181216] font-bold text-xs flex items-center gap-1.5">
                                    <span class="font-mono">{{ $b->flight->departureAirport->icao_code ?? 'BOM' }}</span> 
                                    <i class="bi bi-arrow-right text-[#C59B27] text-xs"></i> 
                                    <span class="font-mono">{{ $b->flight->arrivalAirport->icao_code ?? 'DEL' }}</span>
                                </p>
                                <span class="text-[#4B4348] text-[11px] block mt-0.5">
                                    {{ $b->flight->aircraft->airline_name ?? 'FlyEase' }} ({{ $b->flight->flight_number }})
                                </span>
                            </td>

                            <!-- Seat & Class details -->
                            <td class="px-6 py-4">
                                @php
                                    $classBadge = match(strtolower($b->class ?? '')) {
                                        'first' => 'badge-warning',
                                        'business' => 'badge-success',
                                        default => 'badge-info',
                                    };
                                @endphp
                                <span class="{{ $classBadge }} text-[10px]">
                                    {{ ucfirst($b->class ?? 'Economy') }}
                                </span>
                                <span class="text-[#181216] font-mono font-bold ml-2 text-xs">{{ $b->seat_number }}</span>
                            </td>

                            <!-- Price paid -->
                            <td class="px-6 py-4 text-[#181216] font-bold font-mono text-sm">
                                ₹{{ number_format($b->price_paid) }}
                            </td>

                            <!-- Boarding status -->
                            <td class="px-6 py-4 text-center">
                                @php
                                    $statusBadge = match(strtolower($b->boarding_status ?? '')) {
                                        'cancelled' => 'badge-danger',
                                        'boarded' => 'badge-info',
                                        default => 'badge-success',
                                    };
                                @endphp
                                <span class="{{ $statusBadge }} text-[10px]">
                                    {{ ucfirst($b->boarding_status ?? 'Confirmed') }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center gap-2 justify-end">
                                    <a href="{{ route('admin.book.ticket', $b->id) }}" 
                                       title="View Official Boarding Pass"
                                       class="p-2 bg-[#F7F5F0] border border-[#E2DDD5] rounded-lg text-[#2D0A1E] hover:bg-[#2D0A1E] hover:text-white transition-all">
                                        <i class="bi bi-ticket-perforated text-xs"></i>
                                    </a>

                                    @if(strtolower($b->boarding_status ?? '') != 'cancelled')
                                        <form action="{{ route('admin.bookings.cancel', $b->id) }}" method="POST" 
                                              onsubmit="return confirm('Are you sure you want to cancel this booking and issue a full credit refund to the passenger?');">
                                            @csrf
                                            <button type="submit" 
                                                    title="Cancel Booking & Refund"
                                                    class="p-2 bg-[#FEF2F2] border border-[#FECACA] rounded-lg text-[#991B1B] hover:bg-[#DA291C] hover:text-white transition-all">
                                                <i class="bi bi-x-circle text-xs"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-16 text-center text-[#7A7177] italic font-medium">
                                No passenger bookings matching your criteria were found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('manifestSearch');
    const tableRows = document.querySelectorAll('tbody tr');

    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            const query = e.target.value.toLowerCase().trim();

            tableRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (row.cells.length === 1) return;

                if (text.includes(query)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
});
</script>
@endsection
