<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('kategori_barang')->insert([
            [
                'id' => 1,
                'nama_kategori' => 'Elektronik'
            ],
            [
                'id' => 2,
                'nama_kategori' => 'Pakaian'
            ],
            [
                'id' => 3,
                'nama_kategori' => 'Makanan'
            ],
            [
                'id' => 4,
                'nama_kategori' => 'Minuman'
            ],
            [
                'id' => 5,
                'nama_kategori' => 'Peralatan Rumah Tangga'
            ],
        ]);
    }
}
