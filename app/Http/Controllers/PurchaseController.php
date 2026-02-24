<?php

namespace App\Http\Controllers;

use App\Models\{Purchase, Supplier, Product, Inventory};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class PurchaseController extends Controller
{
    public function index()
    {
        return Inertia::render('Purchases/Index', [
            'purchases' => Purchase::with('supplier')->latest()->get(),
            'suppliers' => Supplier::all(), // Data untuk dropdown Supplier
            'products' => Product::all()    // Data untuk dropdown Produk
        ]);
    }

    public function store(Request $request)
    {
        DB::transaction(function () use ($request) {
            $purchase = Purchase::create([
                'store_id' => session('active_store_id'),
                'supplier_id' => $request->supplier_id,
                'reference_number' => 'PO-' . date('YmdHis'),
                'total_amount' => $request->total_amount,
                'status' => 'completed'
            ]);

            foreach ($request->items as $item) {
                $purchase->items()->create($item);
                Inventory::updateOrCreate(
                    ['product_id' => $item['product_id'], 'store_id' => session('active_store_id')],
                    ['quantity' => DB::raw("quantity + {$item['quantity']}")]
                );
            }
        });
        return back()->with('message', 'Stok masuk berhasil diproses');
    }

    public function destroy(Purchase $purchase)
    {
        $purchase->delete();
        return back();
    }
}