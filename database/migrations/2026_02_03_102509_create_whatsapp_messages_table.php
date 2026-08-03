<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('whatsapp_messages', function (Blueprint $table) {
            $table->id();
             $table->integer('conversation_id');
            $table->foreign('conversation_id')
                  ->references('id')
                  ->on('whatsapp_conversations');
            $table->enum('direction', ['inbound', 'outbound'])
                  ->comment('inbound = reçu, outbound = envoyé');
            $table->text('message');
            $table->string('message_id')->nullable()->comment('ID Ultramsg');
            $table->boolean('delivered')->default(false);
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            $table->index(['conversation_id', 'created_at']);
    $table->engine = 'MyISAM';
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('whatsapp_messages');
    }
};
