@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Lista de Diagnósticos</h2>
        <a href="{{ route('diagnosticos.create') }}" class="btn btn-primary">Nuevo Diagnóstico</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Paciente ID</th>
                        <th>Médico ID</th>
                        <th>Gravedad</th>
                        <th>Tipo</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($diagnosticos as $diagnostico)
                    <tr>
                        <td>{{ $diagnostico->id }}</td>
                        <td>{{ $diagnostico->paciente_id }}</td>
                        <td>{{ $diagnostico->medico_id }}</td>
                        <td>
                            <span class="badge {{ $diagnostico->gravedad == 'Alta' ? 'bg-danger' : 'bg-warning text-dark' }}">
                                {{ $diagnostico->gravedad }}
                            </span>
                        </td>
                        <td>{{ $diagnostico->tipo_diagnostico }}</td>
                        <td>{{ \Carbon\Carbon::parse($diagnostico->fecha)->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('diagnosticos.show', $diagnostico->id) }}" class="btn btn-sm btn-outline-info">Ver</a>
                            <a href="{{ route('diagnosticos.edit', $diagnostico->id) }}" class="btn btn-sm btn-outline-warning">Editar</a>
                            
                            <form action="{{ route('diagnosticos.destroy', $diagnostico->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Seguro que deseas eliminar este diagnóstico?')">Eliminar</button>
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