<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table pour stocker l'historique des positions GPS des livreurs en cours de livraison.
     * Utilisée pour le suivi en temps réel côté client.
     */
    public function up(): void
    {
        Schema::create('livreur_positions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('livreur_id');
            $table->foreign('livreur_id')->references('id')->on('livreurs')->onDelete('cascade');
            $table->unsignedBigInteger('livraison_id')->nullable();
            $table->foreign('livraison_id')->references('id')->on('livraisons')->onDelete('set null');
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->decimal('vitesse_kmh', 5, 2)->nullable();
            $table->timestamp('recorded_at');
            $table->index(['livreur_id', 'livraison_id', 'recorded_at']);
    $table->engine = 'MyISAM';
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('livreur_positions');
    }
};
