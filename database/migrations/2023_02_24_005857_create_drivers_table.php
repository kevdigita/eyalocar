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
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->string('driver_firstname');
            $table->string('driver_lastname');
            $table->string('driver_email');
            $table->string('driver_city');
            $table->string('driver_year');
            $table->string('driver_type');
            $table->string('driver_address');
            $table->string('driver_phone_number');
            $table->string('driver_photo');
            $table->string('driver_permis');
            $table->string('driver_cip');
            $table->integer('driver_user');
            $table->foreign('driver_user')->references('id')->on('users');
            $table->string('driver_status')->default("Pending");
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
        Schema::dropIfExists('drivers');
    }
};