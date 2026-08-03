<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->integer('minimum_paiement')->default(100); // LE POURCENTAGE DU  PAIEMENT MINIMUM  A FAIRE
            $table->integer('pourcentage_bonus')->default(0); // POURCENTAGE DU  PAIEMENT ATTRIBUER EN BONUS
            $table->integer('limite_bonus')->default(0); // NOMBRE LIMITE DE POINT EN BONUS
            $table->integer('expiration_bonus')->default(30); // En terme de nombre de jours
            $table->boolean('allow_bonus')->default(true); // AUTORISER LE PAIEMENT 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('settings');
    }
};
