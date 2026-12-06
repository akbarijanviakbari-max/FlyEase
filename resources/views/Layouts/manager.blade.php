<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>FlyEase | Operations Command Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --brand-plum: #2D0A1E;
            --brand-plum-mid: #4A1030;
            --brand-plum-deep: #230717;
            --accent-gold: #B48A1E;
            --accent-gold-bright: #D4AF37;
            --accent-crimson: #DA291C;
            --accent-crimson-hover: #B91C1C;
            --canvas-ivory: #F8F6F2;
            --card-white: #FFFFFF;
            --border-warm: #E2DDD5;
            --border-subtle: #EFECE6;
            --border-input: #D5CEC3;
            --text-primary: #181216;
            --text-secondary: #4B4348;
            --text-muted: #7A7177;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            background-color: var(--canvas-ivory);
            color: var(--text-primary);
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
            border-right: 1px solid rgba(212, 175, 55, 0.15);
        }
        .sidebar-nav-active {
            background: rgba(212, 175, 55, 0.14);
            border-left: 4px solid var(--accent-gold-bright);
            color: #FFFFFF !important;
            font-weight: 700;
        }
        .manager-card, .admin-card {
            background: #FFFFFF;
            border: 1px solid var(--border-warm);
            border-radius: 1rem;
            box-shadow: 0 4px 20px rgba(45, 10, 30, 0.05);
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .manager-card:hover, .admin-card:hover {
            box-shadow: 0 6px 24px rgba(45, 10, 30, 0.08);
        }
        .manager-input, .admin-input {
            background-color: #FFFFFF;
            color: var(--text-primary);
            border: 1px solid var(--border-input);
            border-radius: 0.75rem;
            padding: 0.625rem 0.875rem;
            font-size: 0.75rem;
            outline: none;
            transition: all 0.2s ease;
        }
        .manager-input::placeholder, .admin-input::placeholder {
            color: var(--text-muted);
        }
        .manager-input:focus, .admin-input:focus {
            border-color: var(--brand-plum);
            box-shadow: 0 0 0 1px var(--brand-plum);
        }
        .manager-select, .admin-select {
            background-color: #FFFFFF;
            color: var(--text-primary);
            border: 1px solid var(--border-input);
            border-radius: 0.75rem;
            padding: 0.625rem 0.875rem;
            font-size: 0.75rem;
            outline: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .manager-select:focus, .admin-select:focus {
            border-color: var(--brand-plum);
            box-shadow: 0 0 0 1px var(--brand-plum);
        }
        .btn-crimson {
            background-color: var(--accent-crimson);
            color: #FFFFFF;
            font-weight: 700;
            font-size: 0.75rem;
            padding: 0.625rem 1.25rem;
            border-radius: 0.75rem;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            box-shadow: 0 2px 8px rgba(218, 41, 28, 0.2);
        }
        .btn-crimson:hover {
            background-color: var(--accent-crimson-hover);
            box-shadow: 0 4px 12px rgba(218, 41, 28, 0.3);
        }
        .btn-aubergine {
            background-color: var(--brand-plum);
            color: #FFFFFF;
            font-weight: 700;
            font-size: 0.75rem;
            padding: 0.625rem 1.25rem;
            border-radius: 0.75rem;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            box-shadow: 0 2px 8px rgba(45, 10, 30, 0.2);
        }
        .btn-aubergine:hover {
            background-color: var(--brand-plum-mid);
            box-shadow: 0 4px 12px rgba(45, 10, 30, 0.3);
        }
        .btn-secondary {
            background-color: #FFFFFF;
            color: var(--text-primary);
            border: 1px solid var(--border-input);
            font-weight: 700;
            font-size: 0.75rem;
            padding: 0.625rem 1rem;
            border-radius: 0.75rem;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        .btn-secondary:hover {
            background-color: #FAF8F5;
            border-color: var(--brand-plum);
        }
        .badge-success {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.25rem 0.625rem;
            border-radius: 9999px;
            font-size: 0.6875rem;
            font-weight: 700;
            background-color: #ECFDF5;
            color: #065F46;
            border: 1px solid #A7F3D0;
        }
        .badge-warning {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.25rem 0.625rem;
            border-radius: 9999px;
            font-size: 0.6875rem;
            font-weight: 700;
            background-color: #FFFBEB;
            color: #92400E;
            border: 1px solid #FDE68A;
        }
        .badge-danger {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.25rem 0.625rem;
            border-radius: 9999px;
            font-size: 0.6875rem;
            font-weight: 700;
            background-color: #FEF2F2;
            color: #991B1B;
            border: 1px solid #FECACA;
        }
        .badge-info {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.25rem 0.625rem;
            border-radius: 9999px;
            font-size: 0.6875rem;
            font-weight: 700;
            background-color: #EFF6FF;
            color: #1E40AF;
            border: 1px solid #BFDBFE;
        }
        .badge-neutral {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.25rem 0.625rem;
            border-radius: 9999px;
            font-size: 0.6875rem;
            font-weight: 700;
            background-color: #F7F5F0;
            color: #4B4348;
            border: 1px solid #E2DDD5;
        }
        .manager-table {
            width: 100%;
            text-align: left;
            border-collapse: collapse;
            font-size: 0.75rem;
        }
        .manager-table th {
            padding: 0.75rem 1rem;
            font-weight: 700;
            color: var(--text-secondary);
            background-color: #FAF8F5;
            border-bottom: 1px solid var(--border-subtle);
            text-transform: uppercase;
            font-size: 0.65rem;
            letter-spacing: 0.05em;
            white-space: nowrap;
        }
        .manager-table td {
            padding: 0.875rem 1rem;
            border-bottom: 1px solid var(--border-subtle);
            color: var(--text-primary);
            vertical-align: middle;
        }
        .manager-table tbody tr:hover {
            background-color: rgba(248, 246, 242, 0.75);
        }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #F8F6F2; }
        ::-webkit-scrollbar-thumb { background: #D9D2C7; border-radius: 8px; }
    </style>
</head>
<body class="min-h-screen">
    
    @php
        $unreadNotificationsCount = \App\Models\Notification::where('is_read', false)->count();
        $recentNotificationsList = \App\Models\Notification::latest()->take(6)->get();
    @endphp

    <!-- Top Nav: Royal Aubergine with Gold Accents -->
    <nav class="sticky top-0 z-50 top-nav-plum px-4 sm:px-6 py-3.5 flex items-center justify-between text-white shadow-md">
        <div class="flex items-center gap-3">
            <button id="mobile-sidebar-toggle" class="lg:hidden text-white hover:text-[#D4AF37] text-xl focus:outline-none transition-colors mr-1 cursor-pointer">
                <i class="bi bi-list"></i>
            </button>
            <div class="w-10 h-10 rounded-xl bg-[#4A1030] border border-[#D4AF37]/30 flex items-center justify-center text-[#D4AF37] shadow">
                <i class="bi bi-airplane-engines text-lg"></i>
            </div>
            <span class="text-xl font-bold tracking-tight text-white flex items-center gap-1.5 font-serif-luxury">
                <span>Fly<span class="text-[#D4AF37] italic">Ease</span></span>
                <span class="text-[9px] bg-[#D4AF37]/15 text-[#D4AF37] font-bold px-2 py-0.5 rounded-full ml-2 border border-[#D4AF37]/30 uppercase tracking-widest font-sans hidden sm:inline-block">
                    Flight Operations
                </span>
            </span>
        </div>

        <div class="flex items-center gap-4 sm:gap-6">
            <div class="hidden md:block text-right">
                <span class="text-[9px] font-bold text-white/50 uppercase tracking-widest block">System Telemetry</span>
                <span class="text-xs text-[#D4AF37] font-semibold flex items-center gap-1.5 justify-end">
                    <span class="w-2 h-2 bg-[#D4AF37] rounded-full animate-pulse"></span> Network Active
                </span>
            </div>
            
            <div class="h-8 w-px bg-white/10 hidden md:block"></div>

            <!-- Top Notification Bell Popover -->
            <div class="relative" id="manager-notif-container">
                <button id="manager-notif-btn" type="button" 
                        class="relative w-10 h-10 rounded-xl bg-[#4A1030] border border-[#D4AF37]/30 hover:border-[#D4AF37] flex items-center justify-center text-[#D4AF37] hover:text-white transition-all shadow-sm cursor-pointer focus:outline-none" 
                        aria-label="View Operational Alerts" aria-expanded="false">
                    <i class="bi bi-bell text-lg"></i>
                    @if($unreadNotificationsCount > 0)
                        <span id="header-notif-badge" class="absolute -top-1 -right-1 min-w-[18px] h-[18px] bg-[#DA291C] text-white text-[10px] font-mono font-bold rounded-full flex items-center justify-center px-1 border-2 border-[#2D0A1E] shadow-sm animate-pulse">
                            {{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}
                        </span>
                    @else
                        <span id="header-notif-badge" class="hidden absolute -top-1 -right-1 min-w-[18px] h-[18px] bg-[#DA291C] text-white text-[10px] font-mono font-bold rounded-full items-center justify-center px-1 border-2 border-[#2D0A1E] shadow-sm animate-pulse"></span>
                    @endif
                </button>

                <!-- Notifications Dropdown Popover -->
                <div id="manager-notif-dropdown" 
                     class="hidden absolute right-0 mt-3 w-80 sm:w-96 bg-white rounded-2xl border border-[#E2DDD5] shadow-2xl z-50 overflow-hidden text-[#181216] origin-top-right">
                    
                    <!-- Popover Header -->
                    <div class="px-5 py-3.5 bg-[#2D0A1E] text-white flex items-center justify-between border-b border-[#D4AF37]/25">
                        <div class="flex items-center gap-2">
                            <i class="bi bi-bell-fill text-[#D4AF37] text-sm"></i>
                            <span class="font-serif font-bold text-sm tracking-tight text-[#F8F6F2]">Operational Alerts</span>
                            <span id="dropdown-unread-count-pill" class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $unreadNotificationsCount > 0 ? 'bg-[#DA291C] text-white' : 'bg-white/10 text-white/70' }}">
                                {{ $unreadNotificationsCount }} New
                            </span>
                        </div>
                        
                        <button type="button" onclick="markAllHeaderNotificationsRead(event)" 
                                id="mark-all-read-btn"
                                class="text-[11px] text-[#D4AF37] hover:text-white font-bold transition-colors cursor-pointer {{ $unreadNotificationsCount > 0 ? '' : 'hidden' }}">
                            Mark all read
                        </button>
                    </div>

                    <!-- Alerts Feed List -->
                    <div id="dropdown-notif-list" class="max-h-80 overflow-y-auto divide-y divide-[#EFECE6]">
                        @forelse($recentNotificationsList as $notif)
                            <div class="p-3.5 hover:bg-[#FAF8F5] transition-colors relative flex items-start gap-3 {{ !$notif->is_read ? 'bg-[#FDFBF7]' : 'bg-white' }}" id="dropdown-notif-item-{{ $notif->id }}">
                                <!-- Type Icon -->
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5
                                    @if(in_array(strtolower($notif->type ?? ''), ['cancellation', 'cancelled'])) bg-[#FEF2F2] text-[#991B1B]
                                    @elseif(in_array(strtolower($notif->type ?? ''), ['delay', 'warning'])) bg-[#FFFBEB] text-[#92400E]
                                    @elseif(in_array(strtolower($notif->type ?? ''), ['booking', 'payment'])) bg-[#ECFDF5] text-[#065F46]
                                    @else bg-[#FAF8F5] text-[#2D0A1E] @endif">
                                    @if(in_array(strtolower($notif->type ?? ''), ['cancellation', 'cancelled'])) <i class="bi bi-x-circle text-xs"></i>
                                    @elseif(in_array(strtolower($notif->type ?? ''), ['delay', 'warning'])) <i class="bi bi-exclamation-triangle text-xs"></i>
                                    @elseif(in_array(strtolower($notif->type ?? ''), ['booking', 'payment'])) <i class="bi bi-ticket-perforated text-xs"></i>
                                    @else <i class="bi bi-info-circle text-xs"></i> @endif
                                </div>

                                <!-- Body -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-1">
                                        <span class="text-xs font-bold text-[#181216] truncate">{{ $notif->title }}</span>
                                        @if(!$notif->is_read)
                                            <span class="w-2 h-2 rounded-full bg-[#DA291C] flex-shrink-0" id="unread-dot-{{ $notif->id }}"></span>
                                        @endif
                                    </div>
                                    <p class="text-[11px] text-[#4B4348] line-clamp-2 leading-snug mt-0.5">{{ $notif->message }}</p>
                                    <div class="flex items-center justify-between mt-1.5">
                                        <span class="text-[10px] text-[#7A7177] font-mono">{{ $notif->created_at->diffForHumans() }}</span>
                                        @if(!$notif->is_read)
                                            <button type="button" onclick="markHeaderNotificationRead(event, {{ $notif->id }})" 
                                                    id="mark-read-link-{{ $notif->id }}"
                                                    class="text-[10px] text-[#2D0A1E] hover:text-[#DA291C] font-bold underline transition-colors cursor-pointer">
                                                Mark read
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="py-10 text-center text-[#7A7177] italic text-xs">
                                <i class="bi bi-bell-slash text-2xl block mb-1 opacity-40"></i>
                                No operational alerts recorded.
                            </div>
                        @endforelse
                    </div>

                    <!-- Footer Link -->
                    <div class="p-3 bg-[#FAF8F5] border-t border-[#EFECE6] text-center">
                        <a href="{{ route('manager.notifications') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#2D0A1E] hover:text-[#DA291C] transition-colors">
                            <span>View All Notifications</span>
                            <i class="bi bi-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Profile Info & Avatar -->
            <div class="flex items-center gap-3">
                <div class="text-right">
                    <p class="text-xs font-bold text-white">{{ auth()->user()->name ?? 'Janviakbari Akbari' }}</p>
                    <p class="text-[9px] text-[#D4AF37] font-semibold uppercase tracking-wider">{{ auth()->user()->hub ?? 'Regional Hub' }} Manager</p>
                </div>
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'Janviakbari Akbari') }}&background=4A1030&color=D4AF37" class="w-9 h-9 rounded-xl border border-[#D4AF37]/40 shadow-sm object-cover">
            </div>
        </div>
    </nav>

    <div class="flex">
        <!-- Sidebar: Royal Aubergine (#2D0A1E) -->
        <aside id="manager-sidebar" class="w-64 h-[calc(100vh-65px)] sticky top-[65px] p-4 hidden lg:block sidebar-plum overflow-y-auto text-white shrink-0 z-40 transition-all duration-300">
            <div class="space-y-1">
                
                <!-- Dashboard Section -->
                <a href="{{ route('manager.dashboard') }}" class="{{ request()->routeIs('manager.dashboard') ? 'sidebar-nav-active' : 'text-white/70 hover:text-white hover:bg-white/5' }} flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition font-semibold text-xs">
                    <i class="bi bi-speedometer2 text-[#D4AF37]"></i> Operations Hub
                </a>

                <!-- Flight Control Section -->
                <p class="text-[9px] uppercase font-bold text-[#B48A1E] px-3.5 mt-5 mb-1.5 tracking-widest">Flight Control</p>
                
                <a href="{{ route('manager.operations') }}" class="{{ request()->routeIs('manager.operations') ? 'sidebar-nav-active' : 'text-white/70 hover:text-white hover:bg-white/5' }} flex items-center gap-3 px-3.5 py-2 rounded-xl transition text-xs font-medium">
                    <i class="bi bi-airplane-engines text-[#D4AF37]"></i> Flight Operations
                </a>
                
                <a href="{{ route('manager.board') }}" class="{{ request()->routeIs('manager.board') ? 'sidebar-nav-active' : 'text-white/70 hover:text-white hover:bg-white/5' }} flex items-center gap-3 px-3.5 py-2 rounded-xl transition text-xs font-medium">
                    <i class="bi bi-clipboard-data text-[#D4AF37]"></i> Live Flight Board
                </a>
                
                <a href="{{ route('manager.updates') }}" class="{{ request()->routeIs('manager.updates') ? 'sidebar-nav-active' : 'text-white/70 hover:text-white hover:bg-white/5' }} flex items-center gap-3 px-3.5 py-2 rounded-xl transition text-xs font-medium">
                    <i class="bi bi-arrow-repeat text-[#D4AF37]"></i> Status Broadcasts
                </a>
                
                <a href="{{ route('manager.baggage') }}" class="{{ request()->routeIs('manager.baggage') ? 'sidebar-nav-active' : 'text-white/70 hover:text-white hover:bg-white/5' }} flex items-center gap-3 px-3.5 py-2 rounded-xl transition text-xs font-medium">
                    <i class="bi bi-box-seam text-[#D4AF37]"></i> Baggage Handling
                </a>

                <!-- Ground & Passenger Section -->
                <p class="text-[9px] uppercase font-bold text-[#B48A1E] px-3.5 mt-5 mb-1.5 tracking-widest">Ground &amp; Passenger</p>
                
                <a href="{{ route('manager.bookings') }}" class="{{ request()->routeIs('manager.bookings') ? 'sidebar-nav-active' : 'text-white/70 hover:text-white hover:bg-white/5' }} flex items-center gap-3 px-3.5 py-2 rounded-xl transition text-xs font-medium">
                    <i class="bi bi-ticket-perforated text-[#D4AF37]"></i> Manage Bookings
                </a>
                
                <a href="{{ route('manager.passengers') }}" class="{{ request()->routeIs('manager.passengers') ? 'sidebar-nav-active' : 'text-white/70 hover:text-white hover:bg-white/5' }} flex items-center gap-3 px-3.5 py-2 rounded-xl transition text-xs font-medium">
                    <i class="bi bi-people text-[#D4AF37]"></i> Passenger Manifest
                </a>
                
                <a href="{{ route('manager.checkin') }}" class="{{ request()->routeIs('manager.checkin') ? 'sidebar-nav-active' : 'text-white/70 hover:text-white hover:bg-white/5' }} flex items-center gap-3 px-3.5 py-2 rounded-xl transition text-xs font-medium">
                    <i class="bi bi-qr-code-scan text-[#D4AF37]"></i> Check-in &amp; Gate
                </a>
                
                <a href="{{ route('manager.manifest') }}" class="{{ request()->routeIs('manager.manifest') ? 'sidebar-nav-active' : 'text-white/70 hover:text-white hover:bg-white/5' }} flex items-center gap-3 px-3.5 py-2 rounded-xl transition text-xs font-medium">
                    <i class="bi bi-journal-text text-[#D4AF37]"></i> Gate Manifests
                </a>

                <!-- Finance & Offers Section -->
                <p class="text-[9px] uppercase font-bold text-[#B48A1E] px-3.5 mt-5 mb-1.5 tracking-widest">Finance &amp; Offers</p>
                
                <a href="{{ route('manager.reports') }}" class="{{ request()->routeIs('manager.reports') ? 'sidebar-nav-active' : 'text-white/70 hover:text-white hover:bg-white/5' }} flex items-center gap-3 px-3.5 py-2 rounded-xl transition text-xs font-medium">
                    <i class="bi bi-graph-up text-[#D4AF37]"></i> Revenue Reports
                </a>
                
                <a href="{{ route('manager.coupons') }}" class="{{ request()->routeIs('manager.coupons') ? 'sidebar-nav-active' : 'text-white/70 hover:text-white hover:bg-white/5' }} flex items-center gap-3 px-3.5 py-2 rounded-xl transition text-xs font-medium">
                    <i class="bi bi-percent text-[#D4AF37]"></i> Promo Campaigns
                </a>

                <!-- Logs & Alerts Section -->
                <p class="text-[9px] uppercase font-bold text-[#B48A1E] px-3.5 mt-5 mb-1.5 tracking-widest">Logs &amp; Alerts</p>
                
                <a href="{{ route('manager.notifications') }}" class="{{ request()->routeIs('manager.notifications') ? 'sidebar-nav-active' : 'text-white/70 hover:text-white hover:bg-white/5' }} flex items-center justify-between px-3.5 py-2 rounded-xl transition text-xs font-medium">
                    <span class="flex items-center gap-3">
                        <i class="bi bi-bell text-[#D4AF37]"></i> Notifications
                    </span>
                    @if($unreadNotificationsCount > 0)
                        <span id="sidebar-notif-badge" class="bg-[#B48A1E] text-white font-bold text-[9px] px-2 py-0.5 rounded-full">{{ $unreadNotificationsCount }}</span>
                    @else
                        <span id="sidebar-notif-badge" class="hidden bg-[#B48A1E] text-white font-bold text-[9px] px-2 py-0.5 rounded-full"></span>
                    @endif
                </a>
                
                <a href="{{ route('manager.activities') }}" class="{{ request()->routeIs('manager.activities') ? 'sidebar-nav-active' : 'text-white/70 hover:text-white hover:bg-white/5' }} flex items-center gap-3 px-3.5 py-2 rounded-xl transition text-xs font-medium">
                    <i class="bi bi-activity text-[#D4AF37]"></i> Station Audit Log
                </a>

                <!-- Preferences Section -->
                <p class="text-[9px] uppercase font-bold text-[#B48A1E] px-3.5 mt-5 mb-1.5 tracking-widest">Preferences</p>
                
                <a href="{{ route('manager.profile') }}" class="{{ request()->routeIs('manager.profile') ? 'sidebar-nav-active' : 'text-white/70 hover:text-white hover:bg-white/5' }} flex items-center gap-3 px-3.5 py-2 rounded-xl transition text-xs font-medium">
                    <i class="bi bi-person-gear text-[#D4AF37]"></i> Manager Profile
                </a>

                <a href="{{ route('logout') }}" class="flex items-center gap-3 px-3.5 py-2.5 text-rose-300 hover:text-white hover:bg-rose-900/40 rounded-xl transition text-xs mt-6 font-semibold">
                    <i class="bi bi-box-arrow-right"></i> Sign Out
                </a>
            </div>
        </aside>

        <!-- Main Content Area: Warm Ivory Canvas (#F8F6F2) -->
        <main class="flex-1 p-6 lg:p-8 overflow-y-auto h-[calc(100vh-65px)] min-w-0 bg-[#F8F6F2]">
            
            <!-- Global Flash Banner Notifications -->
            @if(session('msg'))
            <div class="mb-6 p-4 rounded-xl bg-white border border-[#E2DDD5] shadow-xs text-[#181216] text-xs font-semibold flex items-center gap-3 alert-banner">
                <i class="bi bi-check-circle-fill text-[#065F46] text-base"></i>
                <span>{{ session('msg') }}</span>
            </div>
            @endif

            @if(session('error'))
            <div class="mb-6 p-4 rounded-xl bg-white border border-rose-200 shadow-xs text-rose-800 text-xs font-semibold flex items-center gap-3 alert-banner">
                <i class="bi bi-exclamation-triangle-fill text-rose-600 text-base"></i>
                <span>{{ session('error') }}</span>
            </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Alert Banner Auto-dismiss scripts -->
    <script>
        setTimeout(() => {
            document.querySelectorAll('.alert-banner').forEach(el => {
                el.style.opacity = '0';
                el.style.transition = 'opacity 0.4s ease-out';
                setTimeout(() => el.remove(), 400);
            });
        }, 5000);
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(event, form) {
            event.preventDefault();
            Swal.fire({
                title: 'Confirmation Required',
                text: 'Are you certain you wish to execute this operational action?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DA291C',
                cancelButtonColor: '#4B4348',
                confirmButtonText: 'Confirm &amp; Proceed',
                cancelButtonText: 'Cancel',
                background: '#FFFFFF',
                color: '#181216',
                iconColor: '#B48A1E',
                customClass: {
                    popup: 'border border-[#E2DDD5] rounded-2xl shadow-xl'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }

        // Mobile Sidebar Toggle and Notifications Dropdown Management
        document.addEventListener('DOMContentLoaded', () => {
            // Mobile Sidebar Toggle
            const toggleBtn = document.getElementById('mobile-sidebar-toggle');
            const sidebar = document.getElementById('manager-sidebar');
            if (toggleBtn && sidebar) {
                toggleBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    sidebar.classList.toggle('hidden');
                    if (!sidebar.classList.contains('hidden')) {
                        sidebar.classList.add('fixed', 'z-40', 'top-[65px]', 'left-0', 'w-64', 'sidebar-plum', 'h-[calc(100vh-65px)]');
                    } else {
                        sidebar.classList.remove('fixed', 'z-40', 'top-[65px]', 'left-0', 'w-64', 'sidebar-plum', 'h-[calc(100vh-65px)]');
                    }
                });

                document.addEventListener('click', (e) => {
                    if (window.innerWidth < 1024 && !sidebar.classList.contains('hidden') && !sidebar.contains(e.target) && e.target !== toggleBtn) {
                        sidebar.classList.add('hidden');
                        sidebar.classList.remove('fixed', 'z-40', 'top-[65px]', 'left-0', 'w-64', 'sidebar-plum', 'h-[calc(100vh-65px)]');
                    }
                });
            }

            // Header Notifications Popover Dropdown Toggle
            const notifBtn = document.getElementById('manager-notif-btn');
            const notifDropdown = document.getElementById('manager-notif-dropdown');
            const notifContainer = document.getElementById('manager-notif-container');

            if (notifBtn && notifDropdown) {
                notifBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isHidden = notifDropdown.classList.contains('hidden');
                    notifDropdown.classList.toggle('hidden');
                    notifBtn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
                });

                document.addEventListener('click', (e) => {
                    if (notifContainer && !notifContainer.contains(e.target)) {
                        notifDropdown.classList.add('hidden');
                        notifBtn.setAttribute('aria-expanded', 'false');
                    }
                });
            }
        });

        // AJAX Mark Single Header Notification as Read
        function markHeaderNotificationRead(event, id) {
            event.stopPropagation();
            event.preventDefault();
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            fetch('/manager-notifications/read/' + id, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                }
            })
            .then(res => res.json())
            .then(data => {
                const dot = document.getElementById('unread-dot-' + id);
                if (dot) dot.remove();
                const link = document.getElementById('mark-read-link-' + id);
                if (link) link.remove();

                const item = document.getElementById('dropdown-notif-item-' + id);
                if (item) {
                    item.classList.remove('bg-[#FDFBF7]');
                    item.classList.add('bg-white');
                }

                updateHeaderNotifBadges(data.unread_count);
            })
            .catch(err => {
                console.error('Error marking notification read:', err);
                window.location.reload();
            });
        }

        // AJAX Mark All Header Notifications as Read
        function markAllHeaderNotificationsRead(event) {
            event.stopPropagation();
            event.preventDefault();
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            fetch('/manager-notifications/read-all', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                }
            })
            .then(res => res.json())
            .then(data => {
                document.querySelectorAll('#dropdown-notif-list [id^="unread-dot-"]').forEach(el => el.remove());
                document.querySelectorAll('#dropdown-notif-list [id^="mark-read-link-"]').forEach(el => el.remove());
                document.querySelectorAll('#dropdown-notif-list [id^="dropdown-notif-item-"]').forEach(item => {
                    item.classList.remove('bg-[#FDFBF7]');
                    item.classList.add('bg-white');
                });

                updateHeaderNotifBadges(0);
            })
            .catch(err => {
                console.error('Error marking all notifications read:', err);
                window.location.reload();
            });
        }

        function updateHeaderNotifBadges(unreadCount) {
            const headerBadge = document.getElementById('header-notif-badge');
            const sidebarBadge = document.getElementById('sidebar-notif-badge');
            const pill = document.getElementById('dropdown-unread-count-pill');
            const markAllBtn = document.getElementById('mark-all-read-btn');

            if (unreadCount > 0) {
                if (headerBadge) {
                    headerBadge.innerText = unreadCount > 99 ? '99+' : unreadCount;
                    headerBadge.classList.remove('hidden');
                    headerBadge.classList.add('flex');
                }
                if (sidebarBadge) {
                    sidebarBadge.innerText = unreadCount;
                    sidebarBadge.classList.remove('hidden');
                }
                if (pill) {
                    pill.innerText = unreadCount + ' New';
                    pill.classList.remove('bg-white/10', 'text-white/70');
                    pill.classList.add('bg-[#DA291C]', 'text-white');
                }
                if (markAllBtn) {
                    markAllBtn.classList.remove('hidden');
                }
            } else {
                if (headerBadge) {
                    headerBadge.classList.add('hidden');
                    headerBadge.classList.remove('flex');
                }
                if (sidebarBadge) {
                    sidebarBadge.classList.add('hidden');
                }
                if (pill) {
                    pill.innerText = '0 New';
                    pill.classList.remove('bg-[#DA291C]', 'text-white');
                    pill.classList.add('bg-white/10', 'text-white/70');
                }
                if (markAllBtn) {
                    markAllBtn.classList.add('hidden');
                }
            }
        }
    </script>
</body>
</html>
