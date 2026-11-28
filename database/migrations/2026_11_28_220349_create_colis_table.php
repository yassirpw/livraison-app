<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create('colis', function (Blueprint $table) {
        $table->id();
        $table->string('numero_suivi')->unique(); // Ex: NEXA-12345
        $table->string('nom_expediteur');
        $table->string('adresse_destination');
        $table->string('statut')->default('En attente'); // En attente, En cours, Livré
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Lie le colis à un client
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('colis');
    }
};
