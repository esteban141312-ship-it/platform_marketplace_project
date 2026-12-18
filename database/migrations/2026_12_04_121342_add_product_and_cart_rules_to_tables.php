<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
    
        DB::statement('ALTER TABLE productos ADD CONSTRAINT chk_productos_precio_gt_zero CHECK (precio > 0)');
        DB::statement('ALTER TABLE productos ADD CONSTRAINT chk_productos_stock_non_negative CHECK (stock >= 0)');

        Schema::table('detalle_carrito', function (Blueprint $table) {
            $table->unique(['id_carritos', 'id_productos'], 'uq_detalle_carrito_carrito_producto');
        });
    }

    public function down(): void
    {
        Schema::table('detalle_carrito', function (Blueprint $table) {
            $table->dropUnique('uq_detalle_carrito_carrito_producto');
        });

        DB::statement('ALTER TABLE productos DROP CHECK chk_productos_stock_non_negative');
        DB::statement('ALTER TABLE productos DROP CHECK chk_productos_precio_gt_zero');
    }
};