@extends('layouts.app')

@section('title', 'Transaksi Stok')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Pencatatan Transaksi Keluar & Masuk</h2>
            <p class="text-xs text-slate-500">Mutasi barang masuk dari pemasok (restock) dan barang keluar (penjualan/distribusi)</p>
        </div>
        <a href="{{ route('transactions.ledger') }}" class="inline-flex items-center gap-1.5 bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-bold px-3.5 py-2 rounded-xl shadow-xs transition">
            <span>📋 Buka Kartu Stok Lengkap →</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left Form Column -->
        <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-5">
            <!-- Tab Switcher -->
            <div class="grid grid-cols-2 gap-2 p-1 bg-slate-100 rounded-2xl text-xs font-bold">
                <button type="button" onclick="switchTxTab('out')" id="tab-btn-out" class="py-2.5 rounded-xl bg-red-600 text-white shadow-xs transition flex items-center justify-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span>- Barang Keluar (Penjualan)</span>
                </button>
                <button type="button" onclick="switchTxTab('in')" id="tab-btn-in" class="py-2.5 rounded-xl text-slate-600 hover:text-slate-900 transition flex items-center justify-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                    <span>+ Barang Masuk (Restock)</span>
                </button>
            </div>

            <!-- FORM: BARANG KELUAR -->
            <form id="form-stock-out" action="{{ route('transactions.out') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Pilih Produk Barang Keluar</label>
                    <select name="product_id" id="out-product-select" onchange="updateOutStockPreview()" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-medium focus:outline-none focus:ring-2 focus:ring-red-500">
                        @foreach($products as $p)
                            <option value="{{ $p->id }}" data-stock="{{ $p->stock }}" data-unit="{{ $p->unit }}" data-price="{{ $p->selling_price }}">
                                {{ $p->name }} (Stok Riil: {{ $p->stock }} {{ $p->unit }}) - Rp {{ number_format($p->selling_price, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Kuantitas Keluar</label>
                        <input type="number" name="quantity" id="out-qty" value="1" min="1" oninput="updateOutStockPreview()" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-red-500">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Harga Jual Satuan (Rp)</label>
                        <input type="number" name="selling_price" id="out-price" value="0" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Tanggal Transaksi</label>
                        <input type="date" name="date" value="{{ date('Y-m-d') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">No. Nota / Referensi</label>
                        <input type="text" name="reference_no" placeholder="INV-{{ date('Ymd') }}-001" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none">
                    </div>
                </div>

                <!-- Live Stock Prediction Banner -->
                <div id="out-calc-box" class="p-3 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-between">
                    <span class="text-slate-600 font-medium">Sisa saldo stok setelah transaksi:</span>
                    <span id="out-stock-result" class="font-black text-sm text-slate-900">-</span>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Catatan Transaksi</label>
                    <input type="text" name="notes" placeholder="Contoh: Penjualan ritel kasir atau distribusi pelanggan..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none">
                </div>

                <button type="submit" id="btn-submit-out" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-xl shadow-md shadow-red-500/20 transition">
                    Simpan Transaksi Barang Keluar
                </button>
            </form>

            <!-- FORM: BARANG MASUK -->
            <form id="form-stock-in" action="{{ route('transactions.in') }}" method="POST" class="space-y-4 text-xs hidden">
                @csrf
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Pilih Produk Restock</label>
                    <select name="product_id" id="in-product-select" onchange="updateInStockPreview()" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        @foreach($products as $p)
                            <option value="{{ $p->id }}" data-stock="{{ $p->stock }}" data-unit="{{ $p->unit }}" data-price="{{ $p->purchase_price }}" data-supplier="{{ $p->supplier_id }}">
                                {{ $p->name }} (Stok Riil: {{ $p->stock }} {{ $p->unit }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Pemasok (Supplier)</label>
                        <select name="supplier_id" id="in-supplier-select" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:outline-none">
                            <option value="">Pilih Pemasok</option>
                            @foreach($suppliers as $sup)
                                <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Kuantitas Masuk</label>
                        <input type="number" name="quantity" id="in-qty" value="10" min="1" oninput="updateInStockPreview()" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Harga Beli Satuan (HPP)</label>
                        <input type="number" name="purchase_price" id="in-price" value="0" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Tanggal Penerimaan</label>
                        <input type="date" name="date" value="{{ date('Y-m-d') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">No. Surat Jalan / Faktur</label>
                        <input type="text" name="reference_no" placeholder="PO-{{ date('Ymd') }}-001" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Catatan</label>
                        <input type="text" name="notes" placeholder="Batch pengiriman..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none">
                    </div>
                </div>

                <!-- Live Stock Prediction Banner -->
                <div id="in-calc-box" class="p-3 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center justify-between">
                    <span class="text-emerald-800 font-medium">Stok total setelah barang masuk:</span>
                    <span id="in-stock-result" class="font-black text-sm text-emerald-700">-</span>
                </div>

                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-xl shadow-md shadow-emerald-500/20 transition">
                    Simpan Transaksi Barang Masuk
                </button>
            </form>
        </div>

        <!-- Right Ledger History Column -->
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs space-y-4">
            <h4 class="font-bold text-slate-900 text-sm">Riwayat Transaksi Terkini</h4>

            <div class="space-y-2.5 text-xs max-h-[500px] overflow-y-auto pr-1">
                <p class="font-bold text-[10px] text-slate-400 uppercase tracking-wider">Transaksi Keluar Terbaru</p>
                @foreach($stockOuts->take(5) as $out)
                <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                    <div>
                        <div class="font-bold text-slate-800">{{ $out->product->name }}</div>
                        <p class="text-[10px] text-slate-400">{{ \Carbon\Carbon::parse($out->date)->format('d M Y') }} • {{ $out->reference_no ?? 'No Ref' }}</p>
                    </div>
                    <span class="font-black text-red-600">-{{ $out->quantity }} {{ $out->product->unit }}</span>
                </div>
                @endforeach

                <p class="font-bold text-[10px] text-slate-400 uppercase tracking-wider pt-3">Transaksi Masuk Terbaru</p>
                @foreach($stockIns->take(5) as $in)
                <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                    <div>
                        <div class="font-bold text-slate-800">{{ $in->product->name }}</div>
                        <p class="text-[10px] text-slate-400">{{ \Carbon\Carbon::parse($in->date)->format('d M Y') }} • {{ $in->supplier->name ?? 'Supplier' }}</p>
                    </div>
                    <span class="font-black text-emerald-600">+{{ $in->quantity }} {{ $in->product->unit }}</span>
                </div>
                @endforeach
            </div>
        </div>

    </div>

</div>
@endsection

@section('scripts')
<script>
    function switchTxTab(type) {
        const btnOut = document.getElementById('tab-btn-out');
        const btnIn = document.getElementById('tab-btn-in');
        const formOut = document.getElementById('form-stock-out');
        const formIn = document.getElementById('form-stock-in');

        if (type === 'out') {
            btnOut.className = "py-2.5 rounded-xl bg-red-600 text-white shadow-xs transition flex items-center justify-center gap-1.5";
            btnIn.className = "py-2.5 rounded-xl text-slate-600 hover:text-slate-900 transition flex items-center justify-center gap-1.5";
            formOut.classList.remove('hidden');
            formIn.classList.add('hidden');
            updateOutStockPreview();
        } else {
            btnIn.className = "py-2.5 rounded-xl bg-emerald-600 text-white shadow-xs transition flex items-center justify-center gap-1.5";
            btnOut.className = "py-2.5 rounded-xl text-slate-600 hover:text-slate-900 transition flex items-center justify-center gap-1.5";
            formIn.classList.remove('hidden');
            formOut.classList.add('hidden');
            updateInStockPreview();
        }
    }

    function updateOutStockPreview() {
        const select = document.getElementById('out-product-select');
        const opt = select.options[select.selectedIndex];
        if (!opt) return;

        const stock = parseInt(opt.dataset.stock) || 0;
        const unit = opt.dataset.unit || 'Pcs';
        const price = opt.dataset.price || 0;
        const qty = parseInt(document.getElementById('out-qty').value) || 0;

        document.getElementById('out-price').value = price;

        const remaining = stock - qty;
        const resEl = document.getElementById('out-stock-result');
        const box = document.getElementById('out-calc-box');
        const btn = document.getElementById('btn-submit-out');

        if (remaining < 0) {
            resEl.innerText = `${remaining} ${unit} (STOK MINUS TIDAK DIIZINKAN!)`;
            resEl.className = "font-black text-sm text-red-600";
            box.className = "p-3 bg-red-50 border border-red-200 rounded-xl flex items-center justify-between";
            btn.disabled = true;
            btn.classList.add('opacity-50', 'cursor-not-allowed');
        } else {
            resEl.innerText = `${remaining} ${unit}`;
            resEl.className = "font-black text-sm text-slate-900";
            box.className = "p-3 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-between";
            btn.disabled = false;
            btn.classList.remove('opacity-50', 'cursor-not-allowed');
        }
    }

    function updateInStockPreview() {
        const select = document.getElementById('in-product-select');
        const opt = select.options[select.selectedIndex];
        if (!opt) return;

        const stock = parseInt(opt.dataset.stock) || 0;
        const unit = opt.dataset.unit || 'Pcs';
        const price = opt.dataset.price || 0;
        const supplierId = opt.dataset.supplier || '';
        const qty = parseInt(document.getElementById('in-qty').value) || 0;

        document.getElementById('in-price').value = price;
        if (supplierId) {
            document.getElementById('in-supplier-select').value = supplierId;
        }

        const totalAfter = stock + qty;
        document.getElementById('in-stock-result').innerText = `${totalAfter} ${unit}`;
    }

    // Initialize on load
    document.addEventListener('DOMContentLoaded', () => {
        updateOutStockPreview();
        updateInStockPreview();
    });
</script>
@endsection

