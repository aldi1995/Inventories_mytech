<?php

namespace App\Http\Controllers;

use App\Models\{Sale, Product, Inventory};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class SaleController extends Controller
{
    public function index()
    {
        return Inertia::render('Sales/Index', [
            'sales' => Sale::with('items.product')->latest()->get(),
            'products' => Product::all() // Data produk untuk transaksi kasir
        ]);
    }

    public function store(Request $request)
    {
        DB::transaction(function () use ($request) {
            $sale = Sale::create([
                'store_id' => session('active_store_id'),
                'user_id' => auth()->id(),
                'invoice_number' => 'INV-' . date('YmdHis'),
                'total_amount' => $request->total_amount,
                'payment_method' => $request->payment_method
            ]);

            foreach ($request->items as $item) {
                $sale->items()->create($item);
                $inv = Inventory::where('product_id', $item['product_id'])
                                ->where('store_id', session('active_store_id'))->first();
                if ($inv) $inv->decrement('quantity', $item['quantity']);
            }
        });
        return back()->with('message', 'Penjualan berhasil disimpan');
    }
}