<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lote extends Model
{
    use HasFactory;

    protected $table = 'lotes'; // asegúrate que tu tabla se llama así

    protected $fillable = [
        'nombre',
        'fecha',
        'cantidad_total',
        'cantidad_clasificada',
        'cantidad_pendiente',
        'estado'
    ];
}
