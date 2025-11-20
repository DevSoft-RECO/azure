<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ListaCredito extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla (opcional).
     * Laravel la detectaría automáticamente como 'lista_creditos',
     * pero la definimos explícitamente por claridad.
     */
    protected $table = 'lista_credito';

    /**
     * Campos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'id_usuario',
        'dpi',
        'nombre',
        'motivo',
        'descripcion',
    ];

    /**
     * Si en el futuro decides relacionar con el usuario que crea o imprime el reporte.
     */
    // public function user()
    // {
    //     return $this->belongsTo(User::class);
    // }

//     public function scopeSearchFilter($query, $searchValue)
// {
//     $searchValue = trim($searchValue);
    
//     return $query->where(function ($q) use ($searchValue) {
//         $q->where('nombre', 'LIKE', "%{$searchValue}%")
//           ->orWhere('dpi', 'LIKE', "%{$searchValue}%"); // Usamos 'dpi' aquí
//     });
// }
// app/Models/ListaCredito.php

public function scopeSearchFilter($query, $searchValue)
{
    $searchValue = trim($searchValue);
    
    // Preparar el valor de búsqueda (eliminar espacios y guiones del input del usuario)
    $cleanSearchValue = str_replace([' ', '-'], '', $searchValue);

    return $query->where(function ($q) use ($searchValue, $cleanSearchValue) {
        
        // 1. Búsqueda por Nombre
        $q->where('nombre', 'LIKE', "%{$searchValue}%");
        
        // 2. Búsqueda por DPI (Ignorando espacios y guiones)
        // Usamos la función REPLACE de MySQL/MariaDB
        $q->orWhereRaw("REPLACE(REPLACE(dpi, ' ', ''), '-', '') LIKE ?", ["%{$cleanSearchValue}%"]);
        
        // 3. Si tienes 'pasaporte' en esta tabla, inclúyela (si no, omite esta línea)
        // $q->orWhereRaw("REPLACE(REPLACE(pasaporte, ' ', ''), '-', '') LIKE ?", ["%{$cleanSearchValue}%"]);
    });
}

}
