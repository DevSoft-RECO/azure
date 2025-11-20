<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SolicitudAutorizacion extends Model
{
    use HasFactory;

    protected $fillable = [
        'usuario_id',
        'agencia_id',
        'destinatario',
        'observacion_cumplimiento',
        'observacion_gerencia',
        'mensaje_autorizacionC',
        'mensaje_rechazadoC',
        'mensaje_autorizacionJ',
        'mensaje_rechazadoJ',
        'pdf_path',
        'estado_cumplimiento',
        'estado_gerencia',
        'autorizacion_completa',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function getPuedeDescargarAttribute()
    {
        return $this->autorizacion_completa === true;
    }

        public function agencia()
    {
        return $this->belongsTo(Agencia::class, 'agencia_id');
    }
}
