<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('medicaments', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->text('description')->nullable();
            $table->string('forme_galenique')->nullable(); // Comprimé, sirop, etc.
            $table->string('dosage')->nullable();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->boolean('est_prescription')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('medicaments');
    }
};
