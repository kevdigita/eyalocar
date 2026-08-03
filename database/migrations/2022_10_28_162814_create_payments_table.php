


<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 'payment_booking',
        *'payment_method',
        *'payment_amount',
        *'payment_reference',
        *'payment_status',
        *'payment_date'
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->integer('payment_booking');
            $table->foreign('payment_booking')->references('id')->on('bookings');
            $table->string('payment_method');
            $table->integer('payment_amount')->default(0);
            $table->string('payment_reference')->nullable();
            $table->string('payment_status');
            $table->string('admin_validation')->default('Pending');
            $table->date('payment_date');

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
        Schema::dropIfExists('payments');
    }
};