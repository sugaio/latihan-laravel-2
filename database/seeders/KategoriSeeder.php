<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategories = ['Makanan', 'Pakaian', 'Perabotan', 'Sabun'];

        foreach ($kategories as $item) {
            Kategori::create([
                'nama' => $item,
            ]);
        }
    }
}
