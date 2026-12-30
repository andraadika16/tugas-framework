<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - SmartStock AI (Laravel Framework)</title>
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
                    Daftarkan akun baru untuk mulai mengelola inventaris barang dan memanfaatkan prediksi stok otomatis.
                </p>
            </div>

            <div class="space-y-3 my-8">
                <div class="flex items-center gap-3 text-xs bg-white/10 p-3 rounded-xl">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span>Kontrol Akses Multi-Role (Admin, Staf, Owner)</span>
                </div>
                <div class="flex items-center gap-3 text-xs bg-white/10 p-3 rounded-xl">
                    <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                    <span>Rekomendasi Reorder Point (ROP) Otomatis</span>
                </div>
            </div>
        </div>

        <!-- Right Form -->
        <div class="p-8 md:p-10 flex flex-col justify-center">
            <h3 class="text-xl font-bold text-slate-900 mb-1">Buat Akun Baru</h3>
            <p class="text-xs text-slate-500 mb-5">Lengkapi data di bawah untuk mendaftar</p>

            @if(isset($errors) && $errors->any())
                <div class="mb-4 p-3 rounded-xl bg-red-50 text-red-700 text-xs">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Andra Pratama" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Peran Akun</label>
                        <select name="role" required class="w-full text-xs px-3 py-2.5 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="staff" {{ old('role') === 'staff' ? 'selected' : '' }}>Kasir / Staf</option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin Gudang</option>
                            <option value="owner" {{ old('role') === 'owner' ? 'selected' : '' }}>Owner</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">No. HP (Opsional)</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" placeholder="0812..." class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi</label>
                        <input type="password" name="password" placeholder="Min. 6 karakter" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Sandi</label>
                        <input type="password" name="password_confirmation" placeholder="Ulangi sandi" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-xl text-xs transition shadow-md shadow-blue-500/20">
                    Daftar Sekarang
                </button>
            </form>

            <div class="mt-5 text-center text-xs text-slate-600">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-blue-600 hover:underline font-bold">Masuk di sini</a>
            </div>
        </div>
    </div>

</body>
</html>

