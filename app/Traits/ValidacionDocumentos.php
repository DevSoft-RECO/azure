<?php

namespace App\Traits;

use App\Models\Lista_mp;
use App\Models\ListaCredito;
use Illuminate\Support\Collection;

/**
 * Trait para reutilizar la lógica de validación de documentos (CUI/Pasaporte)
 * contra la base de datos Lista_mp.
 */
trait ValidacionDocumentos
{
    /** =========================================================
     * 🔹 VALIDACIÓN POR CUI
     * ========================================================= */
private function validarPorCUI(string $documentoIngresado, Collection $registrosVisibles)
{
    $registroCoincidente = $registrosVisibles->first(function ($item) use ($documentoIngresado) {
        return isset($item['cui']) &&
            preg_replace('/[\s-]+/', '', $item['cui']) === $documentoIngresado;
    });

    if ($registroCoincidente) {
        return [
            collect([$registroCoincidente]),
            "Coincidencia Encontrada.",
            // "Coincidencia exacta encontrada para CUI '{$documentoIngresado}'.",
            $registroCoincidente['cui'] ?? null,
            $registroCoincidente['pasaporte'] ?? null,
            $registroCoincidente['nit'] ?? null,
        ];
    }

    $coincidenciasDB = Lista_mp::whereRaw("REPLACE(REPLACE(cui, ' ', ''), '-', '') = ?", [$documentoIngresado])->get();

    if ($coincidenciasDB->isNotEmpty()) {
        return [
            $coincidenciasDB,
            "El CUI '{$documentoIngresado}' está en la base de datos, aunque no se muestra en la búsqueda.",
            $coincidenciasDB->first()->cui ?? null,
            $coincidenciasDB->first()->pasaporte ?? null,
            $coincidenciasDB->first()->nit ?? null,
        ];
    }

    return [
        collect(),
        "No se encontró CUI '{$documentoIngresado}' en la base de datos.",
        null,
        null,
        null,
    ];
}


        /** =========================================================
     * 🔹 VALIDACIÓN POR DPI
     * ========================================================= */
    private function validarPorDPI(string $documentoIngresado, Collection $registrosVisibles)
    {
        // 1. Buscar en registros visibles (lo que trajo el filtro actual)
        $registroCoincidente = $registrosVisibles->first(function ($item) use ($documentoIngresado) {
            return isset($item['dpi']) &&
                preg_replace('/[\s-]+/', '', $item['dpi']) === $documentoIngresado;
        });

        if ($registroCoincidente) {
            return [
                collect([$registroCoincidente]),
                 "Coincidencia Encontrada.",
                // "Coincidencia exacta encontrada para CUI/DPI '{$documentoIngresado}'.",
                $registroCoincidente['dpi'] ?? null,
            ];
        }

        // 2. Buscar en toda la base de datos (Lista_mp)
        $coincidenciasDB = ListaCredito::whereRaw("REPLACE(REPLACE(dpi, ' ', ''), '-', '') = ?", [$documentoIngresado])->get();

        if ($coincidenciasDB->isNotEmpty()) {
            return [
                $coincidenciasDB,
                "El CUI '{$documentoIngresado}' está en la base de datos, aunque no se muestra en la búsqueda.",
                $coincidenciasDB->first()->dpi ?? null,
            ];
        }

        return [
            collect(),
            "No se encontró CUI '{$documentoIngresado}' en la base de datos.",
            null,
            null,
            null,
        ];
    }

    /** =========================================================
     * 🔹 VALIDACIÓN POR PASAPORTE NO APLICA PARA CREDITOS 
     * ========================================================= */
    private function validarPorPasaporte(string $documentoIngresado, Collection $registrosVisibles)
    {
        // 1. Buscar en registros visibles
        $registroCoincidente = $registrosVisibles->first(function ($item) use ($documentoIngresado) {
            return isset($item['pasaporte']) &&
                preg_replace('/[\s-]+/', '', $item['pasaporte']) === $documentoIngresado;
        });

        if ($registroCoincidente) {
            return [
                collect([$registroCoincidente]),
                "Coincidencia exacta encontrada para Pasaporte '{$documentoIngresado}'.",
                $registroCoincidente['cui'] ?? null,
                $registroCoincidente['pasaporte'] ?? null,
                $registroCoincidente['nit'] ?? null,
                
            ];
        }

        // 2. Buscar en toda la base de datos (Lista_mp)
        $coincidenciasDB = Lista_mp::whereRaw("REPLACE(REPLACE(pasaporte, ' ', ''), '-', '') = ?", [$documentoIngresado])->get();

        if ($coincidenciasDB->isNotEmpty()) {
            return [
                $coincidenciasDB,
                "El pasaporte '{$documentoIngresado}' está en la base de datos, aunque no se muestra en la búsqueda.",
                $coincidenciasDB->first()->cui ?? null,
                $coincidenciasDB->first()->pasaporte ?? null,
                $coincidenciasDB->first()->nit ?? null,
            ];
        }

        return [
            collect(),
            "No se encontró Pasaporte '{$documentoIngresado}' en la base de datos.",
            null,
            null,
            null,
        ];
    }

        /** =========================================================
     * 🔹 VALIDACIÓN POR NIT NO APLICA PARA CREDITOS 
     * ========================================================= */
private function validarPorNIT(string $documentoIngresado, Collection $registrosVisibles)
{
    // 🔹 Normalizamos el NIT ingresado (quitamos espacios y guiones, y lo pasamos a mayúsculas)
    $documentoLimpio = strtoupper(preg_replace('/[\s-]+/', '', $documentoIngresado));

    // 1. Buscar coincidencia en los registros visibles
    $registroCoincidente = $registrosVisibles->first(function ($item) use ($documentoLimpio) {
        if (!isset($item['nit'])) {
            return false;
        }

        $nitLimpio = strtoupper(preg_replace('/[\s-]+/', '', $item['nit']));
        return $nitLimpio === $documentoLimpio;
    });

    if ($registroCoincidente) {
        return [
            collect([$registroCoincidente]),
            "Coincidencia exacta encontrada para NIT '{$documentoIngresado}'.",
            $registroCoincidente['cui'] ?? null,
            $registroCoincidente['pasaporte'] ?? null,
            $registroCoincidente['nit'] ?? null,
        ];
    }

    // 2. Buscar coincidencia exacta en la base de datos (ignorando guiones y espacios)
    $coincidenciasDB = Lista_mp::whereRaw(
        "UPPER(REPLACE(REPLACE(nit, ' ', ''), '-', '')) = ?",
        [$documentoLimpio]
    )->get();

    if ($coincidenciasDB->isNotEmpty()) {
        return [
            $coincidenciasDB,
            "El NIT '{$documentoIngresado}' está en la base de datos, aunque no se muestra en la búsqueda.",
            $coincidenciasDB->first()->cui ?? null,
            $coincidenciasDB->first()->pasaporte ?? null,
            $coincidenciasDB->first()->nit ?? null,
        ];
    }

    // 3. Si no hay coincidencias, retornamos un mensaje claro y una colección vacía
    return [
        collect(),
        "No se encontró NIT '{$documentoIngresado}' en la base de datos.",
        null,
        null,
        null,
    ];
}


 /** =========================================================
 * 🔹 VALIDACIÓN COMBINADA POR CUI Y DPI (Actualizada)
 * ========================================================= */
private function validarCombinadaPorCUIyDPI(
    string $documentoIngresado,
    Collection $registrosMPBusqueda,
    Collection $registrosCreditosBusqueda
) {
    // 🔹 Normalizar el documento ingresado (quitar espacios y guiones)
    $documentoIngresadoNorm = preg_replace('/[\s-]/', '', $documentoIngresado);

    // 🔹 Normalizar los CUI/DPI en registros MP
    $registrosMPBusqueda = $registrosMPBusqueda->map(function ($item) {
        if (is_array($item)) {
            $item['cui_normalizado'] = isset($item['cui']) ? preg_replace('/[\s-]/', '', $item['cui']) : '';
        } elseif ($item instanceof \stdClass) {
            $item->cui_normalizado = isset($item->cui) ? preg_replace('/[\s-]/', '', $item->cui) : '';
        }
        return $item;
    });

    // 🔹 Normalizar los DPI en registros Créditos
    $registrosCreditosBusqueda = $registrosCreditosBusqueda->map(function ($item) {
        if (is_array($item)) {
            $item['dpi_normalizado'] = isset($item['dpi']) ? preg_replace('/[\s-]/', '', $item['dpi']) : '';
        } elseif ($item instanceof \stdClass) {
            $item->dpi_normalizado = isset($item->dpi) ? preg_replace('/[\s-]/', '', $item->dpi) : '';
        }
        return $item;
    });

    // Validación exacta usando los valores normalizados
    [$registrosMPExactos, $msgMP] = $this->validarPorCUI($documentoIngresadoNorm, $registrosMPBusqueda, 'cui_normalizado');
    [$registrosCreditosExactos, $msgCredito] = $this->validarPorDPI($documentoIngresadoNorm, $registrosCreditosBusqueda, 'dpi_normalizado');

    $existeMP = $registrosMPExactos->isNotEmpty();
    $existeCredito = $registrosCreditosExactos->isNotEmpty();

    // 1️⃣ Coincidencia exacta en ambas listas
    if ($existeMP && $existeCredito) {
        return [
            $registrosMPExactos,
            $registrosCreditosExactos,
            "Coincidencia encontrada en ambas listas (MP y Créditos) para el CUI/DPI '{$documentoIngresado}'."
        ];
    }

    // 2️⃣ Solo existe en lista MP
    if ($existeMP && !$existeCredito) {
        return [
            $registrosMPExactos,
            collect(), // Créditos vacío
            "CUI/DPI '{$documentoIngresado}' encontrado solo en Lista MP. No se encontró en Créditos."
        ];
    }

    // 3️⃣ Solo existe en Créditos
    if (!$existeMP && $existeCredito) {
        return [
            $registrosMPBusqueda, // Mostrar coincidencias por nombre en MP
            $registrosCreditosExactos,
            "CUI/DPI '{$documentoIngresado}' encontrado solo en Créditos. En Lista MP se muestran coincidencias por nombre."
        ];
    }

    // 4️⃣ No hay coincidencia exacta, pero hay registros visibles
    if ($registrosMPBusqueda->isNotEmpty() || $registrosCreditosBusqueda->isNotEmpty()) {
        return [
            $registrosMPBusqueda,
            collect(), // Solo mostrar créditos exactos si existen
            "No se encontró coincidencia exacta de CUI/DPI '{$documentoIngresado}', pero existen resultados por nombre en Lista MP."
        ];
    }

    // 5️⃣ Sin resultados ni por exacta ni por nombre
    return [
        collect(),
        collect(),
        "No se encontraron coincidencias de ninguna forma para CUI/DPI '{$documentoIngresado}' en ambas tablas."
    ];
}






        /**
     * Limpia el nombre: quita tildes, caracteres especiales, y convierte a mayúsculas.
     */
    private function cleanName(string $name): string
    {
        // 1. Quitar tildes (usando una función de reemplazo de caracteres)
        $unaccented = strtr(utf8_decode($name), 
            utf8_decode('àáâãäçèéêëìíîïñòóôõöùúûüýÿÀÁÂÃÄÇÈÉÊËÌÍÎÏÑÒÓÔÕÖÙÚÛÜÝ'), 
            'aaaaaceeeeiiiinooooouuuuyyAAAAACEEEEIIIINOOOOOUUUUY');
        
        // 2. Quitar caracteres no alfanuméricos (excepto espacios)
        $cleaned = preg_replace('/[^A-Za-z0-9\s]/', '', $unaccented);
        
        // 3. Devolver en mayúsculas y sin espacios extra
        return strtoupper(trim($cleaned));
    }

    /**
     * Limpia el documento (CUI/DPI): quita espacios y guiones.
     */
    private function cleanDoc(string $doc): string
    {
        return str_replace([' ', '-'], '', $doc);
    }
}