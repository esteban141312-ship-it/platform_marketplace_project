<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';
    protected $primaryKey = 'id_productos';
    public $timestamps = false;
    
    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'stock',
        'stock_minimo',
        'imagenes',
        'estado',
        'id_categorias',
        'id_usuarios',
    ];    
}

    

