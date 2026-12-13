<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detalle_carrito', function (Blueprint $table) {
            $table->id('id_detalle_carrito');
            $table->integer('cantidad');
            $table->foreignId('id_carritos')->constrained('carritos','id_carritos')->cascadeOnDelete();
            $table->foreignId('id_productos')->constrained('productos','id_productos');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_carrito');
    }
};
