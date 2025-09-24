<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aire extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'ubicacion_aula',
        'marca',
        'modelo',
        'capacidad_btu',
        'temperatura_actual',
        'modo',
        'velocidad_ventilador',
        'estado',
        'programable',
        'configuracion'
    ];
}