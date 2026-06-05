@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Nuevo Tratamiento</h2>
    <form action="{{ route('tratamientos.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nombre del tratamiento</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Descripción</label>
            <textarea name="descripcion" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label>Duración</label>
            <input type="text" name="duracion" class="form-control" required>
        </div>
        
        {{-- Estos son los campos necesarios para tu base de datos --}}
        <div class="mb-3">
            <label>Diagnóstico ID</label>
            <input type="number" name="diagnostico_id" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Médico ID</label>
            <input type="number" name="medico_id" class="form-control" required>
        </div>
        
        <div class="mb-3">
            <label>Estado</label>
            <input type="text" name="estado" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Frecuencia de administración</label>
            <input type="text" name="frecuencia_administracion" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Guardar Tratamiento</button>
    </form>
</div>
@endsection