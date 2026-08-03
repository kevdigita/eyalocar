<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     *'booking_car',
        *'booking_status',
        *'booking_user',
        *'booking_price',
        *'booking_days',
        *'booking_date'
        *'booking_society',
        *'booking_le',
        *'booking_ld',
        *'booking_he',
        *'booking_de',
        *'booking_dd'
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->integer('booking_car');
            $table->foreign('booking_car')->references('id')->on('cars');
            $table->string('booking_status');
            $table->integer('booking_user');
            $table->foreign('booking_user')->references('id')->on('users');
            $table->integer('booking_price')->default(0);
            $table->integer('booking_days')->default(1);
            $table->date('booking_date');
            // LA MODIFICATION A APPORTEE
            $table->string('booking_society')->nullable();
            $table->string('booking_ifu')->nullable();
            $table->string('booking_phone_number')->nullable();
            $table->string('booking_le')->nullable();
            $table->string('booking_ld')->nullable();
            $table->date('booking_de')->nullable();
            $table->date('booking_dd')->nullable();
            $table->time('booking_he')->nullable();
            $table->integer('booking_amount')->default(0);
            $table->string('booking_circuit')->nullable();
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
        Schema::dropIfExists('bookings');
    }
};
