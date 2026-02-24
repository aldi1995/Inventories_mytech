<?php

namespace App\Http\Controllers;

use App\Models\{Product, Inventory};
use Illuminate\Http\Request;
use Inertia\Inertia;

class StockOpnameController extends Controller
{
    public function index()
    {
        // Ambil ID Toko yang lagi aktif di Topbar
        $activeStoreId = session('active_store_id');

        return Inertia::render('StockOpname/Index', [
            // Filter inventori HANYA untuk toko yang sedang dibuka
            'inventories' => Inventory::with('product')
                ->where('store_id', $activeStoreId)
                ->get(),
            'products' => Product::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'actual_quantity' => 'required|integer|min:0',
        ]);

        // Sesuaikan stok fisik (Opname)
        Inventory::updateOrCreate(
            ['store_id' => session('active_store_id'), 'product_id' => $request->product_id],
            ['quantity' => $request->actual_quantity]
        );

        return back()->with('message', 'Stok fisik berhasil disinkronkan!');
    }
}