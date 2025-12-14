@extends('layouts.tabler')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    <i class="ti ti-users me-2"></i>Gestión de Dignatarios
                </h2>
                <div class="text-secondary mt-1">Administración de dignatarios electos y sus períodos de vigencia</div>
            </div>
            <div class="col-auto ms-auto">
                <div class="btn-list">
                    <a href="{{ route('organigrama.index') }}" class="btn btn-outline-primary">
                        <i class="ti ti-sitemap me-1"></i>
                        Ver Organigrama
                    </a>
                    <a href="{{ route('dignatarios.create') }}" class="btn btn-primary">
                        <i class="ti ti-plus me-1"></i>
                        Nuevo Dignatario
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="ti ti-check me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="ti ti-alert-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <!-- Filtros -->
        <div class="card mb-3">
            <div class="card-body">
                <form method="GET" action="{{ route('dignatarios.index') }}" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Junta</label>
                        <select name="id_junta" class="form-select">
                            <option value="">Todas las juntas</option>
                            @foreach($juntas as $junta)
                            <option value="{{ $junta->id }}" {{ request('id_junta') == $junta->id ? 'selected' : '' }}>
                                {{ $junta->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Periodo</label>
                        <select name="id_periodo" class="form-select">
                            <option value="">Todos los periodos</option>
                            @foreach($periodos as $periodo)
                            <option value="{{ $periodo->id }}" {{ request('id_periodo') == $periodo->id ? 'selected' : '' }}>
                                {{ $periodo->nombre }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select">
                            <option value="">Todos</option>
                            <option value="activo" {{ request('estado') == 'activo' ? 'selected' : '' }}>Activo</option>
                            <option value="inactivo" {{ request('estado') == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                            <option value="suspendido" {{ request('estado') == 'suspendido' ? 'selected' : '' }}>Suspendido</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="ti ti-filter me-1"></i>
                            Filtrar
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabla de dignatarios -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Listado de Dignatarios</h3>
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Junta</th>
                            <th>Dignatario</th>
                            <th>Cargo</th>
                            <th>Periodo</th>
                            <th>Fecha Posesión</th>
                            <th>Estado</th>
                            <th class="text-center" style="width: 120px;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dignatarios as $dignatario)
                        <tr>
                            <td>
                                <span class="badge badge-outline text-secondary">{{ $dignatario->junta->tipo ?? 'JAC' }}</span>
                                {{ $dignatario->junta->name ?? 'N/A' }}
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="avatar avatar-sm me-2">{{ substr($dignatario->nombre_completo, 0, 2) }}</span>
                                    <div>
                                        <div class="fw-bold">{{ $dignatario->nombre_completo }}</div>
                                        <div class="text-secondary small">
                                            {{ $dignatario->ciudadano->tipo_identificacion ?? 'CC' }}: {{ $dignatario->ciudadano->numero_identificacion ?? 'N/A' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-blue" style="color: white;">
                                    {{ $dignatario->cargo->nombre }}
                                </span>
                                @if($dignatario->comision)
                                <br><small class="text-secondary">{{ $dignatario->comision->nombre }}</small>
                                @endif
                            </td>
                            <td>{{ $dignatario->periodo->nombre ?? 'N/A' }}</td>
                            <td>{{ $dignatario->fecha_posesion->format('d/m/Y') }}</td>
                            <td>
                                @php
                                    $estadoColor = [
                                        'activo' => 'success',
                                        'inactivo' => 'secondary',
                                        'suspendido' => 'warning'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $estadoColor[$dignatario->estado] ?? 'secondary' }}" style="color: white;">
                                    {{ ucfirst($dignatario->estado) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('dignatarios.show', $dignatario->id) }}" class="btn btn-sm btn-outline-info" title="Ver detalles">
                                        <i class="ti ti-eye"></i>
                                    </a>
                                    <a href="{{ route('dignatarios.edit', $dignatario->id) }}" class="btn btn-sm btn-outline-warning" title="Editar">
                                        <i class="ti ti-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="eliminarDignatario({{ $dignatario->id }})" title="Eliminar">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-5">
                                <i class="ti ti-user-off" style="font-size: 3rem;"></i>
                                <div class="mt-2">No se encontraron dignatarios</div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($dignatarios->hasPages())
            <div class="card-footer">
                {{ $dignatarios->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function eliminarDignatario(id) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "Esta acción eliminará el registro del dignatario",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.getElementById('deleteForm');
            form.action = `/admin/dignatarios/${id}`;
            form.submit();
        }
    });
}
</script>
@endpush
