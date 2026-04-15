<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('historiques', function (Blueprint $table) {
            $table->id();

            // On définit la colonne
            $table->unsignedBigInteger('id_colis');

            $table->string('statut');
            $table->text('commentaire')->nullable();
            $table->timestamps();

            // On ajoute la contrainte de clé étrangère
            // Vérifie bien que 'colis' est le nom exact de ta table en BDD
            $table->foreign('id_colis')
                ->references('id_colis')
                ->on('colis')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historiques');
    }
};
