@extends('layouts.app')

@section('content')
<div class="container-fluid py-5" style="background-color: #e0f7fa; min-height: 100vh;">
    <div class="container">
        
        {{-- Encabezado de sección --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold" style="color: #006064;">Gestión de Citas</h2>
                <p class="text-muted">Administra el historial de citas médicas</p>
            </div>
            <a href="{{ route('citas.create') }}" class="btn btn-lg shadow-sm" 
               style="background-color: #00acc1; color: white;">
                <i class="fas fa-plus-circle me-2"></i> Programar Nueva Cita
            </a>
        </div>

        {{-- Tabla con diseño mejorado --}}
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead style="background-color: #b2ebf2; color: #006064;">
                            <tr>
                                <th class="p-3">ID</th>
                                <th>Paciente</th>
                                <th>Médico</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                                <th>Sala</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($citas as $cita)
                            <tr>
                                <td class="p-3 fw-bold">{{ $cita->id }}</td>
                                <td>{{ $cita->paciente_id }}</td> 
                                <td>{{ $cita->medico_id }}</td>
                                <td>{{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y H:i') }}</td>
                                <td>
                                    <span class="badge rounded-pill" style="background-color: #00acc1;">{{ $cita->estado }}</span>
                                </td>
                                <td>{{ $cita->sala }}</td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('citas.show', $cita->id) }}" class="btn btn-sm btn-outline-info">Ver</a>
                                        <a href="{{ route('citas.edit', $cita->id) }}" class="btn btn-sm btn-outline-warning">Editar</a>
                                        <form action="{{ route('citas.destroy', $cita->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Seguro que desea eliminar esta cita?')">Eliminar</button>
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