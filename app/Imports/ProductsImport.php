<?php

namespace App\Imports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Normalize string keys (heading row) to a predictable snake_case form
        $normalized = [];
        foreach ($row as $key => $value) {
            if (is_string($key)) {
                $k = strtolower(trim($key));
                // replace non-alphanumeric with underscore
                $k = preg_replace('/[^a-z0-9]+/', '_', $k);
                $normalized[$k] = $value;
            }
        }

        // If no string keys (possible when headings not detected), fall back to column positions
        if (empty($normalized)) {
            $values = array_values($row);
            $normalized = [
                'nama_barang'     => $values[0] ?? null,
                'kategori'        => $values[1] ?? null,
                'kode_barang'     => $values[2] ?? null,
                'warna'           => $values[3] ?? null,
                'barcode'         => $values[4] ?? null,
                'rincian_yard'    => $values[5] ?? null,
            ];
        }

        // Map common header variations to model attributes
        $nama = $normalized['nama_barang'] ?? $normalized['nama'] ?? $normalized['nama_barang_'] ?? '';
        $kategori = $normalized['kategori_barang'] ?? $normalized['kategori'] ?? '';
        $kode = $normalized['kode_barang'] ?? $normalized['kode'] ?? '';
        $warna = $normalized['warna'] ?? '';
        $barcode = $normalized['barcode'] ?? '';
        $rincian = $normalized['rincian_yard'] ?? $normalized['rincian'] ?? $normalized['yard'] ?? '';

        // Persist the product immediately and return the created model.
        // Using `create()` ensures the record is saved to the database.
        return Product::create([
            'nama_barang'     => $nama,
            'kategori_barang' => $kategori,
            'kode_barang'     => $kode,
            'warna'           => $warna,
            'barcode'         => $barcode,
            'rincian_yard'    => $rincian,
        ]);
    }

    /**
     * Validation rules for each row. Using '*.column' ensures rules
     * are applied per row when using heading rows.
     */
    public function rules(): array
    {
        return [
            '*.nama_barang' => 'required|string',
            '*.kode_barang' => 'required|string',
        ];
    }

    /**
     * Custom validation messages for nicer feedback.
     */
    public function customValidationMessages(): array
    {
        return [
            '*.nama_barang.required' => 'Kolom "nama_barang" harus diisi pada setiap baris.',
            '*.kode_barang.required' => 'Kolom "kode_barang" harus diisi pada setiap baris.',
        ];
    }
}
