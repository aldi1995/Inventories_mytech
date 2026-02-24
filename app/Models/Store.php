<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Store extends Model
{
    use HasUuids, SoftDeletes;

    /**
     * Karena kita pakai UUID, kasih tahu Eloquent 
     * supaya tidak mencari ID angka (integer).
     */
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'code',
        'name',
        'address',
        'phone',
        'is_active'
    ];

    /**
     * Relasi: Satu Toko bisa punya banyak User (Staff/Manager)
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Relasi: Satu Toko punya banyak data Inventori (Stok)
     */
    public function inventories(): HasMany
    {
        return $this->hasMany(Inventory::class);
    }
}