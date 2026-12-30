<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockTransactionController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('name', 'asc')->get();
        $suppliers = Supplier::orderBy('name', 'asc')->get();

        $stockIns = StockIn::with(['product', 'supplier', 'user'])
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc')
            ->take(15)
            ->get();

        $stockOuts = StockOut::with(['product', 'user'])
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc')
            ->take(15)
            ->get();

        return view('transactions.index', compact('products', 'suppliers', 'stockIns', 'stockOuts'));
    }

    public function storeIn(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'reference_no' => ['nullable', 'string', 'max:100'],
            'quantity' => ['required', 'integer', 'min:1'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::lockForUpdate()->findOrFail($validated['product_id']);

            StockIn::create([
                'product_id' => $product->id,
                'supplier_id' => $validated['supplier_id'] ?? $product->supplier_id,
                'user_id' => Auth::id() ?? 1,
                'reference_no' => $validated['reference_no'] ?? ('PO-' . strtoupper(uniqid())),
                'quantity' => $validated['quantity'],
                'purchase_price' => $validated['purchase_price'],
                'date' => $validated['date'],
                'notes' => $validated['notes'],
            ]);

            // Tambah stok fisik barang
            $product->increment('stock', $validated['quantity']);
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi barang masuk berhasil dicatat. Stok barang bertambah.');
    }

    public function storeOut(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'reference_no' => ['nullable', 'string', 'max:100'],
            'quantity' => ['required', 'integer', 'min:1'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $product = Product::findOrFail($validated['product_id']);

        // Validasi ketersediaan stok fisik (cegah stok minus)
        if ($product->stock < $validated['quantity']) {
            return back()->withErrors([
                'quantity' => "Kuantitas pengeluaran ({$validated['quantity']}) melebihi stok yang tersedia saat ini ({$product->stock} {$product->unit}). Transaksi dibatalkan demi integritas data."
            ])->withInput();
        }

        DB::transaction(function () use ($validated, $product) {
            $lockedProduct = Product::lockForUpdate()->find($product->id);

            StockOut::create([
                'product_id' => $lockedProduct->id,
                'user_id' => Auth::id() ?? 1,
                'reference_no' => $validated['reference_no'] ?? ('INV-' . strtoupper(uniqid())),
                'quantity' => $validated['quantity'],
                'selling_price' => $validated['selling_price'],
                'date' => $validated['date'],
                'notes' => $validated['notes'],
            ]);

            // Potong kuantitas stok barang
            $lockedProduct->decrement('stock', $validated['quantity']);
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi pengeluaran barang berhasil dicatat. Stok barang diperbarui.');
    }

    public function ledger(Request $request)
    {
        $products = Product::orderBy('name', 'asc')->get();
        $ledgerEntries = $this->buildLedgerEntries($request);

        $totalIn = $ledgerEntries->where('type', 'in')->sum('quantity');
        $totalOut = $ledgerEntries->where('type', 'out')->sum('quantity');

        return view('transactions.ledger', compact('products', 'ledgerEntries', 'totalIn', 'totalOut'));
    }

    public function exportLedgerCsv(Request $request)
    {
        $ledgerEntries = $this->buildLedgerEntries($request);
        $filename = 'kartu_stok_mutasi_' . date('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($ledgerEntries) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, [
                'Tanggal',
                'Jenis Mutasi',
                'No. Referensi',
                'SKU',
                'Nama Produk',
                'Kuantitas',
                'Satuan',
                'Harga Satuan (Rp)',
                'Total Nilai (Rp)',
                'Pihak Terkait / Pemasok',
                'Petugas',
                'Catatan',
            ]);

            foreach ($ledgerEntries as $entry) {
                fputcsv($handle, [
                    $entry['date'],
                    $entry['type'] === 'in' ? 'Barang Masuk (+)' : 'Barang Keluar (-)',
                    $entry['reference_no'],
                    $entry['sku'],
                    $entry['product_name'],
                    $entry['type'] === 'in' ? $entry['quantity'] : -$entry['quantity'],
                    $entry['unit'],
                    $entry['unit_price'],
                    $entry['total_value'],
                    $entry['partner'],
                    $entry['user_name'],
                    $entry['notes'],
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Susun gabungan data kartu stok (barang masuk & keluar) secara kronologis.
     */
    protected function buildLedgerEntries(Request $request)
    {
        $productId = $request->input('product_id');
        $type = $request->input('type', 'all');
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');

        $entries = collect();

        if ($type === 'all' || $type === 'in') {
            $inQuery = StockIn::with(['product', 'supplier', 'user']);
            if ($productId) $inQuery->where('product_id', $productId);
            if ($dateFrom) $inQuery->whereDate('date', '>=', $dateFrom);
            if ($dateTo) $inQuery->whereDate('date', '<=', $dateTo);

            foreach ($inQuery->get() as $in) {
                $entries->push([
                    'id' => 'IN-' . $in->id,
                    'date' => \Carbon\Carbon::parse($in->date)->format('Y-m-d'),
                    'sort_key' => \Carbon\Carbon::parse($in->date)->timestamp . '_' . str_pad((string) $in->id, 8, '0', STR_PAD_LEFT),
                    'type' => 'in',
                    'reference_no' => $in->reference_no ?? '-',
                    'sku' => $in->product->sku ?? '-',
                    'product_name' => $in->product->name ?? '-',
                    'quantity' => (int) $in->quantity,
                    'unit' => $in->product->unit ?? 'Pcs',
                    'unit_price' => (float) $in->purchase_price,
                    'total_value' => (float) ($in->quantity * $in->purchase_price),
                    'partner' => $in->supplier->name ?? 'Pemasok Umum',
                    'user_name' => $in->user->name ?? '-',
                    'notes' => $in->notes ?? '-',
                ]);
            }
        }

        if ($type === 'all' || $type === 'out') {
            $outQuery = StockOut::with(['product', 'user']);
            if ($productId) $outQuery->where('product_id', $productId);
            if ($dateFrom) $outQuery->whereDate('date', '>=', $dateFrom);
            if ($dateTo) $outQuery->whereDate('date', '<=', $dateTo);

            foreach ($outQuery->get() as $out) {
                $entries->push([
                    'id' => 'OUT-' . $out->id,
                    'date' => \Carbon\Carbon::parse($out->date)->format('Y-m-d'),
                    'sort_key' => \Carbon\Carbon::parse($out->date)->timestamp . '_' . str_pad((string) $out->id, 8, '0', STR_PAD_LEFT),
                    'type' => 'out',
                    'reference_no' => $out->reference_no ?? '-',
                    'sku' => $out->product->sku ?? '-',
                    'product_name' => $out->product->name ?? '-',
                    'quantity' => (int) $out->quantity,
                    'unit' => $out->product->unit ?? 'Pcs',
                    'unit_price' => (float) $out->selling_price,
                    'total_value' => (float) ($out->quantity * $out->selling_price),
                    'partner' => 'Penjualan / Distribusi',
                    'user_name' => $out->user->name ?? '-',
                    'notes' => $out->notes ?? '-',
                ]);
            }
        }

        return $entries->sortByDesc('sort_key')->values();
    }
}

