<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Store; // INI YANG HILANG! Wajib ada baris ini
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetStoreContext
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $user = auth()->user();

            // 1. Jika user terkunci ke satu toko (Staff/Manager)
            if ($user->store_id) {
                session(['active_store_id' => $user->store_id]);
            } 
            // 2. Jika Super Admin belum pilih toko, ambil toko pertama dari database
            elseif (!session()->has('active_store_id')) {
                $firstStore = Store::first();
                if ($firstStore) {
                    session(['active_store_id' => $firstStore->id]);
                }
            }
        }

        return $next($request);
    }
}