<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id('id_productos');
            $table->string('nombre',150);
            $table->text('descripcion')->nullable();
            $table->decimal('precio',10,2);
            $table->integer('stock');
            $table->integer('stock_minimo')->default(5);
            $table->string('imagenes',255)->nullable();
            $table->boolean('estado')->default(true);
            $table->foreignId('id_categorias')->constrained('categorias','id_categorias');
            $table->foreignId('id_usuarios')->constrained('usuarios','id_usuarios');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
