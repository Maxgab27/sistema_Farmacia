<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('tratamientos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion');
            $table->string('duracion');
            // Asumiendo que diagnosticos y medicos existen
            $table->foreignId('diagnostico_id')->constrained(); 
            $table->foreignId('medico_id')->constrained();
            $table->string('estado');
            $table->string('frecuencia_administracion');
            $table->timestamps();
        });
    }
};