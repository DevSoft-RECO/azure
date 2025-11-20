<?php

namespace App\Exports;

use App\Models\SolicitudAutorizacion;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SolicitudAutExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return SolicitudAutorizacion::where('estado_cumplimiento', 'Autorizado')
            ->where('estado_gerencia', 'Autorizado')
            ->select(
                'id',
                'usuario_id',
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
                'created_at'
            )
            ->orderBy('id', 'asc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'ID Usuario',
            'Destinatario',
            'Observación Cumplimiento',
            'Observación Gerencia',
            'Autorización Cumplimiento',
            'Rechazo Cumplimiento',
            'Autorización Gerencia',
            'Rechazo Gerencia',
            'Archivo PDF',
            'Estado Cumplimiento',
            'Estado Gerencia',
            'Autorización Completa',
            'Fecha de Registro',
        ];
    }
}
