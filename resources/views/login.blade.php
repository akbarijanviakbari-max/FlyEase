<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlyEase | Member Sign In</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --brand-plum: #2D0A1E;
            --brand-plum-deep: #230717;
            --brand-plum-mid: #4A1030;
            --brand-gold: #C59B27;
            --brand-gold-light: #D4AF37;
            --brand-crimson: #DA291C;
            --canvas-bg: #F8F6F2;
            --card-border: #E8E2D9;
            --text-heading: #1E1118;
            --text-muted: #64585E;
        }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: var(--canvas-bg); 
            color: var(--text-heading);
        }
        .font-serif-luxury {
            font-family: 'Cinzel', serif;
            letter-spacing: 0.04em;
        }
        .glass-nav { 
            background: rgba(45, 10, 30, 0.96); 
            backdrop-filter: blur(16px); 
            border-bottom: 1px solid rgba(212, 175, 55, 0.25); 
        }
        .luxury-input { 
            background: #FFFFFF; 
            border: 1px solid var(--card-border); 
            color: var(--text-heading); 
            transition: all 0.2s ease; 
        }
        .luxury-input:focus { 
            border-color: var(--brand-crimson); 
            outline: none; 
            box-shadow: 0 0 0 3px rgba(218, 41, 28, 0.12); 
            background: #FFFFFF;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between">

    <!-- Top Navigation Bar -->
    <nav class="w-full z-50 px-6 md:px-12 py-4 flex justify-between items-center glass-nav shadow-md">
        <a href="/" class="flex items-center gap-3 group">
            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-[#D4AF37] to-[#C59B27] flex items-center justify-center text-[#2D0A1E] shadow-sm">
                <i class="bi bi-airplane-fill text-lg"></i>
            </div>
            <div class="flex flex-col leading-none">
                <span class="font-serif-luxury text-xl font-bold tracking-widest text-white">
                    FLY<span class="text-[#D4AF37]">EASE</span>
                </span>
                <span class="text-[9px] uppercase tracking-[0.25em] text-[#D4AF37]/80 font-medium">Maharaja Class</span>
            </div>
        </a>

        <div class="hidden md:flex items-center gap-8 text-[11px] font-semibold uppercase tracking-widest text-white/80">
            <a href="/" class="hover:text-[#D4AF37] transition-colors">Home</a>
            <a href="/#flights" class="hover:text-[#D4AF37] transition-colors">Flights</a>
            <a href="/#offers" class="hover:text-[#D4AF37] transition-colors">Exclusive Deals</a>
            <a href="/#destinations" class="hover:text-[#D4AF37] transition-colors">Destinations</a>
        </div>

        <div class="flex items-center gap-4">
            <a href="{{ route('login') }}" class="text-xs font-semibold text-[#D4AF37] border-b border-[#D4AF37] pb-0.5">
                Sign In
            </a>
            <a href="{{ route('register') }}" 
               class="px-5 py-2 rounded-full text-xs font-bold uppercase tracking-wider text-white bg-[#DA291C] hover:bg-[#B91C1C] shadow-md transition-all active:scale-95">
                Join FlyEase
            </a>
        </div>
    </nav>

    <!-- Main Content Grid -->
    <main class="flex-1 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-5xl bg-white rounded-3xl border border-[#E8E2D9] shadow-[0_12px_40px_rgba(45,10,30,0.08)] overflow-hidden grid grid-cols-1 lg:grid-cols-12">
            
            <!-- Left Form Column -->
            <div class="lg:col-span-7 p-8 sm:p-12 md:p-16 flex flex-col justify-center">
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#2D0A1E]/5 border border-[#D4AF37]/30 text-[#4A1030] text-xs font-semibold uppercase tracking-wider mb-4">
                        <i class="bi bi-shield-check text-[#D4AF37]"></i>
                        Secure Portal Authentication
                    </div>
                    <h1 class="font-serif-luxury text-3xl sm:text-4xl font-bold text-[#1E1118] tracking-tight leading-tight">
                        Welcome Back
                    </h1>
                    <p class="text-sm text-[#64585E] mt-2">
                        Sign in to manage your bookings, frequent flyer privileges, or operations dashboard.
                    </p>
                </div>

                @if(session('msg'))
                    <div class="bg-[#F0FDF4] text-[#166534] border border-[#BBF7D0] p-4 rounded-xl text-sm mb-6 flex items-center gap-3">
                        <i class="bi bi-check-circle-fill text-emerald-600 text-lg"></i>
                        <span>{{ session('msg') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-[#FEF2F2] text-[#991B1B] border border-[#FECACA] p-4 rounded-xl text-sm mb-6 flex items-center gap-3">
                        <i class="bi bi-exclamation-triangle-fill text-rose-600 text-lg"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="bg-[#FEF2F2] text-[#991B1B] border border-[#FECACA] p-4 rounded-xl text-sm mb-6 space-y-1">
                        @foreach($errors->all() as $err)
                            <div class="flex items-center gap-2">
                                <i class="bi bi-exclamation-circle-fill text-rose-600"></i>
                                <span>{{ $err }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login.process') }}" autocomplete="off" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-[#1E1118] uppercase tracking-wider mb-2">
                            Registered Email Address
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-[#64585E]">
                                <i class="bi bi-envelope"></i>
                            </span>
                            <input type="email" name="Email" id="login_email" value="{{ old('Email') }}" required placeholder="name@domain.com"
                                   autocomplete="off" readonly onfocus="this.removeAttribute('readonly');"
                                   class="w-full luxury-input pl-11 pr-4 py-3.5 rounded-xl text-sm font-medium">
                        </div>
                    </div>
                    
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label class="block text-xs font-bold text-[#1E1118] uppercase tracking-wider">
                                Password
                            </label>
                            <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#DA291C] hover:text-[#B91C1C]">
                                Forgot password?
                            </a>
                        </div>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-[#64585E]">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input type="password" name="Password" id="login_password" required placeholder="••••••••"
                                   autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly');"
                                   class="w-full luxury-input pl-11 pr-11 py-3.5 rounded-xl text-sm font-medium">
                            <button type="button" onclick="togglePasswordVisibility('login_password', this)" aria-label="Toggle password visibility"
                                    class="absolute inset-y-0 right-0 pr-4 flex items-center text-[#64585E] hover:text-[#2D0A1E] transition-colors cursor-pointer">
                                <i class="bi bi-eye"></i>
                            </button>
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
                        <button type="submit" 
                                class="w-full bg-[#DA291C] hover:bg-[#B91C1C] text-white py-4 rounded-xl font-bold text-sm uppercase tracking-wider shadow-md hover:shadow-lg transition-all active:scale-[0.99] flex items-center justify-center gap-2">
                            <span>Sign In to Account</span>
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </form>

                <div class="mt-8 pt-6 border-t border-[#E8E2D9] text-center">
                    <p class="text-sm text-[#64585E]">
                        New to FlyEase? 
                        <a href="{{ route('register') }}" class="font-bold text-[#2D0A1E] hover:text-[#DA291C] ml-1 transition-colors underline underline-offset-4">
                            Enroll in Flying Returns
                        </a>
                    </p>
                </div>
            </div>

            <!-- Right Editorial Showcase Column -->
            <div class="hidden lg:block lg:col-span-5 relative bg-[#2D0A1E] text-white overflow-hidden p-12 flex flex-col justify-between">
                <!-- Background Image with Aubergine Vignette Overlay -->
                <img src="https://images.unsplash.com/photo-1542296332-2e4473faf563?q=80&w=2070" 
                     alt="FlyEase Fleet" 
                     class="absolute inset-0 w-full h-full object-cover mix-blend-overlay opacity-30">
                <div class="absolute inset-0 bg-gradient-to-t from-[#230717] via-[#2D0A1E]/80 to-[#4A1030]/60"></div>
                
                <!-- Gold Accent Emblem -->
                <div class="relative z-10 flex items-center justify-between">
                    <span class="px-3 py-1 rounded-full bg-[#D4AF37]/20 border border-[#D4AF37]/40 text-[#D4AF37] text-[11px] font-bold uppercase tracking-widest">
                        FlyEase Club
                    </span>
                    <i class="bi bi-stars text-xl text-[#D4AF37]"></i>
                </div>

                <!-- Editorial Quote Card -->
                <div class="relative z-10 my-auto py-8">
                    <p class="text-[#D4AF37] font-semibold text-xs uppercase tracking-[0.2em] mb-3">
                        The Standard of Indian Aviation
                    </p>
                    <h2 class="font-serif-luxury text-2xl font-bold leading-relaxed text-white">
                        "Experience genuine warmth, timeless hospitality, and seamless connectivity."
                    </h2>
                    <div class="w-12 h-0.5 bg-[#D4AF37] mt-5"></div>
                </div>

                <!-- Live Fleet Indicator Box -->
                <div class="relative z-10 bg-white/10 backdrop-blur-md p-5 rounded-2xl border border-white/15">
                    <div class="flex items-center gap-3">
                        <div class="w-3 h-3 rounded-full bg-emerald-400 animate-ping"></div>
                        <p class="text-xs font-semibold text-white/90">Network Operating at 99.4% On-Time Precision</p>
                    </div>
                    <p class="text-[11px] text-white/60 mt-1 pl-6">Connecting 42 Domestic & International Hubs</p>
                </div>
            </div>

        </div>
    </main>

    <!-- Footer Note -->
    <footer class="py-4 text-center text-xs text-[#64585E] border-t border-[#E8E2D9] bg-white">
        © {{ date('Y') }} FlyEase Aviation Corporation. All rights reserved. Refined Luxury Travel.
    </footer>

</body>
</html>
