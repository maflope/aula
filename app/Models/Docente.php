<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Docente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre_completo',
        'especialidad', 
        'email',
        'telefono',
        'materias',
        'estado',
        'observaciones'
    ];
}