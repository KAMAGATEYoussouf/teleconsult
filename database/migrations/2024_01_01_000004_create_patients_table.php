<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('utilisateur_id')->constrained('utilisateurs')->cascadeOnDelete();
            $table->integer('numero_dossier_medical')->unique()->nullable();
            $table->boolean('montre_associee')->default(false);
            $table->timestamps();
        });

        Schema::create('dossier_medicaux', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->text('antecedents')->nullable();
            $table->text('allergies')->nullable();
            $table->float('taille')->nullable()->comment('cm');
            $table->float('poids')->nullable()->comment('kg');
            $table->string('groupe_sanguin', 10)->nullable();
            $table->timestamp('derniere_mise_a_jour')->nullable();
            $table->timestamp('date_creation')->useCurrent();
            $table->string('maladies_chroniques')->nullable();
            $table->string('traitements_en_cours')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dossier_medicaux');
        Schema::dropIfExists('patients');
    }
};
