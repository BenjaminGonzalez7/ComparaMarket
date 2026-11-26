<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crear las tablas SQL de autenticación.
     *
     * Los productos, categorías, sucursales y precios
     * permanecerán en MongoDB.
     */
    public function up(): void
    {
        // Tabla de roles
        Schema::create('rol', function (Blueprint $table) {
            $table->increments('id_rol');

            $table->string('nombre', 50)->unique();
        });

        // Tabla de usuarios SQL
        Schema::create('usuario', function (Blueprint $table) {
            $table->increments('id_usuario');

            $table->string('correo', 150)->unique();

            // Almacenará contraseñas con hash, nunca texto plano.
            $table->string('contrasena', 255);

            $table->unsignedInteger('id_rol');

            $table->foreign('id_rol')
                ->references('id_rol')
                ->on('rol');
        });
    }

    /**
     * Revertir las tablas en orden inverso.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuario');

        Schema::dropIfExists('rol');
    }
};
