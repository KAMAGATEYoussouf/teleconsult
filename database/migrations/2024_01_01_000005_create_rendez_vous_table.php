<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rendez_vous', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('medecin_id')->constrained('medecins')->cascadeOnDelete();
            $table->dateTime('date_heure');
            $table->enum('statut', [
                'en_attente',   // Patient a pris RDV, médecin pas encore confirmé
                'confirme',     // Médecin a confirmé
                'en_cours',     // Téléconsultation démarrée
                'termine',      // Consultation terminée
                'annule',       // Annulé (patient ou médecin)
                'refuse',       // Refusé par le médecin
            ])->default('en_attente');
            $table->text('motif')->nullable();
            $table->timestamps();

            $table->index(['patient_id', 'statut']);
            $table->index(['medecin_id', 'statut']);
            $table->index('date_heure');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rendez_vous');
    }
};
