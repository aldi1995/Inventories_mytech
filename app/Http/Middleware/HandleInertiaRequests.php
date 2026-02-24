<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            
            // Konteks Autentikasi
            'auth' => [
                'user' => $request->user(),
            ],

            // Konteks Multi-Store (Data Asli dari Database)
            'stores' => \App\Models\Store::all(['id', 'name']),
            'active_store_id' => session('active_store_id'),

            // Security Token
            'csrf_token' => csrf_token(),
        ];
    }
}