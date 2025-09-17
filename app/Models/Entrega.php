<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entrega extends Model
{
    protected $table = 'entregas';
    

    protected $fillable = [
        'idcomanda', 
        'idcliente', 
        'estado', 
        'direccion', 
        'precio'
    ];
    //
}
