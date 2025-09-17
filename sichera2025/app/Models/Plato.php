<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plato extends Model
{
        use HasFactory;

    protected $fillable = [
        'idcategoriaplatos',
        'nombre',
        'descripcion',
        'precio',
        'tipo',
    ];

    // app/Models/Plato.php
    public function categoria()
    {
        return $this->belongsTo(PlatoCategoria::class, 'plato_categoria_id');
    }   //
}
