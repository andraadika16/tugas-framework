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
}

