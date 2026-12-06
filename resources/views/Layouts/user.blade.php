<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlyEase | Premium Passenger Portal</title>
    <meta name="theme-color" content="#2D0A1E">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --brand-plum: #2D0A1E;
            --brand-plum-mid: #4A1030;
            --brand-plum-deep: #230717;
            --accent-gold: #C59B27;
            --accent-gold-bright: #D4AF37;
            --accent-gold-deep: #B48A1E;
            --accent-crimson: #DA291C;
            --accent-crimson-hover: #B91C1C;
            --canvas-ivory: #F8F6F2;
            --card-white: #FFFFFF;
            --border-warm: #E2DDD5;
            --border-strong: #D5CEC3;
            --border-subtle: #EFECE6;
            --text-primary: #181216;
            --text-secondary: #4B4348;
            --text-muted: #7A7177;
        }
        * { box-sizing: border-box; }
        body { 
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif; 
            background-color: var(--canvas-ivory);
            color: var(--text-primary);
            min-height: 100vh;
        }
        .font-serif-luxury {
            font-family: 'Playfair Display', Georgia, serif;
        }
        .sidebar-plum {
            background: linear-gradient(180deg, #2D0A1E 0%, #230717 100%);
            border-right: 1px solid rgba(212, 175, 55, 0.22);
        }
        .sidebar-active {
            background: rgba(212, 175, 55, 0.16);
            border-left: 4px solid var(--accent-gold-bright);
            color: #FFFFFF !important;
            font-weight: 700;
        }
        .luxury-card {
            background: #FFFFFF;
            border: 1px solid var(--border-warm);
            border-radius: 1.25rem;
            box-shadow: 0 1px 4px rgba(24, 18, 22, 0.04);
            transition: all 0.25s ease;
        }
        .luxury-card:hover {
            box-shadow: 0 8px 24px rgba(45, 10, 30, 0.08);
        }
        .toast-pill {
            animation: slideInToast 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        @keyframes slideInToast {
            from { opacity: 0; transform: translateY(-16px) scale(0.96); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #F8F6F2; }
        ::-webkit-scrollbar-thumb { background: #D5CEC3; border-radius: 8px; }
        ::-webkit-scrollbar-thumb:hover { background: #C59B27; }

        /* Force high-contrast typography across all user portal pages */
        main h1, main h2, main h3, main h4 {
            color: var(--text-primary);
        }
        main p {
            color: var(--text-secondary);
        }
        main label {
            color: var(--text-secondary);
            font-weight: 700;
        }
        main input:not([type="submit"]):not([type="button"]):not([type="radio"]):not([type="checkbox"]),
        main select, 
        main textarea {
            color: #181216 !important;
            border-color: #D5CEC3;
        }
        main input::placeholder, main textarea::placeholder {
            color: #7A7177 !important;
            opacity: 1 !important;
        }
    </style>
</head>
<body class="flex min-h-screen bg-[#F8F6F2] text-[#181216]">

    {{-- Clean Toast Notifications --}}
    @if(session('msg'))
    <div id="flash-toast" class="toast-pill fixed top-5 right-5 z-50 flex items-center gap-3 px-5 py-3.5 rounded-2xl bg-white border border-[#E2DDD5] shadow-[0_12px_36px_rgba(45,10,30,0.14)] text-[#181216]">
        <span class="w-8 h-8 rounded-xl bg-[#2D0A1E]/10 text-[#2D0A1E] flex items-center justify-center flex-shrink-0 text-base">
            <i class="bi bi-check-circle-fill text-[#C59B27]"></i>
        </span>
        <div>
            <p class="text-[9px] font-bold uppercase tracking-wider text-[#C59B27]">Confirmed</p>
            <p class="text-xs font-semibold text-[#181216]">{{ session('msg') }}</p>
        </div>
        <button onclick="document.getElementById('flash-toast').remove()" class="ml-2 text-[#7A7177] hover:text-[#181216] transition-colors text-sm">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>
    @endif

    @if(session('error'))
    <div id="flash-toast-error" class="toast-pill fixed top-5 right-5 z-50 flex items-center gap-3 px-5 py-3.5 rounded-2xl bg-white border border-rose-300 shadow-[0_12px_36px_rgba(45,10,30,0.14)] text-[#181216]">
        <span class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center flex-shrink-0 text-base">
            <i class="bi bi-exclamation-triangle-fill"></i>
        </span>
        <div>
            <p class="text-[9px] font-bold uppercase tracking-wider text-rose-600">Notice</p>
            <p class="text-xs font-semibold text-[#181216]">{{ session('error') }}</p>
        </div>
        <button onclick="document.getElementById('flash-toast-error').remove()" class="ml-2 text-[#7A7177] hover:text-[#181216] transition-colors text-sm">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>
    @endif

    {{-- Left Sidebar: Deep Royal Aubergine --}}
    <aside class="w-64 sidebar-plum hidden lg:flex flex-col sticky top-0 h-screen text-white z-40 flex-shrink-0">
        {{-- Scrollable Sidebar Navigation Area --}}
        <div class="flex-1 overflow-y-auto custom-scrollbar p-6 space-y-6">
            {{-- Brand Logo --}}
            <a href="{{ route('User.dashboard') }}" class="flex items-center gap-3 pb-5 border-b border-white/10 group">
                <div class="w-10 h-10 rounded-xl bg-[#4A1030] border border-[#D4AF37]/40 flex items-center justify-center text-[#D4AF37] shadow-md group-hover:scale-105 transition-transform">
                    <i class="bi bi-airplane-fill text-lg"></i>
                </div>
                <div>
                    <span class="text-xl font-bold tracking-tight text-white font-serif-luxury">Fly<span class="text-[#D4AF37] italic">Ease</span></span>
                    <span class="block text-[8px] uppercase tracking-[0.25em] text-[#D4AF37] font-extrabold">Royal Concierge</span>
                </div>
            </a>

            {{-- Passenger Profile Card --}}
            <div class="flex flex-col items-center p-4 rounded-2xl bg-white/[0.04] border border-white/10">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=4A1030&color=D4AF37&bold=true" class="w-16 h-16 rounded-full border-2 border-[#D4AF37]/50 mb-2.5 shadow-lg object-cover">
                <h4 class="text-sm font-bold text-white tracking-wide text-center">{{ Auth::user()->name }}</h4>
                <div class="flex items-center gap-1.5 mt-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#C59B27]"></span>
                    <span class="text-[9px] text-[#D4AF37] font-bold uppercase tracking-widest">Club Member</span>
                </div>
                <div class="w-full mt-3 pt-2.5 border-t border-white/10 flex items-center justify-between text-xs">
                    <span class="text-[10px] text-white/70 font-medium">Wallet:</span>
                    <span class="font-bold text-[#D4AF37]">₹{{ number_format(Auth::user()->credits ?? 0, 0) }}</span>
                </div>
            </div>

            {{-- Navigation Items --}}
            <nav class="space-y-1">
                <a href="{{ route('User.dashboard') }}" class="{{ request()->routeIs('User.dashboard', 'user.dashboard') ? 'sidebar-active' : 'text-white/80 hover:text-white hover:bg-white/5' }} flex items-center gap-3 px-4 py-2.5 rounded-xl transition text-xs font-semibold">
                    <i class="bi bi-grid-1x2 text-[#D4AF37] text-sm"></i> Dashboard
                </a>
                <a href="{{ route('User.book') }}" class="{{ request()->routeIs('User.book', 'user.book', 'user.bookFlight', 'user.searchFlights', 'booking.seats', 'user.seatSelection', 'booking.connectingSeats') ? 'sidebar-active' : 'text-white/80 hover:text-white hover:bg-white/5' }} flex items-center gap-3 px-4 py-2.5 rounded-xl transition text-xs font-semibold">
                    <i class="bi bi-airplane-engines text-[#D4AF37] text-sm"></i> Book Flight
                </a>
                <a href="{{ route('User.history') }}" class="{{ request()->routeIs('User.history', 'user.history', 'user.viewTicket') ? 'sidebar-active' : 'text-white/80 hover:text-white hover:bg-white/5' }} flex items-center gap-3 px-4 py-2.5 rounded-xl transition text-xs font-semibold">
                    <i class="bi bi-clock-history text-[#D4AF37] text-sm"></i> Booking History
                </a>
                <a href="{{ route('user.checkin') }}" class="{{ request()->routeIs('user.checkin') ? 'sidebar-active' : 'text-white/80 hover:text-white hover:bg-white/5' }} flex items-center gap-3 px-4 py-2.5 rounded-xl transition text-xs font-semibold">
                    <i class="bi bi-pass text-[#D4AF37] text-sm"></i> Web Check-in
                </a>
                <a href="{{ route('User.modifications') }}" class="{{ request()->routeIs('User.modifications', 'user.modifications') ? 'sidebar-active' : 'text-white/80 hover:text-white hover:bg-white/5' }} flex items-center gap-3 px-4 py-2.5 rounded-xl transition text-xs font-semibold">
                    <i class="bi bi-ticket-perforated text-[#D4AF37] text-sm"></i> Modifications
                </a>
                <a href="{{ route('User.profile') }}" class="{{ request()->routeIs('User.profile', 'user.profile') ? 'sidebar-active' : 'text-white/80 hover:text-white hover:bg-white/5' }} flex items-center gap-3 px-4 py-2.5 rounded-xl transition text-xs font-semibold">
                    <i class="bi bi-person-badge text-[#D4AF37] text-sm"></i> My Profile
                </a>
                @php
                    $unreadCount = \App\Models\Notification::where(function($q){
                        $q->whereNull('user_id')->orWhere('user_id', Auth::id());
                    })->where('is_read', false)->count();
                @endphp
                <a href="{{ route('user.notifications') }}" class="{{ request()->routeIs('user.notifications') ? 'sidebar-active' : 'text-white/80 hover:text-white hover:bg-white/5' }} flex items-center justify-between px-4 py-2.5 rounded-xl transition text-xs font-semibold">
                    <div class="flex items-center gap-3">
                        <i class="bi bi-bell text-[#D4AF37] text-sm"></i> Notifications
                    </div>
                    @if($unreadCount > 0)
                        <span class="bg-[#DA291C] text-white text-[9px] font-black px-2 py-0.5 rounded-full shadow">{{ $unreadCount }}</span>
                    @endif
                </a>
            </nav>
        </div>

        {{-- Sidebar Footer: Pinned High-Contrast Logout Area --}}
        <div class="p-4 px-5 border-t border-white/10 bg-[#230717]/90 backdrop-blur-md flex-shrink-0">
            <a href="{{ route('logout') }}" 
               class="w-full flex items-center justify-center gap-2.5 px-4 py-3 rounded-xl bg-white/[0.08] hover:bg-[#DA291C] text-white border border-white/15 hover:border-[#DA291C] hover:shadow-[0_4px_16px_rgba(218,41,28,0.35)] transition-all duration-200 text-xs font-bold uppercase tracking-widest group active:scale-95 cursor-pointer">
                <i class="bi bi-box-arrow-right text-base text-[#D4AF37] group-hover:text-white transition-colors"></i>
                <span class="font-bold tracking-wider text-white">Logout</span>
            </a>
        </div>
    </aside>

    {{-- Mobile Sidebar Drawer --}}
    <div id="mobile-drawer" class="fixed inset-0 z-50 hidden lg:hidden">
        <div class="fixed inset-0 bg-[#181216]/60 backdrop-blur-sm" onclick="toggleMobileDrawer()"></div>
        <div class="fixed top-0 bottom-0 left-0 w-72 sidebar-plum flex flex-col p-6 text-white shadow-2xl z-10 overflow-y-auto">
            <div class="flex items-center justify-between pb-4 border-b border-white/10 mb-6">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-[#4A1030] border border-[#D4AF37]/40 flex items-center justify-center text-[#D4AF37]">
                        <i class="bi bi-airplane-fill text-base"></i>
                    </div>
                    <span class="text-lg font-bold text-white font-serif-luxury">Fly<span class="text-[#D4AF37] italic">Ease</span></span>
                </div>
                <button onclick="toggleMobileDrawer()" class="text-white/70 hover:text-white p-2 text-lg">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="mb-6 p-4 rounded-2xl bg-white/[0.04] border border-white/10 text-center">
                <h4 class="text-sm font-bold text-white">{{ Auth::user()->name }}</h4>
                <p class="text-[9px] text-[#D4AF37] font-bold uppercase tracking-widest mt-0.5">Club Member</p>
                <p class="text-xs font-bold text-white mt-2">Wallet: <span class="text-[#D4AF37]">₹{{ number_format(Auth::user()->credits ?? 0, 0) }}</span></p>
            </div>

            <nav class="space-y-1 flex-1">
                <a href="{{ route('User.dashboard') }}" class="{{ request()->routeIs('User.dashboard', 'user.dashboard') ? 'sidebar-active' : 'text-white/80' }} flex items-center gap-3 px-4 py-2.5 rounded-xl text-xs font-semibold">
                    <i class="bi bi-grid-1x2 text-[#D4AF37]"></i> Dashboard
                </a>
                <a href="{{ route('User.book') }}" class="{{ request()->routeIs('User.book', 'user.book') ? 'sidebar-active' : 'text-white/80' }} flex items-center gap-3 px-4 py-2.5 rounded-xl text-xs font-semibold">
                    <i class="bi bi-airplane-engines text-[#D4AF37]"></i> Book Flight
                </a>
                <a href="{{ route('User.history') }}" class="{{ request()->routeIs('User.history', 'user.history') ? 'sidebar-active' : 'text-white/80' }} flex items-center gap-3 px-4 py-2.5 rounded-xl text-xs font-semibold">
                    <i class="bi bi-clock-history text-[#D4AF37]"></i> Booking History
                </a>
                <a href="{{ route('user.checkin') }}" class="{{ request()->routeIs('user.checkin') ? 'sidebar-active' : 'text-white/80' }} flex items-center gap-3 px-4 py-2.5 rounded-xl text-xs font-semibold">
                    <i class="bi bi-pass text-[#D4AF37]"></i> Web Check-in
                </a>
                <a href="{{ route('User.modifications') }}" class="{{ request()->routeIs('User.modifications', 'user.modifications') ? 'sidebar-active' : 'text-white/80' }} flex items-center gap-3 px-4 py-2.5 rounded-xl text-xs font-semibold">
                    <i class="bi bi-ticket-perforated text-[#D4AF37]"></i> Modifications
                </a>
                <a href="{{ route('User.profile') }}" class="{{ request()->routeIs('User.profile', 'user.profile') ? 'sidebar-active' : 'text-white/80' }} flex items-center gap-3 px-4 py-2.5 rounded-xl text-xs font-semibold">
                    <i class="bi bi-person-badge text-[#D4AF37]"></i> My Profile
                </a>
                <a href="{{ route('user.notifications') }}" class="{{ request()->routeIs('user.notifications') ? 'sidebar-active' : 'text-white/80' }} flex items-center justify-between px-4 py-2.5 rounded-xl text-xs font-semibold">
                    <div class="flex items-center gap-3">
                        <i class="bi bi-bell text-[#D4AF37]"></i> Notifications
                    </div>
                    @if($unreadCount > 0)
                        <span class="bg-[#DA291C] text-white text-[9px] font-black px-2 py-0.5 rounded-full">{{ $unreadCount }}</span>
                    @endif
                </a>
            </nav>

            {{-- Mobile Drawer Footer: Pinned Logout Button --}}
            <div class="pt-4 mt-auto border-t border-white/10 flex-shrink-0">
                <a href="{{ route('logout') }}" 
                   class="w-full flex items-center justify-center gap-2.5 px-4 py-3 rounded-xl bg-white/[0.08] hover:bg-[#DA291C] text-white border border-white/15 hover:border-[#DA291C] hover:shadow-[0_4px_16px_rgba(218,41,28,0.35)] transition-all duration-200 text-xs font-bold uppercase tracking-widest group active:scale-95 cursor-pointer">
                    <i class="bi bi-box-arrow-right text-base text-[#D4AF37] group-hover:text-white transition-colors"></i>
                    <span class="font-bold tracking-wider text-white">Logout</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Main Column Container --}}
    <div class="flex-1 flex flex-col min-w-0">
        
        {{-- High-Contrast Top Bar Header --}}
        <header class="sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-[#E2DDD5] px-4 lg:px-10 py-3.5 flex items-center justify-between shadow-[0_1px_4px_rgba(24,18,22,0.03)]">
            <div class="flex items-center gap-3">
                <button onclick="toggleMobileDrawer()" class="lg:hidden p-2 rounded-xl border border-[#E2DDD5] bg-white text-[#181216] hover:bg-[#F8F6F2] transition">
                    <i class="bi bi-list text-lg"></i>
                </button>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold uppercase tracking-widest text-[#C59B27] hidden sm:inline">FLYEASE GLOBAL NETWORK</span>
                    <span class="text-xs text-[#7A7177] hidden sm:inline">•</span>
                    <span class="text-xs font-semibold text-[#4B4348]">Royal Passenger Portal</span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                {{-- Travel Wallet Pill --}}
                <a href="{{ route('User.dashboard') }}#wallet" class="flex items-center gap-2 bg-[#F8F6F2] hover:bg-[#F2EFE9] border border-[#E2DDD5] px-3.5 py-1.5 rounded-xl transition text-xs font-bold text-[#181216]">
                    <i class="bi bi-wallet2 text-[#C59B27] text-sm"></i>
                    <span class="text-[#4B4348] text-[10px] uppercase font-bold hidden sm:inline">Wallet:</span>
                    <span>₹{{ number_format(Auth::user()->credits ?? 0, 0) }}</span>
                </a>

                {{-- Notification Bell --}}
                <a href="{{ route('user.notifications') }}" class="relative p-2 rounded-xl border border-[#E2DDD5] bg-white hover:bg-[#F8F6F2] text-[#181216] transition flex items-center justify-center text-sm" title="Notifications">
                    <i class="bi bi-bell text-[#C59B27]"></i>
                    @if($unreadCount > 0)
                        <span class="absolute -top-1 -right-1 bg-[#DA291C] text-white text-[9px] font-black w-4 h-4 rounded-full flex items-center justify-center shadow">
                            {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                        </span>
                    @endif
                </a>

                {{-- User Profile Link --}}
                <a href="{{ route('User.profile') }}" class="flex items-center gap-2.5 p-1 sm:px-3 sm:py-1.5 rounded-xl border border-[#E2DDD5] bg-white hover:bg-[#F8F6F2] transition">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=2D0A1E&color=D4AF37&bold=true" class="w-7 h-7 rounded-lg border border-[#C59B27]/40 object-cover">
                    <div class="hidden sm:block text-left">
                        <span class="block text-xs font-bold text-[#181216] leading-tight">{{ Auth::user()->name }}</span>
                        <span class="block text-[8px] font-bold text-[#C59B27] uppercase tracking-wider">Profile</span>
                    </div>
                </a>
            </div>
        </header>

        {{-- Main Content Canvas: Warm Canvas Ivory (#F8F6F2) --}}
        <main class="flex-1 p-4 sm:p-6 lg:p-10 min-w-0">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function toggleMobileDrawer() {
            const drawer = document.getElementById('mobile-drawer');
            if (drawer) {
                drawer.classList.toggle('hidden');
            }
        }

        // Auto dismiss toast after 5s
        setTimeout(() => {
            const toast = document.getElementById('flash-toast') || document.getElementById('flash-toast-error');
            if (toast) {
                toast.style.opacity = '0';
                toast.style.transition = 'opacity 0.4s ease';
                setTimeout(() => toast.remove(), 400);
            }
        }, 5000);

        function confirmDelete(event, form) {
            event.preventDefault();
            Swal.fire({
                title: 'Confirmation',
                text: 'Are you sure you want to proceed with this action?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DA291C',
                cancelButtonColor: '#4B4348',
                confirmButtonText: 'Yes, proceed',
                cancelButtonText: 'Cancel',
                background: '#FFFFFF',
                color: '#181216',
                iconColor: '#C59B27',
                customClass: {
                    popup: 'border border-[#E2DDD5] rounded-2xl shadow-2xl'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
    </script>
</body>
</html>