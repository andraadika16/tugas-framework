@extends('layouts.app')

@section('title', 'Master Data Produk')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Katalog Master Data Barang</h2>
            <p class="text-xs text-slate-500">Kelola informasi barang, harga, satuan, dan ambang batas stok aman</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('products.export') }}" class="inline-flex items-center gap-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-bold px-3.5 py-2.5 rounded-xl transition">
                <span>↓ Ekspor CSV / Excel</span>
            </a>
            @if(Auth::user()?->isAdmin())
            <button onclick="document.getElementById('modal-add-product').classList.remove('hidden')" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md shadow-blue-500/20 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Produk Baru</span>
            </button>
            @else
            <span class="inline-flex items-center gap-1.5 bg-slate-100 text-slate-600 text-xs font-semibold px-3 py-1.5 rounded-xl border border-slate-200">
                Mode Lihat Saja ({{ strtoupper(Auth::user()?->role ?? 'user') }})
            </span>
            @endif
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <form action="{{ route('products.index') }}" method="GET" class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex flex-col sm:flex-row gap-3 items-center justify-between">
        <div class="relative w-full sm:w-80">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama barang atau SKU..." class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>

        <div class="flex items-center gap-2 w-full sm:w-auto">
            <select name="category_id" onchange="this.form.submit()" class="text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white text-slate-700 focus:outline-none">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>

            <select name="status" onchange="this.form.submit()" class="text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white text-slate-700 focus:outline-none">
                <option value="">Semua Status Stok</option>
                <option value="danger" {{ request('status') == 'danger' ? 'selected' : '' }}>Kritis / Kurang</option>
                <option value="warning" {{ request('status') == 'warning' ? 'selected' : '' }}>Perlu Restock</option>
                <option value="safe" {{ request('status') == 'safe' ? 'selected' : '' }}>Aman</option>
            </select>

            @if(request()->hasAny(['search', 'category_id', 'status']))
                <a href="{{ route('products.index') }}" class="text-xs text-red-600 hover:underline px-2 py-1">Reset</a>
            @endif
        </div>
    </form>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4 font-semibold">SKU</th>
                        <th class="py-3 px-4 font-semibold">Nama Barang</th>
                        <th class="py-3 px-4 font-semibold">Kategori</th>
                        <th class="py-3 px-4 font-semibold text-right">Harga Beli</th>
                        <th class="py-3 px-4 font-semibold text-right">Harga Jual</th>
                        <th class="py-3 px-4 font-semibold text-center">Stok Fisik</th>
                        <th class="py-3 px-4 font-semibold text-center">Safety Stock</th>
                        <th class="py-3 px-4 font-semibold text-center">Status</th>
                        <th class="py-3 px-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($products as $product)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3.5 px-4 font-mono font-bold text-slate-600">{{ $product->sku }}</td>
                        <td class="py-3.5 px-4 font-bold text-slate-900">
                            <div>{{ $product->name }}</div>
                            <span class="text-[10px] text-slate-400 font-normal">Pemasok: {{ $product->supplier->name ?? '-' }}</span>
                        </td>
                        <td class="py-3.5 px-4">{{ $product->category->name ?? '-' }}</td>
                        <td class="py-3.5 px-4 text-right">Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</td>
                        <td class="py-3.5 px-4 text-right font-semibold text-slate-900">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                        <td class="py-3.5 px-4 text-center font-black text-slate-900">
                            <span class="{{ $product->stock_status === 'danger' ? 'text-red-600' : ($product->stock_status === 'warning' ? 'text-amber-600' : 'text-emerald-600') }}">
                                {{ $product->stock }} {{ $product->unit }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center text-slate-500">{{ $product->safety_stock }} {{ $product->unit }}</td>
                        <td class="py-3.5 px-4 text-center">
                            @if($product->stock_status === 'danger')
                                <span class="badge-danger px-2.5 py-0.5 rounded-full text-[10px] font-bold">Kritis</span>
                            @elseif($product->stock_status === 'warning')
                                <span class="badge-warning px-2.5 py-0.5 rounded-full text-[10px] font-bold">Restock</span>
                            @else
                                <span class="badge-safe px-2.5 py-0.5 rounded-full text-[10px] font-bold">Aman</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <div class="flex items-center justify-center gap-1.5">
                                @if(Auth::user()?->isAdmin() || Auth::user()?->isOwner())
                                <a href="{{ route('predictions.index', ['product_id' => $product->id]) }}" class="p-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded-lg transition" title="Analisis Prediksi AI (Linear Regression)">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                </a>
                                @endif

                                @if(Auth::user()?->isAdmin())
                                <button type="button" onclick="openEditModal(this)" data-product='@json($product)' class="p-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg transition" title="Edit Produk">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </button>

                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 hover:bg-red-50 text-slate-400 hover:text-red-600 rounded-lg transition" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                                @elseif(!Auth::user()?->isOwner())
                                <span class="text-[10px] text-slate-400">Lihat Stok</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="py-6 text-center text-slate-400">Tidak ada produk ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $products->links() }}
        </div>
        @endif
    </div>

</div>

<!-- Modal Tambah Produk Baru -->
<div id="modal-add-product" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 z-50 hidden">
    <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 w-full max-w-lg overflow-hidden animate-scale-in">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-slate-900 text-sm">Tambah Master Produk Baru</h3>
            <button onclick="document.getElementById('modal-add-product').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">✕</button>
        </div>

        <form action="{{ route('products.store') }}" method="POST" class="p-6 space-y-4 text-xs">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Kode SKU</label>
                    <input type="text" name="sku" placeholder="SKU-BRG-01" required class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Kategori</label>
                    <select name="category_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white focus:outline-none">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1">Nama Barang / Produk</label>
                <input type="text" name="name" placeholder="Contoh: Kopi Robusta Guci 250g" required class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Harga Beli (HPP)</label>
                    <input type="number" name="purchase_price" placeholder="0" required class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Harga Jual</label>
                    <input type="number" name="selling_price" placeholder="0" required class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Stok Awal</label>
                    <input type="number" name="stock" value="10" required class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Satuan</label>
                    <input type="text" name="unit" value="Pcs" required class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Safety Stock</label>
                    <input type="number" name="safety_stock" value="10" required class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Pemasok Default</label>
                    <select name="supplier_id" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white focus:outline-none">
                        <option value="">Pilih Pemasok (Opsional)</option>
                        @foreach($suppliers as $sup)
                            <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Lead Time (Hari)</label>
                    <input type="number" name="lead_time_days" value="2" required class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1">Deskripsi Tambahan</label>
                <textarea name="description" rows="2" placeholder="Catatan spesifikasi produk..." class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:outline-none"></textarea>
            </div>

            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-add-product').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 font-semibold">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold shadow-xs">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Produk -->
<div id="modal-edit-product" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 z-50 hidden">
    <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 w-full max-w-lg overflow-hidden animate-scale-in">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-slate-900 text-sm">Edit Data Produk</h3>
            <button type="button" onclick="document.getElementById('modal-edit-product').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">✕</button>
        </div>

        <form id="form-edit-product" action="" method="POST" class="p-6 space-y-4 text-xs">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Kode SKU</label>
                    <input type="text" name="sku" id="edit-sku" required class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Kategori</label>
                    <select name="category_id" id="edit-category-id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white focus:outline-none">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1">Nama Barang / Produk</label>
                <input type="text" name="name" id="edit-name" required class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Harga Beli (HPP)</label>
                    <input type="number" name="purchase_price" id="edit-purchase-price" step="0.01" required class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Harga Jual</label>
                    <input type="number" name="selling_price" id="edit-selling-price" step="0.01" required class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Stok Saat Ini</label>
                    <input type="number" name="stock" id="edit-stock" required class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Satuan</label>
                    <input type="text" name="unit" id="edit-unit" required class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Safety Stock</label>
                    <input type="number" name="safety_stock" id="edit-safety-stock" required class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Pemasok Default</label>
                    <select name="supplier_id" id="edit-supplier-id" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white focus:outline-none">
                        <option value="">Pilih Pemasok (Opsional)</option>
                        @foreach($suppliers as $sup)
                            <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Lead Time (Hari)</label>
                    <input type="number" name="lead_time_days" id="edit-lead-time" required class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1">Deskripsi Tambahan</label>
                <textarea name="description" id="edit-description" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:outline-none"></textarea>
            </div>

            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-edit-product').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 font-semibold">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold shadow-xs">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openEditModal(button) {
        const product = JSON.parse(button.getAttribute('data-product'));
        const form = document.getElementById('form-edit-product');
        form.action = `/products/${product.id}`;

        document.getElementById('edit-sku').value = product.sku || '';
        document.getElementById('edit-category-id').value = product.category_id || '';
        document.getElementById('edit-name').value = product.name || '';
        document.getElementById('edit-purchase-price').value = product.purchase_price || 0;
        document.getElementById('edit-selling-price').value = product.selling_price || 0;
        document.getElementById('edit-stock').value = product.stock ?? 0;
        document.getElementById('edit-unit').value = product.unit || 'Pcs';
        document.getElementById('edit-safety-stock').value = product.safety_stock ?? 10;
        document.getElementById('edit-supplier-id').value = product.supplier_id || '';
        document.getElementById('edit-lead-time').value = product.lead_time_days ?? 2;
        document.getElementById('edit-description').value = product.description || '';

        document.getElementById('modal-edit-product').classList.remove('hidden');
    }
</script>
@endsection

