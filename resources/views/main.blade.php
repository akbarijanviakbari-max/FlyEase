<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>FlyEase | Royal Concierge &amp; Premium Air Travel</title>
    <meta name="description" content="FlyEase – India's flagship luxury air travel experience. Book premium flights, web check-in, real-time flight status, and bespoke reservations.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;0,800;1,600;1,700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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
            --canvas-ivory: #F8F6F2;
            --card-white: #FFFFFF;
            --border-warm: #E8E2D9;
            --text-primary: #1E1118;
            --text-secondary: #64585E;
            --text-muted: #A3989E;
            --card-shadow: 0 4px 20px rgba(45, 10, 30, 0.06);
            --card-shadow-hover: 0 10px 30px rgba(45, 10, 30, 0.12);
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            background-color: var(--canvas-ivory);
            color: var(--text-primary);
            scroll-behavior: smooth;
        }
        .font-editorial, .font-serif-luxury {
            font-family: 'Playfair Display', Georgia, serif;
        }

        /* ── NAVBAR ── */
        .glass-nav {
            background: #2D0A1E;
            border-bottom: 1px solid rgba(212, 175, 55, 0.25);
            box-shadow: 0 4px 24px rgba(45, 10, 30, 0.18);
        }
        /* Promo Ticker */
        .ticker-wrap {
            overflow: hidden;
            background: #230717;
            border-bottom: 1px solid rgba(212, 175, 55, 0.15);
        }
        .ticker-track {
            display: flex;
            animation: ticker 28s linear infinite;
            white-space: nowrap;
            color: #D4AF37;
        }
        .ticker-track:hover { animation-play-state: paused; }
        @keyframes ticker { 0%{transform:translateX(0)} 100%{transform:translateX(-50%)} }

        /* ── HERO ── */
        .hero-bg {
            background: linear-gradient(to bottom, rgba(45,10,30,0.85) 0%, rgba(74,16,48,0.72) 40%, rgba(30,8,20,0.95) 100%),
                        url('https://images.unsplash.com/photo-1540962351504-03099e0a754b?q=80&w=2200&auto=format&fit=crop');
            background-size: cover;
            background-position: center 30%;
        }

        /* ── FLOATING BOOKING WIDGET ── */
        .widget-card {
            background: #FFFFFF;
            border: 1px solid var(--border-warm);
            box-shadow: 0 16px 45px rgba(45, 10, 30, 0.14);
            border-radius: 1.5rem;
        }
        .tab-btn {
            display: flex; align-items: center; gap: 8px;
            padding: 12px 22px; border-radius: 12px;
            font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .08em;
            color: #64585E; cursor: pointer; border: none; background: transparent;
            transition: all .2s ease;
        }
        .tab-btn.active, .tab-btn:hover {
            background: #2D0A1E;
            color: #FFFFFF;
        }
        .tab-btn.active i {
            color: #D4AF37;
        }
        .tab-panel { display: none; }
        .tab-panel.active { display: block; }

        .input-field {
            background: #FDFBF7;
            border: 1px solid var(--border-warm);
            border-radius: 12px; padding: 10px 14px;
            display: flex; align-items: center; gap: 10px;
            transition: border-color .2s, box-shadow .2s;
        }
        .input-field:focus-within {
            border-color: #C59B27;
            background: #FFFFFF;
            box-shadow: 0 0 0 3px rgba(197, 155, 39, 0.15);
        }
        .input-field input, .input-field select {
            background: transparent; outline: none; color: #1E1118;
            font-size: 13px; font-weight: 600; width: 100%;
        }
        .input-field input::placeholder { color: #A3989E; font-weight: 400; }
        .input-label {
            font-size: 8px; font-weight: 800; text-transform: uppercase; letter-spacing: .12em;
            color: #64585E; display: block; margin-bottom: 2px;
        }
        .pill-radio {
            display: flex; align-items: center; gap: 6px;
            font-size: 11px; font-weight: 700; cursor: pointer; color: #64585E;
            transition: color .2s;
        }
        .pill-radio input { accent-color: #DA291C; cursor: pointer; }
        .pill-radio:has(input:checked) { color: #1E1118; font-weight: 800; }
        
        .multi-city-row { animation: fadeInRow .25s ease-out; }
        @keyframes fadeInRow {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .swap-btn {
            width: 38px; height: 38px; border-radius: 50%;
            background: #F8F6F2; border: 1px solid var(--border-warm);
            display: flex; align-items: center; justify-content: center;
            color: #4A1030; cursor: pointer; flex-shrink: 0; transition: all .25s;
        }
        .swap-btn:hover { background: #2D0A1E; color: #D4AF37; transform: rotate(180deg); }

        /* Primary Crimson CTA */
        .btn-crimson {
            background-color: #DA291C;
            color: #FFFFFF;
            font-weight: 800;
            transition: all 0.2s ease;
        }
        .btn-crimson:hover {
            background-color: #B91C1C;
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(218, 41, 28, 0.35);
        }

        /* ── LUXURY CARDS ── */
        .luxury-white-card {
            background: #FFFFFF;
            border: 1px solid var(--border-warm);
            box-shadow: var(--card-shadow);
            transition: all 0.25s ease;
        }
        .luxury-white-card:hover {
            box-shadow: var(--card-shadow-hover);
            transform: translateY(-2px);
        }

        /* ── DEALS SCROLL ── */
        .scroll-track { display: flex; gap: 20px; animation: scrollX 26s linear infinite; }
        .scroll-track:hover { animation-play-state: paused; }
        @keyframes scrollX { 0%{transform:translateX(0)} 100%{transform:translateX(-50%)} }

        /* ── DESTINATION CARDS ── */
        .dest-card {
            min-width: 220px; border-radius: 18px; overflow: hidden; position: relative;
            cursor: pointer; flex-shrink: 0; border: 1px solid var(--border-warm);
            box-shadow: var(--card-shadow);
        }
        .dest-card img { width: 100%; height: 160px; object-fit: cover; transition: transform .4s ease; }
        .dest-card:hover img { transform: scale(1.06); }
        .dest-overlay {
            position: absolute; inset: 0;
            background: linear-gradient(to top, rgba(30,8,20,0.85) 35%, transparent);
            display: flex; flex-direction: column; justify-content: flex-end; padding: 14px;
        }

        /* ── ADDONS ── */
        .addon-card {
            background: #FFFFFF;
            border: 1px solid var(--border-warm);
            border-radius: 20px;
            padding: 24px 16px;
            text-align: center;
            box-shadow: var(--card-shadow);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
        }
        .addon-card:hover {
            border-color: #C59B27;
            transform: translateY(-4px);
            box-shadow: var(--card-shadow-hover);
        }
        .addon-icon-box {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            background: rgba(45, 10, 30, 0.05);
            border: 1px solid rgba(45, 10, 30, 0.08);
            color: #2D0A1E;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            margin-bottom: 14px;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }
        .addon-card:hover .addon-icon-box {
            background: #2D0A1E;
            color: #D4AF37;
            border-color: #2D0A1E;
            transform: scale(1.06);
            box-shadow: 0 6px 16px rgba(45, 10, 30, 0.2);
        }
        .addon-title {
            font-size: 0.8125rem;
            font-weight: 700;
            color: #1E1118;
            margin-bottom: 6px;
            line-height: 1.3;
            min-height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .addon-sub {
            font-size: 0.6875rem;
            color: #64585E;
            font-weight: 500;
            line-height: 1.45;
            text-align: center;
        }

        /* ── STATS COUNTER ── */
        .stat-counter {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1.25rem;
            width: 100%;
        }
        @media (min-width: 640px) {
            .stat-counter {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 1.5rem;
            }
        }
        @media (min-width: 1024px) {
            .stat-counter {
                grid-template-columns: repeat(5, minmax(0, 1fr));
                gap: 1.5rem;
            }
        }
        .stat-item {
            text-align: center;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(212, 175, 55, 0.18);
            border-radius: 20px;
            padding: 26px 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            backdrop-filter: blur(8px);
        }
        .stat-item:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(212, 175, 55, 0.45);
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.35);
        }
        .stat-icon-wrap {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: rgba(212, 175, 55, 0.12);
            border: 1px solid rgba(212, 175, 55, 0.28);
            color: #D4AF37;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            margin-bottom: 14px;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }
        .stat-item:hover .stat-icon-wrap {
            background: rgba(212, 175, 55, 0.22);
            transform: scale(1.08);
            color: #FFFFFF;
        }
        .stat-number {
            font-size: 2.25rem;
            font-weight: 800;
            font-family: 'Playfair Display', Georgia, serif;
            color: #D4AF37;
            line-height: 1;
            margin-bottom: 8px;
            letter-spacing: -0.02em;
        }
        @media (min-width: 768px) {
            .stat-number {
                font-size: 2.75rem;
            }
        }
        .stat-label {
            font-size: 9px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .2em;
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.35;
            text-align: center;
        }

        /* ── TESTIMONIALS ── */
        .testimonial-card {
            background: #FFFFFF; border: 1px solid var(--border-warm);
            border-radius: 1.25rem; padding: 28px; position: relative;
            box-shadow: var(--card-shadow); transition: all .25s ease;
        }
        .testimonial-card:hover { transform: translateY(-3px); box-shadow: var(--card-shadow-hover); }
        .testimonial-card::before {
            content: '"'; position: absolute; top: 12px; right: 24px;
            font-size: 3.5rem; font-weight: 900; color: rgba(74, 16, 48, 0.08); line-height: 1; pointer-events: none;
            font-family: 'Playfair Display', Georgia, serif;
        }
        .trust-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: #FFFFFF; border: 1px solid var(--border-warm);
            border-radius: 12px; padding: 8px 16px; font-size: 10px; font-weight: 700;
            color: #64585E; text-transform: uppercase; letter-spacing: .08em;
            box-shadow: 0 2px 8px rgba(45, 10, 30, 0.04);
        }

        /* ── HOTEL DEALS BANNER ── */
        .hotel-deals-banner {
            background: linear-gradient(135deg, #2D0A1E 0%, #3B0D28 50%, #4A1030 100%);
            border: 1px solid rgba(212, 175, 55, 0.25);
        }

        /* ── PARTNERS ── */
        .partner-card {
            display: flex; flex-direction: column; align-items: center;
            padding: 14px 18px; border-radius: 16px; min-width: 110px;
            cursor: pointer; transition: all .25s ease; background: #FFFFFF;
            border: 1px solid var(--border-warm); box-shadow: var(--card-shadow);
        }
        .partner-card:hover { transform: translateY(-4px); box-shadow: var(--card-shadow-hover); border-color: #C59B27; }
        .partner-icon-wrap {
            width: 48px; height: 48px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
        }
        .partner-offer-tag {
            font-size: 8px; font-weight: 800; text-transform: uppercase;
            letter-spacing: .08em; margin-top: 4px; padding: 2px 6px; border-radius: 4px;
        }

        /* ── APP DOWNLOAD ── */
        .app-download-wrapper {
            background: linear-gradient(135deg, #2D0A1E 0%, #3B0D28 50%, #230717 100%);
            border: 1px solid rgba(212, 175, 55, 0.25);
        }
        .app-store-btn {
            display: flex; align-items: center; gap: 14px;
            background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15);
            border-radius: 16px; padding: 12px 20px; transition: all .25s ease; text-decoration: none;
        }
        .app-store-btn:hover {
            border-color: #D4AF37; background: rgba(212, 175, 55, 0.15); transform: translateY(-2px);
        }
        .app-store-icon {
            width: 40px; height: 40px; border-radius: 10px;
            background: rgba(255,255,255,0.1); display: flex; align-items: center; justify-content: center;
        }
        .app-feature-pill {
            display: inline-flex; align-items: center; gap: 4px;
            background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.12);
            border-radius: 8px; padding: 4px 10px;
            font-size: 9px; font-weight: 700; text-transform: uppercase;
            letter-spacing: .05em; color: rgba(255,255,255,0.8);
        }
        .qr-box {
            background: rgba(255,255,255,0.05); border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 20px; padding: 20px; backdrop-filter: blur(10px);
        }
        .qr-box-inner {
            width: 130px; height: 130px; position: relative;
            background: white; border-radius: 12px; padding: 10px;
            display: flex; align-items: center; justify-content: center;
        }
        .qr-grid {
            width: 110px; height: 110px;
            display: grid; grid-template-columns: repeat(11, 1fr); gap: 1.5px;
        }
        .qr-grid .qr-cell { border-radius: 1px; }
        .qr-logo {
            position: absolute; top: 50%; left: 50%; transform: translate(-50%,-50%);
            width: 28px; height: 28px; background: white; border-radius: 6px;
            display: flex; align-items: center; justify-content: center;
        }
        .app-stat-card {
            background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1);
            border-radius: 16px; padding: 16px 14px; text-align: center;
            min-width: 90px;
        }

        /* ── NEWSLETTER ── */
        .newsletter-section {
            background: linear-gradient(135deg, #2D0A1E 0%, #3B0D28 50%, #4A1030 100%);
            border-top: 1px solid rgba(212, 175, 55, 0.2);
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
        }

        /* ── FLOATING WIDGETS ── */
        .sticky-deals {
            position: fixed; right: 0; top: 50%; transform: translateY(-50%);
            background: #2D0A1E; color: #D4AF37;
            border-left: 2px solid #D4AF37; border-top: 1px solid rgba(212, 175, 55, 0.3); border-bottom: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 12px 0 0 12px; padding: 12px 8px; font-size: 11px; font-weight: 800;
            text-transform: uppercase; letter-spacing: .1em; cursor: pointer; z-index: 49;
            writing-mode: vertical-rl; display: flex; align-items: center; gap: 6px;
            box-shadow: -4px 0 20px rgba(45, 10, 30, 0.2); transition: all .2s;
        }
        .sticky-deals:hover { background: #4A1030; color: #FFFFFF; padding-right: 12px; }
        .scroll-top-btn {
            position: fixed; bottom: 24px; left: 24px; z-index: 49;
            width: 44px; height: 44px; border-radius: 50%;
            background: #FFFFFF; color: #2D0A1E; border: 1px solid var(--border-warm);
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 16px rgba(45, 10, 30, 0.1); cursor: pointer;
            opacity: 0; pointer-events: none; transition: all .3s;
        }
        .scroll-top-btn.visible { opacity: 1; pointer-events: auto; }
        .scroll-top-btn:hover { background: #2D0A1E; color: #D4AF37; }

        /* Chat Widget */
        .chat-fab {
            position: fixed; bottom: 24px; right: 24px; z-index: 999;
            width: 56px; height: 56px; border-radius: 50%;
            background: #2D0A1E; border: 2px solid #D4AF37; cursor: pointer; color: #D4AF37;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 8px 30px rgba(45, 10, 30, 0.35); transition: all .3s ease;
        }
        .chat-fab:hover { transform: scale(1.08); background: #4A1030; color: #FFFFFF; }
        .chat-window {
            position: fixed; bottom: 92px; right: 24px; z-index: 998;
            width: 340px; max-height: 440px; border-radius: 1.25rem;
            background: #FFFFFF; border: 1px solid var(--border-warm);
            box-shadow: 0 20px 60px rgba(45, 10, 30, 0.2);
            transform: scale(0.8) translateY(20px); opacity: 0;
            transition: all .3s cubic-bezier(0.34, 1.56, 0.64, 1);
            pointer-events: none; overflow: hidden;
        }
        .chat-window.open { transform: scale(1) translateY(0); opacity: 1; pointer-events: auto; }

        /* Mobile drawer */
        .mobile-drawer {
            position: fixed; top: 0; right: -100%; width: min(320px, 85vw); height: 100dvh;
            background: #2D0A1E; z-index: 999; padding: 24px;
            transition: right .35s cubic-bezier(0.16, 1, 0.3, 1);
            border-left: 1px solid rgba(212, 175, 55, 0.2);
            box-shadow: -20px 0 60px rgba(0,0,0,0.4);
            color: #FFFFFF;
        }
        .mobile-drawer.open { right: 0; }
        .mobile-overlay {
            position: fixed; inset: 0; background: rgba(30,8,20,0.6);
            backdrop-filter: blur(4px); z-index: 998; opacity: 0; pointer-events: none;
            transition: opacity .3s;
        }
        .mobile-overlay.open { opacity: 1; pointer-events: auto; }

        /* Hamburger */
        .hamburger { display: flex; flex-direction: column; gap: 5px; cursor: pointer; background: transparent; border: none; padding: 4px; }
        .hamburger span { width: 22px; height: 2px; background: #FFFFFF; border-radius: 2px; transition: all .3s; }

        /* Scroll reveal */
        .scroll-reveal { opacity: 0; transform: translateY(24px); transition: all .6s cubic-bezier(0.16, 1, 0.3, 1); }
        .scroll-reveal.revealed { opacity: 1; transform: translateY(0); }
    </style>
</head>
<body>

{{-- TOP FLASH TOAST --}}
@if(session('msg'))
    <div style="background:#FFFFFF;color:#1E1118;padding:12px 20px;text-align:center;font-size:13px;font-weight:700;border-bottom:1px solid #E8E2D9;box-shadow:0 4px 12px rgba(45,10,30,0.06);">
        <i class="bi bi-check-circle-fill text-[#C59B27] mr-1.5"></i> {{ session('msg') }}
    </div>
@endif
@if(session('error'))
    <div style="background:#fee2e2;color:#991b1b;padding:12px 20px;text-align:center;font-size:13px;font-weight:700;border-bottom:1px solid #fca5a5;">
        <i class="bi bi-exclamation-triangle-fill mr-1.5"></i> {{ session('error') }}
    </div>
@endif

{{-- ════════════════════ TOP NAVIGATION BAR ════════════════════ --}}
<nav class="fixed w-full z-50 glass-nav">
    {{-- Top Promo Ticker: Warm Plum Deep (#230717) & Warm Gold --}}
    <div class="ticker-wrap py-1.5">
        <div class="ticker-track text-[9px] font-bold uppercase tracking-[0.16em]">
            @php $ticks = ['✦ Experience bespoke hospitality above the clouds','✦ Web Check-in opens 48 hours prior to departure','✦ Curated Maharaja lounge access at major terminals','✦ Privilege Club: Earn gold miles across global routes','✦ Gourmet Chef dining & complimentary refreshments on all sectors','✦ Experience bespoke hospitality above the clouds','✦ Web Check-in opens 48 hours prior to departure','✦ Curated Maharaja lounge access at major terminals','✦ Privilege Club: Earn gold miles across global routes','✦ Gourmet Chef dining & complimentary refreshments on all sectors']; @endphp
            @foreach($ticks as $t)
                <span class="mx-8">{{ $t }}</span>
            @endforeach
        </div>
    </div>

    {{-- Main Navbar Row: Deep Royal Aubergine (#2D0A1E) --}}
    <div class="px-6 md:px-12 py-3.5 flex justify-between items-center text-white">
        {{-- Logo --}}
        <a href="/" class="flex items-center gap-2.5 flex-shrink-0">
            <div class="w-9 h-9 rounded-xl bg-[#4A1030] border border-[#D4AF37]/40 flex items-center justify-center text-[#D4AF37] shadow">
                <i class="bi bi-airplane-fill text-lg"></i>
            </div>
            <div>
                <span class="text-2xl font-bold tracking-tight text-white font-serif-luxury">Fly<span class="text-[#D4AF37] italic">Ease</span></span>
                <span class="block text-[8px] uppercase tracking-[0.22em] text-[#D4AF37]/90 font-bold -mt-0.5">Royal Concierge</span>
            </div>
        </a>

        {{-- Nav Links --}}
        <div class="hidden lg:flex items-center gap-1">
            @foreach([
                ['icon'=>'bi-airplane','label'=>'Book','tab'=>'book','href'=>'#book'],
                ['icon'=>'bi-pass','label'=>'Web Check-In','tab'=>'checkin','href'=>'#book'],
                ['icon'=>'bi-broadcast','label'=>'Flight Status','tab'=>'status','href'=>'#book'],
                ['icon'=>'bi-pencil-square','label'=>'Manage Booking','tab'=>'manage','href'=>'#book'],
                ['icon'=>'bi-tag','label'=>'Hot Deals','tab'=>'','href'=>'#offers']
            ] as $nav)
            <a href="{{ $nav['href'] }}" onclick="handleNavClick(event, '{{ $nav['tab'] }}', '{{ $nav['href'] }}')"
               class="flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold text-white/80 hover:text-white hover:bg-white/10 transition-all">
                <i class="bi {{ $nav['icon'] }} text-[#D4AF37]"></i> {{ $nav['label'] }}
            </a>
            @endforeach
        </div>

        {{-- Auth Buttons --}}
        <div class="flex items-center gap-4">
            @auth
                @php
                    $dashRoute = match((int) auth()->user()->user_type) {
                        1 => route('User.dashboard'),
                        2 => route('manager.dashboard'),
                        default => route('admin.dashboard'),
                    };
                @endphp
                <a href="{{ $dashRoute }}" class="px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider shadow-md transition-all hover:brightness-110 active:scale-95 hidden sm:inline-flex items-center gap-1.5 bg-[#C59B27] text-[#2D0A1E]">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="{{ route('logout') }}" class="text-xs font-bold uppercase tracking-wider text-white/80 hover:text-white transition-all hidden sm:block">
                    Logout
                </a>
            @else
                <a href="{{ route('login') }}" class="text-xs font-bold uppercase tracking-wider text-white/80 hover:text-white transition-all hidden sm:block">
                    Log In
                </a>
                <a href="{{ route('register') }}" class="px-5 py-2 rounded-full text-xs font-bold uppercase tracking-wider shadow-md transition-all hover:brightness-110 active:scale-95 hidden sm:block bg-[#C59B27] text-[#2D0A1E]">
                    Sign Up
                </a>
            @endauth
            {{-- Hamburger for Mobile --}}
            <button class="hamburger lg:hidden" onclick="toggleMobileMenu()" id="hamburger-btn" aria-label="Toggle menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</nav>

{{-- ── MOBILE DRAWER ── --}}
<div class="mobile-overlay" id="mobile-overlay" onclick="toggleMobileMenu()"></div>
<div class="mobile-drawer" id="mobile-drawer">
    <div class="flex justify-between items-center mb-8 pb-4 border-b border-white/10">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-[#4A1030] text-[#D4AF37] flex items-center justify-center">
                <i class="bi bi-airplane-fill text-sm"></i>
            </div>
            <span class="text-xl font-bold font-serif-luxury text-white">Fly<span class="text-[#D4AF37] italic">Ease</span></span>
        </div>
        <button onclick="toggleMobileMenu()" class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center text-white/70 hover:text-white transition-colors cursor-pointer">
            <i class="bi bi-x-lg text-sm"></i>
        </button>
    </div>
    <div class="space-y-1 mb-8">
        @foreach([
            ['icon'=>'bi-airplane','label'=>'Book Flights','tab'=>'book','href'=>'#book'],
            ['icon'=>'bi-pass','label'=>'Web Check-In','tab'=>'checkin','href'=>'#book'],
            ['icon'=>'bi-broadcast','label'=>'Flight Status','tab'=>'status','href'=>'#book'],
            ['icon'=>'bi-pencil-square','label'=>'Manage Booking','tab'=>'manage','href'=>'#book'],
            ['icon'=>'bi-tag','label'=>'Deals & Offers','tab'=>'','href'=>'#offers'],
            ['icon'=>'bi-geo-alt','label'=>'Destinations','tab'=>'','href'=>'#destinations'],
            ['icon'=>'bi-info-circle','label'=>'About FlyEase','tab'=>'','href'=>'#about']
        ] as $mn)
        <a href="{{ $mn['href'] }}" onclick="handleNavClick(event, '{{ $mn['tab'] }}', '{{ $mn['href'] }}'); toggleMobileMenu();"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-xs font-semibold text-white/80 hover:text-white hover:bg-white/10 transition-all">
            <i class="bi {{ $mn['icon'] }} text-[#D4AF37]"></i> {{ $mn['label'] }}
        </a>
        @endforeach
    </div>
    <div class="border-t border-white/10 pt-6 space-y-3">
        @auth
            @php
                $dashRoute = match((int) auth()->user()->user_type) {
                    1 => route('User.dashboard'),
                    2 => route('manager.dashboard'),
                    default => route('admin.dashboard'),
                };
            @endphp
            <a href="{{ $dashRoute }}" class="block text-center py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition-all bg-[#C59B27] text-[#2D0A1E]">Go to Dashboard</a>
            <a href="{{ route('logout') }}" class="block text-center py-2.5 rounded-xl bg-white/10 border border-white/10 text-xs font-bold uppercase tracking-wider text-white hover:bg-white/20 transition-all">Logout</a>
        @else
            <a href="{{ route('login') }}" class="block text-center py-2.5 rounded-xl bg-white/10 border border-white/10 text-xs font-bold uppercase tracking-wider text-white hover:bg-white/20 transition-all">Log In</a>
            <a href="{{ route('register') }}" class="block text-center py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition-all bg-[#C59B27] text-[#2D0A1E]">Sign Up Free</a>
        @endauth
    </div>
</div>

{{-- ════════════════════ HERO & FLIGHT SEARCH ════════════════════ --}}
<section id="book" class="hero-bg min-h-[92vh] flex flex-col items-center justify-center px-4 pt-32 pb-20 relative">
    <div class="max-w-5xl w-full mx-auto relative z-10">
        {{-- Hero Campaign Title --}}
        <div class="text-center mb-10">
            <p class="text-[#D4AF37] font-bold uppercase tracking-[0.35em] text-[10px] mb-3">
                ✦ Redefining The Art of Aviation ✦
            </p>
            <h1 class="font-serif-luxury text-5xl sm:text-7xl font-bold uppercase tracking-tight text-white mb-3 drop-shadow-xl leading-tight">
                LUXURY ABOVE <br><span class="text-[#D4AF37] italic font-normal">THE CLOUDS</span>
            </h1>
            <p class="text-white/80 text-xs font-medium tracking-wide max-w-lg mx-auto">
                Discover flagship international routes, seamless digital check-in, and world-class service.
            </p>
        </div>

        {{-- Floating Flight Search Card: Crisp White (#FFFFFF), 1px solid #E8E2D9 --}}
        <div class="widget-card p-3 sm:p-5">
            {{-- Clean Tabs --}}
            <div class="flex flex-wrap gap-2 p-2 border-b border-[#E8E2D9] mb-4">
                <button class="tab-btn active" onclick="switchTab('book')" id="tab-book">
                    <i class="bi bi-airplane-fill"></i> Flights
                </button>
                <button class="tab-btn" onclick="switchTab('checkin')" id="tab-checkin">
                    <i class="bi bi-pass-fill"></i> Check-In
                </button>
                <button class="tab-btn" onclick="switchTab('status')" id="tab-status">
                    <i class="bi bi-broadcast"></i> Flight Status
                </button>
                <button class="tab-btn" onclick="switchTab('manage')" id="tab-manage">
                    <i class="bi bi-pencil-square"></i> Manage Booking
                </button>
            </div>

            {{-- ── TAB 1: FLIGHT SEARCH ── --}}
            <div id="panel-book" class="tab-panel active px-2 sm:px-4 pb-4">
                <form action="{{ route('flights.search') }}" method="GET" id="search-flights-form" onsubmit="handleFlightSearch(event)">
                    {{-- Trip Type + Currency --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                        <div class="inline-flex p-1 bg-[#F8F6F2] border border-[#E2DDD5] rounded-xl gap-1" id="main-trip-selector">
                            <input type="radio" name="trip" id="main-trip-oneway" value="oneway" checked class="hidden" onchange="switchTripType('oneway')">
                            <button type="button" onclick="switchTripType('oneway')" id="main-pill-oneway" class="main-trip-pill px-4 py-2 rounded-lg text-xs font-bold transition-all bg-[#2D0A1E] text-white shadow-sm flex items-center gap-1.5 cursor-pointer">
                                <i class="bi bi-arrow-right text-xs"></i> One Way
                            </button>

                            <input type="radio" name="trip" id="main-trip-roundtrip" value="roundtrip" class="hidden" onchange="switchTripType('roundtrip')">
                            <button type="button" onclick="switchTripType('roundtrip')" id="main-pill-roundtrip" class="main-trip-pill px-4 py-2 rounded-lg text-xs font-bold transition-all text-[#181216] hover:bg-white flex items-center gap-1.5 cursor-pointer">
                                <i class="bi bi-arrow-left-right text-xs"></i> Round Trip
                            </button>

                            <input type="radio" name="trip" id="main-trip-multi" value="multi" class="hidden" onchange="switchTripType('multi')">
                            <button type="button" onclick="switchTripType('multi')" id="main-pill-multi" class="main-trip-pill px-4 py-2 rounded-lg text-xs font-bold transition-all text-[#181216] hover:bg-white flex items-center gap-1.5 cursor-pointer">
                                <i class="bi bi-diagram-3-fill text-xs text-[#C59B27]"></i> Multi-City
                            </button>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-[9px] font-bold text-[#4B4348] uppercase tracking-wider">Currency:</span>
                            <span class="text-xs font-bold text-[#181216]">₹ INR</span>
                        </div>
                    </div>

                    {{-- Standard Flight Fields (One Way & Round Trip) --}}
                    <div id="standard-flight-fields" class="space-y-3">
                        {{-- Origin / Swap / Destination --}}
                        <div class="flex flex-col sm:flex-row items-center gap-2">
                            <div class="input-field flex-1 w-full">
                                <i class="bi bi-geo-alt text-[#4A1030] text-sm flex-shrink-0"></i>
                                <div class="w-full">
                                    <span class="input-label">From</span>
                                    <input type="text" name="origin" id="standard-origin" placeholder="City or Airport (e.g. Mumbai or BOM)" value="{{ $searchParams['origin'] ?? '' }}">
                                </div>
                            </div>
                            <button type="button" class="swap-btn my-1 sm:my-0" onclick="swapCities()" title="Swap cities">
                                <i class="bi bi-arrow-left-right text-xs"></i>
                            </button>
                            <div class="input-field flex-1 w-full">
                                <i class="bi bi-geo-fill text-[#4A1030] text-sm flex-shrink-0"></i>
                                <div class="w-full">
                                    <span class="input-label">To</span>
                                    <input type="text" name="destination" id="dest-input" placeholder="City or Airport (e.g. Delhi or DEL)" value="{{ $searchParams['destination'] ?? '' }}">
                                </div>
                            </div>
                        </div>

                        {{-- Dates + Passengers + Search CTA --}}
                        <div id="standard-dates-grid" class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-4">
                            <div class="input-field">
                                <i class="bi bi-calendar-event text-[#4A1030] text-sm flex-shrink-0"></i>
                                <div class="w-full">
                                    <span class="input-label">Departure</span>
                                    <input type="date" name="departure_date" id="standard-departure-date" value="{{ $searchParams['departure_date'] ?? '' }}" class="cursor-pointer">
                                </div>
                            </div>
                            <div id="return-date-wrapper" class="input-field hidden">
                                <i class="bi bi-calendar-check text-[#4A1030] text-sm flex-shrink-0"></i>
                                <div class="w-full">
                                    <span class="input-label" id="return-date-label">Return</span>
                                    <input type="date" name="return_date" id="standard-return-date" value="{{ $searchParams['return_date'] ?? '' }}" class="cursor-pointer">
                                </div>
                            </div>
                            <div class="input-field">
                                <i class="bi bi-people text-[#4A1030] text-sm flex-shrink-0"></i>
                                <div class="w-full">
                                    <span class="input-label">Travellers &amp; Class</span>
                                    <select name="passengers_class" id="standard-passengers" class="passengers-select cursor-pointer">
                                        <option value="1_economy">1 Passenger – Economy</option>
                                        <option value="2_economy">2 Passengers – Economy</option>
                                        <option value="1_business">1 Passenger – Business</option>
                                        <option value="2_business">2 Passengers – Business</option>
                                        <option value="1_first">1 Passenger – First Class</option>
                                    </select>
                                </div>
                            </div>
                            {{-- Primary CTA Accent: Imperial Crimson (#DA291C) --}}
                            <button type="submit" id="btn-search-flights" class="btn-crimson rounded-xl shadow-lg transition-all active:scale-95 py-3.5 px-6 flex items-center justify-center gap-2 cursor-pointer text-xs uppercase tracking-wider">
                                <i class="bi bi-search"></i> <span id="search-btn-label">Search Flights</span>
                            </button>
                        </div>
                    </div>

                    {{-- Multi-City Container --}}
                    <div id="multi-city-fields" class="space-y-3 hidden">
                        <div id="multi-city-segments" class="space-y-3">
                            {{-- Flight 1 --}}
                            <div class="multi-city-row bg-[#FDFBF7] border border-[#E8E2D9] rounded-xl p-3.5 transition-all">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="segment-badge flex items-center gap-1.5 text-xs font-bold text-[#4A1030]">
                                        <i class="bi bi-airplane-engines text-xs text-[#C59B27]"></i>
                                        <span class="flight-num-text">Flight 1</span>
                                    </span>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-2.5">
                                    <div class="input-field">
                                        <i class="bi bi-geo-alt text-[#4A1030] text-sm flex-shrink-0"></i>
                                        <div class="w-full">
                                            <span class="input-label">From</span>
                                            <input type="text" name="multi_origin[]" placeholder="City or Airport (e.g. Mumbai)" class="multi-origin-input" disabled>
                                        </div>
                                    </div>
                                    <div class="input-field">
                                        <i class="bi bi-geo-fill text-[#4A1030] text-sm flex-shrink-0"></i>
                                        <div class="w-full">
                                            <span class="input-label">To</span>
                                            <input type="text" name="multi_destination[]" placeholder="Where to? (e.g. Delhi)" class="multi-dest-input" disabled>
                                        </div>
                                    </div>
                                    <div class="input-field">
                                        <i class="bi bi-calendar-event text-[#4A1030] text-sm flex-shrink-0"></i>
                                        <div class="w-full">
                                            <span class="input-label">Departure</span>
                                            <input type="date" name="multi_departure_date[]" class="multi-date-input cursor-pointer" disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Flight 2 --}}
                            <div class="multi-city-row bg-[#FDFBF7] border border-[#E8E2D9] rounded-xl p-3.5 transition-all">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="segment-badge flex items-center gap-1.5 text-xs font-bold text-[#4A1030]">
                                        <i class="bi bi-airplane-engines text-xs text-[#C59B27]"></i>
                                        <span class="flight-num-text">Flight 2</span>
                                    </span>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-2.5">
                                    <div class="input-field">
                                        <i class="bi bi-geo-alt text-[#4A1030] text-sm flex-shrink-0"></i>
                                        <div class="w-full">
                                            <span class="input-label">From</span>
                                            <input type="text" name="multi_origin[]" placeholder="City or Airport (e.g. Delhi)" class="multi-origin-input" disabled>
                                        </div>
                                    </div>
                                    <div class="input-field">
                                        <i class="bi bi-geo-fill text-[#4A1030] text-sm flex-shrink-0"></i>
                                        <div class="w-full">
                                            <span class="input-label">To</span>
                                            <input type="text" name="multi_destination[]" placeholder="Where to? (e.g. Bengaluru)" class="multi-dest-input" disabled>
                                        </div>
                                    </div>
                                    <div class="input-field">
                                        <i class="bi bi-calendar-event text-[#4A1030] text-sm flex-shrink-0"></i>
                                        <div class="w-full">
                                            <span class="input-label">Departure</span>
                                            <input type="date" name="multi_departure_date[]" class="multi-date-input cursor-pointer" disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Multi-city Actions --}}
                        <div class="flex items-center justify-between pt-1">
                            <button type="button" id="add-flight-btn" onclick="addFlightSegment()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold text-[#2D0A1E] bg-[#2D0A1E]/8 hover:bg-[#2D0A1E]/15 transition-all cursor-pointer">
                                <i class="bi bi-plus-circle text-xs text-[#C59B27]"></i> Add Another Flight
                            </button>
                            <span id="flight-count-indicator" class="text-[9px] font-bold uppercase tracking-wider text-[#64585E]">
                                2 of 5 Flights
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                            <div class="input-field">
                                <i class="bi bi-people text-[#4A1030] text-sm flex-shrink-0"></i>
                                <div class="w-full">
                                    <span class="input-label">Travellers &amp; Class</span>
                                    <select id="multi-passengers" class="passengers-select cursor-pointer" disabled>
                                        <option value="1_economy">1 Passenger – Economy</option>
                                        <option value="2_economy">2 Passengers – Economy</option>
                                        <option value="1_business">1 Passenger – Business</option>
                                        <option value="2_business">2 Passengers – Business</option>
                                        <option value="1_first">1 Passenger – First Class</option>
                                    </select>
                                </div>
                            </div>
                            <button type="submit" class="btn-crimson rounded-xl shadow-md transition-all py-3.5 flex items-center justify-center gap-2 cursor-pointer text-xs uppercase tracking-wider">
                                <i class="bi bi-search"></i> Search Flights
                            </button>
                        </div>
                    </div>

                    {{-- Special Fares & Promo Code Row --}}
                    <div class="flex flex-wrap items-center gap-4 pt-3 mt-1 border-t border-[#E8E2D9]">
                        <span class="text-[9px] font-bold text-[#64585E] uppercase tracking-wider">Special Fares:</span>
                        @foreach(['Regular'=>'','Student'=>'🎓 15% OFF','Senior Citizen'=>'👴 10% OFF','Armed Forces'=>'🎖️ 20% OFF'] as $fare=>$icon)
                        <label class="flex items-center gap-1.5 cursor-pointer">
                            <input type="radio" name="fare_type" value="{{ strtolower(str_replace(' ','_',$fare)) }}" class="accent-[#DA291C]" {{ ($searchParams['fare_type'] ?? 'regular') === strtolower(str_replace(' ','_',$fare)) || ($fare==='Regular' && !isset($searchParams['fare_type'])) ? 'checked' : '' }}>
                            <span class="text-xs font-semibold text-[#64585E] hover:text-[#1E1118] transition-colors">{{ $icon }} {{ $fare }}</span>
                        </label>
                        @endforeach
                        <button type="button" onclick="togglePromo()" class="ml-auto flex items-center gap-1.5 text-xs font-bold text-[#C59B27] hover:text-[#4A1030] transition-colors cursor-pointer">
                            <i class="bi bi-tag-fill"></i> Add Promo Code
                        </button>
                    </div>

                    <div id="promo-box" class="hidden mt-3 flex-col sm:flex-row gap-2">
                        <div class="input-field flex-1">
                            <i class="bi bi-tag text-[#C59B27] text-sm"></i>
                            <input type="text" name="promo_code" id="main-promo-input" placeholder="Enter coupon code (e.g. FLYEASE500)" class="uppercase font-mono">
                        </div>
                        <button type="button" onclick="applyPromoCodeMain()" class="px-5 py-2.5 bg-[#2D0A1E] text-white rounded-xl text-xs font-bold uppercase tracking-wider hover:bg-[#4A1030] transition-all cursor-pointer">Apply</button>
                    </div>
                </form>
            </div>

            {{-- ── TAB 2: WEB CHECK-IN ── --}}
            <div id="panel-checkin" class="tab-panel px-4 pb-5">
                <p class="text-xs font-medium text-[#64585E] mb-4 text-center">Retrieve your reservation with PNR to select boarding seats and issue digital pass.</p>
                <form id="checkin-lookup-form" onsubmit="submitCheckinLookup(event)" class="flex flex-col sm:flex-row gap-3 max-w-xl mx-auto mb-3">
                    <div class="input-field flex-1">
                        <i class="bi bi-pass text-[#4A1030] text-lg flex-shrink-0"></i>
                        <input type="text" name="pnr" id="checkin-pnr-input" placeholder="Enter PNR (e.g. FLY-A1B2C3)" required class="font-mono uppercase tracking-wider">
                    </div>
                    <button type="submit" id="btn-checkin-search" class="btn-crimson px-7 py-3 rounded-xl text-xs uppercase tracking-wider shadow-md transition-all cursor-pointer">
                        <i class="bi bi-check-circle-fill mr-1"></i> Retrieve &amp; Check-In
                    </button>
                </form>
                {{-- Quick PNR Chips --}}
                <div class="flex items-center justify-center gap-2 mb-3">
                    <span class="text-[9px] font-bold text-[#64585E] uppercase tracking-wider">Demo PNRs:</span>
                    <button type="button" onclick="setCheckinPnr('FLY-A1B2C3')" class="px-2.5 py-1 rounded-lg bg-[#F8F6F2] hover:bg-[#E8E2D9] text-[10px] font-mono text-[#2D0A1E] border border-[#E8E2D9] transition-all">FLY-A1B2C3</button>
                    <button type="button" onclick="setCheckinPnr('FLY-DEMO99')" class="px-2.5 py-1 rounded-lg bg-[#F8F6F2] hover:bg-[#E8E2D9] text-[10px] font-mono text-[#2D0A1E] border border-[#E8E2D9] transition-all">FLY-DEMO99</button>
                    <button type="button" onclick="setCheckinPnr('FLY-VIP777')" class="px-2.5 py-1 rounded-lg bg-[#F8F6F2] hover:bg-[#E8E2D9] text-[10px] font-mono text-[#2D0A1E] border border-[#E8E2D9] transition-all">FLY-VIP777</button>
                </div>
                {{-- Check-in dynamic result container --}}
                <div id="checkin-result-container" class="hidden max-w-xl mx-auto mt-4 p-5 rounded-2xl bg-[#F8F6F2] border border-[#E8E2D9] text-[#1E1118]"></div>
            </div>

            {{-- ── TAB 3: FLIGHT STATUS ── --}}
            <div id="panel-status" class="tab-panel px-4 pb-5">
                <p class="text-xs font-medium text-[#64585E] mb-4 text-center">Track real-time departures, arrivals, terminal gates and delay updates.</p>
                <form id="status-lookup-form" onsubmit="submitStatusLookup(event)" class="flex flex-col sm:flex-row gap-3 max-w-xl mx-auto mb-3">
                    <div class="input-field flex-1">
                        <i class="bi bi-broadcast text-[#4A1030] text-lg flex-shrink-0"></i>
                        <input type="text" name="flight_number" id="status-flight-input" placeholder="Flight Number (e.g. FE-101) or Origin Code" required class="uppercase">
                    </div>
                    <button type="submit" id="btn-status-search" class="btn-crimson px-7 py-3 rounded-xl text-xs uppercase tracking-wider shadow-md transition-all cursor-pointer">
                        <i class="bi bi-search mr-1"></i> Track Flight
                    </button>
                </form>
                {{-- Quick Flight Chips --}}
                <div class="flex items-center justify-center gap-2 mb-3">
                    <span class="text-[9px] font-bold text-[#64585E] uppercase tracking-wider">Demo Flights:</span>
                    <button type="button" onclick="setStatusFlight('FE-101')" class="px-2.5 py-1 rounded-lg bg-[#F8F6F2] hover:bg-[#E8E2D9] text-[10px] font-mono text-[#2D0A1E] border border-[#E8E2D9] transition-all">FE-101</button>
                    <button type="button" onclick="setStatusFlight('FE-204')" class="px-2.5 py-1 rounded-lg bg-[#F8F6F2] hover:bg-[#E8E2D9] text-[10px] font-mono text-[#2D0A1E] border border-[#E8E2D9] transition-all">FE-204</button>
                    <button type="button" onclick="setStatusFlight('FE-305')" class="px-2.5 py-1 rounded-lg bg-[#F8F6F2] hover:bg-[#E8E2D9] text-[10px] font-mono text-[#2D0A1E] border border-[#E8E2D9] transition-all">FE-305</button>
                </div>
                {{-- Status dynamic result container --}}
                <div id="status-result-container" class="hidden max-w-xl mx-auto mt-4 p-5 rounded-2xl bg-[#F8F6F2] border border-[#E8E2D9] text-[#1E1118]"></div>
            </div>

            {{-- ── TAB 4: MANAGE BOOKING ── --}}
            <div id="panel-manage" class="tab-panel px-4 pb-5">
                <p class="text-xs font-medium text-[#64585E] mb-4 text-center">Retrieve your ticket receipt, change passenger details, or review cancellation terms.</p>
                <form id="manage-lookup-form" onsubmit="submitManageLookup(event)" class="flex flex-col sm:flex-row gap-3 max-w-xl mx-auto mb-3">
                    <div class="input-field flex-1">
                        <i class="bi bi-pencil-square text-[#4A1030] text-lg flex-shrink-0"></i>
                        <input type="text" name="pnr" id="manage-pnr-input" placeholder="Enter PNR (e.g. FLY-A1B2C3)" required class="font-mono uppercase tracking-wider">
                    </div>
                    <button type="submit" id="btn-manage-search" class="btn-crimson px-7 py-3 rounded-xl text-xs uppercase tracking-wider shadow-md transition-all cursor-pointer">
                        <i class="bi bi-search mr-1"></i> Retrieve Reservation
                    </button>
                </form>
                {{-- Quick PNR Chips --}}
                <div class="flex items-center justify-center gap-2 mb-3">
                    <span class="text-[9px] font-bold text-[#64585E] uppercase tracking-wider">Demo PNRs:</span>
                    <button type="button" onclick="setManagePnr('FLY-A1B2C3')" class="px-2.5 py-1 rounded-lg bg-[#F8F6F2] hover:bg-[#E8E2D9] text-[10px] font-mono text-[#2D0A1E] border border-[#E8E2D9] transition-all">FLY-A1B2C3</button>
                    <button type="button" onclick="setManagePnr('FLY-DEMO99')" class="px-2.5 py-1 rounded-lg bg-[#F8F6F2] hover:bg-[#E8E2D9] text-[10px] font-mono text-[#2D0A1E] border border-[#E8E2D9] transition-all">FLY-DEMO99</button>
                </div>
                {{-- Manage dynamic result container --}}
                <div id="manage-result-container" class="hidden max-w-xl mx-auto mt-4 p-5 rounded-2xl bg-[#F8F6F2] border border-[#E8E2D9] text-[#1E1118]"></div>
            </div>
        </div>
    </div>
</section>

{{-- ════════════════════ HOT DEALS & OFFERS ════════════════════ --}}
<section id="offers" class="py-16 bg-[#F8F6F2] overflow-hidden border-t border-[#E8E2D9]">
    <div class="max-w-7xl mx-auto px-6 mb-8 flex items-end justify-between">
        <div>
            <span class="text-[10px] font-bold uppercase tracking-[0.25em] text-[#C59B27] block mb-1">Curated Fares</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-[#1E1118] font-serif-luxury tracking-tight">Hot Deals &amp; Offers</h2>
            <p class="text-xs text-[#64585E] mt-1 font-medium">Bespoke pricing on signature domestic and international sectors.</p>
        </div>
        <a href="#book" onclick="switchTab('book')" class="text-xs font-bold text-[#4A1030] hover:text-[#DA291C] uppercase tracking-wider transition-colors hidden sm:block">
            View All Sectors →
        </a>
    </div>

    {{-- Uniform #FFFFFF Cards with #E8E2D9 border & gold/plum fare badges --}}
    <div class="relative overflow-hidden px-6">
        <div class="scroll-track">
            @php
            $deals = [
                ['route'=>'BOM → DEL','airline'=>'FlyEase Royal Sector','price'=>'₹1,299','tag'=>'Flash Sale'],
                ['route'=>'DEL → BLR','airline'=>'FlyEase Premium','price'=>'₹1,899','tag'=>'Student Fare'],
                ['route'=>'BOM → GOI','airline'=>'FlyEase Express','price'=>'₹999','tag'=>'Weekend Special'],
                ['route'=>'HYD → MAA','airline'=>'FlyEase Air','price'=>'₹799','tag'=>'Early Bird'],
                ['route'=>'CCU → DEL','airline'=>'FlyEase Express','price'=>'₹1,499','tag'=>'Senior Citizen Fare'],
                ['route'=>'BOM → DEL','airline'=>'FlyEase Royal Sector','price'=>'₹1,299','tag'=>'Flash Sale'],
                ['route'=>'DEL → BLR','airline'=>'FlyEase Premium','price'=>'₹1,899','tag'=>'Student Fare'],
                ['route'=>'BOM → GOI','airline'=>'FlyEase Express','price'=>'₹999','tag'=>'Weekend Special'],
                ['route'=>'HYD → MAA','airline'=>'FlyEase Air','price'=>'₹799','tag'=>'Early Bird'],
                ['route'=>'CCU → DEL','airline'=>'FlyEase Express','price'=>'₹1,499','tag'=>'Senior Citizen Fare'],
            ];
            @endphp
            @foreach($deals as $d)
            <div class="flex-shrink-0 w-64 rounded-2xl bg-white border border-[#E8E2D9] p-6 cursor-pointer hover:-translate-y-1 hover:shadow-xl transition-all shadow-[0_4px_20px_rgba(45,10,30,0.06)] flex flex-col justify-between" onclick="selectDealRoute('{{ $d['route'] }}')">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-2.5 py-1 rounded-md text-[9px] font-bold uppercase tracking-wider bg-[#2D0A1E]/8 text-[#4A1030] border border-[#2D0A1E]/15">
                            {{ $d['tag'] }}
                        </span>
                        <span class="text-[10px] font-bold text-[#C59B27]"><i class="bi bi-stars"></i> Offer</span>
                    </div>
                    <p class="text-2xl font-bold text-[#1E1118] tracking-tight font-serif-luxury mt-2">{{ $d['route'] }}</p>
                    <p class="text-[10px] text-[#64585E] font-medium tracking-wide mt-1 mb-4">{{ $d['airline'] }}</p>
                </div>
                <div class="pt-3 border-t border-[#E8E2D9] flex items-end justify-between">
                    <div>
                        <p class="text-[9px] text-[#A3989E] uppercase font-semibold">Starting from</p>
                        <p class="text-2xl font-bold text-[#1E1118]">{{ $d['price'] }}</p>
                    </div>
                    <button type="button" onclick="event.stopPropagation(); selectDealRoute('{{ $d['route'] }}')" class="btn-crimson px-4 py-2 rounded-xl text-[10px] font-bold uppercase tracking-wider shadow-md cursor-pointer">
                        Book Route
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ════════════════════ DYNAMIC SEARCH RESULTS & LIVE FLIGHTS ════════════════════ --}}
<section id="flights" class="py-16 px-6 md:px-12 bg-[#F8F6F2] border-t border-[#E8E2D9]">
    <div class="max-w-7xl mx-auto">

        {{-- Dynamic Search Results Section --}}
        <div id="dynamic-search-results-section" class="{{ isset($searchResults) ? '' : 'hidden' }} mb-16">
            <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4 p-6 rounded-2xl bg-white border border-[#E8E2D9] shadow-sm">
                <div>
                    <span class="text-[9px] font-bold uppercase tracking-wider text-[#C59B27]">Live Availability</span>
                    <h3 class="text-2xl sm:text-3xl font-bold text-[#1E1118] font-serif-luxury mt-1">
                        Flights Found (<span id="results-count">{{ isset($searchResults) ? $searchResults->count() : 0 }}</span>)
                    </h3>
                    <p class="text-xs text-[#64585E] mt-1" id="search-summary-text">
                        @if(isset($searchParams))
                            @if(!empty($searchParams['origin']) || !empty($searchParams['destination']))
                                Sector: <strong class="text-[#1E1118]">{{ $searchParams['origin'] ?? 'Any' }} → {{ $searchParams['destination'] ?? 'Any' }}</strong>
                            @endif
                            @if(!empty($searchParams['departure_date']))
                                • Departure: <strong class="text-[#1E1118]">{{ \Carbon\Carbon::parse($searchParams['departure_date'])->format('d M Y') }}</strong>
                            @endif
                        @else
                            Showing available flight inventory matching your criteria.
                        @endif
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <button type="button" onclick="clearSearchResults()" class="px-4 py-2 rounded-xl bg-[#F8F6F2] hover:bg-[#E8E2D9] text-xs font-bold uppercase tracking-wider text-[#1E1118] border border-[#E8E2D9] transition-all cursor-pointer">
                        Clear Filter
                    </button>
                    <a href="#book" class="btn-crimson px-5 py-2 rounded-xl text-xs font-bold uppercase tracking-wider transition-all shadow-sm">
                        New Search
                    </a>
                </div>
            </div>

            <div id="search-cards-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @if(isset($searchResults))
                    @forelse($searchResults as $flight)
                    @php
                        $rawCarrier = $flight->aircraft->airline_name ?? '';
                        if (empty($rawCarrier) || !str_starts_with($rawCarrier, 'FlyEase')) {
                            if (stripos($rawCarrier, 'Singapore') !== false || stripos($rawCarrier, 'Qatar') !== false || stripos($rawCarrier, 'Emirates') !== false) {
                                $carrier = 'FlyEase Premium';
                            } elseif (stripos($rawCarrier, 'Express') !== false || stripos($rawCarrier, 'Spice') !== false || stripos($rawCarrier, 'IndiGo') !== false) {
                                $carrier = 'FlyEase Express';
                            } else {
                                $carrier = 'FlyEase Air';
                            }
                        } else {
                            $carrier = $rawCarrier;
                        }
                        $flightNumber = preg_replace('/^(QR|SQ|AI|6E|SG|EK|BA|LH)-?/i', 'FE-', $flight->flight_number);
                        $dep = \Carbon\Carbon::parse($flight->departure_time);
                        $arr = \Carbon\Carbon::parse($flight->arrival_time);
                        $dur = (int)$dep->diffInHours($arr) . 'h ' . (int)($dep->diffInMinutes($arr) % 60) . 'm';
                        $effectivePrice = isset($flight->discounted_price) ? $flight->discounted_price : $flight->price;
                    @endphp
                    <div class="luxury-white-card p-6 rounded-2xl flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-center mb-4">
                                <span class="text-[9px] font-bold text-[#4A1030] bg-[#2D0A1E]/8 px-2.5 py-1 rounded-full uppercase tracking-wider">
                                    {{ $flight->status ?? 'Scheduled' }}
                                </span>
                                <span class="text-xs font-bold text-[#64585E]">{{ $carrier }} • {{ $flightNumber }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-4 mb-5">
                                <div class="text-left">
                                    <p class="text-2xl font-bold uppercase tracking-tight text-[#1E1118] font-serif-luxury">{{ $flight->departureAirport->icao_code ?? 'BOM' }}</p>
                                    <p class="text-[10px] text-[#64585E]">{{ $flight->departureAirport->city ?? 'Mumbai' }}</p>
                                    <p class="text-xs font-bold text-[#4A1030] mt-1">{{ $dep->format('h:i A') }}</p>
                                </div>
                                <div class="flex-1 text-center">
                                    <p class="text-[8px] font-bold uppercase text-[#64585E] mb-1">{{ $dur }}</p>
                                    <div class="w-full h-px bg-[#E8E2D9] relative mb-1">
                                        <i class="bi bi-airplane-fill absolute -top-2 left-1/2 -translate-x-1/2 text-[#C59B27] text-xs"></i>
                                    </div>
                                    <p class="text-[8px] font-semibold text-[#A3989E] mt-1">Direct</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-2xl font-bold uppercase tracking-tight text-[#1E1118] font-serif-luxury">{{ $flight->arrivalAirport->icao_code ?? 'DEL' }}</p>
                                    <p class="text-[10px] text-[#64585E]">{{ $flight->arrivalAirport->city ?? 'Delhi' }}</p>
                                    <p class="text-xs font-bold text-[#4A1030] mt-1">{{ $arr->format('h:i A') }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-between items-center pt-4 border-t border-[#E8E2D9]">
                            <div>
                                <p class="text-[9px] font-bold text-[#A3989E] uppercase tracking-wider">Fare from</p>
                                <p class="text-2xl font-bold text-[#1E1118]">
                                    ₹{{ number_format($effectivePrice) }}
                                </p>
                            </div>
                            <button type="button" onclick="openQuickBookModal({{ $flight->id }}, '{{ $flightNumber }}', '{{ $flight->departureAirport->city ?? $flight->departureAirport->icao_code }}', '{{ $flight->arrivalAirport->city ?? $flight->arrivalAirport->icao_code }}', {{ $effectivePrice }}, '{{ $dep->format('d M Y, h:i A') }}', '{{ $carrier }}')" class="btn-crimson px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider shadow-md cursor-pointer">
                                Book Now
                            </button>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full text-center py-12 bg-white rounded-2xl border border-[#E8E2D9]">
                        <i class="bi bi-airplane text-4xl text-[#A3989E] mb-2 block"></i>
                        <p class="font-bold text-sm text-[#1E1118]">No Flights Matched Your Exact Search</p>
                        <p class="text-xs text-[#64585E] mt-1">Showing all available live network inventory below</p>
                    </div>
                    @endforelse
                @endif
            </div>
        </div>

        {{-- Live Network Inventory Grid Header --}}
        <div class="mb-8 flex items-end justify-between">
            <div>
                <span class="text-[9px] font-bold uppercase tracking-[0.25em] text-[#C59B27] block mb-1">Commercial Timetable</span>
                <h3 class="text-2xl sm:text-3xl font-bold text-[#1E1118] font-serif-luxury">Live Scheduled Flights</h3>
                <p class="text-xs text-[#64585E] mt-1 font-medium">Flagship service across metropolitan and tier-1 Indian hubs.</p>
            </div>
            <span class="text-xs text-[#64585E] font-semibold hidden sm:block">
                {{ $flights->count() }} active services listed
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($flights as $flight)
            @php
                $rawCarrier = $flight->aircraft->airline_name ?? '';
                if (empty($rawCarrier) || !str_starts_with($rawCarrier, 'FlyEase')) {
                    if (stripos($rawCarrier, 'Singapore') !== false || stripos($rawCarrier, 'Qatar') !== false || stripos($rawCarrier, 'Emirates') !== false) {
                        $carrier = 'FlyEase Premium';
                    } elseif (stripos($rawCarrier, 'Express') !== false || stripos($rawCarrier, 'Spice') !== false || stripos($rawCarrier, 'IndiGo') !== false) {
                        $carrier = 'FlyEase Express';
                    } else {
                        $carrier = 'FlyEase Air';
                    }
                } else {
                    $carrier = $rawCarrier;
                }
                $flightNumber = preg_replace('/^(QR|SQ|AI|6E|SG|EK|BA|LH)-?/i', 'FE-', $flight->flight_number);
                $dep = \Carbon\Carbon::parse($flight->departure_time);
                $arr = \Carbon\Carbon::parse($flight->arrival_time);
                $dur = (int)$dep->diffInHours($arr) . 'h ' . (int)($dep->diffInMinutes($arr) % 60) . 'm';
            @endphp
            <div class="luxury-white-card p-6 rounded-2xl flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-[9px] font-bold text-[#4A1030] bg-[#2D0A1E]/8 px-2.5 py-1 rounded-full uppercase tracking-wider">
                            {{ $flight->status ?? 'Scheduled' }}
                        </span>
                        <span class="text-xs font-bold text-[#64585E]">{{ $carrier }} • {{ $flightNumber }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-4 mb-5">
                        <div class="text-left">
                            <p class="text-2xl font-bold uppercase tracking-tight text-[#1E1118] font-serif-luxury">{{ $flight->departureAirport->icao_code ?? 'BOM' }}</p>
                            <p class="text-[10px] text-[#64585E]">{{ $flight->departureAirport->city ?? 'Mumbai' }}</p>
                            <p class="text-xs font-bold text-[#4A1030] mt-1">{{ $dep->format('h:i A') }}</p>
                        </div>
                        <div class="flex-1 text-center">
                            <p class="text-[8px] font-bold uppercase text-[#64585E] mb-1">{{ $dur }}</p>
                            <div class="w-full h-px bg-[#E8E2D9] relative mb-1">
                                <i class="bi bi-airplane-fill absolute -top-2 left-1/2 -translate-x-1/2 text-[#C59B27] text-xs"></i>
                            </div>
                            <p class="text-[8px] font-semibold text-[#A3989E] mt-1">Direct</p>
                        </div>
                        <div class="text-right">
                            <p class="text-2xl font-bold uppercase tracking-tight text-[#1E1118] font-serif-luxury">{{ $flight->arrivalAirport->icao_code ?? 'DEL' }}</p>
                            <p class="text-[10px] text-[#64585E]">{{ $flight->arrivalAirport->city ?? 'Delhi' }}</p>
                            <p class="text-xs font-bold text-[#4A1030] mt-1">{{ $arr->format('h:i A') }}</p>
                        </div>
                    </div>
                </div>
                <div class="flex justify-between items-center pt-4 border-t border-[#E8E2D9]">
                    <div>
                        <p class="text-[9px] font-bold text-[#A3989E] uppercase tracking-wider">Starting from</p>
                        <p class="text-2xl font-bold text-[#1E1118]">₹{{ number_format($flight->price) }}</p>
                    </div>
                    <button type="button" onclick="openQuickBookModal({{ $flight->id }}, '{{ $flightNumber }}', '{{ $flight->departureAirport->city ?? $flight->departureAirport->icao_code }}', '{{ $flight->arrivalAirport->city ?? $flight->arrivalAirport->icao_code }}', {{ $flight->price }}, '{{ $dep->format('d M Y, h:i A') }}', '{{ $carrier }}')" class="btn-crimson px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider shadow-md cursor-pointer">
                        Book Now
                    </button>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-16 bg-white rounded-2xl border border-[#E8E2D9]">
                <i class="bi bi-clouds text-4xl text-[#A3989E] mb-3 block"></i>
                <p class="uppercase tracking-wider font-bold text-sm text-[#1E1118]">No Routes Available At The Moment</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ════════════════════ POPULAR DESTINATIONS ════════════════════ --}}
<section id="destinations" class="py-16 bg-[#F8F6F2] overflow-hidden border-t border-[#E8E2D9]">
    <div class="max-w-7xl mx-auto px-6 mb-8">
        <span class="text-[10px] font-bold uppercase tracking-[0.25em] text-[#C59B27] block mb-1">Destinations</span>
        <h2 class="text-3xl sm:text-4xl font-bold text-[#1E1118] font-serif-luxury tracking-tight">Popular Destinations</h2>
        <p class="text-xs text-[#64585E] mt-1 font-medium">Direct connectivity to the most iconic destinations across India.</p>
    </div>
    <div class="flex gap-5 overflow-x-auto pb-4 px-6 scrollbar-hide" style="scrollbar-width:none">
        @php
        $destinations = [
            ['city'=>'Goa','code'=>'GOI','img'=>'https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?w=400&auto=format&fit=crop','from'=>'₹999'],
            ['city'=>'Mumbai','code'=>'BOM','img'=>'https://images.unsplash.com/photo-1595658658481-d53d3f999875?w=400&auto=format&fit=crop','from'=>'₹1,199'],
            ['city'=>'Delhi','code'=>'DEL','img'=>'https://images.unsplash.com/photo-1587474260584-136574528ed5?w=400&auto=format&fit=crop','from'=>'₹1,299'],
            ['city'=>'Bengaluru','code'=>'BLR','img'=>'https://images.unsplash.com/photo-1596176530529-78163a4f7af2?w=400&auto=format&fit=crop','from'=>'₹1,499'],
            ['city'=>'Jaipur','code'=>'JAI','img'=>'https://images.unsplash.com/photo-1603262110263-fb0112e7cc33?w=400&auto=format&fit=crop','from'=>'₹1,099'],
        ];
        @endphp
        @foreach($destinations as $dest)
        <a href="#book" onclick="selectDestination('{{ $dest['city'] }} ({{ $dest['code'] }})')" class="dest-card group">
            <img src="{{ $dest['img'] }}" alt="{{ $dest['city'] }}" loading="lazy">
            <div class="dest-overlay">
                <p class="text-white font-bold text-base font-serif-luxury tracking-tight">{{ $dest['city'] }}</p>
                <p class="text-white/70 text-[9px] uppercase font-bold tracking-wider">{{ $dest['code'] }}</p>
                <p class="text-[#D4AF37] font-bold text-xs mt-1">From {{ $dest['from'] }}</p>
            </div>
        </a>
        @endforeach
    </div>
</section>

{{-- ════════════════════ ADDONS & SERVICES ════════════════════ --}}
<section class="py-18 px-6 md:px-12 bg-white border-t border-[#E8E2D9]">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <span class="text-[10px] font-bold uppercase tracking-[0.25em] text-[#C59B27] block mb-1">Tailored Comfort</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-[#1E1118] font-serif-luxury tracking-tight">Add-Ons &amp; Travel Privileges</h2>
            <p class="text-[#64585E] text-xs font-medium mt-2 max-w-lg mx-auto">Enhance your onboard journey with gourmet dining, lounge privileges, and flexible baggage.</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-5 sm:gap-6">
            @foreach([
                ['icon'=>'bi-bag-check','label'=>'Extra Baggage','sub'=>'Pre-book & save up to 25%'],
                ['icon'=>'bi-cup-hot','label'=>'Gourmet Meals','sub'=>'Chef curated dining options'],
                ['icon'=>'bi-cursor','label'=>'Seat Selection','sub'=>'Front row & extra legroom'],
                ['icon'=>'bi-fast-forward-btn','label'=>'Priority Pass','sub'=>'Fast-track security & gate'],
                ['icon'=>'bi-shield-check','label'=>'Travel Cover','sub'=>'Zero cancellation protection'],
                ['icon'=>'bi-lock','label'=>'Fare Lock','sub'=>'Hold price for 72 hours'],
            ] as $addon)
            <div class="addon-card group">
                <div class="addon-icon-box">
                    <i class="bi {{ $addon['icon'] }}"></i>
                </div>
                <h3 class="addon-title">{{ $addon['label'] }}</h3>
                <p class="addon-sub">{{ $addon['sub'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ════════════════════ WHY FLYEASE ════════════════════ --}}
<section id="about" class="py-16 px-6 md:px-12 bg-[#F8F6F2] border-t border-[#E8E2D9]">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <span class="text-[10px] font-bold uppercase tracking-[0.25em] text-[#C59B27] block mb-1">The FlyEase Standard</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-[#1E1118] font-serif-luxury tracking-tight">Luxury Redefined</h2>
            <p class="text-xs text-[#64585E] mt-2">Precision operations, authentic warmth, and an uncompromising commitment to trust.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach([
                ['icon'=>'bi-wallet2','title'=>'Instant Refund Wallet','desc'=>'Automated cancellation credits returned instantly to your digital travel wallet.'],
                ['icon'=>'bi-shield-lock','title'=>'Private Data Vault','desc'=>'End-to-end encrypted passenger credentials, passport numbers, and loyalty IDs.'],
                ['icon'=>'bi-pencil-square','title'=>'Bespoke Modifications','desc'=>'Modify seats, meal preferences, or flight schedules effortlessly from your portal.'],
            ] as $f)
            <div class="bg-white p-8 rounded-2xl border border-[#E8E2D9] shadow-[0_4px_20px_rgba(45,10,30,0.06)] text-center flex flex-col items-center">
                <div class="w-14 h-14 bg-[#2D0A1E] text-[#D4AF37] rounded-2xl flex items-center justify-center text-2xl mb-5 shadow">
                    <i class="bi {{ $f['icon'] }}"></i>
                </div>
                <h3 class="font-bold text-[#1E1118] text-base mb-2 font-serif-luxury">{{ $f['title'] }}</h3>
                <p class="text-xs text-[#64585E] leading-relaxed">{{ $f['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ════════════════════ STATS COUNTER: ROYAL AUBERGINE BAND ════════════════════ --}}
<section class="py-18 px-6 md:px-12 bg-[#2D0A1E] text-white border-t border-[#D4AF37]/20 scroll-reveal">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <span class="text-[9px] font-bold uppercase tracking-[0.3em] text-[#D4AF37] block mb-1">Global Aviation Presence</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-white font-serif-luxury tracking-tight">FlyEase By The Numbers</h2>
        </div>
        <div class="stat-counter">
            @foreach([
                ['num'=>'166','suffix'=>'+','label'=>'Daily Flights','icon'=>'bi-airplane-fill'],
                ['num'=>'25','suffix'=>'+','label'=>'International Sectors','icon'=>'bi-globe2'],
                ['num'=>'8','suffix'=>'','label'=>'Metropolitan Hubs','icon'=>'bi-geo-alt-fill'],
                ['num'=>'16','suffix'=>'M+','label'=>'Distinguished Flyers','icon'=>'bi-people-fill'],
                ['num'=>'40','suffix'=>'+','label'=>'Modern Fleet Units','icon'=>'bi-shield-check'],
            ] as $st)
            <div class="stat-item {{ $loop->last ? 'col-span-2 sm:col-span-1' : '' }}">
                <div class="stat-icon-wrap">
                    <i class="bi {{ $st['icon'] }}"></i>
                </div>
                <div class="stat-number" data-target="{{ $st['num'] }}" data-suffix="{{ $st['suffix'] }}">{{ $st['num'] }}{{ $st['suffix'] }}</div>
                <p class="stat-label">{{ $st['label'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ════════════════════ PASSENGER REVIEWS ════════════════════ --}}
<section class="py-16 px-6 md:px-12 bg-[#F8F6F2] border-t border-[#E8E2D9] scroll-reveal">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <span class="text-[10px] font-bold uppercase tracking-[0.25em] text-[#C59B27] block mb-1">Guest Experiences</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-[#1E1118] font-serif-luxury tracking-tight">Echoes of Appreciation</h2>
            <p class="text-xs text-[#64585E] mt-1 font-medium">What our distinguished guests say about their voyages with us.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            @foreach([
                ['name'=>'Priya Sharma','route'=>'BOM → DEL','stars'=>5,'text'=>'Web check-in was exceptionally intuitive. The priority baggage handling and extra legroom made this business commute effortless.','avatar'=>'PS'],
                ['name'=>'Rahul Verma','route'=>'DEL → BLR','stars'=>5,'text'=>'Booked via the Student Fare option. Punctual departure, regal onboard service, and wonderful hospitality. Highly recommended.','avatar'=>'RV'],
                ['name'=>'Ananya Iyer','route'=>'HYD → GOI','stars'=>5,'text'=>'Family vacation booking completed in minutes. Digital boarding pass on my smartphone was smooth at security and boarding.','avatar'=>'AI'],
            ] as $review)
            <div class="testimonial-card">
                <div class="flex items-center gap-3.5 mb-3.5">
                    <div class="w-10 h-10 rounded-full bg-[#2D0A1E] text-[#D4AF37] flex items-center justify-center font-bold text-xs shadow-sm">
                        {{ $review['avatar'] }}
                    </div>
                    <div>
                        <p class="text-sm font-bold text-[#1E1118] font-serif-luxury">{{ $review['name'] }}</p>
                        <p class="text-[9px] text-[#64585E] uppercase tracking-wider font-semibold">{{ $review['route'] }}</p>
                    </div>
                </div>
                <div class="flex gap-1 mb-2.5">
                    @for($i = 0; $i < $review['stars']; $i++)
                    <i class="bi bi-star-fill text-[#C59B27] text-xs"></i>
                    @endfor
                </div>
                <p class="text-xs text-[#64585E] leading-relaxed">{{ $review['text'] }}</p>
            </div>
            @endforeach
        </div>

        {{-- Trust Badges --}}
        <div class="flex flex-wrap items-center justify-center gap-4">
            @foreach([
                ['icon'=>'bi-shield-check','label'=>'DGCA Approved'],
                ['icon'=>'bi-patch-check','label'=>'IATA Member Airline'],
                ['icon'=>'bi-award','label'=>'ISO 9001:2015 Quality'],
                ['icon'=>'bi-star-fill','label'=>'4.9★ Guest Rating'],
                ['icon'=>'bi-lock-fill','label'=>'PCI-DSS Certified Gateway'],
            ] as $badge)
            <div class="trust-badge">
                <i class="bi {{ $badge['icon'] }} text-[#C59B27]"></i>
                {{ $badge['label'] }}
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ════════════════════ NEWSLETTER ════════════════════ --}}
<section class="newsletter-section py-14 px-6 md:px-12 text-white scroll-reveal">
    <div class="max-w-3xl mx-auto text-center">
        <span class="text-[9px] font-bold uppercase tracking-[0.25em] text-[#D4AF37] block mb-1">Privilege Dispatch</span>
        <h2 class="text-3xl font-bold text-white font-serif-luxury tracking-tight mb-2">Subscribe to Royal Offers</h2>
        <p class="text-xs text-white/70 max-w-md mx-auto mb-6">Receive seasonal fares, inaugural sector announcements, and bespoke travel promotions.</p>
        <form onsubmit="event.preventDefault();this.querySelector('button').textContent='✓ Subscribed';this.querySelector('button').style.background='#C59B27';" class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
            <div class="input-field flex-1">
                <i class="bi bi-envelope text-[#C59B27] text-sm"></i>
                <input type="email" placeholder="Enter your email address" required>
            </div>
            <button type="submit" class="btn-crimson px-6 py-3 rounded-xl text-xs uppercase tracking-wider shadow-md cursor-pointer">
                Subscribe
            </button>
        </form>
    </div>
</section>

{{-- ════════════════════ FOOTER: ROYAL AUBERGINE (#2D0A1E) ════════════════════ --}}
<footer id="contact" class="bg-[#2D0A1E] text-white border-t border-[#D4AF37]/20 pt-16 pb-8 px-6 md:px-12">
    <div class="max-w-7xl mx-auto grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-8 mb-12">
        {{-- Brand --}}
        <div class="col-span-2 md:col-span-1 space-y-3">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-[#4A1030] text-[#D4AF37] flex items-center justify-center">
                    <i class="bi bi-airplane-fill text-sm"></i>
                </div>
                <span class="text-xl font-bold font-serif-luxury text-white">Fly<span class="text-[#D4AF37] italic">Ease</span></span>
            </div>
            <p class="text-xs text-white/60 leading-relaxed">
                Elevating air travel with warm Indian hospitality, flagship engineering, and seamless digital concierges.
            </p>
            <div class="flex gap-3 pt-2">
                @foreach(['bi-twitter-x','bi-instagram','bi-facebook','bi-linkedin'] as $si)
                <a href="#" class="w-8 h-8 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center text-white/60 hover:text-[#D4AF37] hover:border-[#D4AF37] transition-all text-xs">
                    <i class="bi {{ $si }}"></i>
                </a>
                @endforeach
            </div>
        </div>

        {{-- Quick Links --}}
        <div class="space-y-3">
            <h4 class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#D4AF37]">Services</h4>
            <a href="#book" onclick="openTab('book')" class="block text-xs text-white/70 hover:text-white transition-colors">Book Flights</a>
            <a href="#book" onclick="openTab('checkin')" class="block text-xs text-white/70 hover:text-white transition-colors">Web Check-In</a>
            <a href="#book" onclick="openTab('status')" class="block text-xs text-white/70 hover:text-white transition-colors">Flight Status</a>
            <a href="#book" onclick="openTab('manage')" class="block text-xs text-white/70 hover:text-white transition-colors">Manage Reservation</a>
            <a href="#offers" class="block text-xs text-white/70 hover:text-white transition-colors">Special Deals</a>
        </div>

        {{-- Privileges --}}
        <div class="space-y-3">
            <h4 class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#D4AF37]">Privileges</h4>
            <a href="#about" class="block text-xs text-white/70 hover:text-white transition-colors">Maharaja Lounge</a>
            <a href="#flights" class="block text-xs text-white/70 hover:text-white transition-colors">Gourmet Dining</a>
            <a href="#flights" class="block text-xs text-white/70 hover:text-white transition-colors">XL Extra Legroom</a>
            <a href="#about" class="block text-xs text-white/70 hover:text-white transition-colors">Travel Protection</a>
            <a href="#about" class="block text-xs text-white/70 hover:text-white transition-colors">Baggage Allowance</a>
        </div>

        {{-- Corporate --}}
        <div class="space-y-3">
            <h4 class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#D4AF37]">Corporate</h4>
            @foreach(['About FlyEase'=>'#about','Fleet & Sustainability'=>'#flights','Destinations'=>'#destinations','Guest Reviews'=>'#about','Contact Support'=>'#contact'] as $label => $target)
            <a href="{{ $target }}" class="block text-xs text-white/70 hover:text-white transition-colors">{{ $label }}</a>
            @endforeach
        </div>

        {{-- Concierge Support --}}
        <div class="space-y-3">
            <h4 class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#D4AF37]">24/7 Concierge</h4>
            <p class="flex items-center gap-2 text-xs text-white/70"><i class="bi bi-envelope-fill text-[#D4AF37]"></i> concierge@flyease.com</p>
            <p class="flex items-center gap-2 text-xs text-white/70"><i class="bi bi-telephone-fill text-[#D4AF37]"></i> +91 1800 FLY EASE</p>
            <p class="flex items-center gap-2 text-xs text-white/70"><i class="bi bi-headset text-[#D4AF37]"></i> Central Guest Support</p>
            <div class="pt-2">
                <span class="text-[9px] uppercase tracking-wider text-[#D4AF37] font-bold block mb-1">Legal</span>
                <button type="button" onclick="showToast('DGCA & FlyEase Standard Terms of Carriage apply to all reservations.')" class="text-[10px] text-white/50 hover:text-white mr-2 cursor-pointer">Terms</button>
                <button type="button" onclick="showToast('All passenger records are encrypted under FlyEase Privacy Protocol.')" class="text-[10px] text-white/50 hover:text-white mr-2 cursor-pointer">Privacy</button>
                <button type="button" onclick="showToast('Value, Classic & Flex fare rules apply per booking tier.')" class="text-[10px] text-white/50 hover:text-white cursor-pointer">Tariffs</button>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto border-t border-white/10 pt-6 flex flex-col md:flex-row items-center justify-between gap-3 text-xs text-white/50">
        <p>© 2026 FlyEase Global Airline Systems. All rights reserved. Luxury above the clouds.</p>
        <p class="text-[10px] uppercase font-bold tracking-wider text-white/40">DGCA Approved · Star Certified Operator</p>
    </div>
</footer>

{{-- ════════════════════ FLOATING CONTROLS ════════════════════ --}}
{{-- Sticky Deals Tab --}}
<div class="sticky-deals" onclick="document.getElementById('offers').scrollIntoView({behavior:'smooth'})" title="View Deals">
    <i class="bi bi-tag-fill" style="writing-mode:horizontal-tb"></i> Offers
</div>

{{-- Scroll to Top --}}
<button class="scroll-top-btn" id="scrollTopBtn" onclick="window.scrollTo({top:0,behavior:'smooth'})" title="Back to top">
    <i class="bi bi-chevron-up text-base"></i>
</button>

{{-- Chat Widget --}}
<button class="chat-fab" id="chatFab" onclick="toggleChat()" title="Chat with FlyEase Concierge">
    <i class="bi bi-chat-dots-fill text-2xl" id="chatIcon"></i>
</button>
<div class="chat-window" id="chatWindow">
    <div class="p-4 bg-[#2D0A1E] text-white flex items-center justify-between border-b border-[#D4AF37]/30">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-[#4A1030] border border-[#D4AF37]/40 flex items-center justify-center text-[#D4AF37]">
                <i class="bi bi-airplane-fill text-xs"></i>
            </div>
            <div>
                <p class="text-xs font-bold font-serif-luxury">FlyEase Concierge</p>
                <p class="text-[8px] font-bold text-[#D4AF37] uppercase tracking-wider flex items-center gap-1">
                    <span class="w-1.5 h-1.5 bg-[#D4AF37] rounded-full inline-block"></span> Online Assistant
                </p>
            </div>
        </div>
        <button onclick="toggleChat()" class="text-white/60 hover:text-white text-sm">
            <i class="bi bi-x"></i>
        </button>
    </div>
    <div class="p-4 space-y-3" style="max-height:240px;overflow-y:auto">
        <div class="bg-[#F8F6F2] border border-[#E8E2D9] rounded-2xl rounded-tl-none p-3 max-w-[85%] text-xs text-[#1E1118]">
            <p>Welcome to FlyEase Concierge. How may we assist your journey today?</p>
        </div>
        <div class="space-y-1.5">
            @foreach(['✈️ Search Flights','🎫 Web Check-In','📋 Flight Status Radar','💬 Talk to an Agent'] as $qa)
            <a href="{{ route('login') }}" class="block py-2 px-3 rounded-xl bg-white border border-[#E8E2D9] text-xs font-medium text-[#1E1118] hover:border-[#C59B27] hover:bg-[#F8F6F2] transition-all">
                {{ $qa }}
            </a>
            @endforeach
        </div>
    </div>
    <div class="p-3 border-t border-[#E8E2D9] bg-[#F8F6F2]">
        <div class="input-field">
            <input type="text" placeholder="Type an inquiry..." onkeydown="if(event.key==='Enter'){event.preventDefault();window.location='{{ route('login') }}'}">
            <button onclick="window.location='{{ route('login') }}'" class="text-[#DA291C] hover:text-[#B91C1C]"><i class="bi bi-send-fill"></i></button>
        </div>
    </div>
</div>

{{-- ════════════════════ QUICK BOOKING MODAL ════════════════════ --}}
<div id="quick-book-modal" class="fixed inset-0 z-[9999] hidden flex items-center justify-center p-3 sm:p-4 bg-black/60 backdrop-blur-sm">
    <div class="relative w-full max-w-3xl bg-white border border-[#E8E2D9] rounded-2xl p-5 sm:p-7 shadow-2xl max-h-[94vh] overflow-y-auto text-[#1E1118]">
        <!-- Close button -->
        <button type="button" onclick="closeQuickBookModal()" class="absolute top-5 right-5 w-8 h-8 rounded-full bg-[#F8F6F2] hover:bg-[#E8E2D9] flex items-center justify-center text-[#64585E] hover:text-[#1E1118] transition-colors cursor-pointer" aria-label="Close modal">
            <i class="bi bi-x-lg text-sm"></i>
        </button>

        <!-- Booking Form Container -->
        <div id="modal-form-content">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl bg-[#2D0A1E] text-[#D4AF37] flex items-center justify-center text-lg shadow">
                    <i class="bi bi-airplane-fill"></i>
                </div>
                <div>
                    <span class="text-[9px] font-bold uppercase tracking-[0.25em] text-[#C59B27]">Direct Airline Reservation</span>
                    <h3 class="text-xl font-bold text-[#1E1118] font-serif-luxury" id="modal-flight-title">Book Flight FE-101</h3>
                </div>
            </div>

            <!-- Route Banner -->
            <div class="p-3.5 rounded-xl bg-[#F8F6F2] border border-[#E8E2D9] mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <span class="text-[8px] font-bold uppercase text-[#64585E] tracking-wider">Sector</span>
                    <p class="text-sm font-bold text-[#1E1118]" id="modal-route-display">Mumbai (BOM) → Delhi (DEL)</p>
                </div>
                <div class="sm:text-right">
                    <span class="text-[8px] font-bold uppercase text-[#64585E] tracking-wider">Scheduled Departure</span>
                    <p class="text-xs font-bold text-[#4A1030]" id="modal-time-display">Tomorrow, 06:00 AM</p>
                </div>
            </div>

            <form id="quick-book-form" onsubmit="submitQuickBooking(event)">
                @csrf
                <input type="hidden" name="flight_id" id="modal-flight-id" value="">
                <input type="hidden" id="modal-base-price" value="0">
                <input type="hidden" name="fare_tier" id="modal-fare-tier" value="classic">
                <input type="hidden" name="seat_number" id="modal-seat-number" value="">

                <!-- 1. FlyEase Flexible Fare Tier Selector -->
                <div class="mb-5">
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-[#64585E] mb-2">Select Fare Tier (FlyEase Luxury Tiers)</label>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                        <!-- Value Tier -->
                        <div id="tier-card-value" onclick="selectModalFareTier('value')" class="tier-card p-3 rounded-xl border border-[#E8E2D9] bg-white hover:border-[#2D0A1E] cursor-pointer transition-all">
                            <div class="flex justify-between items-start mb-1">
                                <span class="text-[11px] font-bold uppercase text-[#1E1118]">Value</span>
                                <span class="text-[9px] font-bold text-slate-500 uppercase">Standard</span>
                            </div>
                            <p class="text-[10px] text-[#64585E] mb-2 leading-tight">Cabin 7kg • Check-in 15kg • ₹3,000 change fee</p>
                            <div class="text-xs font-bold text-[#1E1118]" id="tier-price-value">₹0</div>
                        </div>

                        <!-- Classic Tier (Default) -->
                        <div id="tier-card-classic" onclick="selectModalFareTier('classic')" class="tier-card p-3 rounded-xl border-2 border-[#2D0A1E] bg-[#2D0A1E]/5 cursor-pointer transition-all relative">
                            <span class="absolute -top-2 right-2 text-[8px] font-bold bg-[#C59B27] text-white px-2 py-0.5 rounded-full uppercase tracking-wider">Popular</span>
                            <div class="flex justify-between items-start mb-1">
                                <span class="text-[11px] font-bold uppercase text-[#2D0A1E]">Classic</span>
                                <span class="text-[9px] font-bold text-[#C59B27] uppercase">+25%</span>
                            </div>
                            <p class="text-[10px] text-[#64585E] mb-2 leading-tight">Cabin 7kg • Check-in 25kg • Free seat • 1 Free change</p>
                            <div class="text-xs font-bold text-[#2D0A1E]" id="tier-price-classic">₹0</div>
                        </div>

                        <!-- Flex Tier -->
                        <div id="tier-card-flex" onclick="selectModalFareTier('flex')" class="tier-card p-3 rounded-xl border border-[#E8E2D9] bg-white hover:border-[#C59B27] cursor-pointer transition-all">
                            <div class="flex justify-between items-start mb-1">
                                <span class="text-[11px] font-bold uppercase text-[#1E1118]">Flex</span>
                                <span class="text-[9px] font-bold text-[#C59B27] uppercase">+75%</span>
                            </div>
                            <p class="text-[10px] text-[#64585E] mb-2 leading-tight">Cabin 10kg • Check-in 35kg • Free Legroom • Zero Fee</p>
                            <div class="text-xs font-bold text-[#1E1118]" id="tier-price-flex">₹0</div>
                        </div>
                    </div>
                </div>

                <div class="space-y-3 mb-5">
                    <!-- Passenger Name & Email -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="input-field">
                            <i class="bi bi-person text-[#4A1030] text-sm flex-shrink-0"></i>
                            <div class="w-full">
                                <span class="input-label">Full Name of Passenger *</span>
                                <input type="text" name="passenger_name" id="modal-passenger-name" placeholder="e.g. Priya Sharma" required>
                            </div>
                        </div>
                        <div class="input-field">
                            <i class="bi bi-envelope text-[#4A1030] text-sm flex-shrink-0"></i>
                            <div class="w-full">
                                <span class="input-label">Email Address (for E-Ticket) *</span>
                                <input type="email" name="passenger_email" id="modal-passenger-email" placeholder="e.g. priya@example.com" required>
                            </div>
                        </div>
                    </div>

                    <!-- Travel Class & Special Fare Category -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="input-field">
                            <i class="bi bi-layers text-[#4A1030] text-sm flex-shrink-0"></i>
                            <div class="w-full">
                                <span class="input-label">Cabin Class</span>
                                <select name="travel_class" id="modal-travel-class" onchange="recalculateModalPrice()" class="cursor-pointer">
                                    <option value="Economy">Economy</option>
                                    <option value="Business">Business (+80%)</option>
                                    <option value="First Class">First Class (+150%)</option>
                                </select>
                            </div>
                        </div>
                        <div class="input-field">
                            <i class="bi bi-shield-check text-[#4A1030] text-sm flex-shrink-0"></i>
                            <div class="w-full">
                                <span class="input-label">Concession Fare</span>
                                <select name="fare_type" id="modal-fare-type" onchange="recalculateModalPrice()" class="cursor-pointer">
                                    <option value="regular">Standard Fare</option>
                                    <option value="student">Student (15% OFF)</option>
                                    <option value="senior_citizen">Senior Citizen (10% OFF)</option>
                                    <option value="armed_forces">Armed Forces (20% OFF)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Interactive Seat Picker Accordion / Section -->
                    <div class="p-3.5 rounded-xl border border-[#E8E2D9] bg-[#F8F6F2]">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <i class="bi bi-grid-3x3 text-[#2D0A1E]"></i>
                                <div>
                                    <span class="text-[9px] font-bold uppercase tracking-wider text-[#64585E] block">Seat Selection</span>
                                    <span class="text-xs font-bold text-[#1E1118]" id="modal-selected-seat-label">Automatic Assignment (Complimentary)</span>
                                </div>
                            </div>
                            <button type="button" onclick="toggleModalSeatMap()" class="px-3 py-1.5 rounded-lg bg-white border border-[#E8E2D9] text-[#2D0A1E] hover:border-[#2D0A1E] text-[11px] font-bold uppercase tracking-wider transition">
                                <i class="bi bi-diagram-3 mr-1"></i> <span id="btn-toggle-seat-label">Pick Seat</span>
                            </button>
                        </div>

                        <!-- Mini Aircraft Seat Grid (Hidden by default, expandable) -->
                        <div id="modal-seat-map-wrapper" class="hidden mt-3 pt-3 border-t border-[#E8E2D9]">
                            <div class="text-center mb-2">
                                <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-[#A3989E]">▲ FRONT OF AIRCRAFT / COCKPIT ▲</span>
                            </div>
                            <div class="flex items-center justify-center gap-4 text-[9px] text-[#64585E] font-medium mb-2.5">
                                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-white border border-[#E8E2D9] inline-block"></span> Available</span>
                                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-[#2D0A1E] border border-[#D4AF37] inline-block"></span> Selected</span>
                                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-rose-100 border border-rose-200 inline-block"></span> Occupied</span>
                            </div>
                            
                            <!-- Dynamic Seat Grid Container -->
                            <div id="modal-seat-grid" class="max-h-48 overflow-y-auto p-2 bg-white rounded-xl border border-[#E8E2D9] space-y-1.5">
                                <p class="text-center text-xs text-[#64585E] py-4">Loading real-time aircraft seat map...</p>
                            </div>
                            <p class="text-[9px] text-[#64585E] text-center mt-2 italic">Click any available seat above to assign your preferred place.</p>
                        </div>
                    </div>

                    <!-- 3. Add-ons: Meal Preference & Extra Baggage -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="input-field">
                            <i class="bi bi-egg-fried text-[#4A1030] text-sm flex-shrink-0"></i>
                            <div class="w-full">
                                <span class="input-label">Complimentary Meal Preference</span>
                                <select name="meal_preference" id="modal-meal-preference" class="cursor-pointer">
                                    <option value="Standard">FlyEase Signature Gourmet Meal (Standard)</option>
                                    <option value="AVML">Vegetarian Hindu Meal (AVML)</option>
                                    <option value="NVML">Non-Vegetarian Meal (NVML)</option>
                                    <option value="VJML">Jain Vegetarian Meal (VJML)</option>
                                    <option value="DBML">Diabetic / Low Calorie Meal (DBML)</option>
                                    <option value="MOML">Moslem / Halal Meal (MOML)</option>
                                </select>
                            </div>
                        </div>
                        <div class="input-field">
                            <i class="bi bi-briefcase text-[#4A1030] text-sm flex-shrink-0"></i>
                            <div class="w-full">
                                <span class="input-label">Pre-book Extra Baggage</span>
                                <select name="extra_baggage" id="modal-extra-baggage" onchange="recalculateModalPrice()" class="cursor-pointer">
                                    <option value="0kg">Standard Included Allowance (+0kg) - ₹0</option>
                                    <option value="5kg">+5 kg Additional Check-in (+₹1,200)</option>
                                    <option value="10kg">+10 kg Additional Check-in (+₹2,200)</option>
                                    <option value="15kg">+15 kg Additional Check-in (+₹3,200)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- 4. Payment Method -->
                    <div class="input-field">
                        <i class="bi bi-credit-card text-[#4A1030] text-sm flex-shrink-0"></i>
                        <div class="w-full">
                            <span class="input-label">Payment Method</span>
                            <select name="payment_method" id="modal-payment-method" class="cursor-pointer">
                                @auth
                                    <option value="Wallet Credits">FlyEase Wallet Credits (Balance: ₹{{ number_format(auth()->user()->credits ?? 0, 0) }})</option>
                                @endauth
                                <option value="Card" {{ auth()->guest() ? 'selected' : '' }}>Credit / Debit Card (Visa, MasterCard, RuPay)</option>
                                <option value="UPI">Instant UPI (GPay, PhonePe, Paytm, BHIM)</option>
                                <option value="Net Banking">Net Banking (HDFC, ICICI, SBI, Axis)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Promo Code input -->
                    <div class="flex gap-2">
                        <div class="input-field flex-1">
                            <i class="bi bi-tag text-[#C59B27] text-sm flex-shrink-0"></i>
                            <div class="w-full">
                                <span class="input-label">Coupon Code</span>
                                <input type="text" name="promo_code" id="modal-promo-code" placeholder="Optional coupon code" class="uppercase font-mono">
                            </div>
                        </div>
                        <button type="button" onclick="applyModalPromo()" class="px-5 py-2.5 rounded-xl bg-[#2D0A1E] text-white text-xs font-bold uppercase tracking-wider hover:bg-[#4A1030] transition-all cursor-pointer">
                            Apply
                        </button>
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5 pt-1">
                        <span class="text-[8px] font-bold text-[#64585E] uppercase">Coupons:</span>
                        <button type="button" onclick="setModalPromo('FLYEASE500')" class="px-2 py-0.5 rounded bg-[#F8F6F2] hover:bg-[#E8E2D9] text-[9px] font-mono text-[#2D0A1E] border border-[#E8E2D9]">FLYEASE500</button>
                        <button type="button" onclick="setModalPromo('STUDENT15')" class="px-2 py-0.5 rounded bg-[#F8F6F2] hover:bg-[#E8E2D9] text-[9px] font-mono text-[#2D0A1E] border border-[#E8E2D9]">STUDENT15</button>
                        <button type="button" onclick="setModalPromo('DEFENCE20')" class="px-2 py-0.5 rounded bg-[#F8F6F2] hover:bg-[#E8E2D9] text-[9px] font-mono text-[#2D0A1E] border border-[#E8E2D9]">DEFENCE20</button>
                    </div>
                </div>

                <!-- Price Summary -->
                <div class="p-4 rounded-xl bg-[#F8F6F2] border border-[#E8E2D9] mb-5 flex items-center justify-between">
                    <div>
                        <span class="text-[9px] font-bold uppercase tracking-wider text-[#64585E]">Payable Total</span>
                        <p class="text-xs text-[#64585E]" id="modal-price-breakdown">Base: ₹4,500</p>
                    </div>
                    <div class="text-right">
                        <span class="text-2xl font-bold text-[#1E1118]" id="modal-final-price">₹4,500</span>
                        <span class="block text-[8px] text-[#A3989E] font-medium">Inclusive of all airport taxes &amp; fees</span>
                    </div>
                </div>

                <!-- Primary Submit CTA: Imperial Crimson (#DA291C) -->
                <button type="submit" id="btn-modal-submit" class="w-full py-3.5 rounded-xl btn-crimson text-xs uppercase tracking-wider shadow-lg flex items-center justify-center gap-2 cursor-pointer">
                    <i class="bi bi-check2-circle text-base"></i>
                    <span id="btn-modal-submit-text">Confirm Booking &amp; Issue PNR</span>
                </button>
            </form>
        </div>

        <!-- Success Screen -->
        <div id="modal-success-content" class="hidden text-center py-4">
            <div class="w-16 h-16 rounded-2xl bg-[#2D0A1E] text-[#D4AF37] flex items-center justify-center text-3xl mx-auto mb-4 shadow">
                <i class="bi bi-check2"></i>
            </div>
            <span class="text-[9px] font-bold uppercase tracking-[0.25em] text-[#C59B27]">Reservation Confirmed</span>
            <h3 class="text-2xl font-bold text-[#1E1118] font-serif-luxury mt-1 mb-2">Voyage Successfully Booked</h3>
            <p class="text-xs text-[#64585E] mb-5" id="success-passenger-msg">Ticket confirmed for passenger.</p>

            <!-- PNR Box -->
            <div class="p-5 rounded-xl bg-[#F8F6F2] border border-[#E8E2D9] max-w-sm mx-auto mb-6">
                <span class="text-[9px] font-bold uppercase tracking-wider text-[#64585E] block mb-1">Your Booking Reference (PNR)</span>
                <span class="text-3xl font-mono font-bold text-[#2D0A1E] tracking-wider block" id="success-pnr-display">FLY-XXXXXX</span>
                <div class="flex items-center justify-center gap-4 mt-3 pt-3 border-t border-[#E8E2D9] text-xs text-[#64585E]">
                    <span>Seat: <strong class="text-[#1E1118]" id="success-seat-display">12A</strong></span>
                    <span>•</span>
                    <span id="success-flight-display">FE-101</span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="#" id="success-eticket-link" class="btn-crimson w-full sm:w-auto px-6 py-2.5 rounded-xl text-xs uppercase tracking-wider shadow-md">
                    <i class="bi bi-ticket-perforated-fill mr-1"></i> View E-Ticket
                </a>
                <button type="button" onclick="goToWebCheckinFromSuccess()" class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-[#F8F6F2] hover:bg-[#E8E2D9] text-[#1E1118] border border-[#E8E2D9] font-bold text-xs uppercase tracking-wider transition-all cursor-pointer">
                    <i class="bi bi-qr-code mr-1"></i> Proceed to Web Check-In
                </button>
            </div>
        </div>
    </div>
</div>

{{-- TOAST NOTIFICATION --}}
<div id="flyease-toast" class="fixed bottom-6 left-1/2 -translate-x-1/2 z-[10000] hidden px-5 py-3 rounded-xl bg-[#2D0A1E] border border-[#D4AF37]/40 text-white text-xs font-semibold shadow-2xl flex items-center gap-2.5 transition-all">
    <i id="flyease-toast-icon" class="bi bi-check-circle-fill text-[#D4AF37] text-base"></i>
    <span id="flyease-toast-msg">Notification message</span>
</div>

<script>
// ── CSRF Helper ──
function getCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
}

// ── Toast System ──
let toastTimer = null;
function showToast(message, isSuccess = true) {
    const toast = document.getElementById('flyease-toast');
    const msg = document.getElementById('flyease-toast-msg');
    const icon = document.getElementById('flyease-toast-icon');
    if (!toast || !msg) return;

    msg.textContent = message;
    if (isSuccess) {
        icon.className = 'bi bi-check-circle-fill text-[#D4AF37] text-base';
        toast.className = 'fixed bottom-6 left-1/2 -translate-x-1/2 z-[10000] px-5 py-3 rounded-xl bg-[#2D0A1E] border border-[#D4AF37]/40 text-white text-xs font-semibold shadow-2xl flex items-center gap-2.5 transition-all';
    } else {
        icon.className = 'bi bi-exclamation-circle-fill text-rose-400 text-base';
        toast.className = 'fixed bottom-6 left-1/2 -translate-x-1/2 z-[10000] px-5 py-3 rounded-xl bg-[#2D0A1E] border border-rose-500/40 text-white text-xs font-semibold shadow-2xl flex items-center gap-2.5 transition-all';
    }

    toast.classList.remove('hidden');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
        toast.classList.add('hidden');
    }, 4000);
}

// ── Tab Switching ──
function switchTab(name) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));

    const btn = document.getElementById('tab-' + name);
    const panel = document.getElementById('panel-' + name);
    if (btn) btn.classList.add('active');
    if (panel) panel.classList.add('active');
}

function openTab(name) {
    switchTab(name);
    const sec = document.getElementById('book');
    if (sec) sec.scrollIntoView({ behavior: 'smooth' });
}

function handleNavClick(e, tab, href) {
    if (tab) {
        e.preventDefault();
        openTab(tab);
    }
}

// ── Trip Type Switching (One Way, Round Trip, Multi City) ──
function switchTripType(type) {
    const retWrapper = document.getElementById('return-date-wrapper');
    const retInput = document.getElementById('standard-return-date');
    const datesGrid = document.getElementById('standard-dates-grid');
    const standardFields = document.getElementById('standard-flight-fields');
    const multiFields = document.getElementById('multi-city-fields');
    const rInput = document.getElementById('main-trip-' + type);
    if (rInput) rInput.checked = true;

    // Update pill buttons style
    ['oneway', 'roundtrip', 'multi'].forEach(t => {
        const btn = document.getElementById('main-pill-' + t);
        if (btn) {
            if (t === type) {
                btn.className = 'main-trip-pill px-4 py-2 rounded-lg text-xs font-bold transition-all bg-[#2D0A1E] text-white shadow-sm flex items-center gap-1.5 cursor-pointer';
            } else {
                btn.className = 'main-trip-pill px-4 py-2 rounded-lg text-xs font-bold transition-all text-[#181216] hover:bg-white flex items-center gap-1.5 cursor-pointer';
            }
        }
    });

    if (type === 'roundtrip') {
        if (standardFields) standardFields.classList.remove('hidden');
        if (multiFields) multiFields.classList.add('hidden');
        toggleMultiInputs(false);

        if (retWrapper) {
            retWrapper.classList.remove('hidden');
            if (retInput) retInput.required = true;
        }
        if (datesGrid) {
            datesGrid.className = 'grid grid-cols-1 sm:grid-cols-4 gap-3 mb-4';
        }
    } else if (type === 'multi') {
        if (standardFields) standardFields.classList.add('hidden');
        if (multiFields) multiFields.classList.remove('hidden');
        toggleMultiInputs(true);
    } else {
        // oneway
        if (standardFields) standardFields.classList.remove('hidden');
        if (multiFields) multiFields.classList.add('hidden');
        toggleMultiInputs(false);

        if (retWrapper) {
            retWrapper.classList.add('hidden');
            if (retInput) {
                retInput.required = false;
                retInput.value = '';
            }
        }
        if (datesGrid) {
            datesGrid.className = 'grid grid-cols-1 sm:grid-cols-3 gap-3 mb-4';
        }
    }
}

function toggleMultiInputs(enable) {
    document.querySelectorAll('.multi-origin-input, .multi-dest-input, .multi-date-input, #multi-passengers').forEach(input => {
        input.disabled = !enable;
        if (enable && input.classList.contains('multi-date-input')) {
            input.min = new Date().toISOString().split('T')[0];
        }
    });
}

function updateSegmentIndices() {
    const rows = document.querySelectorAll('#multi-city-segments .multi-city-row');
    const counter = document.getElementById('flight-count-indicator');
    const addBtn = document.getElementById('add-flight-btn');

    rows.forEach((row, idx) => {
        const text = row.querySelector('.flight-num-text');
        if (text) text.textContent = 'Flight ' + (idx + 1);
        const remBtn = row.querySelector('.remove-leg-btn');
        if (remBtn) {
            if (rows.length > 2) {
                remBtn.classList.remove('hidden');
                remBtn.classList.add('inline-flex');
            } else {
                remBtn.classList.add('hidden');
                remBtn.classList.remove('inline-flex');
            }
        }
    });

    if (counter) counter.textContent = rows.length + ' of 5 Flights';
    if (addBtn) addBtn.style.display = rows.length >= 5 ? 'none' : 'inline-flex';
}

function addFlightSegment() {
    const container = document.getElementById('multi-city-segments');
    if (!container) return;
    const current = container.querySelectorAll('.multi-city-row').length;
    if (current >= 5) {
        showToast('Maximum 5 flight sectors allowed.', false);
        return;
    }

    const nextIdx = current + 1;
    const today = new Date().toISOString().split('T')[0];
    const div = document.createElement('div');
    div.className = 'multi-city-row bg-[#FDFBF7] border border-[#E8E2D9] rounded-xl p-3.5 transition-all';
    div.innerHTML = `
        <div class="flex items-center justify-between mb-2">
            <span class="segment-badge flex items-center gap-1.5 text-xs font-bold text-[#4A1030]">
                <i class="bi bi-airplane-engines text-xs text-[#C59B27]"></i>
                <span class="flight-num-text">Flight ${nextIdx}</span>
            </span>
            <button type="button" class="remove-leg-btn inline-flex items-center gap-1 text-[10px] font-bold text-rose-600 hover:text-rose-800 px-2 py-0.5 rounded cursor-pointer" onclick="removeFlightSegment(this)">
                <i class="bi bi-trash3 text-xs"></i> <span>Remove</span>
            </button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-2.5">
            <div class="input-field">
                <i class="bi bi-geo-alt text-[#4A1030] text-sm flex-shrink-0"></i>
                <div class="w-full">
                    <span class="input-label">From</span>
                    <input type="text" name="multi_origin[]" placeholder="City or Airport" class="multi-origin-input" required>
                </div>
            </div>
            <div class="input-field">
                <i class="bi bi-geo-fill text-[#4A1030] text-sm flex-shrink-0"></i>
                <div class="w-full">
                    <span class="input-label">To</span>
                    <input type="text" name="multi_destination[]" placeholder="Destination" class="multi-dest-input" required>
                </div>
            </div>
            <div class="input-field">
                <i class="bi bi-calendar-event text-[#4A1030] text-sm flex-shrink-0"></i>
                <div class="w-full">
                    <span class="input-label">Departure</span>
                    <input type="date" name="multi_departure_date[]" min="${today}" class="multi-date-input cursor-pointer" required>
                </div>
            </div>
        </div>
    `;
    container.appendChild(div);
    updateSegmentIndices();
}

function removeFlightSegment(btn) {
    const row = btn.closest('.multi-city-row');
    if (row) {
        row.remove();
        updateSegmentIndices();
    }
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text == null ? '' : text;
    return div.innerHTML;
}

function swapCities() {
    const origin = document.getElementById('standard-origin');
    const dest = document.getElementById('dest-input');
    if (origin && dest) {
        const tmp = origin.value;
        origin.value = dest.value;
        dest.value = tmp;
    }
}

function selectDestination(dest) {
    const d = document.getElementById('dest-input');
    if (d) d.value = dest;
    openTab('book');
}

function selectDealRoute(route) {
    const parts = route.split('→').map(s => s.trim());
    const origin = document.getElementById('standard-origin');
    const dest = document.getElementById('dest-input');
    if (origin && parts[0]) origin.value = parts[0];
    if (dest && parts[1]) dest.value = parts[1];
    openTab('book');
    showToast('Applied deal route: ' + route);
}

function togglePromo() {
    const p = document.getElementById('promo-box');
    if (p) p.classList.toggle('hidden');
}

function applyPromoCodeMain() {
    const code = document.getElementById('main-promo-input');
    if (code && code.value.trim()) {
        showToast('Promo code applied: ' + code.value.trim().toUpperCase());
    } else {
        showToast('Please enter a valid coupon code.', false);
    }
}

// ── Check-in Lookup & Process ──
function setCheckinPnr(pnr) {
    const inp = document.getElementById('checkin-pnr-input');
    if (inp) {
        inp.value = pnr;
        submitCheckinLookup(null);
    }
}

async function submitCheckinLookup(e) {
    if (e && e.preventDefault) e.preventDefault();
    const pnrInput = document.getElementById('checkin-pnr-input');
    const container = document.getElementById('checkin-result-container');
    const btn = document.getElementById('btn-checkin-search');
    if (!pnrInput || !container) return;

    const pnr = pnrInput.value.trim().toUpperCase();
    if (!pnr) {
        showToast('Please enter a PNR number.', false);
        return;
    }

    if (btn) btn.innerHTML = '<i class="bi bi-hourglass-split animate-spin"></i> Checking...';
    container.classList.remove('hidden');
    container.innerHTML = '<div class="text-center py-6 text-[#64585E] text-xs"><i class="bi bi-arrow-repeat animate-spin text-lg block mb-2 text-[#C59B27]"></i>Looking up reservation ' + escapeHtml(pnr) + '...</div>';

    try {
        const res = await fetch('/checkin/lookup?pnr=' + encodeURIComponent(pnr), {
            headers: { 'Accept': 'application/json' }
        });
        const data = await res.json();
        if (btn) btn.innerHTML = '<i class="bi bi-check-circle-fill mr-1"></i> Retrieve &amp; Check-In';

        if (!data.success) {
            container.innerHTML = `
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-center">
                    <i class="bi bi-exclamation-circle text-rose-600 text-xl block mb-1.5"></i>
                    <p class="text-xs font-bold text-rose-800 uppercase">${escapeHtml(data.message || 'No reservation found.')}</p>
                    <p class="text-[10px] text-[#64585E] mt-1">Try demo references: <strong>FLY-A1B2C3</strong> or <strong>FLY-DEMO99</strong></p>
                </div>
            `;
            return;
        }

        const b = data.booking;
        const isCheckedIn = ((b.checkin_status || '').toLowerCase().replace('-', ' ') === 'checked in');

        container.innerHTML = `
            <div class="space-y-4">
                <div class="flex items-center justify-between border-b border-[#E8E2D9] pb-3">
                    <div>
                        <span class="text-[8px] font-bold uppercase tracking-wider text-[#C59B27]">Booking Reference</span>
                        <h4 class="text-xl font-mono font-bold text-[#2D0A1E]">${escapeHtml(b.pnr)}</h4>
                    </div>
                    <div class="text-right">
                        <span id="checkin-badge-${escapeHtml(b.pnr)}" class="px-3 py-1 rounded-lg text-[9px] font-bold uppercase tracking-wider ${isCheckedIn ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200'}">
                            ${escapeHtml(b.checkin_status)}
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                    <div>
                        <span class="text-[8px] uppercase tracking-wider text-[#64585E] block">Passenger</span>
                        <p class="font-bold text-[#1E1118]">${escapeHtml(b.passenger_name)}</p>
                    </div>
                    <div>
                        <span class="text-[8px] uppercase tracking-wider text-[#64585E] block">Flight / Carrier</span>
                        <p class="font-bold text-[#1E1118]">${escapeHtml(b.flight_number)} (${escapeHtml(b.airline)})</p>
                    </div>
                    <div>
                        <span class="text-[8px] uppercase tracking-wider text-[#64585E] block">Assigned Seat</span>
                        <p class="font-bold text-[#2D0A1E]">${escapeHtml(b.seat_number)} · ${escapeHtml(b.class)}</p>
                    </div>
                    <div>
                        <span class="text-[8px] uppercase tracking-wider text-[#64585E] block">Departure</span>
                        <p class="font-bold text-[#4A1030]">${escapeHtml(b.departure_time)}</p>
                    </div>
                </div>

                <div class="pt-3 border-t border-[#E8E2D9] flex items-center justify-between">
                    <span class="text-xs text-[#64585E]">${escapeHtml(b.origin)} → ${escapeHtml(b.destination)}</span>
                    <button type="button" id="btn-do-checkin-${escapeHtml(b.pnr)}" onclick="performCheckinProcess('${escapeHtml(b.pnr)}')" class="btn-crimson px-5 py-2 rounded-xl text-xs uppercase tracking-wider shadow-sm cursor-pointer ${isCheckedIn ? 'opacity-50 cursor-not-allowed' : ''}" ${isCheckedIn ? 'disabled' : ''}>
                        ${isCheckedIn ? '✓ Check-in Complete' : 'Confirm Check-in'}
                    </button>
                </div>
            </div>
        `;
    } catch (err) {
        if (btn) btn.innerHTML = '<i class="bi bi-check-circle-fill mr-1"></i> Retrieve &amp; Check-In';
        showToast('Error retrieving reservation data.', false);
    }
}

async function performCheckinProcess(pnr) {
    const btn = document.getElementById('btn-do-checkin-' + pnr);
    const badge = document.getElementById('checkin-badge-' + pnr);
    if (btn) btn.textContent = 'Processing...';

    try {
        const res = await fetch('/checkin/process', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken(),
                'Accept': 'application/json'
            },
            body: JSON.stringify({ pnr: pnr })
        });
        const data = await res.json();
        if (data.success) {
            if (btn) {
                btn.textContent = '✓ Check-in Complete';
                btn.disabled = true;
                btn.classList.add('opacity-50');
            }
            if (badge) {
                badge.textContent = 'Checked-in';
                badge.className = 'px-3 py-1 rounded-lg text-[9px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-200';
            }
            showToast('Web check-in confirmed for PNR: ' + pnr);
        } else {
            showToast(data.message || 'Check-in failed.', false);
            if (btn) btn.textContent = 'Confirm Check-in';
        }
    } catch (err) {
        showToast('Network error during check-in.', false);
        if (btn) btn.textContent = 'Confirm Check-in';
    }
}

// ── Flight Status Lookup ──
function setStatusFlight(code) {
    const inp = document.getElementById('status-flight-input');
    if (inp) {
        inp.value = code;
        submitStatusLookup(null);
    }
}

async function submitStatusLookup(e) {
    if (e && e.preventDefault) e.preventDefault();
    const flightInput = document.getElementById('status-flight-input');
    const container = document.getElementById('status-result-container');
    const btn = document.getElementById('btn-status-search');
    if (!flightInput || !container) return;

    const query = flightInput.value.trim().toUpperCase();
    if (!query) {
        showToast('Please enter a flight number or city.', false);
        return;
    }

    if (btn) btn.innerHTML = '<i class="bi bi-hourglass-split animate-spin"></i> Tracking...';
    container.classList.remove('hidden');
    container.innerHTML = '<div class="text-center py-6 text-[#64585E] text-xs"><i class="bi bi-arrow-repeat animate-spin text-lg block mb-2 text-[#C59B27]"></i>Fetching live radar for ' + escapeHtml(query) + '...</div>';

    try {
        const res = await fetch('/status/lookup?flight_number=' + encodeURIComponent(query), {
            headers: { 'Accept': 'application/json' }
        });
        const data = await res.json();
        if (btn) btn.innerHTML = '<i class="bi bi-search mr-1"></i> Track Flight';

        if (!data.success) {
            container.innerHTML = `
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-center">
                    <i class="bi bi-exclamation-circle text-rose-600 text-xl block mb-1.5"></i>
                    <p class="text-xs font-bold text-rose-800 uppercase">${escapeHtml(data.message || 'Flight service not found.')}</p>
                    <p class="text-[10px] text-[#64585E] mt-1">Try: <strong>FE-101</strong>, <strong>FE-204</strong>, or <strong>FE-305</strong></p>
                </div>
            `;
            return;
        }

        const f = data.flight;
        container.innerHTML = `
            <div class="space-y-4">
                <div class="flex items-center justify-between border-b border-[#E8E2D9] pb-3">
                    <div>
                        <span class="text-[8px] font-bold uppercase tracking-wider text-[#4A1030]">${escapeHtml(f.airline)} • ${escapeHtml(f.aircraft)}</span>
                        <h4 class="text-xl font-bold text-[#1E1118] font-serif-luxury">${escapeHtml(f.flight_number)}</h4>
                    </div>
                    <div class="text-right">
                        <span class="px-2.5 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-200">
                            ${escapeHtml(f.delay_status)}
                        </span>
                        <span class="block text-[8px] text-[#64585E] uppercase mt-0.5">Status: ${escapeHtml(f.status)}</span>
                    </div>
                </div>

                <div class="flex items-center justify-between gap-4 p-4 rounded-xl bg-white border border-[#E8E2D9]">
                    <div class="text-left">
                        <p class="text-xl font-bold text-[#1E1118] font-serif-luxury">${escapeHtml(f.origin_code)}</p>
                        <p class="text-[10px] text-[#64585E]">${escapeHtml(f.origin_city)}</p>
                        <p class="text-xs font-bold text-[#4A1030] mt-1">${escapeHtml(f.departure_time)}</p>
                    </div>
                    <div class="flex-1 text-center">
                        <p class="text-[8px] font-bold uppercase text-[#64585E] mb-1">${escapeHtml(f.duration)}</p>
                        <div class="relative flex items-center justify-center my-1">
                            <div class="w-full h-px bg-[#E8E2D9]"></div>
                            <i class="bi bi-airplane-fill text-[#C59B27] text-xs absolute"></i>
                        </div>
                        <p class="text-[8px] font-bold text-[#A3989E]">Gate ${escapeHtml(f.gate)} · Terminal ${escapeHtml(f.terminal)}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xl font-bold text-[#1E1118] font-serif-luxury">${escapeHtml(f.dest_code)}</p>
                        <p class="text-[10px] text-[#64585E]">${escapeHtml(f.dest_city)}</p>
                        <p class="text-xs font-bold text-[#4A1030] mt-1">${escapeHtml(f.arrival_time)}</p>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs text-[#64585E] pt-1">
                    <span><i class="bi bi-broadcast text-[#C59B27] mr-1"></i> Radar Active</span>
                    <button type="button" onclick="openQuickBookModal(${f.id}, '${escapeHtml(f.flight_number)}', '${escapeHtml(f.origin_city)}', '${escapeHtml(f.dest_city)}', ${f.price || 3999}, '${escapeHtml(f.departure_time)}', '${escapeHtml(f.airline)}')" class="text-[#2D0A1E] hover:text-[#DA291C] font-bold text-xs uppercase tracking-wider cursor-pointer">
                        Book This Route →
                    </button>
                </div>
            </div>
        `;
    } catch (err) {
        if (btn) btn.innerHTML = '<i class="bi bi-search mr-1"></i> Track Flight';
        showToast('Error contacting flight status radar.', false);
    }
}

// ── Manage Booking Lookup ──
function setManagePnr(pnr) {
    const inp = document.getElementById('manage-pnr-input');
    if (inp) {
        inp.value = pnr;
        submitManageLookup(null);
    }
}

async function submitManageLookup(e) {
    if (e && e.preventDefault) e.preventDefault();
    const pnrInput = document.getElementById('manage-pnr-input');
    const container = document.getElementById('manage-result-container');
    const btn = document.getElementById('btn-manage-search');
    if (!pnrInput || !container) return;

    const pnr = pnrInput.value.trim().toUpperCase();
    if (!pnr) {
        showToast('Please enter a PNR number.', false);
        return;
    }

    if (btn) btn.innerHTML = '<i class="bi bi-hourglass-split animate-spin"></i> Retrieving...';
    container.classList.remove('hidden');
    container.innerHTML = '<div class="text-center py-6 text-[#64585E] text-xs"><i class="bi bi-arrow-repeat animate-spin text-lg block mb-2 text-[#C59B27]"></i>Looking up reservation ' + escapeHtml(pnr) + '...</div>';

    try {
        const res = await fetch('/manage/lookup?pnr=' + encodeURIComponent(pnr), {
            headers: { 'Accept': 'application/json' }
        });
        const data = await res.json();
        if (btn) btn.innerHTML = '<i class="bi bi-search mr-1"></i> Retrieve Reservation';

        if (!data.success) {
            container.innerHTML = `
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-center">
                    <i class="bi bi-exclamation-circle text-rose-600 text-xl block mb-1.5"></i>
                    <p class="text-xs font-bold text-rose-800 uppercase">${escapeHtml(data.message || 'Booking not found.')}</p>
                    <p class="text-[10px] text-[#64585E] mt-1">Try demo references: <strong>FLY-A1B2C3</strong> or <strong>FLY-DEMO99</strong></p>
                </div>
            `;
            return;
        }

        const b = data.booking;
        const isCancelled = (b.boarding_status === 'Cancelled');

        container.innerHTML = `
            <div class="space-y-4">
                <div class="flex items-center justify-between border-b border-[#E8E2D9] pb-3">
                    <div>
                        <span class="text-[8px] font-bold uppercase tracking-wider text-[#C59B27]">Reservation Record</span>
                        <h4 class="text-xl font-mono font-bold text-[#2D0A1E]">${escapeHtml(b.pnr)}</h4>
                    </div>
                    <div class="text-right">
                        <span id="manage-status-badge" class="px-3 py-1 rounded-lg text-[9px] font-bold uppercase tracking-wider ${isCancelled ? 'bg-rose-50 text-rose-800 border border-rose-200' : 'bg-emerald-50 text-emerald-800 border border-emerald-200'}">
                            ${escapeHtml(b.boarding_status)}
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                    <div>
                        <span class="text-[8px] uppercase tracking-wider text-[#64585E] block">Passenger</span>
                        <p class="font-bold text-[#1E1118]">${escapeHtml(b.passenger_name)}</p>
                    </div>
                    <div>
                        <span class="text-[8px] uppercase tracking-wider text-[#64585E] block">Flight ID</span>
                        <p class="font-bold text-[#1E1118]">${escapeHtml(b.flight_number)}</p>
                    </div>
                    <div>
                        <span class="text-[8px] uppercase tracking-wider text-[#64585E] block">Seat / Class</span>
                        <p class="font-bold text-[#4A1030]">${escapeHtml(b.seat_number)} · ${escapeHtml(b.class)}</p>
                    </div>
                    <div>
                        <span class="text-[8px] uppercase tracking-wider text-[#64585E] block">Amount Paid</span>
                        <p class="font-bold text-[#1E1118]">₹${escapeHtml(b.price_paid)}</p>
                    </div>
                </div>

                <div class="p-3 rounded-xl bg-white border border-[#E8E2D9] text-xs flex justify-between items-center">
                    <div>
                        <span class="text-[8px] text-[#64585E] uppercase tracking-wider">Departure: </span>
                        <span class="font-bold text-[#1E1118]">${escapeHtml(b.origin)}</span>
                    </div>
                    <i class="bi bi-airplane text-[#C59B27]"></i>
                    <div class="text-right">
                        <span class="text-[8px] text-[#64585E] uppercase tracking-wider">Arrival: </span>
                        <span class="font-bold text-[#1E1118]">${escapeHtml(b.destination)}</span>
                    </div>
                </div>

                <div class="pt-3 border-t border-[#E8E2D9] flex flex-wrap items-center justify-between gap-3">
                    <a href="/booking/confirmation/${encodeURIComponent(b.pnr)}" class="text-[#2D0A1E] hover:text-[#DA291C] font-bold text-xs uppercase tracking-wider">
                        <i class="bi bi-file-earmark-pdf mr-1"></i> View Receipt
                    </a>
                    ${!isCancelled ? `
                        <button type="button" onclick="performManageCancel('${escapeHtml(b.pnr)}')" class="px-4 py-2 rounded-xl text-xs font-bold text-rose-700 bg-rose-50 border border-rose-200 hover:bg-rose-100 transition-all cursor-pointer">
                            Cancel Reservation
                        </button>
                    ` : ''}
                </div>
            </div>
        `;
    } catch (err) {
        if (btn) btn.innerHTML = '<i class="bi bi-search mr-1"></i> Retrieve Reservation';
        showToast('Error looking up reservation.', false);
    }
}

async function performManageCancel(pnr) {
    if (!confirm('Are you sure you wish to cancel booking ' + pnr + '? Credits will be refunded to your travel wallet.')) return;

    try {
        const res = await fetch('/manage/cancel', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken(),
                'Accept': 'application/json'
            },
            body: JSON.stringify({ pnr: pnr })
        });
        const data = await res.json();
        if (data.success) {
            showToast('Booking cancelled. ' + (data.refund_msg || 'Refund credited.'));
            submitManageLookup(null);
        } else {
            showToast(data.message || 'Cancellation could not be completed.', false);
        }
    } catch (err) {
        showToast('Network error during cancellation.', false);
    }
}

// ── Quick Book Modal Logic ──
const availableCouponsMap = @json($coupons->pluck('discount_percentage', 'code'));
let modalCurrentBasePrice = 0;
let modalDiscountPct = 0;
let modalCurrentTier = 'classic';
let lastBookedPnr = null;
let currentFlightSeatsData = null;
let modalSelectedSeat = null;

function selectModalFareTier(tier) {
    modalCurrentTier = (tier || 'classic').toLowerCase();
    const tierInput = document.getElementById('modal-fare-tier');
    if (tierInput) tierInput.value = modalCurrentTier;

    ['value', 'classic', 'flex'].forEach(t => {
        const card = document.getElementById('tier-card-' + t);
        if (!card) return;
        if (t === modalCurrentTier) {
            card.className = 'tier-card p-3 rounded-xl border-2 border-[#2D0A1E] bg-[#2D0A1E]/5 cursor-pointer transition-all relative';
        } else {
            card.className = 'tier-card p-3 rounded-xl border border-[#E8E2D9] bg-white hover:border-[#2D0A1E] cursor-pointer transition-all relative';
        }
    });

    recalculateModalPrice();
}

function toggleModalSeatMap() {
    const wrap = document.getElementById('modal-seat-map-wrapper');
    const btnLabel = document.getElementById('btn-toggle-seat-label');
    if (!wrap) return;
    if (wrap.classList.contains('hidden')) {
        wrap.classList.remove('hidden');
        if (btnLabel) btnLabel.textContent = 'Hide Map';
    } else {
        wrap.classList.add('hidden');
        if (btnLabel) btnLabel.textContent = 'Pick Seat';
    }
}

async function fetchAndRenderModalSeats(flightId) {
    const grid = document.getElementById('modal-seat-grid');
    if (!grid) return;
    
    modalSelectedSeat = null;
    const seatInput = document.getElementById('modal-seat-number');
    const seatLabel = document.getElementById('modal-selected-seat-label');
    if (seatInput) seatInput.value = '';
    if (seatLabel) seatLabel.textContent = 'Automatic Assignment (Complimentary)';

    if (!flightId) {
        grid.innerHTML = '<p class="text-center text-xs text-[#64585E] py-4">Seat map available upon flight scheduling.</p>';
        return;
    }

    grid.innerHTML = '<p class="text-center text-xs text-[#64585E] py-4"><i class="bi bi-arrow-repeat animate-spin mr-1"></i> Fetching live aircraft layout...</p>';

    try {
        const res = await fetch('/api/flight-seats/' + encodeURIComponent(flightId));
        const data = await res.json();
        currentFlightSeatsData = data;

        const occupied = new Set(data.occupied_seats || []);
        const totalCapacity = data.capacity || 60;
        const totalRows = Math.ceil(totalCapacity / 6);

        let html = '';
        for (let r = 1; r <= Math.min(totalRows, 15); r++) {
            html += `<div class="flex items-center justify-between gap-1 text-[10px] font-mono">`;
            html += `<span class="w-5 text-center text-[#A3989E] font-bold text-[9px]">${r}</span>`;
            
            // Left block (A, B, C)
            html += `<div class="flex gap-1">`;
            ['A', 'B', 'C'].forEach(col => {
                const seatCode = `${r}${col}`;
                const isOcc = occupied.has(seatCode);
                if (isOcc) {
                    html += `<button type="button" disabled title="Seat ${seatCode} (Occupied)" class="w-7 h-7 rounded border border-rose-200 bg-rose-50 text-rose-300 line-through cursor-not-allowed flex items-center justify-center font-bold text-[9px]">${col}</button>`;
                } else {
                    html += `<button type="button" onclick="selectModalSeat('${seatCode}')" id="modal-seat-btn-${seatCode}" title="Select Seat ${seatCode}" class="modal-seat-unit w-7 h-7 rounded border border-[#E8E2D9] bg-white hover:border-[#2D0A1E] text-[#1E1118] transition flex items-center justify-center font-bold text-[9px] cursor-pointer">${col}</button>`;
                }
            });
            html += `</div>`;

            // Aisle spacer
            html += `<span class="w-4 text-center text-[#C59B27] text-[8px] font-bold">|</span>`;

            // Right block (D, E, F)
            html += `<div class="flex gap-1">`;
            ['D', 'E', 'F'].forEach(col => {
                const seatCode = `${r}${col}`;
                const isOcc = occupied.has(seatCode);
                if (isOcc) {
                    html += `<button type="button" disabled title="Seat ${seatCode} (Occupied)" class="w-7 h-7 rounded border border-rose-200 bg-rose-50 text-rose-300 line-through cursor-not-allowed flex items-center justify-center font-bold text-[9px]">${col}</button>`;
                } else {
                    html += `<button type="button" onclick="selectModalSeat('${seatCode}')" id="modal-seat-btn-${seatCode}" title="Select Seat ${seatCode}" class="modal-seat-unit w-7 h-7 rounded border border-[#E8E2D9] bg-white hover:border-[#2D0A1E] text-[#1E1118] transition flex items-center justify-center font-bold text-[9px] cursor-pointer">${col}</button>`;
                }
            });
            html += `</div>`;
            html += `</div>`;
        }

        grid.innerHTML = html;
    } catch (err) {
        grid.innerHTML = '<p class="text-center text-xs text-[#64585E] py-4">Standard cabin seat assignment active.</p>';
    }
}

function selectModalSeat(seatCode) {
    modalSelectedSeat = seatCode;
    const seatInput = document.getElementById('modal-seat-number');
    const seatLabel = document.getElementById('modal-selected-seat-label');
    if (seatInput) seatInput.value = seatCode;
    if (seatLabel) {
        seatLabel.innerHTML = `<span class="text-[#2D0A1E] font-bold">Seat ${seatCode}</span> (Selected)`;
    }

    document.querySelectorAll('.modal-seat-unit').forEach(el => {
        el.classList.remove('bg-[#2D0A1E]', 'text-[#D4AF37]', 'border-[#D4AF37]', 'font-bold');
        el.classList.add('bg-white', 'text-[#1E1118]', 'border-[#E8E2D9]');
    });

    const activeBtn = document.getElementById('modal-seat-btn-' + seatCode);
    if (activeBtn) {
        activeBtn.classList.remove('bg-white', 'text-[#1E1118]', 'border-[#E8E2D9]');
        activeBtn.classList.add('bg-[#2D0A1E]', 'text-[#D4AF37]', 'border-[#D4AF37]', 'font-bold');
    }
    showToast(`Seat ${seatCode} selected.`);
}

function openQuickBookModal(flightId, flightNum, origin, dest, price, depTime, airline, initialTier = 'classic') {
    const modal = document.getElementById('quick-book-modal');
    if (!modal) return;

    modalCurrentBasePrice = parseFloat(price) || 3999;
    modalDiscountPct = 0;

    const cleanFlightNum = flightNum ? flightNum.replace(/^(QR|SQ|AI|6E|SG|EK|BA|LH)-?/i, 'FE-') : '';
    document.getElementById('modal-flight-id').value = flightId || '';
    document.getElementById('modal-flight-title').textContent = (cleanFlightNum ? 'Book Flight ' + cleanFlightNum : 'Instant Reservation');
    document.getElementById('modal-route-display').textContent = (origin || 'BOM') + ' → ' + (dest || 'DEL');
    document.getElementById('modal-time-display').textContent = depTime || 'Upcoming Service';
    document.getElementById('modal-promo-code').value = '';

    // Update tier prices display (Value 1.0x, Classic 1.25x, Flex 1.75x)
    const pVal = document.getElementById('tier-price-value');
    const pCla = document.getElementById('tier-price-classic');
    const pFle = document.getElementById('tier-price-flex');
    if (pVal) pVal.textContent = '₹' + Math.round(modalCurrentBasePrice).toLocaleString('en-IN');
    if (pCla) pCla.textContent = '₹' + Math.round(modalCurrentBasePrice * 1.25).toLocaleString('en-IN');
    if (pFle) pFle.textContent = '₹' + Math.round(modalCurrentBasePrice * 1.75).toLocaleString('en-IN');

    selectModalFareTier(initialTier);

    // Fetch aircraft seat map
    fetchAndRenderModalSeats(flightId);

    // Reset seat map toggle to collapsed
    const wrap = document.getElementById('modal-seat-map-wrapper');
    const btnLabel = document.getElementById('btn-toggle-seat-label');
    if (wrap) wrap.classList.add('hidden');
    if (btnLabel) btnLabel.textContent = 'Pick Seat';

    document.getElementById('modal-form-content').classList.remove('hidden');
    document.getElementById('modal-success-content').classList.add('hidden');

    recalculateModalPrice();
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeQuickBookModal() {
    const modal = document.getElementById('quick-book-modal');
    if (modal) modal.classList.add('hidden');
    document.body.style.overflow = '';
}

function setModalPromo(code) {
    const inp = document.getElementById('modal-promo-code');
    if (inp) {
        inp.value = code;
        applyModalPromo();
    }
}

function applyModalPromo() {
    const code = document.getElementById('modal-promo-code').value.trim().toUpperCase();
    if (!code) {
        modalDiscountPct = 0;
        recalculateModalPrice();
        return;
    }
    const matchedKey = Object.keys(availableCouponsMap).find(k => k.toUpperCase() === code);
    if (matchedKey) {
        modalDiscountPct = parseFloat(availableCouponsMap[matchedKey]) || 0;
        showToast(`Promo code ${code} applied: ${modalDiscountPct}% discount`);
    } else {
        modalDiscountPct = 0;
        showToast(`Invalid or expired coupon code: ${code}`, false);
    }
    recalculateModalPrice();
}

function recalculateModalPrice() {
    const travelClass = document.getElementById('modal-travel-class') ? document.getElementById('modal-travel-class').value : 'Economy';
    const fareType = document.getElementById('modal-fare-type') ? document.getElementById('modal-fare-type').value : 'regular';
    const extraBaggage = document.getElementById('modal-extra-baggage') ? document.getElementById('modal-extra-baggage').value : '0kg';

    let classMultiplier = 1.0;
    if (travelClass === 'Business') classMultiplier = 1.8;
    if (travelClass === 'First Class') classMultiplier = 2.5;

    let tierMultiplier = 1.0;
    if (modalCurrentTier === 'classic') tierMultiplier = 1.25;
    if (modalCurrentTier === 'flex') tierMultiplier = 1.75;

    let baggageSurcharge = 0;
    if (extraBaggage === '5kg' || extraBaggage === '+5kg') baggageSurcharge = 1200;
    if (extraBaggage === '10kg' || extraBaggage === '+10kg') baggageSurcharge = 2200;
    if (extraBaggage === '15kg' || extraBaggage === '+15kg') baggageSurcharge = 3200;

    let fareDiscountPct = 0;
    if (fareType === 'student') fareDiscountPct = 15;
    if (fareType === 'senior_citizen') fareDiscountPct = 10;
    if (fareType === 'armed_forces') fareDiscountPct = 20;

    const totalDiscPct = Math.min(fareDiscountPct + modalDiscountPct, 50);
    const subtotal = (modalCurrentBasePrice * classMultiplier * tierMultiplier) + baggageSurcharge;
    const finalPrice = Math.max(500, Math.round(subtotal * (1 - (totalDiscPct / 100))));

    const finalEl = document.getElementById('modal-final-price');
    const breakEl = document.getElementById('modal-price-breakdown');
    if (finalEl) finalEl.textContent = '₹' + finalPrice.toLocaleString('en-IN');
    if (breakEl) {
        breakEl.textContent = 'Subtotal: ₹' + Math.round(subtotal).toLocaleString('en-IN') + (totalDiscPct > 0 ? ' (' + totalDiscPct + '% concession)' : '');
    }
}

async function submitQuickBooking(e) {
    e.preventDefault();
    const form = document.getElementById('quick-book-form');
    const btn = document.getElementById('btn-modal-submit');
    const btnText = document.getElementById('btn-modal-submit-text');
    if (!form) return;

    if (btn) btn.disabled = true;
    if (btnText) btnText.textContent = 'Issuing Reservation & PNR...';

    const formData = new FormData(form);

    try {
        const res = await fetch('/flights/quick-book', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': getCsrfToken(),
                'Accept': 'application/json'
            },
            body: formData
        });
        const data = await res.json();

        if (btn) btn.disabled = false;
        if (btnText) btnText.textContent = 'Confirm Booking & Issue PNR';

        if (data.success) {
            lastBookedPnr = data.pnr;

            document.getElementById('modal-form-content').classList.add('hidden');
            document.getElementById('modal-success-content').classList.remove('hidden');

            document.getElementById('success-pnr-display').textContent = data.pnr;
            document.getElementById('success-seat-display').textContent = data.seat_number || '14A';
            document.getElementById('success-flight-display').textContent = data.flight_number + ' • ' + (data.route || 'Confirmed');
            document.getElementById('success-passenger-msg').textContent = 'Ticket issued for ' + (data.passenger_name || 'Passenger') + '. Amount: ₹' + (data.price_paid || '0');

            const eticketLink = document.getElementById('success-eticket-link');
            if (eticketLink) {
                eticketLink.href = data.confirmation_url || ('/booking/confirmation/' + encodeURIComponent(data.pnr));
            }

            showToast('Flight booked successfully! PNR: ' + data.pnr);
        } else {
            showToast(data.message || 'Booking could not be completed.', false);
        }
    } catch (err) {
        if (btn) btn.disabled = false;
        if (btnText) btnText.textContent = 'Confirm Booking & Issue PNR';
        showToast('Communication error with booking server.', false);
    }
}

function goToWebCheckinFromSuccess() {
    closeQuickBookModal();
    if (lastBookedPnr) {
        openTab('checkin');
        setCheckinPnr(lastBookedPnr);
    } else {
        openTab('checkin');
    }
}

// ── Search Form AJAX Handler ──
async function handleFlightSearch(e) {
    e.preventDefault();
    const form = document.getElementById('search-flights-form');
    const searchBtn = document.getElementById('btn-search-flights');
    const btnLabel = document.getElementById('search-btn-label');
    const resultsSec = document.getElementById('dynamic-search-results-section');
    const cardsGrid = document.getElementById('search-cards-grid');
    const countBadge = document.getElementById('results-count');
    const summaryText = document.getElementById('search-summary-text');

    if (!form || !resultsSec || !cardsGrid) {
        form.submit();
        return;
    }

    if (searchBtn) searchBtn.disabled = true;
    if (btnLabel) btnLabel.textContent = 'Searching...';

    const formData = new FormData(form);
    const params = new URLSearchParams(formData);

    try {
        const res = await fetch('/flights/search?' + params.toString(), {
            headers: { 'Accept': 'application/json' }
        });
        const data = await res.json();

        if (searchBtn) searchBtn.disabled = false;
        if (btnLabel) btnLabel.textContent = 'Search Flights';

        if (data.success && data.flights) {
            resultsSec.classList.remove('hidden');
            if (countBadge) countBadge.textContent = data.count;

            const originVal = form.querySelector('[name="origin"]') ? form.querySelector('[name="origin"]').value : '';
            const destVal = form.querySelector('[name="destination"]') ? form.querySelector('[name="destination"]').value : '';
            if (summaryText) {
                summaryText.innerHTML = `Showing results for <strong class="text-[#1E1118]">${escapeHtml(originVal || 'All Origins')} → ${escapeHtml(destVal || 'All Destinations')}</strong>`;
            }

            if (data.flights.length === 0) {
                cardsGrid.innerHTML = `
                    <div class="col-span-full text-center py-12 bg-white rounded-2xl border border-[#E8E2D9]">
                        <i class="bi bi-airplane text-4xl text-[#A3989E] mb-2 block"></i>
                        <p class="font-bold text-sm text-[#1E1118]">No Flights Matched Your Exact Search</p>
                        <p class="text-xs text-[#64585E] mt-1">Showing all live network inventory below</p>
                    </div>
                `;
            } else {
                cardsGrid.innerHTML = data.flights.map(f => {
                    const price = f.discounted_price ? f.discounted_price : f.price;
                    const numPrice = Number(price);
                    const valuePrice = numPrice;
                    const classicPrice = Math.round(numPrice * 1.25);
                    const flexPrice = Math.round(numPrice * 1.75);

                    const depDate = new Date(f.departure_time);
                    const arrDate = new Date(f.arrival_time);
                    const depFormatted = depDate.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                    const arrFormatted = arrDate.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                    const diffMs = arrDate - depDate;
                    const diffHrs = Math.floor(diffMs / (1000 * 60 * 60));
                    const diffMins = Math.floor((diffMs % (1000 * 60 * 60)) / (1000 * 60));
                    const durationStr = `${diffHrs}h ${diffMins}m`;
                    const originCity = (f.departure_airport && f.departure_airport.city) ? f.departure_airport.city : 'Origin';
                    const originCode = (f.departure_airport && f.departure_airport.icao_code) ? f.departure_airport.icao_code : 'BOM';
                    const destCity = (f.arrival_airport && f.arrival_airport.city) ? f.arrival_airport.city : 'Destination';
                    const destCode = (f.arrival_airport && f.arrival_airport.icao_code) ? f.arrival_airport.icao_code : 'DEL';
                    let airline = (f.aircraft && f.aircraft.airline_name) ? f.aircraft.airline_name : 'FlyEase Premium';
                    if (!airline.startsWith('FlyEase')) {
                        airline = 'FlyEase Premium';
                    }
                    const flightNum = (f.flight_number || 'FE-101').replace(/^(QR|SQ|AI|6E|SG|EK|BA|LH)-?/i, 'FE-');

                    return `
                        <div class="luxury-white-card p-6 rounded-2xl flex flex-col justify-between">
                            <div>
                                <div class="flex justify-between items-center mb-4">
                                    <span class="text-[9px] font-bold text-[#4A1030] bg-[#2D0A1E]/8 px-2.5 py-1 rounded-full uppercase tracking-wider">
                                        ${escapeHtml(f.status || 'Scheduled')}
                                    </span>
                                    <span class="text-xs font-bold text-[#64585E]">${escapeHtml(airline)} • ${escapeHtml(flightNum)}</span>
                                </div>
                                <div class="flex items-center justify-between gap-4 mb-4">
                                    <div class="text-left">
                                        <p class="text-2xl font-bold uppercase tracking-tight text-[#1E1118] font-serif-luxury">${escapeHtml(originCode)}</p>
                                        <p class="text-[10px] text-[#64585E]">${escapeHtml(originCity)}</p>
                                        <p class="text-xs font-bold text-[#4A1030] mt-1">${depFormatted}</p>
                                    </div>
                                    <div class="flex-1 text-center">
                                        <p class="text-[8px] font-bold uppercase text-[#64585E] mb-1">${durationStr}</p>
                                        <div class="w-full h-px bg-[#E8E2D9] relative mb-1">
                                            <i class="bi bi-airplane-fill absolute -top-2 left-1/2 -translate-x-1/2 text-[#C59B27] text-xs"></i>
                                        </div>
                                        <p class="text-[8px] font-semibold text-[#A3989E] mt-1">Direct Non-Stop</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-2xl font-bold uppercase tracking-tight text-[#1E1118] font-serif-luxury">${escapeHtml(destCode)}</p>
                                        <p class="text-[10px] text-[#64585E]">${escapeHtml(destCity)}</p>
                                        <p class="text-xs font-bold text-[#4A1030] mt-1">${arrFormatted}</p>
                                    </div>
                                </div>

                                <!-- FlyEase Flexible Fare Tier Options -->
                                <div class="grid grid-cols-3 gap-1.5 p-2 bg-[#F8F6F2] rounded-xl border border-[#E8E2D9] mb-4 text-center">
                                    <div onclick="openQuickBookModal(${f.id}, '${escapeHtml(flightNum)}', '${escapeHtml(originCity)}', '${escapeHtml(destCity)}', ${numPrice}, '${depFormatted}', '${escapeHtml(airline)}', 'value')" class="p-1.5 bg-white rounded-lg border border-[#E8E2D9] hover:border-[#2D0A1E] cursor-pointer transition">
                                        <span class="block text-[8px] uppercase font-bold text-[#64585E]">Value</span>
                                        <span class="block text-[10px] font-bold text-[#1E1118]">₹${valuePrice.toLocaleString('en-IN')}</span>
                                    </div>
                                    <div onclick="openQuickBookModal(${f.id}, '${escapeHtml(flightNum)}', '${escapeHtml(originCity)}', '${escapeHtml(destCity)}', ${numPrice}, '${depFormatted}', '${escapeHtml(airline)}', 'classic')" class="p-1.5 bg-[#2D0A1E]/5 rounded-lg border border-[#2D0A1E]/30 hover:border-[#2D0A1E] cursor-pointer transition">
                                        <span class="block text-[8px] uppercase font-bold text-[#2D0A1E]">Classic</span>
                                        <span class="block text-[10px] font-bold text-[#2D0A1E]">₹${classicPrice.toLocaleString('en-IN')}</span>
                                    </div>
                                    <div onclick="openQuickBookModal(${f.id}, '${escapeHtml(flightNum)}', '${escapeHtml(originCity)}', '${escapeHtml(destCity)}', ${numPrice}, '${depFormatted}', '${escapeHtml(airline)}', 'flex')" class="p-1.5 bg-white rounded-lg border border-[#E8E2D9] hover:border-[#C59B27] cursor-pointer transition">
                                        <span class="block text-[8px] uppercase font-bold text-[#C59B27]">Flex</span>
                                        <span class="block text-[10px] font-bold text-[#1E1118]">₹${flexPrice.toLocaleString('en-IN')}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex justify-between items-center pt-3 border-t border-[#E8E2D9]">
                                <div>
                                    <p class="text-[9px] font-bold text-[#A3989E] uppercase tracking-wider">From</p>
                                    <p class="text-xl font-bold text-[#1E1118]">₹${numPrice.toLocaleString('en-IN')}</p>
                                </div>
                                <button type="button" onclick="openQuickBookModal(${f.id}, '${escapeHtml(flightNum)}', '${escapeHtml(originCity)}', '${escapeHtml(destCity)}', ${numPrice}, '${depFormatted}', '${escapeHtml(airline)}', 'classic')" class="btn-crimson px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider shadow-md cursor-pointer">
                                    Select &amp; Book
                                </button>
                            </div>
                        </div>
                    `;
                }).join('');
            }

            const flightsSec = document.getElementById('flights');
            if (flightsSec) flightsSec.scrollIntoView({ behavior: 'smooth' });
            showToast('Found ' + data.count + ' flights matching criteria.');
        } else {
            form.submit();
        }
    } catch (err) {
        if (searchBtn) searchBtn.disabled = false;
        if (btnLabel) btnLabel.textContent = 'Search Flights';
        form.submit();
    }
}

function clearSearchResults() {
    const resultsSec = document.getElementById('dynamic-search-results-section');
    if (resultsSec) resultsSec.classList.add('hidden');
    showToast('Search filters cleared.');
}

// ── DOM Initializations ──
document.addEventListener('DOMContentLoaded', () => {
    const today = new Date().toISOString().split('T')[0];
    const stdDep = document.getElementById('standard-departure-date');
    const stdRet = document.getElementById('standard-return-date');
    if (stdDep) {
        stdDep.min = today;
        stdDep.addEventListener('change', () => {
            if (stdRet) {
                stdRet.min = stdDep.value || today;
                if (stdRet.value && stdRet.value < stdDep.value) {
                    stdRet.value = stdDep.value;
                }
            }
        });
    }
    if (stdRet) {
        stdRet.min = today;
    }

    const stdPass = document.getElementById('standard-passengers');
    const multiPass = document.getElementById('multi-passengers');
    if (stdPass && multiPass) {
        stdPass.addEventListener('change', () => { multiPass.value = stdPass.value; });
        multiPass.addEventListener('change', () => { stdPass.value = multiPass.value; });
    }

    // Default to One Way
    switchTripType('oneway');
});

// ── Mobile Menu & Chat Fab ──
function toggleMobileMenu() {
    document.getElementById('mobile-overlay').classList.toggle('open');
    document.getElementById('mobile-drawer').classList.toggle('open');
    document.getElementById('hamburger-btn').classList.toggle('active');
    document.body.style.overflow = document.getElementById('mobile-drawer').classList.contains('open') ? 'hidden' : '';
}

function toggleChat() {
    const win = document.getElementById('chatWindow');
    const icon = document.getElementById('chatIcon');
    win.classList.toggle('open');
    icon.className = win.classList.contains('open') ? 'bi bi-x-lg text-2xl' : 'bi bi-chat-dots-fill text-2xl';
}

// ── Scroll Events ──
window.addEventListener('scroll', () => {
    const scrollTop = document.getElementById('scrollTopBtn');
    if (scrollTop) {
        if (window.scrollY > 400) {
            scrollTop.classList.add('visible');
        } else {
            scrollTop.classList.remove('visible');
        }
    }
});

// ── Counters Observer ──
const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const counters = entry.target.querySelectorAll('.stat-number');
            counters.forEach(counter => {
                const target = parseInt(counter.dataset.target);
                const suffix = counter.dataset.suffix || '';
                let current = 0;
                counter.textContent = '0' + suffix;
                const increment = Math.max(0.2, target / 50);
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    counter.textContent = Math.floor(current).toLocaleString() + suffix;
                }, 25);
            });
            counterObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.3 });
const statSection = document.querySelector('.stat-counter');
if (statSection) counterObserver.observe(statSection);

// ── Scroll Reveal ──
const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('revealed');
            revealObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
document.querySelectorAll('.scroll-reveal').forEach(el => revealObserver.observe(el));
</script>
</body>
</html>
