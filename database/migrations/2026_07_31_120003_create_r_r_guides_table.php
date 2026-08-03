<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('r_r_guides', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('request_id');
            $table->unsignedBigInteger('guide_id');
            $table->string('status')->default('not reserved');

            $table->foreign('request_id')->references('id')->on('request_guides');
            $table->foreign('guide_id')->references('id')->on('guides');
            $table->timestamps();
            $table->engine = 'MyISAM';
        });
    }

    public function down()
    {
        Schema::dropIfExists('r_r_guides');
    }
};
