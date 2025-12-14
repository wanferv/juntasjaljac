@extends('layouts.tabler')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    Gestión de Accesos a Juntas
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ route('accesos.create') }}" class="btn btn-primary d-none d-sm-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                        Nuevo Acceso
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-vcenter card-table">
                        <thead>
                            <tr>
                                <th>Junta</th>
                                <th>Usuario</th>
                                <th>Expira</th>
                                <th>Estado</th>
                                <th class="w-1">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($accesos as $acceso)
                            <tr>
                                <td>{{ $acceso->junta->name ?? 'N/A' }}</td>
                                <td>
                                    <div class="d-flex py-1 align-items-center">
                                        <span class="avatar me-2">
                                            {{ substr($acceso->user->name ?? 'U', 0, 2) }}
                                        </span>
                                        <div class="flex-fill">
                                            <div class="font-weight-medium">{{ $acceso->user->name ?? 'N/A' }}</div>
                                            <div class="text-muted"><a href="#" class="text-reset">{{ $acceso->user->email ?? '' }}</a></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($acceso->expires_at)
                                        {{ $acceso->expires_at->format('d/m/Y H:i') }}
                                    @else
                                        <span class="text-muted">Indefinido</span>
                                    @endif
                                </td>
                                <td>
                                    @if(!$acceso->expires_at || $acceso->expires_at->isFuture())
                                        <span class="badge bg-success">Activo</span>
                                    @else
                                        <span class="badge bg-danger">Expirado</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-list flex-nowrap">
                                        <a href="{{ route('accesos.edit', $acceso->id) }}" class="btn btn-white btn-sm">
                                            Editar
                                        </a>
                                        <form action="{{ route('accesos.destroy', $acceso->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $accesos->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
