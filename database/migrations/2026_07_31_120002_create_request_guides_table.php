<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('request_guides', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users');

            $table->string('country')->nullable();
            $table->string('city')->nullable();
            $table->string('tourist_site')->nullable();
            $table->string('language')->nullable();
            $table->string('guide_nationality')->nullable();
            $table->string('service_type')->nullable();
            $table->integer('experience_min')->nullable();
            $table->string('status')->default('Pending');

            $table->string('source')->default('web');
            $table->string('phone_number')->nullable();
            $table->unsignedBigInteger('whatsapp_conversation_id')->nullable();
            $table->timestamp('admin_notified_at')->nullable();
            $table->text('notes')->nullable();

            $table->foreign('whatsapp_conversation_id')
                  ->references('id')
                  ->on('whatsapp_conversations')
                  ->onDelete('set null');

            $table->index('source');
            $table->timestamps();
            $table->engine = 'MyISAM';
        });
    }

    public function down()
    {
        Schema::dropIfExists('request_guides');
    }
};
