<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('request_drivers', function (Blueprint $table) {
            $table->string('source')->default('web')->after('status');
            $table->string('phone_number')->nullable()->after('source');
            $table->unsignedBigInteger('whatsapp_conversation_id')->nullable()->after('phone_number');
            $table->timestamp('admin_notified_at')->nullable()->after('whatsapp_conversation_id');
            $table->text('notes')->nullable()->after('admin_notified_at');

            $table->foreign('whatsapp_conversation_id')
                  ->references('id')
                  ->on('whatsapp_conversations')
                  ->onDelete('set null');

            $table->index('source');
        });
    }

    public function down(): void
    {
        Schema::table('request_drivers', function (Blueprint $table) {
            $table->dropForeign(['whatsapp_conversation_id']);
            $table->dropIndex(['source']);
            $table->dropColumn([
                'source',
                'phone_number',
                'whatsapp_conversation_id',
                'admin_notified_at',
                'notes'
            ]);
        });
    }
};
