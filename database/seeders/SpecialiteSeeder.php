<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SpecialiteSeeder extends Seeder
{
    public function run(): void
    {
        $specialites = [
            'Cardiologie',
            'Diabétologie',
            'Pneumologie',
            'Neurologie',
            'Endocrinologie',
            'Rhumatologie',
            'Néphrologie',
            'Psychiatrie',
        ];

        foreach ($specialites as $nom) {
            DB::table('specialites')->insertOrIgnore([
                'nom'        => $nom,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
