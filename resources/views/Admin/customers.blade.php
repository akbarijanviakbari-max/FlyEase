@extends('layouts.admin')

@section('content')
<div class="space-y-6 animate-fadeIn">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-[#E2DDD5]">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-[#C59B27]"></span>
                <span class="text-[11px] font-bold tracking-wider text-[#C59B27] uppercase">Commercial Passenger Base</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-bold font-serif-luxury text-[#181216]">Customer Directory</h2>
            <p class="text-xs text-[#4B4348] mt-0.5">Global traveler profiles, loyalty accounts, wallet credits, and booking registries</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="badge-neutral">
                {{ count($customers) }} Registered Passengers
            </span>
        </div>
    </div>

    <!-- Table Card -->
    <div class="admin-card overflow-hidden">
        <div class="p-5 border-b border-[#E2DDD5] bg-[#F7F5F0]/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-bold text-[#181216]">Passenger Account Registry</h3>
                <p class="text-xs text-[#4B4348] mt-0.5">Manage passenger access privileges and review customer lifetime booking history</p>
            </div>
        </div>

        <div class="overflow-x-auto w-full">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="text-left">Passenger Profile</th>
                        <th class="text-left">Email &amp; Contact</th>
                        <th class="text-center">Account Status</th>
                        <th class="text-left">Trip Volume</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $c)
                    @php
                        $userBookings = \App\Models\Bookings::where('user_id', $c['id'])->with('flight.departureAirport', 'flight.arrivalAirport')->get();
                    @endphp
                    <tr>
                        <!-- Profile -->
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-[#2D0A1E]/10 text-[#2D0A1E] font-bold text-xs flex items-center justify-center border border-[#2D0A1E]/15">
                                    {{ strtoupper(substr($c['name'] ?? 'P', 0, 2)) }}
                                </div>
                                <div>
                                    <p class="font-bold text-xs text-[#181216]">{{ $c['name'] }}</p>
                                    <span class="text-[10px] text-[#C59B27] font-semibold">
                                        {{ ($c['bookings_count'] ?? 0) >= 5 ? 'Elite Club Member' : 'Member' }}
                                    </span>
                                </div>
                            </div>
                        </td>

                        <!-- Contact -->
                        <td>
                            <p class="text-xs font-medium text-[#181216]">{{ $c['email'] }}</p>
                            <p class="text-[11px] text-[#4B4348] font-mono mt-0.5">{{ $c['contact'] ?: 'No phone verified' }}</p>
                        </td>

                        <!-- Status Toggle -->
                        <td class="text-center">
                            <form action="{{ route('admin.customers.toggle', $c['id']) }}" method="POST" class="inline-block">
                                @csrf
                                <button type="submit" class="cursor-pointer transition hover:opacity-80 outline-none" title="Click to toggle status">
                                    @if(($c['status'] ?? 'Active') === 'Active')
                                        <span class="badge-success inline-flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Active
                                        </span>
                                    @else
                                        <span class="badge-danger inline-flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span> Suspended
                                        </span>
                                    @endif
                                </button>
                            </form>
                        </td>

                        <!-- Trips -->
                        <td>
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-xs text-[#181216] font-mono">{{ $c['bookings_count'] ?? 0 }} Trips</span>
                                @if(($c['bookings_count'] ?? 0) >= 5)
                                    <span class="px-2 py-0.5 rounded text-[9px] font-bold bg-[#C59B27]/15 text-[#8F6B12] border border-[#C59B27]/30">
                                        Frequent Flyer
                                    </span>
                                @endif
                            </div>
                        </td>

                        <!-- Actions -->
                        <td class="text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button type="button" onclick="viewCustomerProfile('{{ addslashes($c['name']) }}', '{{ addslashes($c['email']) }}', '{{ addslashes($c['contact'] ?? 'N/A') }}', '{{ $c['credits'] ?? 0 }}', {{ $userBookings->toJson() }})" class="p-2 rounded-lg bg-[#F7F5F0] hover:bg-[#E2DDD5] text-[#181216] text-xs font-semibold transition" title="View Full Itinerary">
                                    <i class="bi bi-eye text-sm text-[#2D0A1E]"></i>
                                </button>
                                
                                <form action="{{ route('admin.deleteCustomer', $c['id']) }}" method="POST" class="inline" onsubmit="confirmDelete(event, this)">
                                    @csrf
                                    <button type="submit" class="p-2 rounded-lg bg-[#FEF2F2] hover:bg-red-100 text-[#991B1B] text-xs font-semibold transition" title="Delete Account">
                                        <i class="bi bi-trash3 text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-xs text-[#4B4348]">
                            <i class="bi bi-person-x text-3xl text-[#7A7177] block mb-2"></i>
                            No passenger accounts registered yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Customer Profile & Flight History Modal -->
<div id="customerProfileModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="bg-white border border-[#E2DDD5] w-full max-w-2xl rounded-2xl p-6 sm:p-7 shadow-2xl animate-fadeIn text-[#181216]">
        <div class="flex justify-between items-start pb-4 mb-4 border-b border-[#E2DDD5]">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#2D0A1E] text-[#D4AF37] flex items-center justify-center text-lg shadow">
                    <i class="bi bi-person-vcard"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold text-[#181216] font-serif-luxury" id="modalPassengerName">Passenger Profile</h3>
                    <p class="text-xs text-[#4B4348]">Commercial travel history &amp; wallet credits</p>
                </div>
            </div>
            <button type="button" onclick="closeProfileModal()" class="w-8 h-8 rounded-full bg-[#F7F5F0] hover:bg-[#E2DDD5] flex items-center justify-center text-[#4B4348] hover:text-[#181216] transition cursor-pointer">
                <i class="bi bi-x-lg text-sm"></i>
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-5 p-4 bg-[#F7F5F0] rounded-xl border border-[#E2DDD5]">
            <div>
                <span class="text-[10px] text-[#4B4348] font-bold uppercase tracking-wider block">Email Address</span>
                <span id="modalPassengerEmail" class="text-xs text-[#181216] font-semibold break-all"></span>
            </div>
            <div>
                <span class="text-[10px] text-[#4B4348] font-bold uppercase tracking-wider block">Phone Contact</span>
                <span id="modalPassengerContact" class="text-xs text-[#181216] font-mono font-semibold"></span>
            </div>
            <div>
                <span class="text-[10px] text-[#4B4348] font-bold uppercase tracking-wider block">Wallet Balance</span>
                <span id="modalPassengerWallet" class="text-sm text-emerald-700 font-bold font-mono"></span>
            </div>
        </div>

        <h4 class="text-xs font-bold text-[#181216] uppercase tracking-wider mb-2.5">Reservations History</h4>
        <div class="max-h-[260px] overflow-y-auto border border-[#E2DDD5] rounded-xl overflow-hidden">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-[#F7F5F0] text-[#4B4348] font-bold text-[11px] border-b border-[#E2DDD5]">
                        <th class="py-2.5 px-3">PNR</th>
                        <th class="py-2.5 px-3">Flight / Route</th>
                        <th class="py-2.5 px-3">Cabin</th>
                        <th class="py-2.5 px-3">Fare Paid</th>
                        <th class="py-2.5 px-3 text-right">Status</th>
                    </tr>
                </thead>
                <tbody id="modalBookingsList" class="divide-y divide-[#EFECE6] text-[#181216]">
                    <!-- Loaded dynamically -->
                </tbody>
            </table>
        </div>

        <div class="flex justify-end pt-5 mt-4 border-t border-[#E2DDD5]">
            <button type="button" onclick="closeProfileModal()" class="btn-secondary px-5 py-2 text-xs font-semibold cursor-pointer">
                Close Window
            </button>
        </div>
    </div>
</div>

<script>
function viewCustomerProfile(name, email, contact, credits, bookings) {
    document.getElementById('modalPassengerName').innerText = name;
    document.getElementById('modalPassengerEmail').innerText = email;
    document.getElementById('modalPassengerContact').innerText = contact;
    document.getElementById('modalPassengerWallet').innerText = '₹' + parseFloat(credits || 0).toLocaleString('en-IN');

    const tbody = document.getElementById('modalBookingsList');
    tbody.innerHTML = '';

    if (!bookings || bookings.length === 0) {
        tbody.innerHTML = `<tr><td colspan="5" class="py-8 text-center text-xs text-[#4B4348]">No flights registered under this passenger profile.</td></tr>`;
    } else {
        bookings.forEach(b => {
            const flightCode = b.flight ? b.flight.flight_number : 'FE-Air';
            const depCity = b.flight && b.flight.departure_airport ? b.flight.departure_airport.icao_code : 'DEP';
            const arrCity = b.flight && b.flight.arrival_airport ? b.flight.arrival_airport.icao_code : 'ARR';
            const isCancelled = b.boarding_status === 'Cancelled';
            const statusClass = isCancelled ? 'badge-danger' : 'badge-success';
            
            tbody.innerHTML += `
                <tr class="hover:bg-[#F7F5F0]/60">
                    <td class="py-2.5 px-3 font-bold font-mono text-[#DA291C] uppercase">${b.pnr_code}</td>
                    <td class="py-2.5 px-3 font-medium text-[#181216]">${flightCode} (${depCity} → ${arrCity})</td>
                    <td class="py-2.5 px-3 text-[#4B4348]">${b.class || 'Economy'}</td>
                    <td class="py-2.5 px-3 font-bold font-mono text-[#181216]">₹${parseFloat(b.price_paid || 0).toLocaleString('en-IN')}</td>
                    <td class="py-2.5 px-3 text-right"><span class="${statusClass}">${b.boarding_status || 'Confirmed'}</span></td>
                </tr>
            `;
        });
    }

    document.getElementById('customerProfileModal').classList.remove('hidden');
}

function closeProfileModal() {
    document.getElementById('customerProfileModal').classList.add('hidden');
}
</script>
@endsection
