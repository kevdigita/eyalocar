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
        Schema::create('r_r_cars', function (Blueprint $table) {
            $table->id();
            $table->integer('request_id')->unsigned();
            $table->integer('car_id')->unsigned();
            $table->string('status')->default("not reserved");
            $table->foreign('car_id')->references('id')->on('cars');
            $table->foreign('request_id')->references('id')->on('request_cars');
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
        Schema::dropIfExists('r_r_cars');
    }
};