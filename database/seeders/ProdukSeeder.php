<?php

namespace Database\Seeders;

use App\Models\produk;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        produk::insert([
            [
                'kode_barang' => 1001, 
                'nama_barang' => 'Laptop Gaming',
                'harga' => 15000000,
                'stok' => 5,
                'kategori' => 'Elektronik',
                'rating' => 4.5,
                'deskripsi' => 'Laptop gaming performa tinggi',
                'gambar' => 'laptop.jpg',
                'expiredDate' => '2030-12-31',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'kode_barang' => 1002,
                'nama_barang' => 'Mouse Wireless',
                'harga' => 200000,
                'stok' => 20,
                'kategori' => 'Aksesoris',
                'rating' => 4.2,
                'deskripsi' => 'Mouse tanpa kabel responsif',
                'gambar' => 'mouse.jpg',
                'expiredDate' => '2030-12-31',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'kode_barang' => 1003,
                'nama_barang' => 'Keyboard Mechanical',
                'harga' => 500000,
                'stok' => 15,
                'kategori' => 'Aksesoris',
                'rating' => 4.6,
                'deskripsi' => 'Keyboard mechanical blue switch',
                'gambar' => 'keyboard.jpg',
                'expiredDate' => '2030-12-31',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'kode_barang' => 1004,
                'nama_barang' => 'Monitor 24 Inch',
                'harga' => 2500000,
                'stok' => 8,
                'kategori' => 'Elektronik',
                'rating' => 4.3,
                'deskripsi' => 'Monitor LED Full HD',
                'gambar' => 'monitor.jpg',
                'expiredDate' => '2030-12-31',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'kode_barang' => 1005,
                'nama_barang' => 'Flashdisk 64GB',
                'harga' => 100000,
                'stok' => 50,
                'kategori' => 'Storage',
                'rating' => 4.1,
                'deskripsi' => 'Penyimpanan portabel 64GB',
                'gambar' => 'flashdisk.jpg',
                'expiredDate' => '2030-12-31',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ]);
    }
}