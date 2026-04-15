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
            $table->bigIncrements('id_colis');
            $table->string('code_suivi')->unique();
            $table->string('nom_expediteur');
            // Ajout du téléphone expéditeur ici pour être propre dès le départ
            $table->string('telephone_expediteur')->nullable();
            $table->string('nom_destinataire');
            $table->string('telephone_destinataire');

            // On utilise foreignId pour les agences et l'utilisateur
            $table->unsignedBigInteger('agence_depart')->nullable();
            $table->unsignedBigInteger('agence_destination')->nullable();

            $table->string('type_colis');
            $table->text('description')->nullable();
            $table->float('poids');
            $table->integer('prix');
            $table->dateTime('date_envoi');
            $table->string('statut')->default('En attente');

            // --- LA COLONNE MANQUANTE ---
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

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
