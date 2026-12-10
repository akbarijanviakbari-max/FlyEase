@extends('Layouts.user')

@section('content')
<div class="space-y-8 animate-fadeIn max-w-4xl mx-auto">
    {{-- PAGE HEADER --}}
    <header class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#2D0A1E]/8 text-[#2D0A1E] text-xs font-bold uppercase tracking-wider mb-2">
                <i class="bi bi-person-badge text-[#C59B27]"></i> Passenger Account Credentials
            </div>
            <h2 class="text-3xl sm:text-4xl font-bold text-[#181216] font-serif-luxury tracking-tight">
                Passenger Profile &amp; Identity
            </h2>
            <p class="text-[#4B4348] text-xs font-medium mt-1">
                Manage your personal travel credentials, passport records, and security preferences.
            </p>
        </div>
        <div class="flex items-center gap-2 bg-white px-4 py-2 rounded-xl border border-[#E2DDD5] text-xs font-semibold text-[#4B4348]">
            <i class="bi bi-wallet2 text-[#C59B27]"></i>
            <span>Wallet Balance: <strong class="text-[#181216]">₹{{ number_format($user->credits ?? 0, 0) }}</strong></span>
        </div>
    </header>

    {{-- PROFILE DETAILS FORM --}}
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)]">
        <h3 class="text-xs font-bold text-[#181216] uppercase tracking-wider mb-6 pb-3 border-b border-[#E2DDD5] flex items-center gap-2">
            <i class="bi bi-person-vcard text-[#C59B27]"></i> Personal Travel Information
        </h3>

        <form action="{{ route('user.updateProfile') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-[9px] font-bold uppercase text-[#4B4348] tracking-wider mb-1.5">Full Name (As per Govt ID)</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required 
                           class="w-full bg-white border border-[#E2DDD5] rounded-xl px-4 py-3 text-xs font-bold text-[#181216] outline-none focus:border-[#2D0A1E] focus:ring-1 focus:ring-[#2D0A1E] transition">
                </div>

                <div>
                    <label class="block text-[9px] font-bold uppercase text-[#4B4348] tracking-wider mb-1.5">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required 
                           class="w-full bg-white border border-[#E2DDD5] rounded-xl px-4 py-3 text-xs font-bold text-[#181216] outline-none focus:border-[#2D0A1E] focus:ring-1 focus:ring-[#2D0A1E] transition">
                </div>

                <div>
                    <label class="block text-[9px] font-bold uppercase text-[#4B4348] tracking-wider mb-1.5">Contact Number</label>
                    <input type="text" name="contact" value="{{ old('contact', $user->contact) }}" placeholder="+91 9876543210" 
                           class="w-full bg-white border border-[#E2DDD5] rounded-xl px-4 py-3 text-xs font-bold text-[#181216] outline-none focus:border-[#2D0A1E] focus:ring-1 focus:ring-[#2D0A1E] transition placeholder:text-[#7A7177]">
                </div>

                <div>
                    <label class="block text-[9px] font-bold uppercase text-[#4B4348] tracking-wider mb-1.5">Passport / Aadhaar Number</label>
                    <input type="text" name="passport_number" value="{{ old('passport_number', $user->passport_number) }}" placeholder="e.g. Z1234567" 
                           class="w-full bg-white border border-[#E2DDD5] rounded-xl px-4 py-3 text-xs font-bold text-[#181216] outline-none focus:border-[#2D0A1E] focus:ring-1 focus:ring-[#2D0A1E] transition placeholder:text-[#7A7177]">
                </div>

                <div>
                    <label class="block text-[9px] font-bold uppercase text-[#4B4348] tracking-wider mb-1.5">Date of Birth</label>
                    <input type="date" name="dob" value="{{ old('dob', $user->dob) }}" 
                           class="w-full bg-white border border-[#E2DDD5] rounded-xl px-4 py-3 text-xs font-bold text-[#181216] outline-none focus:border-[#2D0A1E] focus:ring-1 focus:ring-[#2D0A1E] transition cursor-pointer">
                </div>

                <div>
                    <label class="block text-[9px] font-bold uppercase text-[#4B4348] tracking-wider mb-1.5">Gender</label>
                    <select name="gender" class="w-full bg-white border border-[#E2DDD5] rounded-xl px-4 py-3 text-xs font-bold text-[#181216] outline-none focus:border-[#2D0A1E] focus:ring-1 focus:ring-[#2D0A1E] transition cursor-pointer">
                        <option value="">Select Gender</option>
                        <option value="Male" {{ old('gender', $user->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ old('gender', $user->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                        <option value="Other" {{ old('gender', $user->gender) == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-[9px] font-bold uppercase text-[#4B4348] tracking-wider mb-1.5">Nationality</label>
                    <input type="text" name="nationality" value="{{ old('nationality', $user->nationality) }}" placeholder="e.g. Indian" 
                           class="w-full bg-white border border-[#E2DDD5] rounded-xl px-4 py-3 text-xs font-bold text-[#181216] outline-none focus:border-[#2D0A1E] focus:ring-1 focus:ring-[#2D0A1E] transition placeholder:text-[#7A7177]">
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="bg-[#DA291C] hover:bg-[#B91C1C] text-white font-bold text-xs uppercase tracking-wider px-8 py-3.5 rounded-xl shadow-md transition-all active:scale-95 cursor-pointer">
                    Save Profile Changes
                </button>
            </div>
        </form>
    </div>

    {{-- CHANGE PASSWORD FORM --}}
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-[#E2DDD5] shadow-[0_1px_4px_rgba(24,18,22,0.04)]">
        <h3 class="text-xs font-bold text-[#181216] uppercase tracking-wider mb-6 pb-3 border-b border-[#E2DDD5] flex items-center gap-2">
            <i class="bi bi-shield-lock text-[#C59B27]"></i> Security &amp; Password Management
        </h3>

        <form action="{{ route('user.changePassword') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label class="block text-[9px] font-bold uppercase text-[#4B4348] tracking-wider mb-1.5">Current Password</label>
                    <div class="relative">
                        <input type="password" name="old_password" id="user_old_password" required 
                               class="w-full bg-white border border-[#E2DDD5] rounded-xl px-4 pr-10 py-3 text-xs font-bold text-[#181216] outline-none focus:border-[#2D0A1E] focus:ring-1 focus:ring-[#2D0A1E] transition">
                        <button type="button" onclick="toggleProfilePassword('user_old_password', this)" aria-label="Toggle password visibility"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#7A7177] hover:text-[#2D0A1E] cursor-pointer">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-[9px] font-bold uppercase text-[#4B4348] tracking-wider mb-1.5">New Password</label>
                    <div class="relative">
                        <input type="password" name="new_password" id="user_new_password" required 
                               class="w-full bg-white border border-[#E2DDD5] rounded-xl px-4 pr-10 py-3 text-xs font-bold text-[#181216] outline-none focus:border-[#2D0A1E] focus:ring-1 focus:ring-[#2D0A1E] transition">
                        <button type="button" onclick="toggleProfilePassword('user_new_password', this)" aria-label="Toggle password visibility"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#7A7177] hover:text-[#2D0A1E] cursor-pointer">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-[9px] font-bold uppercase text-[#4B4348] tracking-wider mb-1.5">Confirm New Password</label>
                    <div class="relative">
                        <input type="password" name="new_password_confirmation" id="user_confirm_password" required 
                               class="w-full bg-white border border-[#E2DDD5] rounded-xl px-4 pr-10 py-3 text-xs font-bold text-[#181216] outline-none focus:border-[#2D0A1E] focus:ring-1 focus:ring-[#2D0A1E] transition">
                        <button type="button" onclick="toggleProfilePassword('user_confirm_password', this)" aria-label="Toggle password visibility"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#7A7177] hover:text-[#2D0A1E] cursor-pointer">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
            </div>

            <script>
                function toggleProfilePassword(inputId, btn) {
                    const input = document.getElementById(inputId);
                    const icon = btn ? btn.querySelector('i') : null;
                    if (!input) return;
                    if (input.type === 'password') {
                        input.type = 'text';
                        if (icon) { icon.classList.remove('bi-eye'); icon.classList.add('bi-eye-slash'); }
                    } else {
                        input.type = 'password';
                        if (icon) { icon.classList.remove('bi-eye-slash'); icon.classList.add('bi-eye'); }
                    }
                }
            </script>

            <div class="flex justify-between items-center pt-2">
                <a href="{{ route('logout') }}" class="text-[#DA291C] hover:text-[#B91C1C] text-xs font-bold uppercase tracking-wider flex items-center gap-1.5">
                    <i class="bi bi-box-arrow-right"></i> Sign Out
                </a>
                <button type="submit" class="bg-[#2D0A1E] hover:bg-[#4A1030] text-[#D4AF37] font-bold text-xs uppercase tracking-wider px-8 py-3.5 rounded-xl shadow-md transition-all active:scale-95 cursor-pointer">
                    Update Password
                </button>
            </div>
        </form>
    </div>
</div>
@endsection