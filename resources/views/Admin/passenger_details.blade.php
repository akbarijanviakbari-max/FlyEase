@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 animate-fadeIn">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-[#E2DDD5]">
        <div>
            <a href="{{ route('admin.book.seats', $flight->id) }}" class="text-xs text-[#C59B27] font-bold uppercase tracking-wider hover:underline flex items-center gap-1 mb-1.5">
                <i class="bi bi-arrow-left"></i> Change Seat Allocation
            </a>
            <h2 class="text-2xl sm:text-3xl font-bold font-serif-luxury text-[#181216]">Passenger Manifest Details</h2>
            <p class="text-xs text-[#4B4348] mt-0.5">
                Issue airline tickets for {{ count($selectedSeats) }} passenger(s) on Service <strong class="text-[#181216]">{{ $flight->flight_number }}</strong>
            </p>
        </div>
        <span class="badge-neutral font-mono">
            {{ count($selectedSeats) }} Ticket(s)
        </span>
    </div>

    <form action="{{ route('admin.book.process', $flight->id) }}" method="POST" class="space-y-6">
        @csrf
        
        @foreach($selectedSeats as $index => $seat)
            <input type="hidden" name="passengers[{{ $index }}][seat]" value="{{ $seat }}">
            
            <div class="admin-card p-6 sm:p-7 space-y-5">
                <div class="flex justify-between items-center pb-3 border-b border-[#E2DDD5]">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-lg bg-[#2D0A1E]/10 text-[#2D0A1E] font-bold text-xs flex items-center justify-center">
                            {{ $index + 1 }}
                        </span>
                        <h3 class="text-sm font-bold text-[#181216]">Traveler #{{ $index + 1 }}</h3>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-mono font-bold bg-[#2D0A1E] text-[#D4AF37] border border-[#D4AF37]/30">
                        Seat {{ $seat }}
                    </span>
                </div>

                <!-- Link Customer Profile -->
                <div class="p-3.5 bg-[#F7F5F0] rounded-xl border border-[#E2DDD5]">
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#4B4348] mb-1">Link Registered Passenger Account (Optional)</label>
                    <select onchange="autoFillPassenger(this.value, {{ $index }})" 
                            class="w-full bg-white border border-[#E2DDD5] rounded-lg px-3.5 py-2 text-xs font-medium text-[#181216] focus:border-[#C59B27] outline-none cursor-pointer">
                        <option value="">-- Guest Traveler (Manual Input) --</option>
                        @foreach($users as $usr)
                            <option value="{{ $usr->id }}">
                                {{ $usr->name }} · {{ $usr->email }}
                            </option>
                        @endforeach
                    </select>
                    <input type="hidden" name="passengers[{{ $index }}][user_id]" id="user_id_{{ $index }}" value="">
                </div>

                <!-- Input Grids -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-[#181216] mb-1">Full Legal Name *</label>
                        <input type="text" name="passengers[{{ $index }}][name]" id="name_{{ $index }}" required
                               placeholder="e.g. Priya Sharma"
                               class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-3.5 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#181216] mb-1">Email Address (E-Ticket) *</label>
                        <input type="email" name="passengers[{{ $index }}][email]" id="email_{{ $index }}" required
                               placeholder="passenger@example.com"
                               class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-3.5 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#181216] mb-1">Passport / Gov ID *</label>
                        <input type="text" name="passengers[{{ $index }}][id_number]" id="passport_{{ $index }}" required
                               placeholder="Passport / Aadhaar ID"
                               class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-3.5 py-2.5 text-xs text-[#181216] font-mono font-medium focus:border-[#C59B27] focus:bg-white outline-none transition uppercase">
                    </div>
                </div>

                <!-- Add-ons: Meal & Baggage -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-3 border-t border-[#EFECE6]">
                    <div>
                        <label class="block text-xs font-bold text-[#181216] mb-1">Complimentary Meal Preference</label>
                        <select name="passengers[{{ $index }}][meal]"
                                class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-3.5 py-2.5 text-xs font-medium text-[#181216] focus:border-[#C59B27] focus:bg-white outline-none cursor-pointer">
                            <option value="none">Standard Airline Meal</option>
                            <option value="veg">Vegetarian Hindu Meal (AVML)</option>
                            <option value="nonveg">Non-Vegetarian Platter (NVML)</option>
                            <option value="asian">Jain Vegetarian Meal (VJML)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#181216] mb-1">Baggage Allowance</label>
                        <select name="passengers[{{ $index }}][baggage]"
                                class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-3.5 py-2.5 text-xs font-medium text-[#181216] focus:border-[#C59B27] focus:bg-white outline-none cursor-pointer">
                            <option value="0">Standard Allowance (15kg Included)</option>
                            <option value="1200">+10 kg Extra Check-in (+₹1,200)</option>
                            <option value="2500">+20 kg Premium Allowance (+₹2,500)</option>
                        </select>
                    </div>
                </div>
            </div>
        @endforeach

        <!-- Submit Bottom Bar -->
        <div class="admin-card p-5 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-2 text-xs text-[#4B4348]">
                <i class="bi bi-shield-lock-fill text-emerald-700 text-base"></i>
                <span>GDS Reservation Protocol Active · Real-time Seat Deduction</span>
            </div>
            <button type="submit" class="btn-crimson w-full sm:w-auto px-8 py-3 rounded-xl text-xs font-bold uppercase tracking-wider shadow cursor-pointer">
                Confirm Reservation &amp; Issue PNR &rarr;
            </button>
        </div>
    </form>
</div>

<script>
    const dbCustomers = @json($users);

    function autoFillPassenger(userId, index) {
        const idInt = parseInt(userId);
        const customer = dbCustomers.find(c => c.id === idInt);
        
        const nameInput = document.getElementById('name_' + index);
        const emailInput = document.getElementById('email_' + index);
        const passportInput = document.getElementById('passport_' + index);
        const userIdInput = document.getElementById('user_id_' + index);
        
        if (customer) {
            nameInput.value = customer.name;
            emailInput.value = customer.email;
            passportInput.value = customer.passport_number ? customer.passport_number : 'PP-' + Math.random().toString(36).substring(3, 9).toUpperCase();
            userIdInput.value = customer.id;
        } else {
            nameInput.value = '';
            emailInput.value = '';
            passportInput.value = '';
            userIdInput.value = '';
        }
    }
</script>
@endsection
