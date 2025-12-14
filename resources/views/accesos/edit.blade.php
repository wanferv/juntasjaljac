@extends('layouts.tabler')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    Editar Acceso
                </h2>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row row-cards">
            <div class="col-12">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ route('accesos.update', $acceso->id) }}" method="POST" class="card">
                    @csrf
                    @method('PUT')
                    <div class="card-header">
                        <h4 class="card-title">Editar Acceso</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Junta</label>
                                    <select class="form-select" id="select-junta" name="id_junta" required>
                                        @foreach($juntas as $junta)
                                            <option value="{{ $junta->id }}" {{ $acceso->id_junta == $junta->id ? 'selected' : '' }}>{{ $junta->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Usuario</label>
                                    <select class="form-select" id="select-user" name="id_user" required>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ $acceso->id_user == $user->id ? 'selected' : '' }}>{{ $user->name }} ({{ $user->email }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Fecha de Expiración (Opcional)</label>
                                    <input type="datetime-local" class="form-control" name="expires_at" value="{{ $acceso->expires_at ? $acceso->expires_at->format('Y-m-d\TH:i') : '' }}">
                                    <small class="form-hint">Dejar en blanco para acceso indefinido.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        <a href="{{ route('accesos.index') }}" class="btn btn-link">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Actualizar Acceso</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        if(window.TomSelect){
            new TomSelect("#select-junta",{
                create: false,
                sortField: {
                    field: "text",
                    direction: "asc"
                }
            });
            new TomSelect("#select-user",{
                create: false,
                sortField: {
                    field: "text",
                    direction: "asc"
                }
            });
        }
    });
</script>
@endsection
