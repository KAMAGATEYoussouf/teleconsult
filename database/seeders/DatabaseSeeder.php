<?php

namespace Database\Seeders;

use Database\Seeders\RegionSeeder;
use Database\Seeders\SpecialiteSeeder;
use Database\Seeders\UtilisateurSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RegionSeeder::class,
            SpecialiteSeeder::class,
            UtilisateurSeeder::class,
        ]);
    }
}
