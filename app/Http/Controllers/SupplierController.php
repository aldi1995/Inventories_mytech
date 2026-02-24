<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SupplierController extends Controller
{
    public function index() {
        return Inertia::render('Suppliers/Index', ['suppliers' => Supplier::latest()->get()]);
    }

    public function store(Request $request) {
        $data = $request->validate(['name' => 'required', 'phone' => 'nullable', 'address' => 'nullable']);
        Supplier::create($data);
        return back();
    }

    public function update(Request $request, Supplier $supplier) {
        $data = $request->validate(['name' => 'required', 'phone' => 'nullable', 'address' => 'nullable']);
        $supplier->update($data);
        return back();
    }

    public function destroy(Supplier $supplier) {
        $supplier->delete();
        return back();
    }
}