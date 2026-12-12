<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('usuarios')) {
            return;
        }

        Schema::create('usuarios', function (Blueprint $table) {
            $table->id('id_usuarios');
            $table->string('nombre', 100);
            $table->string('correo', 150)->unique();
            $table->string('contrasena');
            $table->dateTime('fecha_registro')->useCurrent();
            $table->boolean('estado')->default(true);
            $table->foreignId('id_roles')->constrained('roles', 'id_roles');
        });
    }

    public function down(): void
    {
        // The 2026_11_27 migration owns this table.
    }
};
