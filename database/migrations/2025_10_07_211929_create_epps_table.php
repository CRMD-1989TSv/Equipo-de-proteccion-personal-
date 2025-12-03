<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('epps', function (Blueprint $table) {
        $table->id();
        $table->string('eppEco', 50);
        $table->string('eppNombre', 100);
        $table->string('eppTalla', 20)->nullable();
        $table->string('eppImagen', 3000)->nullable();
        $table->string('eppUnidades', 100)->nullable();
        $table->string('eppDestino', 100)->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('epps');
    }
};

