<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - SmartStock AI (Laravel Framework)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden max-w-4xl w-full grid grid-cols-1 md:grid-cols-2">
        <!-- Left Banner -->
        <div class="bg-gradient-to-br from-blue-700 via-indigo-700 to-slate-900 text-white p-8 md:p-10 flex flex-col justify-between">
            <div>
                <div class="inline-flex items-center gap-2 bg-white/10 px-3 py-1 rounded-full text-xs font-semibold mb-6">
                    <span>⚡ Framework Laravel 12</span>
                    <span>•</span>
                    <span>AI Linear Regression</span>
                </div>
                <h2 class="text-3xl font-black mb-3 leading-tight">SmartStock AI</h2>
                <p class="text-sm text-blue-100 leading-relaxed">
                    Sistem Manajemen Inventaris Cerdas dengan modul peramalan kebutuhan stok barang berbasis algoritma Least Squares.
                </p>
            </div>

            <div class="space-y-3 my-8">
                <div class="flex items-center gap-3 text-xs bg-white/10 p-3 rounded-xl">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span>Mencegah kejadian Stockout & Overstock</span>
                </div>
                <div class="flex items-center gap-3 text-xs bg-white/10 p-3 rounded-xl">
                    <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                    <span>Rekomendasi Reorder Point (ROP) Otomatis</span>
                </div>
            </div>

            <div class="text-[11px] text-blue-200 border-t border-white/10 pt-4">
                Tugas Proyek UTS Pemrograman Framework — Universitas Pancasakti Tegal
            </div>
        </div>

        <!-- Right Form -->
        <div class="p-8 md:p-10 flex flex-col justify-center">
            <h3 class="text-xl font-bold text-slate-900 mb-1">Masuk ke Akun</h3>
            <p class="text-xs text-slate-500 mb-6">Silakan masuk menggunakan akun terdaftar</p>

            @if(session('info'))
                <div class="mb-4 p-3 rounded-xl bg-blue-50 text-blue-700 text-xs">
                    {{ session('info') }}
                </div>
            @endif

            @if(isset($errors) && $errors->any())
                <div class="mb-4 p-3 rounded-xl bg-red-50 text-red-700 text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email', 'admin@smartstock.local') }}" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi</label>
                    <input type="password" name="password" value="password" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="flex items-center gap-2 text-slate-600">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-xl text-xs transition shadow-md shadow-blue-500/20">
                    Masuk Sekarang
                </button>
            </form>

            <!-- Quick Demo Login Buttons -->
            <div class="mt-6 pt-6 border-t border-slate-200">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Login Cepat Simulasi Demo:</p>
                <div class="grid grid-cols-3 gap-2">
                    <a href="{{ route('login.quick', 'admin') }}" class="py-2 px-2 text-center bg-blue-50 hover:bg-blue-100 text-blue-700 font-semibold rounded-lg text-xs transition">
                        Admin Gudang
                    </a>
                    <a href="{{ route('login.quick', 'staff') }}" class="py-2 px-2 text-center bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg text-xs transition">
                        Kasir/Staf
                    </a>
                    <a href="{{ route('login.quick', 'owner') }}" class="py-2 px-2 text-center bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg text-xs transition">
                        Owner
                    </a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
