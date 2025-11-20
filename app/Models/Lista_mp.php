<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lista_mp extends Model
{

    use HasFactory;

    // Nombre de la tabla
    protected $table = 'listas_mp';

    // Nombre del primary key personalizado
    protected $primaryKey = 'iddatos';

    // Tipo de primary key
    protected $keyType = 'int';

    // Si no usamos autoincrement con timestamps
    public $incrementing = true;
    public $timestamps = true;

    // Campos que se pueden asignar masivamente
    protected $fillable = [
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

    ];

    public function scopeSearchFilter($query, $searchValue)
{
    if (!$searchValue || strlen(trim($searchValue)) < 6) {
        // No aplicar filtros si el texto es corto
        return $query;
    }

    $searchValue = trim($searchValue);

    // Limpiar espacios y guiones para búsqueda por CUI / Pasaporte / NIT
    $cleanSearchValue = str_replace([' ', '-'], '', $searchValue);

    return $query->where(function ($q) use ($searchValue, $cleanSearchValue) {

        // 1. Buscar por nombre completo
        $q->where('nombre', 'LIKE', "%{$searchValue}%");

        // 2. Buscar por CUI normalizado
        $q->orWhereRaw("
            REPLACE(REPLACE(cui, ' ', ''), '-', '') LIKE ?
        ", ["%{$cleanSearchValue}%"]);

        // 3. Buscar por pasaporte normalizado
        $q->orWhereRaw("
            REPLACE(REPLACE(pasaporte, ' ', ''), '-', '') LIKE ?
        ", ["%{$cleanSearchValue}%"]);

        // 4. Buscar por NIT normalizado
        $q->orWhereRaw("
            REPLACE(REPLACE(nit, ' ', ''), '-', '') LIKE ?
        ", ["%{$cleanSearchValue}%"]);
    });
}


// public function scopeSearchFilter($query, $searchValue)
// {
//     $searchValue = trim($searchValue);
    
//     // Preparar el valor de búsqueda (eliminar espacios y guiones del input del usuario)
//     $cleanSearchValue = str_replace([' ', '-'], '', $searchValue);

//     return $query->where(function ($q) use ($searchValue, $cleanSearchValue) {
        
//         // 1. Búsqueda por Nombre (mantener la búsqueda original con LIKE)
//         $q->where('nombre', 'LIKE', "%{$searchValue}%");
        
//         // 2. Búsqueda por CUI (Ignorando espacios y guiones)
//         // Usamos la función REPLACE de MySQL/MariaDB
//         $q->orWhereRaw("REPLACE(REPLACE(cui, ' ', ''), '-', '') LIKE ?", ["%{$cleanSearchValue}%"]);

//         // 3. Búsqueda por Pasaporte (Ignorando espacios y guiones)
//         // Usamos la función REPLACE de MySQL/MariaDB
//         $q->orWhereRaw("REPLACE(REPLACE(pasaporte, ' ', ''), '-', '') LIKE ?", ["%{$cleanSearchValue}%"]);
//         // 4. Búsqueda por Pasaporte (Ignorando espacios y guiones)
//         // Usamos la función REPLACE de MySQL/MariaDB
//         $q->orWhereRaw("REPLACE(REPLACE(nit, ' ', ''), '-', '') LIKE ?", ["%{$cleanSearchValue}%"]);
//     });
// }


}
