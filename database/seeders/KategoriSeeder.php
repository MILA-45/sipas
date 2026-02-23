<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    $data = [
        'Sarana',
        'Prasana',
        'Lainnya',
    ];

    foreach ($data as $item){
        \App\Models\Kategori::firstOrCreate([
            'ket_kategori'=> $item
        ]);
    }
    }
}
