<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EMS Management Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8FAFC; color: #1E293B; }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="flex h-screen overflow-hidden bg-slate-50 text-slate-800">

    <!-- SIDEBAR -->
    <aside class="w-64 flex-shrink-0 bg-white border-r border-gray-200 flex flex-col transition-all duration-300 shadow-sm z-20 relative">
        <!-- Logo -->
        <div class="h-24 flex items-center gap-3 px-6 border-b border-gray-100">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-12 h-12 object-contain shrink-0 drop-shadow-sm">
            <div>
                <h1 class="text-lg font-bold text-navy leading-tight">EMS Management</h1>
            </div>
        </div>

        <!-- Menu -->
        <div class="flex-1 overflow-y-auto py-6 px-4 space-y-2">
            
            <p class="px-2 text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 mt-4">Main</p>
            <a href="/management/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->is('management/dashboard') ? 'bg-primary/10 text-primary font-semibold' : 'text-slate-500 hover:text-navy hover:bg-slate-50' }} transition">
                <span>📊</span> Overview
            </a>

            <p class="px-2 text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 mt-6">Modules</p>
            <a href="/management/ems-registrations" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->is('management/ems-registrations*') ? 'bg-primary/10 text-primary font-semibold' : 'text-slate-500 hover:text-navy hover:bg-slate-50' }} transition">
                <span>📝</span> Pendaftaran EMS
            </a>
            
            <a href="/management/appointments" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->is('management/appointments*') ? 'bg-primary/10 text-primary font-semibold' : 'text-slate-500 hover:text-navy hover:bg-slate-50' }} transition">
                <span>📅</span> Janji Temu Dokter
            </a>

            <a href="/management/pharmacy" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->is('management/pharmacy*') ? 'bg-primary/10 text-primary font-semibold' : 'text-slate-500 hover:text-navy hover:bg-slate-50' }} transition">
                <span>💊</span> Penjualan Obat
            </a>

            <a href="/management/feedback" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->is('management/feedback*') ? 'bg-primary/10 text-primary font-semibold' : 'text-slate-500 hover:text-navy hover:bg-slate-50' }} transition">
                <span>💬</span> Pesan & Kesan
            </a>

            <p class="px-2 text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 mt-6">Duty System</p>
            <a href="/management/duty" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->is('management/duty*') ? 'bg-primary/10 text-primary font-semibold' : 'text-slate-500 hover:text-navy hover:bg-slate-50' }} transition">
                <span>⏱️</span> Duty Tracking
            </a>

        </div>

        <!-- User Profile -->
        <div class="p-4 border-t border-gray-100 bg-slate-50/50">
            <div class="flex items-center gap-3 px-2 mb-4">
                <div class="w-10 h-10 rounded-full bg-primary/20 flex items-center justify-center text-primary font-bold shadow-sm">
                    {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-navy truncate">{{ Auth::user()->name ?? 'Administrator' }}</p>
                    <p class="text-xs text-slate-500 font-medium truncate">{{ ucfirst(str_replace('_', ' ', Auth::user()->role ?? 'Management')) }}</p>
                </div>
            </div>
            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl bg-red-50 text-red-600 hover:bg-red-100 transition text-sm font-bold">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 flex flex-col min-w-0 overflow-hidden bg-slate-50 relative">
        <!-- Abstract Background Elements (Like Beranda) -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-primary/5 rounded-full mix-blend-multiply filter blur-[128px] pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-blue-300/10 rounded-full mix-blend-multiply filter blur-[128px] pointer-events-none"></div>

        <!-- Topbar -->
        <header class="h-24 flex-shrink-0 flex items-center justify-between px-8 border-b border-gray-200 bg-white shadow-sm relative z-10">
            <div>
                <h2 class="text-2xl font-heading font-bold text-navy">@yield('title', 'Dashboard')</h2>
                <p class="text-sm text-slate-500 font-medium mt-1">@yield('subtitle', 'Welcome back to EMS Management')</p>
            </div>
            
            <div class="flex items-center gap-4">
                <a href="/" target="_blank" class="px-5 py-2.5 rounded-xl bg-white hover:bg-slate-50 border border-gray-200 shadow-sm transition text-sm font-semibold text-navy flex items-center gap-2">
                    <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    Lihat Website
                </a>
            </div>
        </header>

        <!-- Content Area -->
        <div class="flex-1 overflow-y-auto p-8 relative z-10">
            @if(session('success'))
                <div class="mb-6 px-6 py-4 bg-green-50 border border-green-200 text-green-700 rounded-2xl flex items-center gap-3 shadow-sm">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            @endif
            
            @yield('content')
        </div>

    </main>

</body>
</html>