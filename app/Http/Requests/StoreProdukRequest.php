<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProdukRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            // PERHATIKAN BARIS INI:
            // 1. Ubah 'string' jadi 'integer' (sesuai migration kamu yg tipe datanya integer)
            // 2. Ubah 'unique:produk,kodeBarang' jadi 'unique:produks,kode_barang' (sesuai nama tabel & kolom di database)
            'kode_barang' => 'required|integer|unique:produk,kode_barang',
            
            'nama_barang' => 'required|string|max:255',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'deskripsi'   => 'nullable|string',
            'gambar'      => 'nullable|string',
            'kategori'    => 'required|string',
            'expiredDate' => 'nullable|date',
            'rating'      => 'nullable|numeric|min:0|max:5'
        ];
    }
}