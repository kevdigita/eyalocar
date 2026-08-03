<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('request_cars', function (Blueprint $table) {
            // Champs WhatsApp
            $table->string('source')->default('web')->after('status')
                  ->comment('Source de la demande: web, whatsapp, app');
            $table->string('phone_number')->nullable()->after('source')
                  ->comment('Numéro WhatsApp si source = whatsapp');
            $table->integer('rental_days')->nullable()->after('phone_number')
                  ->comment('Nombre de jours de location');
            $table->unsignedBigInteger('whatsapp_conversation_id')->nullable()->after('rental_days');
            $table->timestamp('admin_notified_at')->nullable()->after('whatsapp_conversation_id')
                  ->comment('Date de notification de l\'admin');
            $table->text('notes')->nullable()->after('admin_notified_at');

            // Clé étrangère
            $table->foreign('whatsapp_conversation_id')
                  ->references('id')
                  ->on('whatsapp_conversations')
                  ->onDelete('set null');

            // Index pour filtres
            $table->index('source');
        });
    }

    public function down(): void
    {
        Schema::table('request_cars', function (Blueprint $table) {
            $table->dropForeign(['whatsapp_conversation_id']);
            $table->dropIndex(['source']);
            $table->dropColumn([
                'source',
                'phone_number',
                'rental_days',
                'whatsapp_conversation_id',
                'admin_notified_at',
                'notes'
            ]);
        });
    }
};
