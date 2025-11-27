<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pharmacies', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('adresse');
            $table->string('ville');
            $table->string('quartier')->nullable();
            $table->string('telephone');
            $table->string('email')->unique();
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->time('heure_ouverture');
            $table->time('heure_fermeture');
            $table->boolean('est_actif')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pharmacies');
    }
};
