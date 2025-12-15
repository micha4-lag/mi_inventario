<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gasto extends Model
{
    public $timestamps = false; // 👈 AGREGAR ESTO

    protected $fillable = [
        'descripcion',
        'monto',
        'fecha'
    ];
}
