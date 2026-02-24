<?php

namespace App\Http\Controllers;

use App\Models\{Product, Category};
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index() {
        return Inertia::render('Products/Index', [
            'products' => Product::with('category')->latest()->get(),
            'categories' => Category::all()
        ]);
    }

    public function store(Request $request) {
        $data = $request->validate([
            'category_id' => 'required',
            'sku' => 'required|unique:products,sku',
            'name' => 'required',
            'purchase_price' => 'required|numeric',
            'selling_price' => 'required|numeric'
        ]);
        Product::create($data);
        return back();
    }

    public function update(Request $request, Product $product) {
        $data = $request->validate([
            'category_id' => 'required',
            'sku' => 'required|unique:products,sku,' . $product->id,
            'name' => 'required',
            'purchase_price' => 'required|numeric',
            'selling_price' => 'required|numeric'
        ]);
        $product->update($data);
        return back();
    }

    public function destroy(Product $product) {
        $product->delete();
        return back();
    }
}