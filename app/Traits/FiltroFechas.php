<?php

namespace App\Traits;

use Carbon\Carbon;

trait FiltroFechas
{
    /**
     * Aplica filtro por rango de fechas a un query.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string|null $fechaInicio
     * @param string|null $fechaFin
     * @param string $columna
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function FiltrarporFechas($query, $fechaInicio, $fechaFin, $columna = 'updated_at')
    {
        if (!empty($fechaInicio) && !empty($fechaFin)) {
            try {
                $inicio = Carbon::parse($fechaInicio)->startOfDay();
                $fin = Carbon::parse($fechaFin)->endOfDay();

                return $query->whereBetween($columna, [$inicio, $fin]);
            } catch (\Exception $e) {
                return $query; // No aplica filtro si fallan las fechas
            }
        }

        return $query;
    }
}
