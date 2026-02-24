<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StockMutationController;
use App\Http\Controllers\StockOpnameController;
use App\Http\Controllers\ReportController;
use App\Models\Store;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Halaman Utama
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

// Dashboard (Hanya User Login & Terverifikasi)
Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Grup Rute Terproteksi (Auth)
Route::middleware('auth')->group(function () {
    
    // --- Profile Management ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- Multi-Store Context Switcher ---
    Route::post('/switch-store/{id}', function ($id) {
        $store = Store::findOrFail($id);
        session(['active_store_id' => $store->id]);
        return back()->with('message', 'Berhasil pindah ke cabang: ' . $store->name);
    })->name('store.switch');

    // --- Master Data Management ---
    Route::resource('stores', StoreController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('suppliers', SupplierController::class);
    Route::resource('products', ProductController::class);

    // --- Operasional Stok ---
    Route::resource('purchases', PurchaseController::class); // Stok Masuk (PO)
    
    // Mutasi Antar Toko
    Route::get('/stock-mutations', [StockMutationController::class, 'index'])->name('stock-mutations.index');
    Route::post('/stock-mutations', [StockMutationController::class, 'store'])->name('stock-mutations.store');
    
    // Stock Opname
    Route::get('/stock-opname', [StockOpnameController::class, 'index'])->name('stock-opname.index');
    Route::post('/stock-opname', [StockOpnameController::class, 'store'])->name('stock-opname.store');

    // --- Finance & Laporan ---
    Route::resource('sales', SaleController::class); // Penjualan Cabang
    Route::get('/reports/profit-loss', [ReportController::class, 'profitLoss'])->name('reports.profit-loss');

});

require __DIR__.'/auth.php';