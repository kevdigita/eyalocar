<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('livreurs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('phone_number')->nullable();
            $table->enum('vehicle_type', ['moto', 'tricycle', 'fourgonnette']);
            $table->string('vehicle_plate')->nullable()->comment('Immatriculation du véhicule');
            $table->boolean('is_available')->default(true);
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $table->decimal('latitude', 10, 8)->nullable()->comment('Position GPS actuelle');
            $table->decimal('longitude', 11, 8)->nullable()->comment('Position GPS actuelle');
            $table->timestamp('last_position_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('user_id');
            $table->index('status');
            $table->index('vehicle_type');
    $table->engine = 'MyISAM';
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('livreurs');
    }
};
