<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Foco extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'ubicacion_aula',
        'tipo',
        'potencia_w',
        'intensidad',
        'color_temperatura',
        'estado',
        'sensor_movimiento',
        'control_voz',
        'configuracion'
    ];
}