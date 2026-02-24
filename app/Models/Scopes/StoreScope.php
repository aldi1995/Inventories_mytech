<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class StoreScope implements Scope
{
    /**
     * Terapkan scope ke Builder Eloquent.
     */
    public function apply(Builder $builder, Model $model)
    {
        // Jika ada store_id di session, filter semua query berdasarkan itu
        if (session()->has('active_store_id')) {
            $builder->where($model->getTable() . '.store_id', session()->get('active_store_id'));
        }
    }
}