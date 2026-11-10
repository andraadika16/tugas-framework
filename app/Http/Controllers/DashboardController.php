<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Services\LinearRegressionService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(LinearRegressionService $aiService)
    {
        $totalProducts = Product::count();
        $totalStockValue = Product::all()->sum(fn($p) => $p->stock * $p->purchase_price);
        
        // Produk kritis (stok <= safety_stock)
        $criticalProducts = Product::with(['category', 'supplier'])
            ->whereColumn('stock', '<=', 'safety_stock')
            ->orderBy('stock', 'asc')
            ->get();

        $criticalCount = $criticalProducts->count();

        // Riwayat 5 transaksi keluar terkini
        $recentOuts = StockOut::with(['product', 'user'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Riwayat 5 transaksi masuk terkini
        $recentIns = StockIn::with(['product', 'supplier', 'user'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Highlight AI untuk 1 produk terlaris/kritis
        $highlightProduct = $criticalProducts->first() ?? Product::first();
        $aiHighlight = null;
        if ($highlightProduct) {
            $aiHighlight = $aiService->predict($highlightProduct, 8);
        }

        return view('dashboard.index', compact(
            'totalProducts',
            'totalStockValue',
            'criticalProducts',
            'criticalCount',
            'recentOuts',
            'recentIns',
            'highlightProduct',
            'aiHighlight'
        ));
    }

    public function penpot()
    {
        return view('penpot.index');
    }
}

