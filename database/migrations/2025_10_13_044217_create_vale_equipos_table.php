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
        Schema::create('vale_equipos', function (Blueprint $table) {
            $table->id();
            $table->String('valeNumero')->nullable();
            $table->String('valeSolicitante')->nullable();
            $table->date('valeFecha')->nullable();
            $table->String('valePuesto')->nullable();
            $table->String('valeArea')->nullable();
            $table->String('valeUnidad')->nullable();
            $table->String('valeEstado')->nullable();

            $table->String('valeNumeroepp')->nullable();
		    $table->String('valeEnombre')->nullable();
            $table->String('valeTalla')->nullable();
            $table->String('valeUnidades')->nullable();
            $table->String('valeImagen', 3000)->nullable();
            $table->String('valeMotivo')->nullable();
            $table->String('valeCantidad')->nullable();
            $table->String('valeEpp')->nullable();
            $table->String('valeEcoepp');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vale_equipos');
    }
};
