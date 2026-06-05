<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tratamiento extends Model
{
    use HasFactory;

    // Esta propiedad es la que le permite a Laravel guardar los datos masivamente
    protected $fillable = [
        'nombre', 
        'descripcion', 
        'duracion', 
        'diagnostico_id', 
        'medico_id', 
        'estado', 
        'frecuencia_administracion'
    ];

    // Relación: Un tratamiento tiene muchos medicamentos
    public function medicamentos()
    {
        return $this->hasMany(Medicamento::class);
    }
}