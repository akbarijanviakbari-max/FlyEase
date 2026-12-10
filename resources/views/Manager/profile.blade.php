@extends('Layouts.manager')

@section('content')
<div class="max-w-5xl mx-auto space-y-6 animate-fadeIn">
    <!-- Header -->
    <div class="bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-xs flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#2D0A1E]/8 text-[#2D0A1E] text-xs font-bold uppercase tracking-wider mb-2">
                <i class="bi bi-person-gear text-[#B48A1E]"></i> Operator Account
            </div>
            <h1 class="text-2xl font-serif font-black text-[#181216] tracking-tight">Manager Profile &amp; Security Settings</h1>
            <p class="text-xs text-[#4B4348] mt-1 font-medium">Update operator contact specifications and manage confidential authentication credentials.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Profile Details Form -->
        <div class="manager-card p-6 space-y-5">
            <div class="border-b border-[#EFECE6] pb-3">
                <h2 class="text-xs font-bold text-[#181216] uppercase tracking-wider mb-0.5">Personal Profile Details</h2>
                <p class="text-[11px] text-[#4B4348]">Station lead name and contact information</p>
            </div>

            <form action="{{ route('manager.profile.update') }}" method="POST" class="space-y-4">
                @csrf
                
                <div>
                    <label class="text-[11px] font-bold text-[#4B4348] uppercase tracking-wider block mb-1">Full Name</label>
                    <input type="text" name="name" value="{{ $user->name }}" required
                        class="manager-input w-full uppercase font-bold">
                </div>

                <div>
                    <label class="text-[11px] font-bold text-[#4B4348] uppercase tracking-wider block mb-1">Authorized Dispatch Email</label>
                    <input type="email" value="{{ $user->email }}" disabled
                        class="manager-input w-full bg-[#FAF8F5] text-[#7A7177] cursor-not-allowed font-mono">
                    <span class="text-[10px] text-[#7A7177] block mt-1">Email address is managed by central airline IT administrators.</span>
                </div>

                <div>
                    <label class="text-[11px] font-bold text-[#4B4348] uppercase tracking-wider block mb-1">Station Contact Number</label>
                    <input type="text" name="contact" value="{{ $user->contact }}" required
                        class="manager-input w-full font-mono">
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn-aubergine w-full py-3">
                        <i class="bi bi-check2-circle"></i>
                        <span>Save Profile Changes</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Password Change Form -->
        <div class="manager-card p-6 space-y-5">
            <div class="border-b border-[#EFECE6] pb-3">
                <h2 class="text-xs font-bold text-[#181216] uppercase tracking-wider mb-0.5">Access Credentials</h2>
                <p class="text-[11px] text-[#4B4348]">Update operational access password</p>
            </div>

            <form action="{{ route('manager.password.update') }}" method="POST" class="space-y-4">
                @csrf
                
                <div>
                    <label class="text-[11px] font-bold text-[#4B4348] uppercase tracking-wider block mb-1">Current Password Verification</label>
                    <div class="relative">
                        <input type="password" name="old_password" id="mgr_old_password" placeholder="Verify old password" required
                            class="manager-input w-full pr-10">
                        <button type="button" onclick="toggleManagerPassword('mgr_old_password', this)" aria-label="Toggle password visibility"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-[#7A7177] hover:text-[#2D0A1E] cursor-pointer">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div>
                    <label class="text-[11px] font-bold text-[#4B4348] uppercase tracking-wider block mb-1">New Secure Password</label>
                    <div class="relative">
                        <input type="password" name="password" id="mgr_new_password" placeholder="Min. 8 characters" required
                            class="manager-input w-full pr-10">
                        <button type="button" onclick="toggleManagerPassword('mgr_new_password', this)" aria-label="Toggle password visibility"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-[#7A7177] hover:text-[#2D0A1E] cursor-pointer">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div>
                    <label class="text-[11px] font-bold text-[#4B4348] uppercase tracking-wider block mb-1">Confirm New Secure Password</label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="mgr_confirm_password" placeholder="Confirm new password" required
                            class="manager-input w-full pr-10">
                        <button type="button" onclick="toggleManagerPassword('mgr_confirm_password', this)" aria-label="Toggle password visibility"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-[#7A7177] hover:text-[#2D0A1E] cursor-pointer">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <script>
                    function toggleManagerPassword(inputId, btn) {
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

                <div class="pt-2">
                    <button type="submit" class="btn-crimson w-full py-3">
                        <i class="bi bi-shield-lock"></i>
                        <span>Update Security Password</span>
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection
