<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rol', function (Blueprint $table) {
            $table->increments('id_rol');
            $table->string('nombre', 50)->unique();
        });

        Schema::create('usuario', function (Blueprint $table) {
            $table->increments('id_usuario');
            $table->string('correo', 150)->unique();
            $table->string('contrasena', 255);
            $table->unsignedInteger('id_rol');

            $table->foreign('id_rol')
                ->references('id_rol')
                ->on('rol');
        });

        Schema::create('categoria', function (Blueprint $table) {
            $table->increments('id_categoria');
            $table->string('nombre', 100)->unique();
        });

        Schema::create('producto', function (Blueprint $table) {
            $table->increments('id_producto');
            $table->string('codigo_barra', 50)->unique();
            $table->string('nombre', 150);
            $table->string('marca', 100)->nullable();
            $table->string('descripcion', 255)->nullable();
            $table->boolean('activo')->default(true);
            $table->unsignedInteger('id_categoria');

            $table->foreign('id_categoria')
                ->references('id_categoria')
                ->on('categoria');
        });

        Schema::create('sucursal', function (Blueprint $table) {
            $table->increments('id_sucursal');
            $table->string('nombre', 150);
            $table->string('direccion', 255);
            $table->string('comuna', 100);
            $table->boolean('activo')->default(true);
        });

        Schema::create('precio', function (Blueprint $table) {
            $table->increments('id_precio');
            $table->decimal('valor', 10, 2);
            $table->dateTime('fecha_hora')->useCurrent();
            $table->unsignedInteger('id_usuario');
            $table->unsignedInteger('id_producto');
            $table->unsignedInteger('id_sucursal');

            $table->foreign('id_usuario')
                ->references('id_usuario')
                ->on('usuario');

            $table->foreign('id_producto')
                ->references('id_producto')
                ->on('producto');

            $table->foreign('id_sucursal')
                ->references('id_sucursal')
                ->on('sucursal');
        });

    if (DB::connection()->getDriverName() === 'mysql') {
    DB::statement("
        ALTER TABLE precio
        ADD CONSTRAINT chk_precio_positivo
        CHECK (valor > 0)
    ");
}
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('precio');
        Schema::dropIfExists('producto');
        Schema::dropIfExists('sucursal');
        Schema::dropIfExists('categoria');
        Schema::dropIfExists('usuario');
        Schema::dropIfExists('rol');
    }
};