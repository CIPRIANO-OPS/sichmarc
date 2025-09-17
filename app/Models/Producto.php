<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';
    protected $primaryKey = 'pk';

    protected $fillable = [
        'idProducto', 
        'nombre', 
        'codigobarra', 
        'pventa', 
        'pcompra', 
        'stock'
    ];
    //
}
