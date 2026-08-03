<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('r_r_drivers', function (Blueprint $table) {
            $table->id();
            $table->integer('request_id')->unsigned();
            $table->integer('driver_id')->unsigned();
            $table->string('status')->default("not reserved");
            
            $table->foreign('driver_id')->references('id')->on('drivers');
            $table->foreign('request_id')->references('id')->on('request_drivers');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('r_r_drivers');
    }
};