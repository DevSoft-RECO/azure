<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'idagencia',
        'nombre',
        'codigo',
        'tipo_de_usuario',
        'login',
        'clave',      // texto plano, no se cambia
        'password',   // hash para autenticación Laravel
        'condicion',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'condicion' => 'boolean',
    ];

    public function agencia()
    {
        return $this->belongsTo(Agencia::class, 'idagencia');
    }



    /**
     * Mutator para password
     * Se le asigna la misma clave que se ingresó en texto plano
     * Solo hash password, no toca clave
     */
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
        // NO cambiar clave, se mantiene tal cual
    }
}
