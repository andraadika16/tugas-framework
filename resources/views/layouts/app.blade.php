<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SmartStock AI') - Inventaris & Prediksi Linear Regression</title>

    <!-- Tailwind CSS CDN & Fonts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .badge-safe { background-color: #ECFDF5; color: #059669; border: 1px solid #A7F3D0; }
        .badge-warning { background-color: #FFFBEB; color: #D97706; border: 1px solid #FDE68A; }
        .badge-danger { background-color: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; }
        @media print {
            header, aside, .no-print, form button, .print-hide { display: none !important; }
            body, main { background: #FFFFFF !important; padding: 0 !important; margin: 0 !important; }
            .shadow-xs, .shadow-md, .shadow-sm { box-shadow: none !important; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col antialiased">

    <!-- TOP HEADER -->
    <header class="bg-white border-b border-slate-200 px-4 sm:px-6 py-3 sticky top-0 z-40 shadow-xs flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <button id="mobile-menu-btn" class="md:hidden text-slate-500 hover:text-slate-800 p-1">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-600 flex items-center justify-center text-white shadow-md shadow-blue-500/20 font-black text-sm">
                    AI
                </div>
                <div>
                    <h1 class="font-extrabold text-slate-900 text-sm sm:text-base leading-tight">SmartStock AI</h1>
                    <p class="text-[10px] text-slate-400 font-medium">Inventaris & Peramalan Linear Regression</p>
                </div>
            </a>
        </div>

        <div class="flex items-center gap-3">
            <!-- Demo Role Indicator -->
            <div class="hidden sm:flex items-center gap-2 bg-slate-100 py-1 px-3 rounded-full border border-slate-200 text-xs">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <span class="text-slate-500">Peran:</span>
                <span class="font-bold text-slate-800 uppercase">{{ Auth::user()->role ?? 'Admin' }}</span>
            </div>

            <!-- User Menu & Logout -->
            <div class="flex items-center gap-2">
                <span class="text-xs font-semibold text-slate-700 hidden md:inline">{{ Auth::user()->name ?? 'User' }}</span>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-slate-100 hover:bg-red-50 hover:text-red-600 text-slate-600 p-2 rounded-xl text-xs font-semibold transition" title="Keluar">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <div class="flex-1 flex relative">
        <!-- MOBILE BACKDROP -->
        <div id="mobile-backdrop" onclick="toggleMobileSidebar(false)" class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-40 hidden md:hidden"></div>

        <!-- SIDEBAR -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 md:sticky md:top-[61px] md:h-[calc(100vh-61px)] w-64 bg-white border-r border-slate-200 flex-col justify-between hidden md:flex shrink-0 shadow-xl md:shadow-none">
            <div class="p-4 space-y-6">
                <div class="flex items-center justify-between md:hidden pb-3 border-b border-slate-100">
                    <span class="font-extrabold text-slate-900 text-sm">Navigasi Menu</span>
                    <button type="button" onclick="toggleMobileSidebar(false)" class="p-1.5 rounded-lg text-slate-500 hover:bg-slate-100" aria-label="Tutup menu">✕</button>
                </div>

                <div>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider px-3 mb-2">Menu Utama</p>
                    <nav class="space-y-1">
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            <span>Dashboard</span>
                        </a>

                        <a href="{{ route('products.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('products.*') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            <span>Master Data Barang</span>
                        </a>

                        @if(Auth::user()?->isAdmin() || Auth::user()?->isStaff())
                        <a href="{{ route('transactions.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('transactions.index') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                            <span>Mutasi Masuk & Keluar</span>
                        </a>
                        @endif

                        <a href="{{ route('transactions.ledger') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('transactions.ledger') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>Kartu Stok & Laporan</span>
                        </a>
                    </nav>
                </div>

                @if(Auth::user()?->isAdmin() || Auth::user()?->isOwner())
                <div>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider px-3 mb-2">Kecerdasan Buatan</p>
                    <nav class="space-y-1">
                        <a href="{{ route('predictions.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('predictions.*') ? 'bg-indigo-50 text-indigo-700 border-r-4 border-indigo-600' : 'text-indigo-600 hover:bg-indigo-50/60' }}">
                            <div class="flex items-center gap-3">
                                <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                <span>Prediksi Stok AI</span>
                            </div>
                            <span class="text-[9px] bg-indigo-100 text-indigo-700 px-1.5 py-0.5 rounded-full">Ŷ = a+bX</span>
                        </a>
                    </nav>
                </div>
                @endif
            </div>

            <!-- Footer Badge -->
            <div class="p-4 border-t border-slate-100">
                <div class="bg-gradient-to-br from-slate-900 to-indigo-950 text-white rounded-xl p-3.5 text-xs">
                    <p class="font-bold text-xs flex items-center gap-1.5 mb-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Least Squares Engine
                    </p>
                    <p class="text-slate-300 text-[11px] leading-relaxed">Prediksi tren deret waktu penjualan & estimasi Reorder Point.</p>
                </div>
            </div>
        </aside>

        <!-- MAIN CONTENT AREA -->
        <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
            <!-- Flash Alerts -->
            @if(session('success'))
                <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="font-bold">✓ Berhasil:</span>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">✕</button>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="font-bold">✕ Peringatan:</span>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700">✕</button>
                </div>
            @endif

            @if(isset($errors) && $errors->any())
                <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs">
                    <p class="font-bold mb-1">Terjadi kesalahan input:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        function toggleMobileSidebar(forceOpen) {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('mobile-backdrop');
            if (!sidebar || !backdrop) return;

            const isHidden = sidebar.classList.contains('hidden');
            const shouldOpen = typeof forceOpen === 'boolean' ? forceOpen : isHidden;

            if (shouldOpen) {
                sidebar.classList.remove('hidden');
                sidebar.classList.add('flex');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('hidden');
                sidebar.classList.remove('flex');
                backdrop.classList.add('hidden');
            }
        }

        document.getElementById('mobile-menu-btn')?.addEventListener('click', () => toggleMobileSidebar());
    </script>

    @yield('scripts')
</body>
</html>
