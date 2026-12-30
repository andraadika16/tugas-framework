@extends('layouts.app')

@section('title', 'Prediksi Stok AI (Linear Regression)')

@section('content')
<div class="space-y-6">

    <!-- Header & Product Switcher -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 bg-indigo-100 text-indigo-700 text-xs px-2.5 py-0.5 rounded-full font-bold mb-1">
                <span>⚡ Fitur Kecerdasan Buatan (AI Engine)</span>
            </div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Analisis Prediksi Stok — Linear Regression</h2>
            <p class="text-xs text-slate-500">Peramalan deret waktu permintaan persediaan menggunakan metode kuadrat terkecil (Least Squares)</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <!-- Filter Selector Form -->
            <form action="{{ route('predictions.index') }}" method="GET" class="flex items-center gap-2">
                <select name="product_id" onchange="this.form.submit()" class="text-xs px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-bold text-slate-800 shadow-xs focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    @foreach($products as $p)
                        <option value="{{ $p->id }}" {{ $selectedProduct && $selectedProduct->id == $p->id ? 'selected' : '' }}>
                            {{ $p->name }} (Stok: {{ $p->stock }} {{ $p->unit }})
                        </option>
                    @endforeach
                </select>

                <select name="periods" onchange="this.form.submit()" class="text-xs px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-700 focus:outline-none">
                    <option value="4" {{ request('periods') == 4 ? 'selected' : '' }}>4 Minggu</option>
                    <option value="8" {{ request('periods', 8) == 8 ? 'selected' : '' }}>8 Minggu</option>
                    <option value="12" {{ request('periods') == 12 ? 'selected' : '' }}>12 Minggu</option>
                </select>
            </form>

            @if($selectedProduct && Auth::user()?->isAdmin())
            <form action="{{ route('predictions.generateHistory', $selectedProduct->id) }}" method="POST">
                @csrf
                <button type="submit" title="Generate ulang data penjualan untuk menguji kurva AI" class="inline-flex items-center gap-1.5 px-3 py-2.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold text-xs transition border border-indigo-200">
                    <span>⚡ Simulasikan Tren Penjualan</span>
                </button>
            </form>
            @endif
        </div>
    </div>

    @if($prediction)
    <!-- 3 Formula & Metric Parameter Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Persamaan Regresi (Trendline)</p>
            <h3 class="text-xl font-black text-indigo-600 mt-1 font-mono">
                {{ $prediction['coefficients']['formula'] }}
            </h3>
            <p class="text-xs text-slate-500 mt-1">
                Konstanta a = {{ $prediction['coefficients']['a'] }}, Kemiringan b = {{ $prediction['coefficients']['b'] }}
            </p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Koefisien Determinasi (R²)</p>
            <h3 class="text-xl font-black text-emerald-600 mt-1">
                {{ $prediction['metrics']['r2_percentage'] }}% 
                <span class="text-xs font-normal text-slate-500">(R² = {{ $prediction['metrics']['r2'] }})</span>
            </h3>
            <p class="text-xs text-slate-500 mt-1 flex items-center gap-1">
                <span>Tren: <b>{{ $prediction['metrics']['trend_direction'] }}</b> {{ $prediction['metrics']['trend_icon'] }}</span>
                <span>• MAE: {{ $prediction['metrics']['mae'] }}</span>
            </p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Proyeksi Penjualan ({{ $prediction['future_prediction']['next_period_label'] }})</p>
            <h3 class="text-xl font-black text-blue-600 mt-1">
                ≈ {{ $prediction['future_prediction']['predicted_quantity'] }} {{ $prediction['product']['unit'] }}
            </h3>
            <p class="text-xs text-slate-500 mt-1">Estimasi kebutuhan permintaan periode mendatang</p>
        </div>
    </div>

    <!-- Chart & Decision Support Card -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Chart Column -->
        <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h4 class="font-bold text-slate-900 text-sm">Visualisasi Garis Regresi Linier (Aktual vs Model Ŷ)</h4>
                    <p class="text-xs text-slate-400">Titik biru = Penjualan Aktual | Garis putus-putus merah = Garis Tren Least Squares</p>
                </div>
                <span class="text-xs font-bold text-indigo-700 bg-indigo-50 px-2.5 py-1 rounded-xl">
                    {{ count($prediction['dataset']) }} Periode Historis
                </span>
            </div>

            <!-- Canvas Chart container -->
            <div class="relative w-full h-80 bg-slate-50/50 rounded-2xl p-4 border border-slate-100">
                <canvas id="predictionChart"></canvas>
            </div>

            <!-- Table of Points -->
            <div class="pt-2">
                <h5 class="font-bold text-slate-800 text-xs mb-2">Tabel Rekapitulasi Data Deret Waktu</h5>
                <div class="overflow-x-auto max-h-48 overflow-y-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] sticky top-0">
                            <tr>
                                <th class="py-2 px-3">Periode (X)</th>
                                <th class="py-2 px-3 text-center">Aktual Penjualan (Y)</th>
                                <th class="py-2 px-3 text-center">Estimasi Regresi (Ŷ)</th>
                                <th class="py-2 px-3 text-right">Error / Selisih (e)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @foreach($prediction['dataset'] as $row)
                            <tr class="hover:bg-slate-50">
                                <td class="py-2 px-3 font-semibold">{{ $row['period_label'] ?? ('Minggu ' . $row['week_number']) }}</td>
                                <td class="py-2 px-3 text-center font-bold text-blue-600">{{ $row['actual_y'] ?? $row['quantity'] }} {{ $prediction['product']['unit'] }}</td>
                                <td class="py-2 px-3 text-center text-slate-600 font-mono">{{ $row['trend_y'] ?? '-' }}</td>
                                <td class="py-2 px-3 text-right text-slate-500 font-mono">{{ $row['residual'] ?? '-' }}</td>
                            </tr>
                            @endforeach
                            <!-- Baris Proyeksi Masa Depan -->
                            <tr class="bg-indigo-50/70 font-bold text-indigo-900">
                                <td class="py-2 px-3">★ {{ $prediction['future_prediction']['next_period_label'] }} (Masa Depan)</td>
                                <td class="py-2 px-3 text-center text-slate-400 font-normal">-</td>
                                <td class="py-2 px-3 text-center text-indigo-700 font-black">{{ $prediction['future_prediction']['predicted_quantity'] }} {{ $prediction['product']['unit'] }}</td>
                                <td class="py-2 px-3 text-right text-emerald-600 font-semibold">Proyeksi Ŷ</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Decision Support System Column -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between space-y-5">
            <div>
                <!-- Status Badge -->
                <div class="flex items-center justify-between mb-3">
                    <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider {{ $prediction['decision']['urgency_status'] === 'danger' ? 'badge-danger' : ($prediction['decision']['urgency_status'] === 'warning' ? 'badge-warning' : 'badge-safe') }}">
                        {{ $prediction['decision']['urgency_label'] }}
                    </span>
                    <span class="text-xs text-slate-400 font-mono">Lead Time: {{ $prediction['product']['lead_time_days'] }} Hari</span>
                </div>

                <h4 class="font-bold text-slate-900 text-base mb-2">Rekomendasi Pengadaan (ROP)</h4>
                <p class="text-xs text-slate-500 mb-4 leading-relaxed">
                    {{ $prediction['decision']['urgency_message'] }}
                </p>

                <div class="space-y-3 text-xs divide-y divide-slate-100">
                    <div class="flex justify-between py-1.5">
                        <span class="text-slate-500">Stok Tersedia Saat Ini:</span>
                        <span class="font-bold text-slate-800">{{ $prediction['product']['current_stock'] }} {{ $prediction['product']['unit'] }}</span>
                    </div>

                    <div class="flex justify-between py-1.5">
                        <span class="text-slate-500">Prediksi Kebutuhan (Ŷ):</span>
                        <span class="font-bold text-blue-600">{{ $prediction['future_prediction']['predicted_quantity'] }} {{ $prediction['product']['unit'] }}</span>
                    </div>

                    <div class="flex justify-between py-1.5">
                        <span class="text-slate-500">Safety Stock (Batas Cadangan):</span>
                        <span class="font-bold text-slate-800">{{ $prediction['product']['safety_stock'] }} {{ $prediction['product']['unit'] }}</span>
                    </div>

                    <div class="flex justify-between py-1.5">
                        <span class="text-slate-500">Titik Pemesanan Ulang (ROP):</span>
                        <span class="font-bold text-indigo-700 font-mono">{{ $prediction['decision']['reorder_point'] }} {{ $prediction['product']['unit'] }}</span>
                    </div>

                    <div class="flex justify-between py-2.5 bg-indigo-50/70 px-3 rounded-xl">
                        <span class="font-bold text-indigo-900">Saran Kuantitas Pembelian:</span>
                        <span class="font-black text-indigo-700 text-sm">{{ $prediction['decision']['recommended_order_qty'] }} {{ $prediction['product']['unit'] }}</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="space-y-2 pt-4 border-t border-slate-100">
                @if(Auth::user()?->isAdmin())
                <a href="{{ route('transactions.index') }}" class="w-full block text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-xl text-xs transition shadow-md shadow-blue-500/20">
                    + Buat Transaksi Restock Sekarang
                </a>
                @endif
                <button onclick="window.print()" class="w-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold py-2 rounded-xl text-xs transition">
                    Cetak Lembar Laporan Prediksi
                </button>
            </div>
        </div>

    </div>
    @else
    <div class="bg-white p-8 rounded-3xl border border-slate-200 text-center text-slate-500 text-xs">
        Silakan pilih produk untuk memulai analisis peramalan Linear Regression.
    </div>
    @endif

    @if(isset($allPredictions) && $allPredictions->isNotEmpty())
    <!-- Tabel Ringkasan Prediksi Seluruh Produk Sekaligus -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h4 class="font-bold text-slate-900 text-sm">Ringkasan Proyeksi AI Seluruh Produk ({{ $periods }} Minggu)</h4>
                <p class="text-xs text-slate-500">Perbandingan kebutuhan stok &amp; prioritas belanja seluruh katalog dalam satu layar</p>
            </div>
            <a href="{{ route('predictions.export', ['periods' => $periods]) }}" class="inline-flex items-center gap-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold text-xs px-3.5 py-2 rounded-xl border border-emerald-200 transition">
                <span>↓ Ekspor Ringkasan AI (CSV/Excel)</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-3 font-semibold">Produk &amp; SKU</th>
                        <th class="py-3 px-3 text-center font-semibold">Stok Riil</th>
                        <th class="py-3 px-3 font-semibold">Formula Regresi</th>
                        <th class="py-3 px-3 text-center font-semibold">Akurasi R²</th>
                        <th class="py-3 px-3 text-center font-semibold">Prediksi (Ŷ)</th>
                        <th class="py-3 px-3 text-center font-semibold">Saran Order</th>
                        <th class="py-3 px-3 text-center font-semibold">Status</th>
                        <th class="py-3 px-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @foreach($allPredictions as $item)
                    <tr class="hover:bg-slate-50 {{ $selectedProduct && $selectedProduct->id == $item['product']['id'] ? 'bg-indigo-50/40' : '' }}">
                        <td class="py-3 px-3">
                            <div class="font-bold text-slate-900">{{ $item['product']['name'] }}</div>
                            <span class="text-[10px] text-slate-400 font-mono">{{ $item['product']['sku'] }}</span>
                        </td>
                        <td class="py-3 px-3 text-center font-bold">
                            {{ $item['product']['current_stock'] }} {{ $item['product']['unit'] }}
                        </td>
                        <td class="py-3 px-3 font-mono text-indigo-700 font-semibold">
                            {{ $item['coefficients']['formula'] }}
                        </td>
                        <td class="py-3 px-3 text-center font-bold text-emerald-600">
                            {{ $item['metrics']['r2_percentage'] }}%
                        </td>
                        <td class="py-3 px-3 text-center font-bold text-blue-600">
                            {{ $item['future_prediction']['predicted_quantity'] }} {{ $item['product']['unit'] }}
                        </td>
                        <td class="py-3 px-3 text-center font-black text-indigo-700">
                            {{ $item['decision']['recommended_order_qty'] }} {{ $item['product']['unit'] }}
                        </td>
                        <td class="py-3 px-3 text-center">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $item['decision']['urgency_status'] === 'danger' ? 'badge-danger' : ($item['decision']['urgency_status'] === 'warning' ? 'badge-warning' : 'badge-safe') }}">
                                {{ $item['decision']['urgency_label'] }}
                            </span>
                        </td>
                        <td class="py-3 px-3 text-right">
                            <a href="{{ route('predictions.index', ['product_id' => $item['product']['id'], 'periods' => $periods]) }}" class="bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold px-2.5 py-1 rounded-lg text-xs transition inline-block">
                                Lihat Grafik
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

</div>
@endsection

@section('scripts')
@if($prediction && count($prediction['dataset']) > 0)
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('predictionChart').getContext('2d');

        const dataset = @json($prediction['dataset']);
        const future = @json($prediction['future_prediction']);
        const a = {{ $prediction['coefficients']['a'] }};
        const b = {{ $prediction['coefficients']['b'] }};

        const labels = dataset.map(d => d.period_label || ('W' + d.week_number));
        labels.push(future.next_period_label);

        // Data Penjualan Aktual (null di titik masa depan)
        const actualData = dataset.map(d => d.actual_y !== undefined ? d.actual_y : d.quantity);
        actualData.push(null);

        // Garis Tren Regresi Ŷ = a + bX (termasuk titik masa depan)
        const trendData = [];
        for (let i = 1; i <= dataset.length + 1; i++) {
            trendData.push(Math.max(0, +(a + (b * i)).toFixed(2)));
        }

        // Titik Proyeksi Masa Depan (hanya ada di indeks terakhir)
        const predictionPointData = new Array(dataset.length).fill(null);
        predictionPointData.push(future.predicted_quantity);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Penjualan Aktual (Y)',
                        data: actualData,
                        borderColor: '#2563EB',
                        backgroundColor: '#2563EB',
                        borderWidth: 3,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        tension: 0.1,
                    },
                    {
                        label: 'Garis Tren Regresi (Ŷ = a + bX)',
                        data: trendData,
                        borderColor: '#F43F5E',
                        backgroundColor: '#F43F5E',
                        borderWidth: 2,
                        borderDash: [6, 6],
                        pointRadius: 0,
                        fill: false,
                        tension: 0,
                    },
                    {
                        label: 'Titik Prediksi Masa Depan (Ŷ)',
                        data: predictionPointData,
                        borderColor: '#F59E0B',
                        backgroundColor: '#F59E0B',
                        borderWidth: 3,
                        pointRadius: 8,
                        pointHoverRadius: 10,
                        pointStyle: 'star',
                        showLine: false,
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
                    },
                    tooltip: {
                        backgroundColor: '#0F172A',
                        padding: 10,
                        titleFont: { family: 'Plus Jakarta Sans', size: 12, weight: 'bold' },
                        bodyFont: { family: 'Plus Jakarta Sans', size: 11 },
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#F1F5F9' },
                        ticks: { font: { family: 'Plus Jakarta Sans', size: 10 } }
                    },
                    x: {
                        grid: { color: '#F1F5F9' },
                        ticks: { font: { family: 'Plus Jakarta Sans', size: 10 } }
                    }
                }
            }
        });
    });
</script>
@endif
@endsection

