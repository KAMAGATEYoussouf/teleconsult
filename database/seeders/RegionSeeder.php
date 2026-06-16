<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RegionSeeder extends Seeder
{
    public function run(): void
    {
        $regions = [
        'Kadiogo',
        'Guiriko',
        'Goulmou',
        'Bankui',
        'Djôrô',
        'Kuilsé',
        'Liptako',
        'Nando',
        'Nakambé',
        'Nazinon',
        'Sirba',
        'Tannounyan',
        'Tapoa',
        'Sourou',
        ];

        foreach ($regions as $nom) {
            DB::table('regions')->insertOrIgnore([
                'nom'        => $nom,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
