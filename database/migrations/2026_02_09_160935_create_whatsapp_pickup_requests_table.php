<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('whatsapp_pickup_requests', function (Blueprint $table) {
            $table->id();
              $table->integer('user_id')->nullable();

$table->foreign('user_id')
      ->references('id')
      ->on('users')
      ->onDelete('cascade');
            $table->string('phone_number');
            $table->enum('pickup_location', ['airport', 'other'])
                  ->comment('Lieu de prise en charge');
            $table->enum('client_type', ['individual', 'corporate'])
                  ->comment('Type de client');
              $table->integer('whatsapp_conversation_id')->nullable();
            $table->foreign('whatsapp_conversation_id')
                  ->references('id')
                  ->on('whatsapp_conversations');
            $table->enum('status', ['pending', 'processing', 'completed', 'cancelled'])
                  ->default('pending');
            $table->timestamp('admin_notified_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
    $table->engine = 'MyISAM';
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('whatsapp_pickup_requests');
    }
};
