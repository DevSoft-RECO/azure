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
        Schema::table('listas_mp', function (Blueprint $table) {
            $table->string('fiscalia')->nullable()->after('fecha_of');
            $table->date('fecha_cooperativa')->nullable()->after('tipo_p');
            $table->date('fecha_cumplimiento')->nullable()->after('fecha_cooperativa');
            if (!Schema::hasColumn('listas_mp', 'created_at') && !Schema::hasColumn('listas_mp', 'updated_at')) {
                $table->timestamps();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('listas_mp', function (Blueprint $table) {
            $table->dropColumn(['fiscalia', 'fecha_cooperativa', 'fecha_cumplimiento', 'created_at', 'updated_at']);
        });
    }
};
