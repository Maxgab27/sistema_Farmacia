@extends('layouts.app')

@section('content')
<div class="container-fluid py-5" style="background-color: #e0f7fa; min-height: 100vh;">
    <div class="container">
        
        {{-- Encabezado --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold" style="color: #006064;">Lista de Médicos</h2>
                <p class="text-muted">Directorio de personal médico activo</p>
            </div>
            <a href="{{ route('medicos.create') }}" class="btn btn-lg shadow-sm" 
               style="background-color: #00acc1; color: white;">
                <i class="fas fa-user-plus me-2"></i> Nuevo Médico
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
                                <th>Nombre</th>
                                <th>Apellido</th>
                                <th>Especialidad</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($medicos as $medico)
                            <tr>
                                <td class="p-3 fw-bold" style="color: #004d40;">{{ $medico->id }}</td>
                                <td>{{ $medico->nombre }}</td>
                                <td>{{ $medico->apellido }}</td>
                                <td>
                                    <span class="badge rounded-pill" style="background-color: #00838f;">
                                        {{ $medico->especialidad }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('medicos.show', $medico->id) }}" class="btn btn-sm btn-outline-info">Ver</a>
                                        <a href="{{ route('medicos.edit', $medico->id) }}" class="btn btn-sm btn-outline-warning">Editar</a>
                                        
                                        <form action="{{ route('medicos.destroy', $medico->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Seguro que deseas eliminar a este médico?')">Eliminar</button>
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