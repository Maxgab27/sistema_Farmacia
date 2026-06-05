@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">Detalle del Registro</div>
        <div class="card-body">
            <p><strong>Nombre:</strong> {{ $paciente->nombre }}</p>
            <p><strong>Apellido:</strong> {{ $paciente->apellido }}</p>
            <p><strong>Teléfono:</strong> {{ $paciente->telefono }}</p>
            
            <a href="{{ route('pacientes.index') }}" class="btn btn-secondary">Volver</a>
            <a href="{{ route('pacientes.edit', $paciente->id) }}" class="btn btn-warning">Editar</a>
        </div>
    </div>
</div>
@endsection