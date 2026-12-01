<?php

namespace Database\Seeders;

use App\Models\Egilea;
use Illuminate\Database\Seeder;

class EgileaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $egileak = [
            ['izena' => 'Bernardo Atxaga', 'herrialdea' => 'Euskal Herria'],
            ['izena' => 'Kirmen Uribe', 'herrialdea' => 'Euskal Herria'],
            ['izena' => 'Miren Agur Meabe', 'herrialdea' => 'Euskal Herria'],
            ['izena' => 'Ursula K. Le Guin', 'herrialdea' => 'AEB'],
            ['izena' => 'Italo Calvino', 'herrialdea' => 'Italia'],
        ];

        foreach ($egileak as $egilea) {
            Egilea::create($egilea);
        }
    }
}
