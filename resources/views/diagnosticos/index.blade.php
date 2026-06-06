@extends('layouts.app')

@section('content')
<div class="container-fluid py-5" style="background-color: #e0f7fa; min-height: 100vh;">
    <div class="container">
        
        {{-- Encabezado --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold" style="color: #006064;">Lista de Diagnósticos</h2>
                <p class="text-muted">Registro detallado de diagnósticos médicos</p>
            </div>
            <a href="{{ route('diagnosticos.create') }}" class="btn btn-lg shadow-sm" 
               style="background-color: #00acc1; color: white;">
                <i class="fas fa-plus-circle me-2"></i> Nuevo Diagnóstico
            </a>
        </div>

        {{-- Tarjeta de Tabla --}}
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead style="background-color: #b2ebf2; color: #006064;">
                            <tr>
                                <th class="p-3">ID</th>
                                <th>Paciente ID</th>
                                <th>Médico ID</th>
                                <th>Gravedad</th>
                                <th>Tipo</th>
                                <th>Fecha</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($diagnosticos as $diagnostico)
                            <tr>
                                <td class="p-3 fw-bold">{{ $diagnostico->id }}</td>
                                <td>{{ $diagnostico->paciente_id }}</td>
                                <td>{{ $diagnostico->medico_id }}</td>
                                <td>
                                    <span class="badge rounded-pill {{ $diagnostico->gravedad == 'Alta' ? 'bg-danger' : 'bg-warning text-dark' }}">
                                        {{ $diagnostico->gravedad }}
                                    </span>
                                </td>
                                <td>{{ $diagnostico->tipo_diagnostico }}</td>
                                <td>{{ \Carbon\Carbon::parse($diagnostico->fecha)->format('d/m/Y') }}</td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('diagnosticos.show', $diagnostico->id) }}" class="btn btn-sm btn-outline-info">Ver</a>
                                        <a href="{{ route('diagnosticos.edit', $diagnostico->id) }}" class="btn btn-sm btn-outline-warning">Editar</a>
                                        
                                        <form action="{{ route('diagnosticos.destroy', $diagnostico->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Seguro que deseas eliminar este diagnóstico?')">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection