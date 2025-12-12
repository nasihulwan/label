<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Product::create([
            'nama_barang' => 'Kaos Polos',
            'kategori_barang' => 'Pakaian',
            'kode_barang' => 'KP001',
            'warna' => 'Merah',
            'barcode' => '123456789012',
            'rincian_yard' => '100% Katun, 1.5 yard per pcs',
        ]);

        \App\Models\Product::create([
            'nama_barang' => 'Celana Jeans',
            'kategori_barang' => 'Pakaian',
            'kode_barang' => 'CJ001',
            'warna' => 'Biru',
            'barcode' => '123456789013',
            'rincian_yard' => 'Denim, 2 yard per pcs',
        ]);

        \App\Models\Product::create([
            'nama_barang' => 'Sepatu Sneakers',
            'kategori_barang' => 'Sepatu',
            'kode_barang' => 'SS001',
            'warna' => 'Hitam',
            'barcode' => '123456789014',
            'rincian_yard' => 'Kulit sintetis, tidak menggunakan yard',
        ]);
    }
}
