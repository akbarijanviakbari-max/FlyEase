<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlyEase | Executive Administration</title>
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
            --accent-crimson: #DA291C;
            --accent-crimson-hover: #B91C1C;
            --canvas-ivory: #F7F5F0;
            --card-white: #FFFFFF;
            --border-warm: #E2DDD5;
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
            scroll-behavior: smooth;
        }
        .font-serif-luxury {
            font-family: 'Playfair Display', Georgia, serif;
        }
        .top-nav-plum {
            background: linear-gradient(90deg, #2D0A1E 0%, #3B0D28 100%);
            border-bottom: 1px solid rgba(212, 175, 55, 0.25);
        }
        .sidebar-plum {
            background: linear-gradient(180deg, #2D0A1E 0%, #230717 100%);
            border-right: 1px solid rgba(212, 175, 55, 0.18);
        }
        .admin-nav-active {
            background: rgba(212, 175, 55, 0.15);
            border-left: 3.5px solid var(--accent-gold-bright);
            color: #FFFFFF !important;
            font-weight: 600;
        }
        .stat-card, .admin-card {
            background: #FFFFFF;
            border: 1px solid var(--border-warm);
            border-radius: 1rem;
            box-shadow: 0 1px 4px rgba(24, 18, 22, 0.04);
            transition: all 0.2s ease-in-out;
        }
        .stat-card:hover, .admin-card:hover {
            box-shadow: 0 4px 16px rgba(45, 10, 30, 0.07);
        }
        .admin-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        .admin-table th {
            background-color: #F7F5F0;
            color: var(--text-secondary);
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.01em;
            padding: 0.875rem 1.25rem;
            border-bottom: 1px solid var(--border-warm);
        }
        .admin-table td {
            color: var(--text-primary);
            font-size: 0.8125rem;
            padding: 0.875rem 1.25rem;
            border-bottom: 1px solid var(--border-subtle);
        }
        .admin-table tr:hover td {
            background-color: rgba(247, 245, 240, 0.6);
        }
        .btn-crimson {
            background-color: #DA291C;
            color: #FFFFFF;
            font-weight: 600;
            border-radius: 0.75rem;
            transition: all 0.2s ease;
        }
        .btn-crimson:hover {
            background-color: #B91C1C;
        }
        .btn-secondary {
            background-color: #FFFFFF;
            border: 1px solid var(--border-warm);
            color: var(--text-primary);
            font-weight: 600;
            border-radius: 0.75rem;
            transition: all 0.2s ease;
        }
        .btn-secondary:hover {
            background-color: #F7F5F0;
            border-color: #C59B27;
        }
        .badge-success {
            background-color: #ECFDF5;
            color: #065F46;
            border: 1px solid #A7F3D0;
            font-weight: 600;
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.6875rem;
        }
        .badge-danger {
            background-color: #FEF2F2;
            color: #991B1B;
            border: 1px solid #FECACA;
            font-weight: 600;
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.6875rem;
        }
        .badge-warning {
            background-color: #FFFBEB;
            color: #92400E;
            border: 1px solid #FDE68A;
            font-weight: 600;
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.6875rem;
        }
        .badge-info {
            background-color: #EFF6FF;
            color: #1E40AF;
            border: 1px solid #BFDBFE;
            font-weight: 600;
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.6875rem;
        }
        .badge-neutral {
            background-color: #F7F5F0;
            color: #4B4348;
            border: 1px solid #E2DDD5;
            font-weight: 600;
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.6875rem;
        }
        .admin-mobile-overlay { display: none; }
        @media (max-width: 1023px) {
            .admin-sidebar {
                display: none;
            }
            .admin-sidebar.is-open {
                display: block !important;
                position: fixed;
                inset: 4.25rem auto 0 0;
                z-index: 70;
                width: min(20rem, calc(100vw - 3rem));
                height: calc(100dvh - 4.25rem);
                overflow-y: auto;
                box-shadow: 20px 0 60px rgba(45, 10, 30, 0.5);
                background: linear-gradient(180deg, #2D0A1E 0%, #230717 100%);
                border-right: 1px solid rgba(212, 175, 55, 0.2);
            }
            .admin-mobile-overlay.is-open {
                display: block;
                position: fixed;
                inset: 4.25rem 0 0;
                z-index: 60;
                background: rgba(45, 10, 30, 0.6);
                backdrop-filter: blur(3px);
            }
        }
        @media (min-width: 1024px) {
            .admin-sidebar { display: block; }
        }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #F8F6F2; }
        ::-webkit-scrollbar-thumb { background: #D9D2C7; border-radius: 8px; }
        @media (max-width: 639px) {
            main { padding: 1rem !important; }
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Top Nav: Royal Aubergine Header -->
    <nav class="sticky top-0 z-50 top-nav-plum px-4 sm:px-6 py-3.5 flex items-center justify-between text-white shadow-md">
        <div class="flex items-center gap-3 lg:gap-8">
            <button type="button" id="adminMenuToggle" class="lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/10 text-white/80 hover:text-[#D4AF37] transition cursor-pointer" aria-label="Open admin navigation" aria-controls="adminSidebar" aria-expanded="false">
                <i class="bi bi-list text-2xl" aria-hidden="true"></i>
            </button>
            <div class="flex items-center gap-2.5">
                <div class="w-10 h-10 rounded-xl bg-[#4A1030] border border-[#D4AF37]/30 flex items-center justify-center text-[#D4AF37] shadow">
                    <i class="bi bi-airplane-engines-fill text-lg"></i>
                </div>
                <div>
                    <span class="text-xl font-bold tracking-tight text-white font-serif-luxury">Fly<span class="text-[#D4AF37] italic">Ease</span></span>
                    <span class="hidden sm:inline-block text-[9px] bg-[#D4AF37]/15 text-[#D4AF37] font-bold px-2 py-0.5 rounded-full ml-2 border border-[#D4AF37]/30 uppercase tracking-widest font-sans">Executive HQ</span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-5">
            <div class="hidden sm:flex flex-col text-right">
                <p class="text-xs font-bold text-white">Central Operations HQ</p>
                <p class="text-[9px] text-[#D4AF37] font-semibold uppercase tracking-wider">Airline Authority</p>
            </div>
            <div class="h-8 w-px bg-white/10 hidden sm:block"></div>
            <a href="{{ route('admin.notifications') }}" class="relative text-white/70 hover:text-white transition">
                <i class="bi bi-bell text-xl text-[#D4AF37]"></i>
                @php
                    $unreadNotifs = \App\Models\Notification::where('is_read', false)->count();
                @endphp
                @if($unreadNotifs > 0)
                    <span class="absolute -top-1 -right-1 bg-[#DA291C] w-4 h-4 rounded-full text-[9px] font-bold text-white flex items-center justify-center">{{ $unreadNotifs }}</span>
                @endif
            </a>
            <img src="https://ui-avatars.com/api/?name=Admin&background=4A1030&color=D4AF37" alt="Admin profile" class="w-9 h-9 rounded-xl border border-[#D4AF37]/40 shadow-sm object-cover">
        </div>
    </nav>

    <button type="button" id="adminMobileOverlay" class="admin-mobile-overlay" aria-label="Close admin navigation"></button>
    <div class="flex">
        <!-- Sidebar: Royal Aubergine (#2D0A1E) -->
        <aside id="adminSidebar" class="admin-sidebar sidebar-plum w-64 h-[calc(100vh-65px)] sticky top-[65px] overflow-y-auto p-4 text-white shrink-0 z-40 transition-all duration-300" aria-label="Admin navigation">
            <div class="space-y-1">
                <a href="{{route('admin.dashboard')}}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-xs mb-4 {{ request()->routeIs('admin.dashboard') ? 'admin-nav-active' : 'text-white/70 hover:text-white hover:bg-white/5' }}">
                    <i class="bi bi-speedometer2 text-[#D4AF37]"></i> Executive Overview
                </a>

                <p class="text-[10px] font-semibold text-[#D4AF37]/80 px-3.5 mt-5 mb-1.5 uppercase tracking-wider">Personnel &amp; Users</p>
                <a href="{{route('admin.managers')}}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition text-xs font-medium {{ request()->routeIs('admin.managers*') || request()->routeIs('admin.editManager*') ? 'admin-nav-active' : 'text-white/70 hover:text-white hover:bg-white/5' }}">
                    <i class="bi bi-person-badge-fill text-[#D4AF37]"></i> Station Managers
                </a>
                <a href="{{route('admin.customers')}}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition text-xs font-medium {{ request()->routeIs('admin.customers*') || request()->routeIs('admin.editCustomer*') ? 'admin-nav-active' : 'text-white/70 hover:text-white hover:bg-white/5' }}">
                    <i class="bi bi-people-fill text-[#D4AF37]"></i> Customer Accounts
                </a>

                <p class="text-[10px] font-semibold text-[#D4AF37]/80 px-3.5 mt-5 mb-1.5 uppercase tracking-wider">Fleet &amp; Hubs</p>
                <a href="{{route('admin.directory')}}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition text-xs font-medium {{ request()->routeIs('admin.directory*') || request()->routeIs('admin.editAirport*') || request()->routeIs('airport.create') ? 'admin-nav-active' : 'text-white/70 hover:text-white hover:bg-white/5' }}">
                    <i class="bi bi-geo-alt-fill text-[#D4AF37]"></i> Airport Directory
                </a>
                <a href="{{route('admin.fleet')}}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition text-xs font-medium {{ request()->routeIs('admin.fleet*') || request()->routeIs('admin.editFleet*') || request()->routeIs('aircraft.create') ? 'admin-nav-active' : 'text-white/70 hover:text-white hover:bg-white/5' }}">
                    <i class="bi bi-airplane-fill text-[#D4AF37]"></i> Fleet Inventory
                </a>
                <a href="{{route('admin.flights')}}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition text-xs font-medium {{ request()->routeIs('admin.flights*') || request()->routeIs('admin.editFlight*') || request()->routeIs('flight.create') ? 'admin-nav-active' : 'text-white/70 hover:text-white hover:bg-white/5' }}">
                    <i class="bi bi-calendar3 text-[#D4AF37]"></i> Flight Scheduling
                </a>
                <a href="{{route('admin.maintenance')}}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition text-xs font-medium {{ request()->routeIs('admin.maintenance*') || request()->routeIs('maintenance.create') ? 'admin-nav-active' : 'text-white/70 hover:text-white hover:bg-white/5' }}">
                    <i class="bi bi-hammer text-[#D4AF37]"></i> Fleet Maintenance
                </a>

                <p class="text-[10px] font-semibold text-[#D4AF37]/80 px-3.5 mt-5 mb-1.5 uppercase tracking-wider">Commercial Operations</p>
                <a href="{{route('admin.book.search')}}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition text-xs font-medium {{ request()->routeIs('admin.book.*') ? 'admin-nav-active' : 'text-white/70 hover:text-white hover:bg-white/5' }}">
                    <i class="bi bi-plus-circle-fill text-[#D4AF37]"></i> Agent Booking
                </a>
                <a href="{{route('admin.bookings')}}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition text-xs font-medium {{ request()->routeIs('admin.bookings*') ? 'admin-nav-active' : 'text-white/70 hover:text-white hover:bg-white/5' }}">
                    <i class="bi bi-ticket-detailed-fill text-[#D4AF37]"></i> Manage Bookings
                </a>
                <a href="{{route('admin.payments')}}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition text-xs font-medium {{ request()->routeIs('admin.payments*') ? 'admin-nav-active' : 'text-white/70 hover:text-white hover:bg-white/5' }}">
                    <i class="bi bi-credit-card-2-back-fill text-[#D4AF37]"></i> Financial Ledger
                </a>
                <a href="{{route('admin.reports')}}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition text-xs font-medium {{ request()->routeIs('admin.reports*') ? 'admin-nav-active' : 'text-white/70 hover:text-white hover:bg-white/5' }}">
                    <i class="bi bi-bar-chart-line-fill text-[#D4AF37]"></i> Executive Analytics
                </a>

                <p class="text-[10px] font-semibold text-[#D4AF37]/80 px-3.5 mt-5 mb-1.5 uppercase tracking-wider">System Governance</p>
                <a href="{{route('admin.settings')}}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition text-xs font-medium {{ request()->routeIs('admin.settings*') ? 'admin-nav-active' : 'text-white/70 hover:text-white hover:bg-white/5' }}">
                    <i class="bi bi-sliders text-[#D4AF37]"></i> Global Settings
                </a>
                <a href="{{route('admin.notifications')}}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition text-xs font-medium {{ request()->routeIs('admin.notifications*') ? 'admin-nav-active' : 'text-white/70 hover:text-white hover:bg-white/5' }}">
                    <i class="bi bi-bell-fill text-[#D4AF37]"></i> Notification Center
                </a>
                <a href="{{route('admin.audit')}}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition text-xs font-medium {{ request()->routeIs('admin.audit*') ? 'admin-nav-active' : 'text-white/70 hover:text-white hover:bg-white/5' }}">
                    <i class="bi bi-shield-check text-[#D4AF37]"></i> System Audit Trail
                </a>

                <a href="{{ route('logout') }}" class="flex items-center gap-3 px-3.5 py-2.5 text-rose-400 hover:text-white hover:bg-rose-900/30 rounded-xl transition text-xs mt-8 font-semibold">
                    <i class="bi bi-box-arrow-right"></i> Sign Out
                </a>
            </div>
        </aside>

        <!-- Main Content Area: Warm Ivory Canvas (#F7F5F0) -->
        <main class="min-w-0 flex-1 p-5 sm:p-8 bg-[#F7F5F0]">
            @if(session('msg'))
                <div role="status" class="mb-6 rounded-xl border border-[#E2DDD5] bg-white px-4 py-3 text-xs font-semibold text-[#181216] shadow-sm flex items-center gap-2">
                    <i class="bi bi-check-circle-fill text-[#C59B27] text-base"></i>
                    <span>{{ session('msg') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div role="alert" class="mb-6 rounded-xl border border-rose-200 bg-white px-4 py-3 text-xs font-semibold text-rose-900 shadow-sm flex items-center gap-2">
                    <i class="bi bi-exclamation-triangle-fill text-rose-600 text-base"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const adminMenuToggle = document.getElementById('adminMenuToggle');
        const adminSidebar = document.getElementById('adminSidebar');
        const adminMobileOverlay = document.getElementById('adminMobileOverlay');

        function setAdminMenuOpen(isOpen) {
            adminSidebar.classList.toggle('is-open', isOpen);
            adminMobileOverlay.classList.toggle('is-open', isOpen);
            adminMenuToggle.setAttribute('aria-expanded', String(isOpen));
            adminMenuToggle.setAttribute('aria-label', isOpen ? 'Close admin navigation' : 'Open admin navigation');
            adminMenuToggle.innerHTML = `<i class="bi ${isOpen ? 'bi-x-lg' : 'bi-list'} text-xl" aria-hidden="true"></i>`;
            document.body.classList.toggle('overflow-hidden', isOpen);
        }

        if (adminMenuToggle) {
            adminMenuToggle.addEventListener('click', () => {
                setAdminMenuOpen(adminMenuToggle.getAttribute('aria-expanded') !== 'true');
            });
        }
        if (adminMobileOverlay) {
            adminMobileOverlay.addEventListener('click', () => setAdminMenuOpen(false));
        }
        if (adminSidebar) {
            adminSidebar.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', () => setAdminMenuOpen(false));
            });
        }
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') setAdminMenuOpen(false);
        });
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) setAdminMenuOpen(false);
        });

        function confirmDelete(event, form) {
            event.preventDefault();
            Swal.fire({
                title: 'Executive Confirmation',
                text: 'Are you sure you wish to proceed with this system operation?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DA291C',
                cancelButtonColor: '#64585E',
                confirmButtonText: 'Yes, proceed',
                cancelButtonText: 'Cancel',
                background: '#FFFFFF',
                color: '#1E1118',
                iconColor: '#C59B27',
                customClass: {
                    popup: 'border border-[#E8E2D9] rounded-2xl shadow-2xl'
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
