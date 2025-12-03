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
        Schema::create('empleados', function (Blueprint $table) {
            $table->id();
            $table->integer('empleadoNumero')->nullable();
            $table->string('empleadoNombre')->nullable();
            $table->string('empleadoPuesto')->nullable();
            $table->string('empleadoDepartamento')->nullable();
            $table->string('empleadoArea')->nullable();
            $table->string('empleadoUnidad')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empleados');
    }
};
