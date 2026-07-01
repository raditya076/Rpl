<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-950 text-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-Recruitment') - Portal Karir Masa Depan</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Custom CSS styling for premium feel -->
    <style>
        body {
            font-family: 'Plus Jakarta Sans', 'Outfit', sans-serif;
            background-color: #020617; /* Slate-950 */
            background-image: linear-gradient(180deg, #090d16 0%, #020617 100%);
        }
        .glass-panel {
            background-color: #0b0f19; /* Solid dark color, ultra light for GPU rendering */
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .glow-button {
            position: relative;
            transition: all 0.3s ease;
        }
        .glow-button:hover {
            box-shadow: 0 0 20px rgba(99, 102, 241, 0.4);
            transform: translateY(-1px);
        }
    </style>
</head>
<body class="flex flex-col min-h-full">
    <!-- Header / Navbar -->
    <nav class="sticky top-0 z-50 glass-panel border-b border-slate-800/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="/" class="flex items-center space-x-2">
                        <div class="h-9 w-9 rounded-xl bg-gradient-to-tr from-indigo-500 via-purple-500 to-pink-500 flex items-center justify-center shadow-lg shadow-indigo-500/20">
                            <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <span class="text-xl font-bold tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-white via-slate-100 to-indigo-300">
                            E-Recruit
                        </span>
                    </a>
                </div>

                <!-- Nav Links -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="/" class="text-sm font-medium text-slate-300 hover:text-white transition-colors">
                        Cari Lowongan
                    </a>
                    @auth
                        @if(auth()->user()->isPelamar())
                            <a href="{{ route('applications.index') }}" class="text-sm font-medium text-slate-300 hover:text-white transition-colors">
                                Lamaran Saya
                            </a>
                        @endif
                        @if(auth()->user()->isHR())
                            <a href="{{ route('hr.dashboard') }}" class="text-sm font-medium text-indigo-400 hover:text-indigo-300 transition-colors">
                                Dashboard HRD
                            </a>
                        @endif
                    @endauth
                </div>

                <!-- User Profile / Auth State -->
                <div class="flex items-center space-x-4">
                    @auth
                        <div class="hidden sm:flex flex-col items-end text-right">
                            <span class="text-xs font-semibold text-slate-200">{{ auth()->user()->name }}</span>
                            <span class="text-[10px] px-1.5 py-0.5 rounded-md mt-0.5 font-bold uppercase tracking-wider {{ auth()->user()->isHR() ? 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20' : 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' }}">
                                {{ auth()->user()->role === 'hr' ? 'HRD' : 'Pelamar' }}
                            </span>
                        </div>

                        <!-- Logout Button -->
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="p-2 text-slate-400 hover:text-red-400 rounded-lg hover:bg-slate-800/50 transition-all" title="Keluar">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-slate-300 hover:text-white transition-all px-3 py-2 rounded-lg hover:bg-slate-800/30">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="glow-button text-sm font-semibold bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-4 py-2 rounded-xl shadow-md shadow-indigo-600/15">
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Alert Messages -->
    <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
        @if(session('success'))
            <div class="glass-panel border-emerald-500/30 bg-emerald-950/20 text-emerald-400 p-4 rounded-xl flex items-center space-x-3 shadow-lg">
                <svg class="h-5 w-5 flex-shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-sm font-medium">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="glass-panel border-red-500/30 bg-red-950/20 text-red-400 p-4 rounded-xl flex items-center space-x-3 shadow-lg">
                <svg class="h-5 w-5 flex-shrink-0 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-sm font-medium">{{ session('error') }}</span>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-grow py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-800/80 bg-slate-950/60 py-6 mt-12 text-center text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p>&copy; {{ date('Y') }} E-Recruit. Dibangun dengan Laravel & Tailwind CSS.</p>
        </div>
    </footer>
</body>
</html>
