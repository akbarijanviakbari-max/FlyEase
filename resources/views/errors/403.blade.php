<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Restricted Airspace | FlyEase</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8F6F2;
            color: #1E1118;
        }
        .font-serif-luxury {
            font-family: 'Cinzel', serif;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">
    <div class="max-w-lg w-full bg-white rounded-3xl p-10 text-center shadow-[0_12px_40px_rgba(45,10,30,0.08)] border border-[#E8E2D9] relative overflow-hidden">
        <div class="mb-6 inline-flex w-20 h-20 rounded-2xl bg-[#2D0A1E] border border-[#D4AF37]/40 items-center justify-center text-[#D4AF37] shadow-lg">
            <i class="bi bi-shield-lock-fill text-4xl"></i>
        </div>

        <h1 class="font-serif-luxury text-[#2D0A1E] text-7xl font-bold tracking-tight mb-2">403</h1>
        <h2 class="text-sm font-bold uppercase tracking-[0.2em] text-[#DA291C] mb-4">Unauthorized Airspace</h2>
        
        <p class="text-sm text-[#64585E] mb-8 leading-relaxed">
            Your credentials do not permit entry into this restricted FlyEase module. Access has been halted by FlyEase Flight Security Control.
        </p>

        <div class="space-y-3">
            <a href="javascript:history.back()" class="block w-full text-center py-3.5 bg-[#2D0A1E] hover:bg-[#4A1030] text-white rounded-xl text-xs font-bold uppercase tracking-wider transition-all shadow-md">
                <i class="bi bi-arrow-left mr-2 text-[#D4AF37]"></i> Return to Previous Page
            </a>
            <a href="{{ route('home') }}" class="block w-full text-center py-3 bg-[#F8F6F2] hover:bg-[#E8E2D9] text-[#1E1118] border border-[#E8E2D9] rounded-xl text-xs font-bold uppercase tracking-wider transition-all">
                Go to Home Page
            </a>
            
            <p class="text-[10px] uppercase tracking-widest font-bold text-[#64585E] pt-4">
                Incident has been logged to command audit log
            </p>
        </div>
    </div>
</body>
</html>
