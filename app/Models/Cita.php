<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    protected $fillable = ['fecha', 'motivo', 'paciente_id', 'medico_id', 'estado', 'observaciones', 'sala'];
}