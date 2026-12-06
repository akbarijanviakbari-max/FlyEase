<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Flight Restricted</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-panel { 
            background: rgba(15, 23, 42, 0.85); 
            backdrop-filter: blur(20px); 
            border: 1px solid rgba(255, 255, 255, 0.08); 
        }
        .bg-ops { 
            background: linear-gradient(rgba(2, 6, 23, 0.95), rgba(2, 6, 23, 0.95)), 
            url('https://images.unsplash.com/photo-1542296332-2e4473faf563?q=80&w=2070'); 
            background-size: cover; background-position: center; background-attachment: fixed;
        }
    </style>
</head>
<body class="bg-ops min-h-screen text-slate-200 flex items-center justify-center p-6">
    <div class="glass-panel max-w-lg w-full rounded-[2.5rem] p-10 text-center shadow-2xl border border-white/5 relative overflow-hidden">
        <!-- Top alert detail -->
        <div class="absolute -right-16 -top-16 w-32 h-32 bg-rose-500/10 rounded-full blur-3xl"></div>
        <div class="absolute -left-16 -bottom-16 w-32 h-32 bg-cyan-500/10 rounded-full blur-3xl"></div>

        <div class="mb-8 relative inline-block">
            <div class="w-24 h-24 rounded-full bg-rose-500/10 border border-rose-500/20 flex items-center justify-center mx-auto text-rose-500 animate-pulse">
                <i class="bi bi-shield-lock-fill text-5xl"></i>
            </div>
            <div class="absolute -top-1 -right-1 bg-rose-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-[10px] font-bold">!</div>
        </div>

        <h1 class="text-white text-8xl font-black italic tracking-tighter mb-4">403</h1>
        <h2 class="text-xl font-bold uppercase tracking-widest text-slate-400 mb-6">Unauthorized Airspace</h2>
        
        <p class="text-sm text-slate-400 mb-10 leading-relaxed">
            Your credentials do not permit entry into this system module. Access to global administrative configurations has been halted by FlyEase Flight Security Control.
        </p>

        <div class="space-y-4">
            <a href="javascript:history.back()" class="block w-full text-center py-4 bg-white/5 border border-white/10 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-white/10 transition-all">
                <i class="bi bi-arrow-left mr-2"></i> Go Back
            </a>
            
            <p class="text-[9px] uppercase tracking-widest font-black text-rose-500 italic mt-6">
                INCIDENT HAS BEEN LOGGING TO COMMAND AUDIT LOG
            </p>
        </div>
    </div>
</body>
</html>
