@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Registrar Medicamento</h2>
    <form action="{{ route('medicamentos.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nombre del medicamento</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Dosis</label>
            <input type="text" name="dosis" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Frecuencia</label>
            <input type="text" name="frecuencia" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Duración</label>
            <input type="text" name="duracion" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Tratamiento ID</label>
            <input type="number" name="tratamiento_id" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Proveedor</label>
            <input type="text" name="proveedor" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Efectos secundarios</label>
            <input type="text" name="efectos_secundarios" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Registrar Medicamento</button>
    </form>
</div>
@endsection