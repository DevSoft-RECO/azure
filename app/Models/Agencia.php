<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agencia extends Model
{
    use HasFactory;

    protected $table = 'agencias';

    protected $fillable = [
        'numero_agencia',
        'nombre',
        'ubicacion',
        'gerente',
    ];

    /**
     * Relación: una agencia tiene muchos usuarios
     */
    public function users()
    {
        return $this->hasMany(User::class, 'idagencia');
    }
}
