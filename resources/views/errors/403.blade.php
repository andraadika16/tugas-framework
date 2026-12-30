<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Ditolak | SmartStock AI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-xl border border-slate-200 max-w-md w-full p-8 text-center space-y-4">
        <div class="w-14 h-14 mx-auto rounded-2xl bg-red-50 text-red-600 flex items-center justify-center font-black text-xl border border-red-100">
            403
        </div>
        <h1 class="text-xl font-black text-slate-900">Akses Tidak Diizinkan</h1>
        <p class="text-xs text-slate-500 leading-relaxed">
            {{ $exception->getMessage() ?: 'Maaf, peran akun Anda tidak memiliki hak akses untuk membuka halaman atau menjalankan tindakan ini.' }}
        </p>
        <div class="pt-2 flex items-center justify-center gap-2">
            <a href="{{ route('dashboard') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs px-5 py-2.5 rounded-xl shadow-md shadow-blue-500/20 transition">
                Kembali ke Dashboard
            </a>
        </div>
    </div>
</body>
</html>

