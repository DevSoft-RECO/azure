<?php


namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;



use Maatwebsite\Excel\Facades\Excel;

// Importa tus Exports
use App\Exports\ListaMpExport;
use App\Exports\ListaCreditoExport;
use App\Exports\SolicitudAutExport;


class ExportGeneralController extends Controller
{
    /**
     * Exporta TODOS los registros de Lista MP sin filtros
     */
    public function exportListaMp()
    {
        return Excel::download(
            new ListaMpExport,
            'listas_mp_todos.xlsx'
        );
    }

        public function exportListaCredito()
    {
        return Excel::download(
            new ListaCreditoExport,
            'listas_Credito_todos.xlsx'
        );
    }

        public function exportSolicitudesAutorizadas()

    {
        return Excel::download(
            new SolicitudAutExport,
            'listas_solicitudes_autorizacion_todos.xlsx'
        );
    }

    /**
     * Exporta TODOS los registros de Tabla 2
     */
    // public function exportTabla2()
    // {
    //     return Excel::download(
    //         new Tabla2Export,
    //         'tabla2_todos.xlsx'
    //     );
    // }


}
