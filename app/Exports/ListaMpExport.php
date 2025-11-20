<?php

namespace App\Exports;

use App\Models\Lista_mp;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ListaMpExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Lista_mp::select(
            'iddatos',
            'nombre',
            'tipo_identificacion',
            'registro',
            'cui',
            'pasaporte',
            'lugar_origen',
            'fecha_respuesta',
            'nit',
            'fecha_of',
            'fiscalia',
            'oficio',
            'tipo_p',
            'fecha_cooperativa',
            'fecha_cumplimiento',
            'created_at',
            'updated_at'
        )->orderBy('iddatos', 'asc')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nombre',
            'Tipo identificación',
            'Registro',
            'CUI',
            'Pasaporte',
            'Lugar origen',
            'Fecha respuesta',
            'NIT',
            'Fecha oficio',
            'Fiscalía',
            'Oficio',
            'Tipo proceso',
            'Fecha cooperativa',
            'Fecha cumplimiento',
            'Creado',
            'Actualizado'
        ];
    }
}
