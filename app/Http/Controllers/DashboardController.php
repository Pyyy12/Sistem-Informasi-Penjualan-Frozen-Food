<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\StockIn;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        
        $totalProducts = Product::count();
        $totalStock = Product::sum('stock');
        $todayIncome = Sale::whereDate('date', $today)->sum('total_amount');
        $totalIncome = Sale::sum('total_amount');
        
        $recentSales = Sale::with('items.product')->latest()->take(5)->get();
        $lowStockProducts = Product::where('stock', '<=', 5)->get();

        return view('dashboard.index', compact(
            'totalProducts', 
            'totalStock', 
            'todayIncome', 
            'totalIncome', 
            'recentSales', 
            'lowStockProducts'
        ));
    }
}