<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@pos.test'],
            ['name' => 'Administrator', 'password' => Hash::make('password'), 'email_verified_at' => now()]
        );

        User::firstOrCreate(
            ['email' => 'kasir@pos.test'],
            ['name' => 'Kasir', 'password' => Hash::make('password'), 'email_verified_at' => now()]
        );

        $products = [
            ['kode_barcode' => '8991234567890', 'nama_produk' => 'Air Mineral 600ml', 'harga_beli' => 2500, 'harga_jual' => 4000, 'stok' => 50],
            ['kode_barcode' => '8991234567891', 'nama_produk' => 'Snack Kentang', 'harga_beli' => 5000, 'harga_jual' => 8000, 'stok' => 30],
            ['kode_barcode' => '8991234567892', 'nama_produk' => 'Kopi Sachet', 'harga_beli' => 1500, 'harga_jual' => 3000, 'stok' => 100],
            ['kode_barcode' => '8991234567893', 'nama_produk' => 'Mie Instan Goreng', 'harga_beli' => 2200, 'harga_jual' => 3500, 'stok' => 60],
            ['kode_barcode' => null, 'nama_produk' => 'Tisu Basah', 'harga_beli' => 8000, 'harga_jual' => 12000, 'stok' => 20],
        ];

        foreach ($products as $p) {
            Product::firstOrCreate(['nama_produk' => $p['nama_produk']], $p);
        }
    }
}
