<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('factures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teleconsultation_id')->constrained('teleconsultations')->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained('patients');
            $table->date('date_facture');
            $table->decimal('montant', 10, 2);
            $table->enum('statut_paiement', [
                'en_attente',
                'paye',
                'echoue',
                'rembourse',
            ])->default('en_attente');
            $table->string('mode_paiement')->nullable()->comment('orange|moov|coris|sank');
            $table->string('reference_paiement')->nullable();
            $table->string('numero_telephone_paiement', 20)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('factures');
    }
};
