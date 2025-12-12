<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'nama_barang',
        'kategori_barang',
        'kode_barang',
        'warna',
        'barcode',
        'rincian_yard',
    ];
}
