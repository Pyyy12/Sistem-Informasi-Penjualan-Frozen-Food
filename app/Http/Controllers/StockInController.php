<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockInController extends Controller
{
    public function index()
    {
        $stockIns = StockIn::with('product')->latest()->get();
        $products = Product::all();
        return view('stock_ins.index', compact('stockIns', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:1',
            'date' => 'required|date',
            'supplier' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($validated) {
            StockIn::create($validated);
            Product::where('id', $validated['product_id'])->increment('stock', $validated['quantity']);
        });

        return redirect()->route('stock-ins.index')->with('success', 'Stok masuk berhasil dicatat');
    }
}