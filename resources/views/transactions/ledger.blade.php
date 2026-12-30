@extends('layouts.app')

@section('title', 'Kartu Stok (Stock Ledger)')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Kartu Stok &amp; Riwayat Mutasi</h2>
            <p class="text-xs text-slate-500">Audit kronologis pergerakan barang masuk dan keluar lengkap dengan filter dan ekspor laporan</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 no-print">
            <a href="{{ route('transactions.export', request()->query()) }}" class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md shadow-emerald-500/20 transition">
                <span>↓ Ekspor CSV / Excel</span>
            </a>
            <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-bold px-4 py-2.5 rounded-xl shadow-xs transition">
                <span>🖨 Cetak Laporan</span>
            </button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Mutasi Tercatat</p>
            <h3 class="text-xl font-black text-slate-900 mt-1">{{ $ledgerEntries->count() }} <span class="text-xs font-normal text-slate-500">Transaksi</span></h3>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-emerald-200 bg-emerald-50/30 shadow-xs">
            <p class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider">Total Unit Masuk (+)</p>
            <h3 class="text-xl font-black text-emerald-700 mt-1">+{{ number_format($totalIn, 0, ',', '.') }} <span class="text-xs font-normal">Unit</span></h3>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-red-200 bg-red-50/30 shadow-xs">
            <p class="text-[11px] font-bold text-red-700 uppercase tracking-wider">Total Unit Keluar (-)</p>
            <h3 class="text-xl font-black text-red-700 mt-1">-{{ number_format($totalOut, 0, ',', '.') }} <span class="text-xs font-normal">Unit</span></h3>
        </div>
    </div>

    <!-- Filter Form -->
    <form action="{{ route('transactions.ledger') }}" method="GET" class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end no-print">
        <div>
            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Produk</label>
            <select name="product_id" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:outline-none">
                <option value="">Semua Produk</option>
                @foreach($products as $p)
                    <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Jenis Mutasi</label>
            <select name="type" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:outline-none">
                <option value="all" {{ request('type', 'all') === 'all' ? 'selected' : '' }}>Semua (Masuk &amp; Keluar)</option>
                <option value="in" {{ request('type') === 'in' ? 'selected' : '' }}>Barang Masuk (+)</option>
                <option value="out" {{ request('type') === 'out' ? 'selected' : '' }}>Barang Keluar (-)</option>
            </select>
        </div>

        <div>
            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Dari Tanggal</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-none">
        </div>

        <div>
            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Sampai Tanggal</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-none">
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs px-4 py-2 rounded-xl transition">
                Terapkan
            </button>
            @if(request()->hasAny(['product_id', 'type', 'date_from', 'date_to']))
                <a href="{{ route('transactions.ledger') }}" class="text-xs text-red-600 hover:underline font-semibold px-2">Reset</a>
            @endif
        </div>
    </form>

    <!-- Ledger Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4 font-semibold">Tanggal</th>
                        <th class="py-3 px-4 font-semibold">Referensi</th>
                        <th class="py-3 px-4 font-semibold">Produk &amp; SKU</th>
                        <th class="py-3 px-4 font-semibold text-center">Jenis</th>
                        <th class="py-3 px-4 font-semibold text-center">Kuantitas</th>
                        <th class="py-3 px-4 font-semibold text-right">Nilai Total</th>
                        <th class="py-3 px-4 font-semibold">Keterangan &amp; Petugas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($ledgerEntries as $entry)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3 px-4 font-medium whitespace-nowrap">{{ \Carbon\Carbon::parse($entry['date'])->format('d M Y') }}</td>
                        <td class="py-3 px-4 font-mono text-[11px] text-slate-600">{{ $entry['reference_no'] }}</td>
                        <td class="py-3 px-4">
                            <div class="font-bold text-slate-900">{{ $entry['product_name'] }}</div>
                            <span class="text-[10px] text-slate-400 font-mono">{{ $entry['sku'] }}</span>
                        </td>
                        <td class="py-3 px-4 text-center">
                            @if($entry['type'] === 'in')
                                <span class="badge-safe px-2.5 py-0.5 rounded-full text-[10px] font-bold">Masuk</span>
                            @else
                                <span class="badge-danger px-2.5 py-0.5 rounded-full text-[10px] font-bold">Keluar</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-center font-black {{ $entry['type'] === 'in' ? 'text-emerald-600' : 'text-red-600' }}">
                            {{ $entry['type'] === 'in' ? '+' : '-' }}{{ $entry['quantity'] }} {{ $entry['unit'] }}
                        </td>
                        <td class="py-3 px-4 text-right font-semibold text-slate-900">
                            Rp {{ number_format($entry['total_value'], 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-4">
                            <div class="text-slate-700">{{ $entry['notes'] }}</div>
                            <span class="text-[10px] text-slate-400">{{ $entry['partner'] }} • Oleh {{ $entry['user_name'] }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-slate-400">Belum ada riwayat mutasi yang sesuai dengan filter.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

