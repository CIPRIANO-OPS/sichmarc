<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductoCategoria extends Model
{
    protected $table = 'producto_categorias';

    protected $fillable = [
        'nombre',
        'estado'
    ];
    //
}
