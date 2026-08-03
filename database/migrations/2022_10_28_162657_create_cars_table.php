<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 'car_name',
        *'car_reg_no',
        *'car_price',
        *'car_owner',
        *'car_features',
        *'car_status',
        *'car_category', // FOREIGN KEY
        *'car_exterior_img',
        *'car_interior_img',
        *'car_front_img',
        *'car_rear_img',
     *
     * @return void
     */
    public function up()
    {

        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('car_name');
            $table->string('car_reg_no')->unique();
            $table->integer('car_price_by_staff')->default(0);
            $table->integer('car_price')->default(0);
            $table->string('car_owner')->nullable();
            $table->string('car_features')->nullable();
            $table->string('car_year')->nullable();
            $table->string('car_status');
            $table->integer('car_category')->unsigned();
            $table->foreign('car_category')->references('id')->on('categories');
            $table->string('car_exterior_img')->nullable();
            $table->string('car_interior_img')->nullable();
            $table->string('car_front_img')->nullable();
            $table->string('car_rear_img')->nullable();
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
        Schema::dropIfExists('cars');
    }
};