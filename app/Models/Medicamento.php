<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Medicamento extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre', 
        'dosis', 
        'frecuencia', 
        'duracion', 
        'tratamiento_id', 
        'proveedor', 
        'efectos_secundarios'
    ];

    // Relación: Un medicamento pertenece a un tratamiento
    public function tratamiento()
    {
        return $this->belongsTo(Tratamiento::class);
    }
}