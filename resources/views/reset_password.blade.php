<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlyEase | Set New Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --brand-plum: #2D0A1E;
            --brand-gold: #C59B27;
            --brand-crimson: #DA291C;
            --canvas-bg: #F8F6F2;
            --card-border: #E8E2D9;
            --text-heading: #1E1118;
            --text-muted: #64585E;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--canvas-bg); color: var(--text-heading); }
        .font-serif-luxury { font-family: 'Cinzel', serif; letter-spacing: 0.04em; }
        .glass-nav { background: rgba(45, 10, 30, 0.96); backdrop-filter: blur(16px); border-bottom: 1px solid rgba(212, 175, 55, 0.25); }
        .luxury-input { background: #FFFFFF; border: 1px solid var(--card-border); color: var(--text-heading); transition: all 0.2s ease; }
        .luxury-input:focus { border-color: var(--brand-crimson); outline: none; box-shadow: 0 0 0 3px rgba(218, 41, 28, 0.12); background: #FFFFFF; }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between">

    <nav class="w-full z-50 px-6 md:px-12 py-4 flex justify-between items-center glass-nav shadow-md">
        <a href="/" class="flex items-center gap-3 group">
            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-[#D4AF37] to-[#C59B27] flex items-center justify-center text-[#2D0A1E] shadow-sm">
                <i class="bi bi-airplane-fill text-lg"></i>
            </div>
            <div class="flex flex-col leading-none">
                <span class="font-serif-luxury text-xl font-bold tracking-widest text-white">FLY<span class="text-[#D4AF37]">EASE</span></span>
                <span class="text-[9px] uppercase tracking-[0.25em] text-[#D4AF37]/80 font-medium">Maharaja Class</span>
            </div>
        </a>

        <div class="flex items-center gap-4">
            <a href="{{ route('login') }}" class="text-xs font-semibold text-white/80 hover:text-white transition-colors">Sign In</a>
        </div>
    </nav>

    <main class="flex-1 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-4xl bg-white rounded-3xl border border-[#E8E2D9] shadow-[0_12px_40px_rgba(45,10,30,0.08)] overflow-hidden grid grid-cols-1 lg:grid-cols-12">
            
            <div class="lg:col-span-7 p-8 sm:p-12 flex flex-col justify-center">
                <div class="mb-6">
                    <a href="{{ route('password.request') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#64585E] hover:text-[#2D0A1E] mb-4">
                        <i class="bi bi-arrow-left"></i> Request New Code
                    </a>
                    <h1 class="font-serif-luxury text-3xl font-bold text-[#1E1118] tracking-tight">Reset Password</h1>
                    <p class="text-sm text-[#64585E] mt-1">
                        Verify your 6-digit code and set a new secure password for your FlyEase account.
                    </p>
                </div>

                @if(session('msg'))
                    <div class="bg-[#F0FDF4] text-[#166534] border border-[#BBF7D0] p-4 rounded-xl text-sm mb-4 flex items-center gap-3">
                        <i class="bi bi-check-circle-fill text-emerald-600 text-lg"></i>
                        <span>{{ session('msg') }}</span>
                    </div>
                @endif

                @if(session('demo_otp'))
                    <div class="bg-[#F8F6F2] border border-[#C59B27]/50 p-4 rounded-xl mb-5 flex items-center justify-between gap-3">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#C59B27] block">Local Mail Dispatch (XAMPP Demo)</span>
                            <p class="text-xs text-[#1E1118] mt-0.5">
                                Your 6-digit verification code: <strong class="font-mono text-base text-[#2D0A1E] tracking-widest">{{ session('demo_otp') }}</strong>
                            </p>
                        </div>
                        <button type="button" onclick="document.getElementById('otp_input').value='{{ session('demo_otp') }}'" class="px-3 py-1.5 rounded-lg bg-[#2D0A1E] text-[#D4AF37] text-[10px] font-bold uppercase tracking-wider cursor-pointer hover:bg-[#4A1030]">
                            Auto-Fill
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-[#FEF2F2] text-[#991B1B] border border-[#FECACA] p-4 rounded-xl text-sm mb-5 flex items-center gap-3">
                        <i class="bi bi-exclamation-triangle-fill text-rose-600 text-lg"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="bg-[#FEF2F2] text-[#991B1B] border border-[#FECACA] p-4 rounded-xl text-sm mb-5 space-y-1">
                        @foreach($errors->all() as $err)
                            <div class="flex items-center gap-2">
                                <i class="bi bi-exclamation-circle-fill text-rose-600"></i>
                                <span>{{ $err }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}" autocomplete="off" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-[#1E1118] uppercase tracking-wider mb-1.5">Email Address</label>
                        <input type="email" name="email" value="{{ old('email', $email) }}" required placeholder="name@domain.com"
                               class="w-full luxury-input px-4 py-3 rounded-xl text-sm font-medium">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#1E1118] uppercase tracking-wider mb-1.5">6-Digit Verification Code</label>
                        <input type="text" name="token" id="otp_input" maxlength="6" pattern="[0-9]{6}" required placeholder="123456"
                               autocomplete="one-time-code"
                               class="w-full luxury-input px-4 py-3 rounded-xl text-sm font-mono font-bold tracking-[0.3em]">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-[#1E1118] uppercase tracking-wider mb-1.5">New Password</label>
                            <div class="relative">
                                <input type="password" name="password" id="reset_password" minlength="6" required placeholder="Min. 6 characters"
                                       autocomplete="new-password"
                                       class="w-full luxury-input px-4 pr-11 py-3 rounded-xl text-sm font-medium">
                                <button type="button" onclick="togglePasswordVisibility('reset_password', this)" aria-label="Toggle password visibility"
                                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#64585E] hover:text-[#2D0A1E] transition-colors cursor-pointer">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#1E1118] uppercase tracking-wider mb-1.5">Confirm Password</label>
                            <div class="relative">
                                <input type="password" name="password_confirmation" id="reset_password_confirm" minlength="6" required placeholder="Repeat password"
                                       autocomplete="new-password"
                                       class="w-full luxury-input px-4 pr-11 py-3 rounded-xl text-sm font-medium">
                                <button type="button" onclick="togglePasswordVisibility('reset_password_confirm', this)" aria-label="Toggle password visibility"
                                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#64585E] hover:text-[#2D0A1E] transition-colors cursor-pointer">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <script>
                        function togglePasswordVisibility(inputId, btn) {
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
                        <button type="submit" class="w-full bg-[#DA291C] hover:bg-[#B91C1C] text-white py-4 rounded-xl font-bold text-sm uppercase tracking-wider shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer">
                            <span>Update Password</span>
                            <i class="bi bi-check2-circle"></i>
                        </button>
                    </div>
                </form>
            </div>

            <div class="hidden lg:flex lg:col-span-5 relative bg-[#2D0A1E] text-white p-10 flex-col justify-between overflow-hidden">
                <div class="relative z-10">
                    <span class="px-3 py-1 rounded-full bg-[#D4AF37]/20 border border-[#D4AF37]/40 text-[#D4AF37] text-[10px] font-bold uppercase tracking-widest">
                        FlyEase Security
                    </span>
                </div>
                <div class="relative z-10 my-auto">
                    <h2 class="font-serif-luxury text-2xl font-bold leading-relaxed text-white">
                        Create a Strong Password
                    </h2>
                    <p class="text-xs text-white/75 mt-3 leading-relaxed">
                        Once updated, your previous reset token is permanently invalidated and your new password is stored using bcrypt hashing.
                    </p>
                    <div class="w-12 h-0.5 bg-[#D4AF37] mt-5"></div>
                </div>
                <div class="relative z-10 bg-white/10 backdrop-blur-md p-4 rounded-2xl border border-white/15 text-xs text-white/80">
                    <i class="bi bi-shield-check text-[#D4AF37] mr-1.5"></i> Token Valid for 15 Minutes
                </div>
            </div>

        </div>
    </main>

    <footer class="py-4 text-center text-xs text-[#64585E] border-t border-[#E8E2D9] bg-white">
        © {{ date('Y') }} FlyEase Aviation Corporation. All rights reserved.
    </footer>
</body>
</html>
