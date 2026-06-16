<?php

namespace Database\Seeders;

use App\Models\Utilisateur;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UtilisateurSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin ──────────────────────────────────────────────────────────────
        Utilisateur::create([
            'email'        => 'admin@kibarasante.bf',
            'nom'          => 'Admin',
            'prenom'       => 'Kibara',
            'mot_de_passe' => Hash::make('password'),
            'role'         => 'admin',
            'statut'       => 'actif',
            'telephone'    => '+22600000000',
        ]);
    }
}
