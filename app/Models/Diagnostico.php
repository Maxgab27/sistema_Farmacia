<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diagnostico extends Model
{
    protected $fillable = ['descripcion', 'fecha', 'paciente_id', 'medico_id', 'gravedad', 'recomendaciones', 'tipo_diagnostico'];
}