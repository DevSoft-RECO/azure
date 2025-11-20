<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('listas_mp', function (Blueprint $table) {
            // 🟩 Nuevo campo "fiscalia"
            // if (!Schema::hasColumn('listas_mp', 'fiscalia')) {
            //     $table->string('fiscalia')->nullable()->after('tipo_p');
            // }

            // 🧩 Crear índices solo si no existen
            $table->index('nombre', 'idx_nombre');
            $table->index('cui', 'idx_cui');
            $table->index('pasaporte', 'idx_pasaporte');

            // (Opcional) FULLTEXT index para búsquedas más rápidas
            // $table->fullText(['nombre', 'cui', 'pasaporte'], 'fulltext_busqueda');
        });
    }

    public function down(): void
    {
        Schema::table('listas_mp', function (Blueprint $table) {
            // $table->dropColumn('fiscalia');
            $table->dropIndex('idx_nombre');
            $table->dropIndex('idx_cui');
            $table->dropIndex('idx_pasaporte');
            // $table->dropFullText('fulltext_busqueda');
        });
    }
};
