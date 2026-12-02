<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detalle_pedido', function (Blueprint $table) {
            $table->id('id_detalle_pedido');
            $table->integer('cantidad');
            $table->decimal('valor_unitario',10,2);
            $table->foreignId('id_pedidos')->constrained('pedidos','id_pedidos')->cascadeOnDelete();
            $table->foreignId('id_productos')->constrained('productos','id_productos');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_pedido');
    }
};
