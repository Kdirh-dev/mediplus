<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['client', 'pharmacien', 'admin'])->default('client');
            $table->foreignId('pharmacie_id')->nullable()->constrained('pharmacies')->onDelete('set null');
            $table->string('telephone')->nullable();
            $table->string('adresse')->nullable();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'telephone', 'adresse']);
            $table->dropForeign(['pharmacie_id']);
            $table->dropColumn('pharmacie_id');
        });
    }
};
