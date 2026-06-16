<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ordonnances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teleconsultation_id')->constrained('teleconsultations')->cascadeOnDelete();
            $table->foreignId('medecin_id')->constrained('medecins');
            $table->foreignId('patient_id')->constrained('patients');
            $table->date('date_emission');
            $table->json('liste_medicaments')->comment('[ {nom, dosage, duree, instructions} ]');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ordonnances');
    }
};
