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

        $selectedId = $request->input('product_id', $products->first()?->id);
        $selectedProduct = $products->firstWhere('id', $selectedId) ?? $products->first();

        $prediction = null;
        if ($selectedProduct) {
            $periods = (int) $request->input('periods', 8);
            $prediction = $aiService->predict($selectedProduct, $periods);
        }

        return view('predictions.index', compact('products', 'selectedProduct', 'prediction'));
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

