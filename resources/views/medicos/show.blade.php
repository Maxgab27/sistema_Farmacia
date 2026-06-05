@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Detalles del Médico</div>
                <div class="card-body">
                    <p><strong>Nombre:</strong> {{ $medico->nombre }}</p>
                    <p><strong>Apellido:</strong> {{ $medico->apellido }}</p>
                    <p><strong>Especialidad:</strong> {{ $medico->especialidad }}</p>
                    <p><strong>Registrado el:</strong> {{ $medico->created_at->format('d/m/Y') }}</p>
                    
                    <hr>
                    <a href="{{ route('medicos.index') }}" class="btn btn-secondary">Volver a la lista</a>
                    <a href="{{ route('medicos.edit', $medico->id) }}" class="btn btn-warning">Editar Médico</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection