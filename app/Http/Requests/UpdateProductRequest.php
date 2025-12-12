<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_barang' => 'required|string|max:255',
            'kategori_barang' => 'required|string|max:255',
            'kode_barang' => 'required|string|max:255',
            'warna' => 'required|string|max:255',
            'barcode' => 'required|string|max:255',
            'rincian_yard' => 'required|string',
        ];
    }
}
