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
        Schema::create('listas_mp', function (Blueprint $table) {
            $table->integer('iddatos')->autoIncrement()->primary();
            $table->string('nombre');
            $table->string('tipo_identificacion')->nullable();
            $table->string('registro')->nullable();
            $table->string('cui')->nullable();
            $table->string('pasaporte')->nullable();
            $table->string('lugar_origen')->nullable();
            $table->date('fecha_respuesta');
            $table->string('nit')->nullable();
            $table->date('fecha_of')->nullable();
            $table->string('oficio')->nullable();
            $table->string('tipo_p')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('listas_mp');
    }
};

