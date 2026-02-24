<?php

namespace App\Traits;

use App\Models\Scopes\StoreScope;
use Illuminate\Database\Eloquent\Model;

trait BelongsToStore
{
    /**
     * Boot trait untuk merekam event model.
     */
    protected static function bootBelongsToStore()
    {
        // Otomatis tambahkan Global Scope untuk filter data
        static::addGlobalScope(new StoreScope);

        // Otomatis isi store_id saat create data baru
        static::creating(function (Model $model) {
            if (session()->has('active_store_id')) {
                $model->store_id = session()->get('active_store_id');
            }
        });
    }
}