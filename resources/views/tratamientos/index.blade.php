@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Lista de Tratamientos</h2>
        <a href="{{ route('tratamientos.create') }}" class="btn btn-primary">Nuevo Tratamiento</a>
    </div>

    {{-- Recuadro principal --}}
    <div class="card">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Duración</th>
                        <th>Diagnóstico ID</th>
                        <th>Médico ID</th>
                        <th>Estado</th>
                        <th>Frecuencia</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tratamientos as $tratamiento)
                    <tr>
                        <td>{{ $tratamiento->nombre }}</td>
                        <td>{{ $tratamiento->descripcion }}</td>
                        <td>{{ $tratamiento->duracion }}</td>
                        <td>{{ $tratamiento->diagnostico_id }}</td>
                        <td>{{ $tratamiento->medico_id }}</td>
                        <td>{{ $tratamiento->estado }}</td>
                        <td>{{ $tratamiento->frecuencia_administracion }}</td>
                        <td>
                            <a href="{{ route('tratamientos.show', $tratamiento->id) }}" class="btn btn-sm btn-info">Ver</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection