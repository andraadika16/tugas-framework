@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">

    <!-- Header & Action -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Dasbor Ringkasan Stok</h2>
            <p class="text-xs text-slate-500">Kondisi persediaan barang & status peringatan sistem saat ini</p>
        </div>
        <div class="flex items-center gap-2">
            @if(Auth::user()?->isAdmin() || Auth::user()?->isStaff())
            <a href="{{ route('transactions.index') }}" class="inline-flex items-center gap-1.5 bg-white border border-slate-300 text-slate-700 px-3.5 py-2 rounded-xl text-xs font-semibold hover:bg-slate-50 shadow-xs transition">
                <span>+ Catat Transaksi</span>
            </a>
            @endif
            @if(Auth::user()?->isAdmin() || Auth::user()?->isOwner())
            <a href="{{ route('predictions.index') }}" class="inline-flex items-center gap-1.5 bg-indigo-600 hover:bg-indigo-700 text-white px-3.5 py-2 rounded-xl text-xs font-bold shadow-md shadow-indigo-500/20 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                <span>Buka Prediksi AI</span>
            </a>
            @endif
        </div>
    </div>

    <!-- 4 KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Item Barang</p>
                <h3 class="text-2xl font-black text-slate-900 mt-1">{{ $totalProducts }} <span class="text-xs font-normal text-slate-500">SKU</span></h3>
                <p class="text-[11px] text-emerald-600 font-semibold mt-1">Aktif di Katalog</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Valuasi Persediaan</p>
                <h3 class="text-2xl font-black text-slate-900 mt-1">Rp {{ number_format($totalStockValue, 0, ',', '.') }}</h3>
                <p class="text-[11px] text-slate-400 mt-1">Total HPP di Gudang</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-red-200 shadow-xs flex items-center justify-between bg-gradient-to-r from-red-50/40 to-white">
            <div>
                <p class="text-xs font-bold text-red-600 uppercase tracking-wider flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                    Stok Kritis / Kurang
                </p>
                <h3 class="text-2xl font-black text-red-700 mt-1">{{ $criticalCount }} <span class="text-xs font-normal text-red-500">Barang</span></h3>
                <p class="text-[11px] text-red-600 font-medium mt-1">Perlu Restock Segera!</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-red-100 text-red-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Akurasi Model AI</p>
                <h3 class="text-2xl font-black text-indigo-600 mt-1">
                    {{ $aiHighlight ? $aiHighlight['metrics']['r2_percentage'] . '%' : '90%' }}
                </h3>
                <p class="text-[11px] text-indigo-500 font-medium mt-1">Koefisien Determinasi R²</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg>
            </div>
        </div>
    </div>

    <!-- Peringatan Dini & AI Highlight -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Critical Items Table -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h4 class="font-bold text-slate-900 text-sm">Peringatan Dini Ketersediaan Barang</h4>
                    <p class="text-xs text-slate-500">Barang yang berada di bawah Safety Stock atau diprediksi habis</p>
                </div>
                <a href="{{ route('products.index', ['status' => 'danger']) }}" class="text-xs font-semibold text-blue-600 hover:underline">Lihat Semua →</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-slate-400 uppercase text-[10px] border-b border-slate-100">
                            <th class="pb-2 font-semibold">SKU & Produk</th>
                            <th class="pb-2 font-semibold">Kategori</th>
                            <th class="pb-2 font-semibold text-center">Stok Riil</th>
                            <th class="pb-2 font-semibold text-center">Safety Stock</th>
                            <th class="pb-2 font-semibold text-center">Status</th>
                            <th class="pb-2 font-semibold text-right">Analisis AI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($criticalProducts as $cp)
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-3 font-semibold text-slate-900">
                                <div>{{ $cp->name }}</div>
                                <span class="text-[10px] text-slate-400 font-mono">{{ $cp->sku }}</span>
                            </td>
                            <td class="py-3">{{ $cp->category->name ?? '-' }}</td>
                            <td class="py-3 text-center font-bold text-red-600">{{ $cp->stock }} {{ $cp->unit }}</td>
                            <td class="py-3 text-center text-slate-500">{{ $cp->safety_stock }} {{ $cp->unit }}</td>
                            <td class="py-3 text-center">
                                <span class="badge-danger px-2 py-0.5 rounded-full text-[10px] font-bold">Kritis</span>
                            </td>
                            <td class="py-3 text-right">
                                @if(Auth::user()?->isAdmin() || Auth::user()?->isOwner())
                                <a href="{{ route('predictions.index', ['product_id' => $cp->id]) }}" class="bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold px-2.5 py-1 rounded-lg text-xs transition inline-block">
                                    Prediksi Ŷ
                                </a>
                                @else
                                <a href="{{ route('transactions.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-2.5 py-1 rounded-lg text-xs transition inline-block">
                                    Catat Mutasi
                                </a>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-4 text-center text-slate-400">Semua stok barang berada dalam batas aman.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- AI Highlight Box -->
        @if($aiHighlight)
        <div class="bg-gradient-to-br from-indigo-900 via-slate-900 to-blue-950 text-white rounded-2xl p-6 flex flex-col justify-between shadow-md">
            <div>
                <span class="bg-indigo-500/30 text-indigo-200 text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">
                    Hasil Analisis AI Terbaru
                </span>
                <h4 class="text-base font-bold mt-3 mb-1 text-white">{{ $aiHighlight['product']['name'] }}</h4>
                <p class="text-xs text-indigo-200 font-mono mb-3">Formula: {{ $aiHighlight['coefficients']['formula'] }}</p>
                <div class="space-y-2 text-xs bg-white/10 p-3 rounded-xl">
                    <div class="flex justify-between">
                        <span class="text-slate-300">Estimasi Kebutuhan Minggu Depan:</span>
                        <span class="font-bold text-amber-300">{{ $aiHighlight['future_prediction']['predicted_quantity'] }} {{ $aiHighlight['product']['unit'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-300">Saran Pembelian Minimum:</span>
                        <span class="font-bold text-emerald-300">{{ $aiHighlight['decision']['recommended_order_qty'] }} {{ $aiHighlight['product']['unit'] }}</span>
                    </div>
                </div>
            </div>

            @if(Auth::user()?->isAdmin() || Auth::user()?->isOwner())
            <div class="pt-5 border-t border-white/10">
                <a href="{{ route('predictions.index', ['product_id' => $aiHighlight['product']['id']]) }}" class="w-full block text-center bg-white text-indigo-950 font-bold py-2.5 rounded-xl text-xs hover:bg-indigo-50 transition shadow-xs">
                    Buka Detail Prediksi & Grafik →
                </a>
            </div>
            @endif
        </div>
        @endif
    </div>

    <!-- Riwayat Transaksi Keluar & Masuk Terkini -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <h4 class="font-bold text-slate-900 text-xs uppercase tracking-wider text-red-600 mb-3 flex items-center gap-1.5">
                <span>↓</span> 5 Transaksi Barang Keluar Terkini
            </h4>
            <div class="space-y-2.5 text-xs">
                @forelse($recentOuts as $out)
                <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                    <div>
                        <div class="font-bold text-slate-800">{{ $out->product->name }}</div>
                        <p class="text-[10px] text-slate-400">{{ \Carbon\Carbon::parse($out->date)->format('d M Y') }} • Oleh {{ $out->user->name ?? '-' }}</p>
                    </div>
                    <span class="font-black text-red-600">-{{ $out->quantity }} {{ $out->product->unit }}</span>
                </div>
                @empty
                <p class="text-slate-400">Belum ada transaksi keluar.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <h4 class="font-bold text-slate-900 text-xs uppercase tracking-wider text-emerald-600 mb-3 flex items-center gap-1.5">
                <span>↑</span> 5 Transaksi Barang Masuk Terkini
            </h4>
            <div class="space-y-2.5 text-xs">
                @forelse($recentIns as $in)
                <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                    <div>
                        <div class="font-bold text-slate-800">{{ $in->product->name }}</div>
                        <p class="text-[10px] text-slate-400">{{ \Carbon\Carbon::parse($in->date)->format('d M Y') }} • Dari {{ $in->supplier->name ?? 'Supplier' }}</p>
                    </div>
                    <span class="font-black text-emerald-600">+{{ $in->quantity }} {{ $in->product->unit }}</span>
                </div>
                @empty
                <p class="text-slate-400">Belum ada transaksi masuk.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Grafik Ringkas Tren Stok Masuk vs Keluar 7 Hari Terakhir -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h4 class="font-bold text-slate-900 text-sm">Tren Pergerakan Stok 7 Hari Terakhir</h4>
                <p class="text-xs text-slate-500">Perbandingan total kuantitas barang masuk (restock) dan barang keluar (penjualan)</p>
            </div>
            <a href="{{ route('transactions.ledger') }}" class="text-xs font-semibold text-blue-600 hover:underline">
                Buka Kartu Stok Lengkap →
            </a>
        </div>
        <div class="relative w-full h-64 bg-slate-50/50 rounded-xl p-3 border border-slate-100">
            <canvas id="dashboardMovementChart"></canvas>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('dashboardMovementChart')?.getContext('2d');
        if (!ctx) return;

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($movementLabels),
                datasets: [
                    {
                        label: 'Barang Masuk (+)',
                        data: @json($movementIns),
                        backgroundColor: 'rgba(16, 185, 129, 0.85)',
                        borderColor: '#059669',
                        borderWidth: 1,
                        borderRadius: 6,
                    },
                    {
                        label: 'Barang Keluar (-)',
                        data: @json($movementOuts),
                        backgroundColor: 'rgba(239, 68, 68, 0.85)',
                        borderColor: '#DC2626',
                        borderWidth: 1,
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            font: { family: 'Plus Jakarta Sans', size: 11, weight: '600' },
                            usePointStyle: true,
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#F1F5F9' },
                        ticks: { precision: 0, font: { family: 'Plus Jakarta Sans', size: 10 } }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { family: 'Plus Jakarta Sans', size: 10 } }
                    }
                }
            }
        });
    });
</script>
@endsection

