@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Editar Médico: {{ $medico->nombre }}</div>
                <div class="card-body">
                    <form action="{{ route('medicos.update', $medico->id) }}" method="POST">
                        @csrf
                        @method('PUT') <div class="mb-3">
                            <label>Nombre</label>
                            <input type="text" name="nombre" class="form-control" value="{{ $medico->nombre }}" required>
                        </div>
                        <div class="mb-3">
                            <label>Apellido</label>
                            <input type="text" name="apellido" class="form-control" value="{{ $medico->apellido }}" required>
                        </div>
                        <div class="mb-3">
                            <label>Especialidad</label>
                            <input type="text" name="especialidad" class="form-control" value="{{ $medico->especialidad }}" required>
                        </div>
                        
                        <button type="submit" class="btn btn-success">Actualizar Cambios</button>
                        <a href="{{ route('medicos.index') }}" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection