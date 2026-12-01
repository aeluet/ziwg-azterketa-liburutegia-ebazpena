<?php

namespace Database\Seeders;

use App\Models\Generoa;
use Illuminate\Database\Seeder;

class GeneroaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $generoak = ['Eleberria', 'Poesia', 'Saiakera', 'Komikia', 'Zientzia-fikzioa', 'Haur literatura'];

        foreach ($generoak as $izena) {
            Generoa::create(['izena' => $izena]);
        }
    }
}
