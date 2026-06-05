@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Gestión de Citas</h2>
        <a href="{{ route('citas.create') }}" class="btn btn-primary">Programar Nueva Cita</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Paciente</th>
                        <th>Médico</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Sala</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($citas as $cita)
                    <tr>
                        <td>{{ $cita->id }}</td>
                        <td>{{ $cita->paciente_id }}</td> 
                        <td>{{ $cita->medico_id }}</td>
                        <td>{{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y H:i') }}</td>
                        <td>
                            <span class="badge bg-info text-dark">{{ $cita->estado }}</span>
                        </td>
                        <td>{{ $cita->sala }}</td>
                        <td>
                            <a href="{{ route('citas.show', $cita->id) }}" class="btn btn-sm btn-outline-info">Ver</a>
                            <a href="{{ route('citas.edit', $cita->id) }}" class="btn btn-sm btn-outline-warning">Editar</a>
                            
                            <form action="{{ route('citas.destroy', $cita->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Seguro?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection