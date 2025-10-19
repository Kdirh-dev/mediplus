<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pharmacie_id')->constrained('pharmacies')->onDelete('cascade');
            $table->foreignId('medicament_id')->constrained()->onDelete('cascade');
            $table->integer('quantite');
            $table->decimal('prix_vente', 10, 2);
            $table->date('date_expiration');
            $table->integer('seuil_alerte')->default(10);
            $table->timestamps();
            
            // Contrainte d'unicité pour éviter les doublons
            $table->unique(['pharmacie_id', 'medicament_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('stocks');
    }
};