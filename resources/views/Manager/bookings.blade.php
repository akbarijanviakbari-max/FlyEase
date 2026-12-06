@extends('Layouts.manager')

@section('content')
<div class="space-y-6 animate-fadeIn max-w-7xl mx-auto">
    <!-- Header -->
    <div class="bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-xs flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#2D0A1E]/8 text-[#2D0A1E] text-xs font-bold uppercase tracking-wider mb-2">
                <i class="bi bi-ticket-perforated text-[#B48A1E]"></i> Passenger Ticketing Registry
            </div>
            <h1 class="text-2xl font-serif font-black text-[#181216] tracking-tight">Booking Logistics &amp; Seat Control</h1>
            <p class="text-xs text-[#4B4348] mt-1 font-medium">Verify passenger ticket statuses, modify seating assignments, and process cancellations or confirmations.</p>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="manager-card p-5">
        <form action="{{ route('manager.bookings') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
            <div class="relative flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by PNR code, passenger name, or flight number..." 
                    class="manager-input w-full font-mono uppercase font-bold">
            </div>
            <button type="submit" class="btn-aubergine px-6">
                <i class="bi bi-search"></i>
                <span>Search Registry</span>
            </button>
            @if(request('search'))
            <a href="{{ route('manager.bookings') }}" class="btn-secondary px-4">
                Reset
            </a>
            @endif
        </form>
    </div>

    <!-- Bookings Table -->
    <div class="manager-card overflow-hidden">
        <div class="px-6 py-4 bg-[#FAF8F5] border-b border-[#EFECE6] flex items-center justify-between">
            <h2 class="text-xs font-bold text-[#181216] uppercase tracking-wider">Active Passenger Bookings</h2>
            <span class="text-xs font-semibold text-[#4B4348]">{{ $bookings->count() }} Bookings Loaded</span>
        </div>

        <div class="overflow-x-auto">
            <table class="manager-table">
                <thead>
                    <tr>
                        <th class="px-5 py-3.5">Passenger Details</th>
                        <th class="px-5 py-3.5">PNR Code</th>
                        <th class="px-5 py-3.5">Flight Details</th>
                        <th class="px-5 py-3.5">Fare &amp; Class</th>
                        <th class="px-5 py-3.5">Check-In</th>
                        <th class="px-5 py-3.5">Boarding</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                    <tr>
                        <td class="px-5 py-4">
                            <span class="text-xs font-bold text-[#181216] block">{{ $booking->passenger_name }}</span>
                            <span class="text-[10px] text-[#4B4348] block font-mono">{{ $booking->passenger_email }}</span>
                        </td>
                        <td class="px-5 py-4 font-mono">
                            <span class="text-[#DA291C] font-black tracking-wider text-xs block">{{ $booking->pnr_code }}</span>
                        </td>
                        <td class="px-5 py-4">
                            <span class="text-[#181216] font-bold block text-xs font-mono">
                                {{ $booking->flight->flight_number ?? '??' }} 
                                <span class="text-[#2D0A1E] font-sans font-semibold ml-1">(Seat: {{ $booking->seat_number }})</span>
                            </span>
                            <span class="text-[10px] text-[#4B4348] block font-medium">
                                {{ $booking->flight->departureAirport->icao_code ?? '' }} → {{ $booking->flight->arrivalAirport->icao_code ?? '' }} 
                                (T{{ $booking->flight->terminal ?? '1' }})
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            <span class="text-[#181216] font-bold font-mono text-xs block">₹{{ number_format($booking->price_paid) }}</span>
                            <span class="text-[10px] text-[#7A7177] block uppercase font-bold">{{ $booking->class }} Class</span>
                        </td>
                        <td class="px-5 py-4">
                            @php
                                $cBadge = match(strtolower($booking->checkin_status ?? '')) {
                                    'checked-in' => 'badge-success',
                                    'awaiting' => 'badge-warning',
                                    default => 'badge-danger',
                                };
                            @endphp
                            <span class="{{ $cBadge }} text-[10px]">
                                {{ $booking->checkin_status }}
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            @php
                                $bBadge = match(strtolower($booking->boarding_status ?? '')) {
                                    'boarded' => 'badge-success',
                                    'awaiting' => 'badge-warning',
                                    default => 'badge-danger',
                                };
                            @endphp
                            <span class="{{ $bBadge }} text-[10px]">
                                {{ $booking->boarding_status }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <div class="flex items-center justify-end gap-1.5">
                                <button onclick="showBookingDetails({{ $booking->id }})" class="btn-secondary py-1 px-2.5 text-[11px]">
                                    Info
                                </button>
                                
                                @if($booking->boarding_status !== 'Cancelled')
                                    <a href="{{ route('manager.booking.edit', $booking->id) }}" class="btn-secondary py-1 px-2.5 text-[11px] text-[#2D0A1E]">
                                        Edit / Seat
                                    </a>
                                    
                                    <form action="{{ route('manager.booking.cancel', $booking->id) }}" method="POST" onsubmit="confirmDelete(event, this)" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 rounded-xl bg-[#FEF2F2] border border-[#FECACA] text-[#991B1B] hover:bg-[#DA291C] hover:text-white text-[11px] font-bold transition shadow-xs">
                                            Cancel
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('manager.booking.confirm', $booking->id) }}" method="POST" onsubmit="confirmDelete(event, this)" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 rounded-xl bg-[#ECFDF5] border border-[#A7F3D0] text-[#065F46] hover:bg-[#065F46] hover:text-white text-[11px] font-bold transition shadow-xs">
                                            Confirm
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-[#7A7177] italic font-medium text-xs">No matching bookings found in databases.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Details Modal -->
<div id="bookingDetailsModal" class="fixed inset-0 bg-black/60 backdrop-blur-xs z-50 hidden flex items-center justify-center animate-fadeIn p-4">
    <div class="bg-white w-full max-w-xl p-6 sm:p-8 rounded-2xl border border-[#E2DDD5] shadow-xl relative text-[#181216]">
        <button onclick="closeDetailsModal()" class="absolute top-6 right-6 text-[#7A7177] hover:text-[#181216] text-lg transition cursor-pointer">✕</button>
        
        <div class="mb-5">
            <span class="text-[#B48A1E] text-[10px] font-bold uppercase tracking-wider block">Booking Particulars</span>
            <h2 class="text-xl font-serif font-black text-[#181216] tracking-tight mt-1" id="modalPNRDynamic">PNR: --</h2>
        </div>

        <!-- Skeleton Loader -->
        <div id="mSkeleton" class="space-y-4 animate-pulse">
            <div class="grid grid-cols-2 gap-4 border-b border-[#EFECE6] pb-4">
                <div>
                    <div class="h-2 w-16 bg-[#E2DDD5] rounded mb-2"></div>
                    <div class="h-4 w-32 bg-[#FAF8F5] rounded"></div>
                </div>
                <div>
                    <div class="h-2 w-16 bg-[#E2DDD5] rounded mb-2"></div>
                    <div class="h-4 w-40 bg-[#FAF8F5] rounded"></div>
                </div>
            </div>
            <div class="h-10 bg-[#FAF8F5] rounded-xl"></div>
        </div>

        <!-- Details Content -->
        <div id="mDataContent" class="space-y-4 text-xs hidden">
            <div class="grid grid-cols-2 gap-4 border-b border-[#EFECE6] pb-3">
                <div>
                    <span class="text-[10px] text-[#7A7177] uppercase font-bold block mb-0.5">Passenger Name</span>
                    <span class="text-[#181216] font-bold text-sm" id="mPassName">--</span>
                </div>
                <div>
                    <span class="text-[10px] text-[#7A7177] uppercase font-bold block mb-0.5">Passenger Email</span>
                    <span class="text-[#4B4348] font-mono" id="mPassEmail">--</span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 border-b border-[#EFECE6] pb-3">
                <div>
                    <span class="text-[10px] text-[#7A7177] uppercase font-bold block mb-0.5">Flight Number</span>
                    <span class="text-[#2D0A1E] font-bold font-mono text-sm" id="mFlightNum">--</span>
                </div>
                <div>
                    <span class="text-[10px] text-[#7A7177] uppercase font-bold block mb-0.5">Assigned Seat</span>
                    <span class="text-[#181216] font-black font-mono text-sm" id="mSeatNum">--</span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 border-b border-[#EFECE6] pb-3">
                <div>
                    <span class="text-[10px] text-[#7A7177] uppercase font-bold block mb-0.5">Fare Category</span>
                    <span class="text-[#181216] uppercase font-bold" id="mClass">--</span>
                </div>
                <div>
                    <span class="text-[10px] text-[#7A7177] uppercase font-bold block mb-0.5">Ticket Number</span>
                    <span class="text-[#4B4348] font-mono" id="mTicketNo">--</span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 border-b border-[#EFECE6] pb-3">
                <div>
                    <span class="text-[10px] text-[#7A7177] uppercase font-bold block mb-0.5">Amount Paid</span>
                    <span class="text-[#181216] font-bold font-mono text-sm" id="mPricePaid">--</span>
                </div>
                <div>
                    <span class="text-[10px] text-[#7A7177] uppercase font-bold block mb-0.5">Special Assistance</span>
                    <span class="text-[#4B4348]" id="mAssistance">--</span>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-2 pb-2">
                <div>
                    <span class="text-[10px] text-[#7A7177] uppercase font-bold block mb-0.5">Check-in Status</span>
                    <span class="font-bold text-xs" id="mCheckin">--</span>
                </div>
                <div>
                    <span class="text-[10px] text-[#7A7177] uppercase font-bold block mb-0.5">Boarding Status</span>
                    <span class="font-bold text-xs" id="mBoarding">--</span>
                </div>
                <div>
                    <span class="text-[10px] text-[#7A7177] uppercase font-bold block mb-0.5">Baggage Logged</span>
                    <span class="font-bold text-xs" id="mBags">--</span>
                </div>
            </div>
            
            <button onclick="closeDetailsModal()" class="w-full btn-secondary py-2.5">
                Dismiss Details
            </button>
        </div>
    </div>
</div>

<script>
    function showBookingDetails(id) {
        document.getElementById('bookingDetailsModal').classList.remove('hidden');
        document.getElementById('mSkeleton').classList.remove('hidden');
        document.getElementById('mDataContent').classList.add('hidden');
        document.getElementById('modalPNRDynamic').innerText = "Loading PNR...";

        fetch('/manager-bookings/' + id + '/details')
            .then(res => {
                if (!res.ok) throw new Error('Network response failure');
                return res.json();
            })
            .then(data => {
                document.getElementById('modalPNRDynamic').innerText = "PNR Code: " + data.pnr_code;
                document.getElementById('mPassName').innerText = data.passenger_name;
                document.getElementById('mPassEmail').innerText = data.passenger_email;
                document.getElementById('mFlightNum').innerText = data.flight ? data.flight.flight_number : 'N/A';
                document.getElementById('mSeatNum').innerText = data.seat_number || 'TBA';
                document.getElementById('mClass').innerText = data.class;
                document.getElementById('mTicketNo').innerText = data.ticket_number || 'TBA';
                document.getElementById('mPricePaid').innerText = "₹" + Number(data.price_paid).toLocaleString();
                document.getElementById('mAssistance').innerText = data.special_assistance || 'None required';
                document.getElementById('mCheckin').innerText = data.checkin_status;
                document.getElementById('mBoarding').innerText = data.boarding_status;
                document.getElementById('mBags').innerText = data.baggages ? data.baggages.length + " bags logged" : '0 bags';

                document.getElementById('mSkeleton').classList.add('hidden');
                document.getElementById('mDataContent').classList.remove('hidden');
            })
            .catch(error => {
                console.error(error);
                closeDetailsModal();
                Swal.fire({
                    title: 'Retrieval Error',
                    text: 'Failed to retrieve passenger records from GDS databases.',
                    icon: 'error',
                    background: '#FFFFFF',
                    color: '#181216',
                    confirmButtonColor: '#DA291C',
                    customClass: {
                        popup: 'border border-[#E2DDD5] rounded-2xl shadow-xl'
                    }
                });
            });
    }

    function closeDetailsModal() {
        document.getElementById('bookingDetailsModal').classList.add('hidden');
    }
</script>
@endsection
