<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;
use Inertia\Inertia;

class StoreController extends Controller
{
    public function index()
    {
        return Inertia::render('Stores/Index', [
            'stores' => Store::latest()->get()
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|unique:stores,code',
            'name' => 'required|string',
            'address' => 'nullable'
        ]);
        
        Store::create($data);
        return back()->with('message', 'Toko berhasil ditambahkan');
    }

    // FUNGSI INI YANG TADI HILANG MAS ALDI
    public function update(Request $request, Store $store)
    {
        $data = $request->validate([
            'code' => 'required|unique:stores,code,' . $store->id,
            'name' => 'required|string',
            'address' => 'nullable',
            'is_active' => 'required|boolean' // Untuk fitur disable/enable
        ]);

        $store->update($data);
        return back()->with('message', 'Data toko berhasil diperbarui');
    }

    public function destroy(Store $store)
    {
        $store->delete();
        return back()->with('message', 'Toko berhasil dihapus');
    }
}