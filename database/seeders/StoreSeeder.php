<?php

namespace Database\Seeders;

use App\Models\Store;
use Illuminate\Database\Seeder;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        Store::create([
            'name' => 'Gudang Pusat - Jakarta',
            'code' => 'WH-JKT-01',
            'address' => 'Jl. Industri No. 1, Jakarta',
            'is_active' => true
        ]);

        Store::create([
            'name' => 'Cabang Surabaya',
            'code' => 'BR-SUB-01',
            'address' => 'Jl. Pahlawan No. 10, Surabaya',
            'is_active' => true
        ]);
    }
}