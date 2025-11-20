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
        Schema::table('solicitud_autorizacions', function (Blueprint $table) {
            $table->unsignedBigInteger('agencia_id')
                ->nullable()
                ->after('usuario_id');

            $table->foreign('agencia_id')
                ->references('id')
                ->on('agencias')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('solicitud_autorizacions', function (Blueprint $table) {
            $table->dropForeign(['agencia_id']);
            $table->dropColumn('agencia_id');
        });
    }
};
