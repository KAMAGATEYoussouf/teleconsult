<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('utilisateurs', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            $table->string('email')->unique();
            $table->string('mot_de_passe');
            $table->string('telephone', 20)->nullable();
            $table->date('date_naissance')->nullable();
            $table->string('civilite')->nullable();       // M. / Mme
            $table->enum('role', ['patient', 'medecin', 'admin'])->default('patient');
            $table->enum('statut', ['actif', 'inactif', 'suspendu'])->default('actif');
            $table->string('adresse')->nullable();
            $table->string('photo_profil')->nullable();
            $table->timestamp('dernier_acces')->nullable();
            $table->timestamp('date_creation')->useCurrent();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('utilisateurs');
    }
};
