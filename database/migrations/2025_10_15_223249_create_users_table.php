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
        // Tabla de usuarios
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // idusuario auto-incrementable
            $table->foreignId('idagencia')->constrained('agencias'); // relación con tabla agencia
            $table->string('nombre'); // nombre del usuario
            $table->string('codigo')->nullable(); // tipo de usuario u otro uso
            $table->string('tipo_de_usuario'); // admin, consultor, asesor, etc.
            $table->string('login')->unique(); // nombre de acceso
            $table->string('clave')->nullable(); // clave en texto plano
            $table->string('password'); // hash para autenticación Laravel
            $table->boolean('condicion')->default(true); // activar/desactivar usuario
            $table->rememberToken(); // para "recordarme"
            $table->timestamps();
        });

        // Tabla de sesiones
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('users');
    }
};
