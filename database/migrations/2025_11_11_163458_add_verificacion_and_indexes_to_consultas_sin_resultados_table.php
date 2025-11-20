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
        Schema::table('consultas_sin_resultados', function (Blueprint $table) {
            // 🔹 Agregar columna "verificacion" si no existe
            if (!Schema::hasColumn('consultas_sin_resultados', 'verificacion')) {
                $table->enum('verificacion', ['sin verificar', 'verificado'])
                      ->default('sin verificar')
                      ->after('fecha_consulta')
                      ->index();
            }

            // 🔹 Agregar índices (solo si no existen)
            $table->index('nombre_buscado');
            $table->index('tipo_reporte');
            $table->index('fecha_consulta');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('consultas_sin_resultados', function (Blueprint $table) {
            // Eliminar los índices
            $table->dropIndex(['nombre_buscado']);
            $table->dropIndex(['tipo_reporte']);
            $table->dropIndex(['fecha_consulta']);

            // Eliminar la columna "verificacion"
            $table->dropColumn('verificacion');
        });
    }
};
