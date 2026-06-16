<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expediteur_id')->constrained('utilisateurs')->cascadeOnDelete();
            $table->foreignId('destinataire_id')->constrained('utilisateurs')->cascadeOnDelete();
            $table->text('contenu');
            $table->dateTime('date_envoi')->useCurrent();
            $table->boolean('est_lu')->default(false);
            $table->timestamps();

            $table->index(['expediteur_id', 'destinataire_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
