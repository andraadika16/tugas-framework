@extends('layouts.app')

@section('title', 'Integrasi Desain Penpot')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 bg-rose-100 text-rose-700 text-xs px-2.5 py-0.5 rounded-full font-bold mb-1">
                <span>🎨 Penpot Open-Source UI/UX Workspace</span>
            </div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Integrasi Mockup &amp; Prototype Penpot</h2>
            <p class="text-xs text-slate-500">File rancangan antarmuka vektor resolusi tinggi siap pakai untuk workspace Penpot Anda</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="https://design.penpot.app" target="_blank" class="inline-flex items-center gap-2 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs px-4 py-2.5 rounded-xl shadow-md shadow-rose-500/20 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span>Buka Penpot (design.penpot.app) ↗</span>
            </a>
        </div>
    </div>

    <!-- Instruction Card -->
    <div class="bg-gradient-to-r from-rose-50 via-slate-50 to-indigo-50 border border-rose-200 rounded-3xl p-6 shadow-xs space-y-3">
        <div class="flex items-center justify-between">
            <h4 class="font-extrabold text-slate-900 text-sm flex items-center gap-2">
                <span>🔑</span> Status Akses Token Penpot:
            </h4>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Token Tersimpan di .env
            </span>
        </div>
        <p class="text-xs text-slate-600 leading-relaxed">
            Token autentikasi Penpot Anda telah tersimpan dengan aman di konfigurasi sistem (<code>.env</code>). Karena server cloud Penpot (<code>design.penpot.app</code>) dilindungi oleh sistem keamanan firewall Cloudflare untuk mencegah otomatisasi bot, cara resmi, tercepat, dan 100% berhasil untuk memasukkan desain ke akun Anda adalah dengan <b>Drag &amp; Drop langsung melalui browser</b>:
        </p>
        <ol class="list-decimal list-inside text-xs text-slate-700 space-y-1.5 leading-relaxed font-medium">
            <li>Buka situs <a href="https://design.penpot.app" target="_blank" class="font-bold text-rose-600 underline">https://design.penpot.app</a> di browser Anda (pastikan sudah login).</li>
            <li>Klik tombol <b>"New File"</b> untuk membuka kanvas desain baru.</li>
            <li>Buka folder komputer Anda: <code class="bg-white px-2 py-0.5 rounded text-rose-600 font-mono font-bold">d:\tugas framework new\penpot_assets\</code>.</li>
            <li><b>Tarik &amp; Lepaskan (*Drag and Drop*)</b> ke-5 file <code class="font-bold text-slate-900">.svg</code> di bawah ini sekaligus ke dalam kanvas Penpot.</li>
            <li>Penpot akan otomatis mengubah setiap file menjadi <b>Artboard mandiri dengan teks, tombol, grafik garis regresi, dan palet warna yang bisa Anda edit atau hubungkan garis *prototyping*-nya</b>.</li>
        </ol>
    </div>

    <!-- 5 Screens Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <!-- Screen 1 -->
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs flex flex-col justify-between">
            <div class="p-3 bg-slate-50 border-b border-slate-100 flex items-center justify-between text-xs">
                <span class="font-bold text-slate-800">01. Login Screen</span>
                <span class="text-[10px] text-slate-400 font-mono">1440 × 900 px</span>
            </div>
            <div class="p-3 bg-slate-100 flex items-center justify-center overflow-hidden">
                <img src="{{ asset('penpot_assets/01_Login_Screen.svg') }}" alt="Login Screen" class="w-full h-44 object-cover rounded-lg shadow-xs hover:scale-105 transition duration-300">
            </div>
            <div class="p-4 border-t border-slate-100 flex items-center justify-between">
                <span class="text-xs text-slate-500">Split modern login card</span>
                <a href="{{ asset('penpot_assets/01_Login_Screen.svg') }}" download class="bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold px-3 py-1.5 rounded-lg text-xs transition">
                    Unduh SVG ↓
                </a>
            </div>
        </div>

        <!-- Screen 2 -->
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs flex flex-col justify-between">
            <div class="p-3 bg-slate-50 border-b border-slate-100 flex items-center justify-between text-xs">
                <span class="font-bold text-slate-800">02. Executive Dashboard</span>
                <span class="text-[10px] text-slate-400 font-mono">1440 × 900 px</span>
            </div>
            <div class="p-3 bg-slate-100 flex items-center justify-center overflow-hidden">
                <img src="{{ asset('penpot_assets/02_Dashboard_Screen.svg') }}" alt="Dashboard Screen" class="w-full h-44 object-cover rounded-lg shadow-xs hover:scale-105 transition duration-300">
            </div>
            <div class="p-4 border-t border-slate-100 flex items-center justify-between">
                <span class="text-xs text-slate-500">KPI metrik &amp; early warning</span>
                <a href="{{ asset('penpot_assets/02_Dashboard_Screen.svg') }}" download class="bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold px-3 py-1.5 rounded-lg text-xs transition">
                    Unduh SVG ↓
                </a>
            </div>
        </div>

        <!-- Screen 3 -->
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs flex flex-col justify-between">
            <div class="p-3 bg-slate-50 border-b border-slate-100 flex items-center justify-between text-xs">
                <span class="font-bold text-slate-800">03. Master Data Barang</span>
                <span class="text-[10px] text-slate-400 font-mono">1440 × 900 px</span>
            </div>
            <div class="p-3 bg-slate-100 flex items-center justify-center overflow-hidden">
                <img src="{{ asset('penpot_assets/03_Master_Data_Screen.svg') }}" alt="Master Data Screen" class="w-full h-44 object-cover rounded-lg shadow-xs hover:scale-105 transition duration-300">
            </div>
            <div class="p-4 border-t border-slate-100 flex items-center justify-between">
                <span class="text-xs text-slate-500">Tabel katalog CRUD &amp; search</span>
                <a href="{{ asset('penpot_assets/03_Master_Data_Screen.svg') }}" download class="bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold px-3 py-1.5 rounded-lg text-xs transition">
                    Unduh SVG ↓
                </a>
            </div>
        </div>

        <!-- Screen 4 -->
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs flex flex-col justify-between">
            <div class="p-3 bg-slate-50 border-b border-slate-100 flex items-center justify-between text-xs">
                <span class="font-bold text-slate-800">04. Transaksi Keluar Masuk</span>
                <span class="text-[10px] text-slate-400 font-mono">1440 × 900 px</span>
            </div>
            <div class="p-3 bg-slate-100 flex items-center justify-center overflow-hidden">
                <img src="{{ asset('penpot_assets/04_Transaksi_Screen.svg') }}" alt="Transaksi Screen" class="w-full h-44 object-cover rounded-lg shadow-xs hover:scale-105 transition duration-300">
            </div>
            <div class="p-4 border-t border-slate-100 flex items-center justify-between">
                <span class="text-xs text-slate-500">Form mutasi &amp; ledger buku stok</span>
                <a href="{{ asset('penpot_assets/04_Transaksi_Screen.svg') }}" download class="bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold px-3 py-1.5 rounded-lg text-xs transition">
                    Unduh SVG ↓
                </a>
            </div>
        </div>

        <!-- Screen 5 -->
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs flex flex-col justify-between">
            <div class="p-3 bg-slate-50 border-b border-slate-100 flex items-center justify-between text-xs">
                <span class="font-bold text-slate-800">05. Prediksi Stok AI</span>
                <span class="text-[10px] text-slate-400 font-mono">1440 × 900 px</span>
            </div>
            <div class="p-3 bg-slate-100 flex items-center justify-center overflow-hidden">
                <img src="{{ asset('penpot_assets/05_Prediksi_AI_Screen.svg') }}" alt="Prediksi AI Screen" class="w-full h-44 object-cover rounded-lg shadow-xs hover:scale-105 transition duration-300">
            </div>
            <div class="p-4 border-t border-slate-100 flex items-center justify-between">
                <span class="text-xs text-slate-500">Least squares trendline &amp; ROP</span>
                <a href="{{ asset('penpot_assets/05_Prediksi_AI_Screen.svg') }}" download class="bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold px-3 py-1.5 rounded-lg text-xs transition">
                    Unduh SVG ↓
                </a>
            </div>
        </div>

        <!-- Embed / Project Link Card -->
        <div class="bg-gradient-to-br from-slate-900 to-indigo-950 text-white rounded-2xl p-6 shadow-xs flex flex-col justify-between">
            <div>
                <span class="bg-rose-500/20 text-rose-300 text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">
                    Sematkan Link Project
                </span>
                <h4 class="text-base font-bold mt-3 mb-2">Tautan Publik Penpot Anda</h4>
                <p class="text-xs text-slate-300 leading-relaxed mb-4">
                    Setelah mengimpor ke Penpot, Anda dapat membagikan tautan presentasi (*Share Link*) kepada dosen pengampu.
                </p>
            </div>
            <div class="space-y-2">
                <a href="{{ asset('ui_ux_prototype.html') }}" target="_blank" class="w-full block text-center bg-white text-slate-900 font-bold py-2.5 rounded-xl text-xs hover:bg-slate-100 transition shadow-xs">
                    Buka Live HTML Prototype ↗
                </a>
            </div>
        </div>

    </div>

</div>
@endsection

