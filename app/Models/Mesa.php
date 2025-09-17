<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mesa extends Model
{
    protected $table = 'mesas';
    protected $primaryKey = 'pk'; // Si usas 'pk' como clave primaria

    protected $fillable = [
        'id',
        'estado',
        'numero',
    ];
    //
}
