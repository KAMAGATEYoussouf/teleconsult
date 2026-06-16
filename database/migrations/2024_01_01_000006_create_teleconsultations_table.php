<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teleconsultations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rendez_vous_id')->constrained('rendez_vous')->cascadeOnDelete();
            $table->foreignId('medecin_id')->constrained('medecins');
            $table->foreignId('patient_id')->constrained('patients');
            $table->string('lien_visio')->nullable()->comment('URL WebRTC / Jitsi / autre');
            $table->enum('statut', [
                'planifiee',
                'en_cours',
                'terminee',
                'annulee',
            ])->default('planifiee');
            $table->decimal('montant', 10, 2)->default(0);
            $table->timestamp('debut_at')->nullable();
            $table->timestamp('fin_at')->nullable();
            $table->text('diagnostic')->nullable();
            $table->text('notes')->nullable();
            $table->text('conseils')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teleconsultations');
    }
};
