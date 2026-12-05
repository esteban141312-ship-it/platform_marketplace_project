<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ImagenesProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $productos = DB::table('productos')->pluck('id_productos');

        foreach ($productos as $productoId) {
            foreach ([1, 2, 3] as $orden) {
                DB::table('imagenes_producto')->insert([
                    'producto_id' => $productoId,
                    'url' => "https://picsum.photos/seed/{$productoId}-{$orden}/600/600",
                    'orden' => $orden,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
