<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medico extends Model
{
    protected $fillable = ['nombre', 'apellido', 'especialidad', 'telefono', 'email', 'licencia', 'anos_experiencia'];
}