<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('barangs')->insert([
            [
                'kategori_id' => 1, // Elektronik
                'kode_barang' => 'BRG001',
                'nama_barang' => 'Laptop ASUS',
                'harga' => 15000000,
            ],
            [
                'kategori_id' => 2, // Pakaian
                'kode_barang' => 'BRG002',
                'nama_barang' => 'Kaos Polos',
                'harga' => 50000,
            ],
            [
                'kategori_id' => 3, // Makanan
                'kode_barang' => 'BRG003',
                'nama_barang' => 'Coklat Batang',
                'harga' => 20000,
            ],
            [
                'kategori_id' => 4, // Minuman
                'kode_barang' => 'BRG004',
                'nama_barang' => 'Air Mineral 600ml',
                'harga' => 7000,  
            ],
        ]);
    }
}
