<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TipoIdentidad extends Model
{
     use HasFactory;

    // 🔹 Nombre de la tabla (opcional si sigue la convención)
    protected $table = 'tipo_identidad';

    // 🔹 Campos que se pueden asignar masivamente
    protected $fillable = [
        'nombre',
    ];
}
