@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card col-md-8 mx-auto">
        <div class="card-header">Programar Nueva Cita</div>
        <div class="card-body">
            
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul> @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach </ul>
                </div>
            @endif

            <form action="{{ route('citas.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label>Paciente</label>
                    <input type="number" name="paciente_id" class="form-control" placeholder="ID del Paciente" required>
                </div>
                <div class="mb-3">
                    <label>Médico</label>
                    <input type="number" name="medico_id" class="form-control" placeholder="ID del Médico" required>
                </div>
                <div class="mb-3">
                    <label>Fecha</label>
                    <input type="datetime-local" name="fecha" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Motivo</label>
                    <input type="text" name="motivo" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Estado</label>
                    <input type="text" name="estado" class="form-control" value="Programada" required>
                </div>
                <div class="mb-3">
                    <label>Observaciones</label>
                    <input type="text" name="observaciones" class="form-control" value="Ninguna" required>
                </div>
                <div class="mb-3">
                    <label>Sala</label>
                    <input type="text" name="sala" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary">Agendar Cita</button>
            </form>
        </div>
    </div>
</div>
@endsection