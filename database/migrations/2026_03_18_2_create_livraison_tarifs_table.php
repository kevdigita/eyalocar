<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tarifs par type de véhicule (modifiables uniquement par l'admin)
        Schema::create('livraison_tarifs', function (Blueprint $table) {
            $table->id();
            $table->enum('vehicle_type', ['moto', 'tricycle', 'fourgonnette'])->unique();
            $table->decimal('prix_par_km', 10, 2)->comment('Prix en XOF par km');
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
            $table->timestamps();
    $table->engine = 'MyISAM';
        });

        // Seed des tarifs par défaut
        DB::table('livraison_tarifs')->insert([
            ['vehicle_type' => 'moto',        'prix_par_km' => 150,  'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['vehicle_type' => 'tricycle',     'prix_par_km' => 250,  'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['vehicle_type' => 'fourgonnette', 'prix_par_km' => 500,  'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('livraison_tarifs');
    }
};

