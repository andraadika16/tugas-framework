<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\LinearRegressionService;
use Illuminate\Http\Request;

class StockPredictionController extends Controller
{
    public function index(Request $request, LinearRegressionService $aiService)
    {
        $products = Product::orderBy('name', 'asc')->get();
        $periods = (int) $request->input('periods', 8);

        $selectedId = $request->input('product_id', $products->first()?->id);
        $selectedProduct = $products->firstWhere('id', $selectedId) ?? $products->first();

        $prediction = null;
        if ($selectedProduct) {
            $prediction = $aiService->predict($selectedProduct, $periods);
        }

        // Ringkasan prediksi seluruh produk sekaligus, diurutkan dari paling mendesak
        $urgencyPriority = ['danger' => 1, 'warning' => 2, 'safe' => 3];
        $allPredictions = $products->map(fn($p) => $aiService->predict($p, $periods))
            ->sortBy(fn($item) => [
                $urgencyPriority[$item['decision']['urgency_status']] ?? 9,
                -$item['decision']['recommended_order_qty'],
            ])
            ->values();

        return view('predictions.index', compact('products', 'selectedProduct', 'prediction', 'allPredictions', 'periods'));
    }

    public function exportCsv(Request $request, LinearRegressionService $aiService)
    {
        $periods = (int) $request->input('periods', 8);
        $products = Product::orderBy('name', 'asc')->get();

        $filename = 'laporan_prediksi_ai_' . date('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($products, $periods, $aiService) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel langsung membaca karakter UTF-8 dengan benar
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, [
                'SKU',
                'Nama Produk',
                'Stok Saat Ini',
                'Satuan',
                'Safety Stock',
                'Formula Regresi',
                'Akurasi R2 (%)',
                'Arah Tren',
                'Prediksi Minggu Depan',
                'Reorder Point (ROP)',
                'Saran Pembelian Minimum',
                'Status Urgensi',
            ]);

            foreach ($products as $product) {
                $pred = $aiService->predict($product, $periods);
                fputcsv($handle, [
                    $pred['product']['sku'],
                    $pred['product']['name'],
                    $pred['product']['current_stock'],
                    $pred['product']['unit'],
                    $pred['product']['safety_stock'],
                    $pred['coefficients']['formula'],
                    $pred['metrics']['r2_percentage'],
                    $pred['metrics']['trend_direction'],
                    $pred['future_prediction']['predicted_quantity'],
                    $pred['decision']['reorder_point'],
                    $pred['decision']['recommended_order_qty'],
                    $pred['decision']['urgency_label'],
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function apiData(Product $product, Request $request, LinearRegressionService $aiService)
    {
        $periods = (int) $request->input('periods', 8);
        $prediction = $aiService->predict($product, $periods);

        return response()->json($prediction);
    }

    public function generateHistory(Product $product, LinearRegressionService $aiService)
    {
        $aiService->generateDefaultSalesHistory($product->id, 8);

        return redirect()->route('predictions.index', ['product_id' => $product->id])
            ->with('success', "Riwayat data penjualan 8 minggu untuk {$product->name} berhasil digenerate!");
    }
}

