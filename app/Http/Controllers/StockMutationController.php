<?php

namespace App\Http\Controllers;

use App\Models\{Store, Product, Inventory};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class StockMutationController extends Controller
{
    public function index()
    {
        return Inertia::render('StockMutations/Index', [
            // Ambil toko tujuan (selain yang aktif)
            'stores' => Store::where('id', '!=', session('active_store_id'))
                        ->where('is_active', true)
                        ->get(),
            'products' => Product::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'to_store_id' => 'required|exists:stores,id',
            'items' => 'required|array|min:1',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $fromStoreId = session('active_store_id');
                $toStoreId = $request->to_store_id;

                foreach ($request->items as $item) {
                    // 1. Potong Stok Malang (Asal)
                    $sourceInv = Inventory::where('store_id', $fromStoreId)
                        ->where('product_id', $item['product_id'])
                        ->first();

                    if (!$sourceInv || $sourceInv->quantity < $item['quantity']) {
                        throw new \Exception("Stok {$item['name']} di gudang asal tidak cukup!");
                    }
                    $sourceInv->decrement('quantity', $item['quantity']);

                    // 2. Tambah Stok Bandung (Tujuan)
                    // PENTING: withoutGlobalScopes() supaya sistem bisa "melihat" Bandung dari context Malang
                    $targetInv = Inventory::withoutGlobalScopes()
                        ->firstOrCreate(
                            ['store_id' => $toStoreId, 'product_id' => $item['product_id']],
                            ['quantity' => 0]
                        );
                    
                    $targetInv->increment('quantity', $item['quantity']);
                }
            });

            return back()->with('message', 'Mantap Jaya! Barang berhasil dimutasi.');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}