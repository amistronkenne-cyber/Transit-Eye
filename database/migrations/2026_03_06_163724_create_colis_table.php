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
            $table->bigIncrements('id_colis'); // Important : minuscule pour correspondre à ton code
            $table->string('code_suivi')->unique();
            $table->string('agence_depart');
            $table->string('type_colis');
            $table->text('description')->nullable();
            $table->float('poids');
            $table->dateTime('date_envoi');
            $table->string('statut')->default('En attente');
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
