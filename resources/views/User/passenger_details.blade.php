@extends('Layouts.user')

@section('content')
<div class="max-w-4xl mx-auto space-y-8 animate-fadeIn">
    
    {{-- Header Banner --}}
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)] flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#2D0A1E]/8 text-[#2D0A1E] text-xs font-bold uppercase tracking-wider mb-2">
                <i class="bi bi-person-check-fill text-[#C59B27]"></i> Traveler Manifest Verification
            </div>
            <h2 class="text-2xl sm:text-3xl font-bold text-[#181216] font-serif-luxury tracking-tight">
                Passenger Details &amp; In-Flight Privileges
            </h2>
            <p class="text-xs text-[#4B4348] mt-1 font-medium">
                Flight <strong class="text-[#181216]">{{ $flight->flight_number ?? 'FE-101' }}</strong> • 
                {{ $flight->departureAirport->icao_code ?? 'BOM' }} → {{ $flight->arrivalAirport->icao_code ?? 'DEL' }} • 
                Fare Tier: <span class="px-2 py-0.5 rounded font-bold bg-[#C59B27]/20 text-[#2D0A1E]">{{ $fareTier ?? 'Value' }}</span>
            </p>
        </div>
        <div class="text-left md:text-right">
            <span class="text-[10px] font-bold text-[#4B4348] uppercase tracking-wider block">Travelers Count</span>
            <span class="text-xl font-bold text-[#181216]">{{ count($selectedSeats ?? []) }} Passenger(s)</span>
        </div>
    </div>

    @php
        $formAction = (isset($isConnecting) && $isConnecting) 
            ? route('user.processConnectingBooking', ['leg1_id' => $leg1->id, 'leg2_id' => $leg2->id])
            : route('user.processBooking', $flight->id ?? 1);
    @endphp

    <form action="{{ $formAction }}" method="POST" class="space-y-6">
        @csrf
        <input type="hidden" name="fare_tier" value="{{ $fareTier ?? 'Value' }}">

        @if(isset($isConnecting) && $isConnecting)
            <input type="hidden" name="leg1_seat" value="{{ $leg1_seat }}">
            <input type="hidden" name="leg2_seat" value="{{ $leg2_seat }}">
            <input type="hidden" name="travel_class" value="{{ $travel_class ?? 'Economy' }}">

            <div class="bg-white p-6 sm:p-8 rounded-2xl border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)] space-y-6">
                <div class="flex justify-between items-center pb-4 border-b border-[#E2DDD5]">
                    <h3 class="font-bold text-sm text-[#181216] uppercase tracking-wider flex items-center gap-2">
                        <i class="bi bi-person-fill text-[#DA291C]"></i> Primary Passenger Information
                    </h3>
                    <span class="text-xs font-bold text-[#2D0A1E] bg-[#C59B27]/20 px-3 py-1 rounded-full border border-[#C59B27]/30">
                        Single PNR Connecting
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-[#181216] uppercase tracking-wider mb-2">Full Name (As per Govt Photo ID)</label>
                        <input type="text" name="passenger_name" required value="{{ auth()->user()->name }}"
                               class="w-full bg-white border border-[#E2DDD5] rounded-xl px-4 py-3 text-sm text-[#181216] font-semibold focus:border-[#2D0A1E] focus:ring-1 focus:ring-[#2D0A1E] outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#181216] uppercase tracking-wider mb-2">Passport / Aadhaar ID Number</label>
                        <input type="text" name="passport_number" required placeholder="Aadhaar or Passport Number"
                               class="w-full bg-white border border-[#E2DDD5] rounded-xl px-4 py-3 text-sm text-[#181216] font-semibold focus:border-[#2D0A1E] focus:ring-1 focus:ring-[#2D0A1E] outline-none placeholder:text-[#7A7177]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#181216] uppercase tracking-wider mb-2">Date of Birth</label>
                        <input type="date" name="dob" required value="1995-05-15"
                               class="w-full bg-white border border-[#E2DDD5] rounded-xl px-4 py-3 text-sm text-[#181216] font-semibold focus:border-[#2D0A1E] focus:ring-1 focus:ring-[#2D0A1E] outline-none cursor-pointer">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-[#181216] uppercase tracking-wider mb-2">Gender</label>
                            <select name="gender" required class="w-full bg-white border border-[#E2DDD5] rounded-xl px-4 py-3 text-xs font-bold text-[#181216] outline-none focus:border-[#2D0A1E] cursor-pointer">
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#181216] uppercase tracking-wider mb-2">Nationality</label>
                            <input type="text" name="nationality" required value="Indian"
                                   class="w-full bg-white border border-[#E2DDD5] rounded-xl px-4 py-3 text-xs font-bold text-[#181216] outline-none focus:border-[#2D0A1E]">
                        </div>
                    </div>
                </div>
            </div>

        @else
            @foreach($selectedSeats as $index => $seat)
                <input type="hidden" name="passengers[{{ $index }}][seat]" value="{{ $seat }}">
                
                <div class="bg-white p-6 sm:p-8 rounded-2xl border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)] space-y-6">
                    <div class="flex justify-between items-center pb-4 border-b border-[#E2DDD5]">
                        <h3 class="font-bold text-sm text-[#181216] uppercase tracking-wider flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-[#2D0A1E] text-white flex items-center justify-center text-xs font-bold">{{ $index + 1 }}</span>
                            Traveler #{{ $index + 1 }}
                        </h3>
                        <span class="bg-[#2D0A1E] text-[#D4AF37] px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider shadow-sm font-mono">
                            Assigned Seat: {{ $seat }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-[#181216] uppercase tracking-wider mb-2">Full Name (As per Govt ID)</label>
                            <input type="text" name="passengers[{{ $index }}][name]" required value="{{ $index === 0 ? auth()->user()->name : '' }}"
                                   placeholder="e.g. Captain Rajesh Sharma"
                                   class="w-full bg-white border border-[#E2DDD5] rounded-xl px-4 py-3 text-sm text-[#181216] font-semibold focus:border-[#2D0A1E] focus:ring-1 focus:ring-[#2D0A1E] outline-none placeholder:text-[#7A7177]">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-[#181216] uppercase tracking-wider mb-2">Passport / Aadhaar Number</label>
                            <input type="text" name="passengers[{{ $index }}][passport_number]" required
                                   placeholder="Verification Document ID"
                                   class="w-full bg-white border border-[#E2DDD5] rounded-xl px-4 py-3 text-sm text-[#181216] font-semibold focus:border-[#2D0A1E] focus:ring-1 focus:ring-[#2D0A1E] outline-none placeholder:text-[#7A7177]">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-[#181216] uppercase tracking-wider mb-2">Date of Birth</label>
                            <input type="date" name="passengers[{{ $index }}][dob]" required value="1995-06-20"
                                   class="w-full bg-white border border-[#E2DDD5] rounded-xl px-4 py-3 text-sm text-[#181216] font-semibold focus:border-[#2D0A1E] focus:ring-1 focus:ring-[#2D0A1E] outline-none cursor-pointer">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-[#181216] uppercase tracking-wider mb-2">Gender</label>
                                <select name="passengers[{{ $index }}][gender]" required class="w-full bg-white border border-[#E2DDD5] rounded-xl px-3 py-3 text-xs font-bold text-[#181216] outline-none focus:border-[#2D0A1E] cursor-pointer">
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-[#181216] uppercase tracking-wider mb-2">Nationality</label>
                                <input type="text" name="passengers[{{ $index }}][nationality]" required value="Indian"
                                       class="w-full bg-white border border-[#E2DDD5] rounded-xl px-3 py-3 text-xs font-bold text-[#181216] outline-none focus:border-[#2D0A1E]">
                            </div>
                        </div>

                        {{-- In-Flight Meal Preference --}}
                        <div>
                            <label class="block text-xs font-bold text-[#181216] uppercase tracking-wider mb-2 flex items-center gap-1.5">
                                <i class="bi bi-cup-hot text-[#C59B27]"></i> Complimentary Meal Preference
                            </label>
                            <select name="passengers[{{ $index }}][meal_preference]" class="w-full bg-white border border-[#E2DDD5] rounded-xl px-4 py-3 text-xs font-bold text-[#181216] outline-none focus:border-[#2D0A1E] cursor-pointer">
                                <option value="Veg Hindu Meal (AVML)">Vegetarian Hindu Meal (AVML)</option>
                                <option value="Non-Veg Indian Meal (NVML)">Non-Vegetarian Indian Meal (NVML)</option>
                                <option value="Jain Meal (VJML)">Strict Jain Meal (VJML)</option>
                                <option value="Diabetic Meal (DBML)">Diabetic Health Meal (DBML)</option>
                            </select>
                        </div>

                        {{-- Extra Baggage Selection --}}
                        <div>
                            <label class="block text-xs font-bold text-[#181216] uppercase tracking-wider mb-2 flex items-center gap-1.5">
                                <i class="bi bi-suitcase-2 text-[#2D0A1E]"></i> Additional Prepaid Baggage
                            </label>
                            <select name="passengers[{{ $index }}][extra_baggage]" class="w-full bg-white border border-[#E2DDD5] rounded-xl px-4 py-3 text-xs font-bold text-[#181216] outline-none focus:border-[#2D0A1E] cursor-pointer">
                                <option value="0kg">Standard Allowance ({{ strtolower($fareTier ?? '') === 'flex' ? '35kg' : (strtolower($fareTier ?? '') === 'classic' ? '25kg' : '15kg') }} Included)</option>
                                <option value="5kg">+5 kg Extra Baggage (+₹1,200)</option>
                                <option value="10kg">+10 kg Extra Baggage (+₹2,200)</option>
                            </select>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif

        {{-- Payment Method Selection Card --}}
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)] space-y-4">
            <h3 class="font-bold text-sm text-[#181216] uppercase tracking-wider flex items-center gap-2">
                <i class="bi bi-credit-card-2-front text-[#DA291C]"></i> Select Payment Method
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
                <label class="p-4 rounded-xl border-2 border-[#2D0A1E] bg-[#F8F6F2] cursor-pointer flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-[#181216] uppercase">Wallet Credits</span>
                        <input type="radio" name="payment_method" value="Wallet" checked class="accent-[#2D0A1E]">
                    </div>
                    <p class="text-xs text-[#4B4348]">Current Balance: <strong class="text-[#2D0A1E]">₹{{ number_format(auth()->user()->credits ?? 0, 2) }}</strong></p>
                    <span class="text-[9px] text-emerald-800 font-bold mt-2">Instant Settlement</span>
                </label>

                <label class="p-4 rounded-xl border border-[#E2DDD5] hover:border-[#2D0A1E] bg-white cursor-pointer flex flex-col justify-between transition-all">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-[#181216] uppercase">Credit / Debit Card</span>
                        <input type="radio" name="payment_method" value="Card" class="accent-[#2D0A1E]">
                    </div>
                    <p class="text-xs text-[#4B4348]">Visa, Mastercard, RuPay &amp; Amex</p>
                    <span class="text-[9px] text-[#4B4348] font-bold mt-2">256-bit SSL Encrypted</span>
                </label>

                <label class="p-4 rounded-xl border border-[#E2DDD5] hover:border-[#2D0A1E] bg-white cursor-pointer flex flex-col justify-between transition-all">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-[#181216] uppercase">Instant UPI / QR</span>
                        <input type="radio" name="payment_method" value="UPI" class="accent-[#2D0A1E]">
                    </div>
                    <p class="text-xs text-[#4B4348]">Google Pay, PhonePe, Paytm</p>
                    <span class="text-[9px] text-[#4B4348] font-bold mt-2">Zero Gateway Fees</span>
                </label>
            </div>
        </div>

        {{-- Checkout Bar --}}
        <div class="bg-[#2D0A1E] p-6 sm:p-8 rounded-2xl text-white flex flex-col sm:flex-row justify-between items-center gap-6 shadow-xl border border-[#D4AF37]/30">
            <div>
                <p class="text-xs font-bold text-[#D4AF37] uppercase tracking-wider mb-1 flex items-center gap-2">
                    <i class="bi bi-shield-lock-fill"></i> FlyEase Guaranteed Secure Protocol
                </p>
                <p class="text-sm text-white/80">
                    Instant 6-Character PNR will be issued upon authorization.
                </p>
            </div>
            <button type="submit" 
                    class="w-full sm:w-auto bg-[#DA291C] hover:bg-[#B91C1C] text-white px-10 py-4 rounded-xl text-xs font-bold uppercase tracking-wider shadow-lg transition-all active:scale-95 flex items-center justify-center gap-2 cursor-pointer">
                <span>Confirm Reservation &amp; Issue PNR</span>
                <i class="bi bi-arrow-right"></i>
            </button>
        </div>

    </form>
</div>
@endsection