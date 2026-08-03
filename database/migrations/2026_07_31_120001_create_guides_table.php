<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('guides', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('guide_user');
            $table->foreign('guide_user')->references('id')->on('users');

            $table->string('guide_firstname');
            $table->string('guide_lastname');
            $table->string('guide_photo')->nullable();
            $table->string('guide_gender')->nullable();
            $table->integer('guide_age')->nullable();
            $table->string('guide_nationality')->nullable();
            $table->string('guide_country')->nullable();
            $table->string('guide_email');
            $table->string('guide_whatsapp');
            $table->json('guide_languages')->nullable();
            $table->text('guide_bio')->nullable();
            $table->integer('guide_experience_years')->nullable();
            $table->json('guide_specialties')->nullable();
            $table->boolean('guide_has_certification')->default(false);
            $table->string('guide_certification_file')->nullable();
            $table->json('guide_cities')->nullable();
            $table->json('guide_tourist_sites')->nullable();
            $table->json('guide_services')->nullable();
            $table->decimal('guide_rate', 10, 2)->nullable();
            $table->string('guide_availability')->nullable();
            $table->string('guide_status')->default('Pending');
            $table->timestamps();
            $table->engine = 'MyISAM';
        });
    }

    public function down()
    {
        Schema::dropIfExists('guides');
    }
};
