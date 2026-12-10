<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlyEase | Reset Account Access</title>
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
            <a href="{{ route('register') }}" class="px-5 py-2 rounded-full text-xs font-bold uppercase tracking-wider text-white bg-[#DA291C] hover:bg-[#B91C1C] shadow-md transition-all">Join FlyEase</a>
        </div>
    </nav>

    <main class="flex-1 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-4xl bg-white rounded-3xl border border-[#E8E2D9] shadow-[0_12px_40px_rgba(45,10,30,0.08)] overflow-hidden grid grid-cols-1 lg:grid-cols-12">
            
            <div class="lg:col-span-7 p-8 sm:p-12 flex flex-col justify-center">
                <div class="mb-7">
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#64585E] hover:text-[#2D0A1E] mb-4">
                        <i class="bi bi-arrow-left"></i> Back to Sign In
                    </a>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#2D0A1E]/5 border border-[#D4AF37]/30 text-[#4A1030] text-xs font-semibold uppercase tracking-wider mb-3 ml-2">
                        <i class="bi bi-key-fill text-[#D4AF37]"></i> Account Recovery
                    </div>
                    <h1 class="font-serif-luxury text-3xl font-bold text-[#1E1118] tracking-tight">Forgot Password?</h1>
                    <p class="text-sm text-[#64585E] mt-2">
                        Enter your registered FlyEase email address to receive a 6-digit password reset verification code.
                    </p>
                </div>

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

                <form method="POST" action="{{ route('password.email') }}" autocomplete="off" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-[#1E1118] uppercase tracking-wider mb-2">
                            Registered Email Address
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-[#64585E]">
                                <i class="bi bi-envelope"></i>
                            </span>
                            <input type="email" name="email" value="{{ old('email') }}" required placeholder="name@domain.com"
                                   autocomplete="off" readonly onfocus="this.removeAttribute('readonly');"
                                   class="w-full luxury-input pl-11 pr-4 py-3.5 rounded-xl text-sm font-medium">
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-[#DA291C] hover:bg-[#B91C1C] text-white py-4 rounded-xl font-bold text-sm uppercase tracking-wider shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <span>Send Verification Code</span>
                        <i class="bi bi-arrow-right"></i>
                    </button>
                </form>

                <div class="mt-6 pt-5 border-t border-[#E8E2D9] text-center">
                    <p class="text-xs text-[#64585E]">
                        Already have a verification code?
                        <a href="{{ route('password.reset') }}" class="font-bold text-[#2D0A1E] hover:text-[#DA291C] underline underline-offset-4 ml-1">Enter Reset Code</a>
                    </p>
                </div>
            </div>

            <div class="hidden lg:flex lg:col-span-5 relative bg-[#2D0A1E] text-white p-10 flex-col justify-between overflow-hidden">
                <div class="relative z-10">
                    <span class="px-3 py-1 rounded-full bg-[#D4AF37]/20 border border-[#D4AF37]/40 text-[#D4AF37] text-[10px] font-bold uppercase tracking-widest">
                        Security Protocol
                    </span>
                </div>
                <div class="relative z-10 my-auto">
                    <h2 class="font-serif-luxury text-2xl font-bold leading-relaxed text-white">
                        Protected Account Recovery
                    </h2>
                    <p class="text-xs text-white/75 mt-3 leading-relaxed">
                        Verification tokens expire in 15 minutes and every reset attempt is recorded in the FlyEase Security Audit Log.
                    </p>
                    <div class="w-12 h-0.5 bg-[#D4AF37] mt-5"></div>
                </div>
                <div class="relative z-10 bg-white/10 backdrop-blur-md p-4 rounded-2xl border border-white/15 text-xs text-white/80">
                    <i class="bi bi-shield-lock-fill text-[#D4AF37] mr-1.5"></i> Encrypted Token Verification Active
                </div>
            </div>

        </div>
    </main>

    <footer class="py-4 text-center text-xs text-[#64585E] border-t border-[#E8E2D9] bg-white">
        © {{ date('Y') }} FlyEase Aviation Corporation. All rights reserved.
    </footer>
</body>
</html>
