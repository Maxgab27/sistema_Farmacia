@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card col-md-8 mx-auto">
        <div class="card-header">Registrar Nuevo Diagnóstico</div>
        <div class="card-body">
            
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul> @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach </ul>
                </div>
            @endif

            <form action="{{ route('diagnosticos.store') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label>Paciente</label>
                    <select name="paciente_id" class="form-control" required>
                        <option value="">Seleccione un paciente</option>
                        @foreach(\App\Models\Paciente::all() as $paciente)
                            <option value="{{ $paciente->id }}">{{ $paciente->nombre }} {{ $paciente->apellido }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Médico</label>
                    <select name="medico_id" class="form-control" required>
                        <option value="">Seleccione un médico</option>
                        @foreach(\App\Models\Medico::all() as $medico)
                            <option value="{{ $medico->id }}">Dr. {{ $medico->nombre }} {{ $medico->apellido }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Tipo de Diagnóstico</label>
                    <input type="text" name="tipo_diagnostico" class="form-control" placeholder="Ej: General, Especialista..." required>
                </div>

                <div class="mb-3">
                    <label>Gravedad</label>
                    <select name="gravedad" class="form-control" required>
                        <option value="Baja">Baja</option>
                        <option value="Media">Media</option>
                        <option value="Alta">Alta</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="3" required></textarea>
                </div>

                <div class="mb-3">
                    <label>Recomendaciones</label>
                    <textarea name="recomendaciones" class="form-control" rows="3" required></textarea>
                </div>

                <div class="mb-3">
                    <label>Fecha</label>
                    <input type="date" name="fecha" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary">Guardar Diagnóstico</button>
                <a href="{{ route('diagnosticos.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
@endsection