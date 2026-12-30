<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'supplier']);

        // Filter pencarian teks
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter kategori
        if ($catId = $request->input('category_id')) {
            $query->where('category_id', $catId);
        }

        // Filter status stok
        if ($status = $request->input('status')) {
            if ($status === 'danger') {
                $query->where(function ($q) {
                    $q->where('stock', '<=', 0)
                      ->orWhereRaw('stock <= (safety_stock * 0.5)');
                });
            } elseif ($status === 'warning') {
                $query->whereRaw('stock > (safety_stock * 0.5) AND stock <= safety_stock');
            } elseif ($status === 'safe') {
                $query->whereRaw('stock > safety_stock');
            }
        }

        $products = $query->orderBy('name', 'asc')->paginate(10)->withQueryString();
        $categories = Category::all();
        $suppliers = Supplier::all();

        return view('products.index', compact('products', 'categories', 'suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'sku' => ['required', 'string', 'max:50', 'unique:products,sku'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'unit' => ['required', 'string', 'max:20'],
            'safety_stock' => ['required', 'integer', 'min:1'],
            'lead_time_days' => ['required', 'integer', 'min:1'],
        ]);

        Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Produk baru berhasil ditambahkan.');
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'sku' => ['required', 'string', 'max:50', 'unique:products,sku,' . $product->id],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'unit' => ['required', 'string', 'max:20'],
            'safety_stock' => ['required', 'integer', 'min:1'],
            'lead_time_days' => ['required', 'integer', 'min:1'],
        ]);

        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus dari sistem.');
    }

    public function exportCsv()
    {
        $products = Product::with(['category', 'supplier'])->orderBy('name', 'asc')->get();
        $filename = 'katalog_produk_inventaris_' . date('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($products) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, [
                'SKU',
                'Nama Produk',
                'Kategori',
                'Pemasok',
                'Harga Beli (HPP)',
                'Harga Jual',
                'Stok Fisik',
                'Satuan',
                'Safety Stock',
                'Lead Time (Hari)',
                'Valuasi Stok (Rp)',
                'Status Stok',
            ]);

            foreach ($products as $p) {
                fputcsv($handle, [
                    $p->sku,
                    $p->name,
                    $p->category->name ?? '-',
                    $p->supplier->name ?? '-',
                    $p->purchase_price,
                    $p->selling_price,
                    $p->stock,
                    $p->unit,
                    $p->safety_stock,
                    $p->lead_time_days,
                    $p->stock_value,
                    $p->stock_status_label,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}

