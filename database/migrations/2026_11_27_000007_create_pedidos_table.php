<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id('id_pedidos');
            $table->dateTime('fecha')->useCurrent();
            $table->decimal('subtotal',12,2);
            $table->decimal('total',12,2);
            $table->foreignId('id_usuarios')->constrained('usuarios','id_usuarios');
            $table->foreignId('id_estados')->constrained('estados','id_estados');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
