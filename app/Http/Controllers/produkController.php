<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\produk; // Import model (sesuai nama file kamu yang huruf kecil)
use App\Http\Resources\ProdukResource; // Import Resource
use App\Http\Requests\StoreProdukRequest; // Import Request Validasi
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        // Ambil data terbaru dengan pagination
        $produk = produk::latest()->paginate(10);
        
        return response()->json([
            'success' => true,
            'message' => 'List Data Produk',
            'data'    => ProdukResource::collection($produk)
        ]);
    }

    public function store(StoreProdukRequest $request)
    {
        // Validasi sudah otomatis jalan di StoreProdukRequest
        $produk = produk::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dibuat',
            'data'    => new ProdukResource($produk)
        ], 201);
    }

    public function show($id)
    {
        // Cari data, kalau gak ketemu otomatis error 404
        $produk = produk::findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail Data Produk',
            'data'    => new ProdukResource($produk)
        ]);
    }

    public function update(StoreProdukRequest $request, $id)
    {
        $produk = produk::findOrFail($id);
        
        $produk->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil diupdate',
            'data'    => new ProdukResource($produk)
        ]);
    }

    public function destroy($id)
    {
        $produk = produk::findOrFail($id);
        
        $produk->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus'
        ]);
    }
}