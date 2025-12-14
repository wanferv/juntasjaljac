@extends('layouts.tabler')

@section('title', 'Mis Juntas')

@section('content')
<div class="page-header">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    <i class="fas fa-users me-2"></i>Mis Juntas de Acción Comunal
                </h2>
                <div class="text-muted mt-1">Juntas en las que estás inscrito como miembro</div>
            </div>
            <div class="col-auto">
                <a href="{{ route('portal.solicitudes.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Volver al Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row">
            @forelse($juntas as $junta)
            <div class="col-md-6 col-lg-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title">{{ $junta->nombre }}</h3>
                        <div class="mb-2">
                            <small class="text-muted">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                {{ $junta->direccion ?? 'Sin dirección registrada' }}
                            </small>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted">
                                <i class="fas fa-phone me-1"></i>
                                {{ $junta->telefono ?? 'Sin teléfono' }}
                            </small>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="fas fa-envelope me-1"></i>
                                {{ $junta->email ?? 'Sin email' }}
                            </small>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            @if($junta->es_principal)
                                <span class="badge bg-primary">Junta Principal</span>
                            @else
                                <span class="badge bg-secondary">Miembro</span>
                            @endif
                            
                            <a href="{{ route('portal.solicitudes.crear') }}?junta={{ $junta->id_junta }}" 
                               class="btn btn-sm btn-primary">
                                <i class="fas fa-paper-plane me-1"></i>Crear Solicitud
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="empty">
                            <div class="empty-icon">
                                <i class="fas fa-users fa-3x text-muted"></i>
                            </div>
                            <p class="empty-title">No estás inscrito en ninguna junta</p>
                            <p class="empty-subtitle text-muted">
                                Contacta con la administración para registrarte como miembro de una junta
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
