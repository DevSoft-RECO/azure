<?php

namespace App\Exports;

use App\Models\ListaCredito;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ListaCreditoExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return ListaCredito::select(
            'id',
            'id_usuario',
            'dpi',
            'nombre',
            'motivo',
            'descripcion',

        )->orderBy('id', 'asc')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'ID Usuario',
            'DPI',
            'Nombre',
            'Motivo',
            'Descripcion',
        ];
    }
}
