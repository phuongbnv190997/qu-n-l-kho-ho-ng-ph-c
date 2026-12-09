<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalStockUnits = Product::sum('stock_quantity');
        $lowStockProducts = Product::whereColumn('stock_quantity', '<=', 'min_stock')->get();
        $recentTransactions = StockTransaction::with('product')
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalStockUnits',
            'lowStockProducts',
            'recentTransactions'
        ));
    }
}