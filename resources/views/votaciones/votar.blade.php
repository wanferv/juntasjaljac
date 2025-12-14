@extends('layouts.tabler')

@section('title', 'Votar - ' . ($votacion->titulo ?? 'Votación'))

@section('content')
<div class="page-wrapper">
    <div class="page-body">
        <div class="container-xl">
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <div class="card">
                        <div class="card-header">
                            <div>
                                <h3 class="card-title">{{ $votacion->titulo }}</h3>
                                <p class="card-subtitle">{{ $votacion->descripcion }}</p>
                            </div>
                            <div class="card-actions">
                                <span class="badge bg-primary text-white">{{ $votacion->estado }}</span>
                            </div>
                        </div>
                        <div class="card-body">
                            @if($votacion->estado !== 'activa')
                                <div class="alert alert-warning">
                                    <i class="ti ti-alert-circle me-2"></i>
                                    Esta votación no está activa en este momento.
                                </div>
                            @elseif($yaVoto)
                                <div class="alert alert-success">
                                    <i class="ti ti-check me-2"></i>
                                    Ya has participado en esta votación. Tu voto ha sido registrado en Blockchain.
                                </div>
                            @else
                                <h4 class="mb-3">Opciones de Voto</h4>
                                <form id="formVotar">
                                    <div class="list-group mb-3">
                                        @foreach($votacion->opciones as $opcion)
                                        <label class="list-group-item list-group-item-action d-flex align-items-center cursor-pointer">
                                            <input class="form-check-input me-3" type="radio" name="opcion_id" value="{{ $opcion->id }}" required>
                                            <div>
                                                <div class="font-weight-medium">{{ $opcion->nombre }}</div>
                                                @if($opcion->descripcion)
                                                <div class="text-muted small">{{ $opcion->descripcion }}</div>
                                                @endif
                                            </div>
                                        </label>
                                        @endforeach
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="ti ti-check me-2"></i>
                                        Emitir Voto
                                    </button>
                                </form>
                            @endif

                            <div class="mt-4">
                                <div class="small text-muted">
                                    <i class="ti ti-shield-lock me-1"></i>
                                    Tu voto será registrado en Blockchain para garantizar transparencia e inmutabilidad.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('formVotar')?.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const opcionId = document.querySelector('input[name="opcion_id"]:checked')?.value;
        if (!opcionId) return;

        Swal.fire({
            title: '¿Confirmar voto?',
            text: "Esta acción es irreversible y quedará registrada en Blockchain.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, votar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('/api/v1/votaciones/{{ $votacion->id }}/votar', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ opcion_id: opcionId })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: 'Voto Registrado',
                            html: `<p>Tu voto ha sido registrado exitosamente.</p><p class="small"><strong>Hash Blockchain:</strong><br>${data.hash}</p>`,
                            icon: 'success'
                        }).then(() => {
                            window.location.reload();
                        });
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                });
            }
        });
    });
</script>
@endpush
