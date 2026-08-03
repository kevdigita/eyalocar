<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('whatsapp_conversations', function (Blueprint $table) {
            $table->id();
            $table->string('phone_number')->index()->comment('Numéro WhatsApp du client');
            $table->string('state')->default('initial')->comment('État actuel de la conversation');
            $table->json('context')->nullable()->comment('Données collectées durant la conversation');
            $table->timestamp('last_interaction_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Index composite pour nettoyage automatique
            $table->index(['last_interaction_at', 'is_active']);
    $table->engine = 'MyISAM';
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('whatsapp_conversations');
    }
};
