@extends('layouts.app')
@section('title', $socio->exists ? 'Editar socio' : 'Nuevo socio')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h1 class="h5 mb-0">
                    <i class="bi bi-person-{{ $socio->exists ? 'gear' : 'plus' }} text-primary"></i>
                    {{ $socio->exists ? 'Editar socio' : 'Registrar nuevo socio' }}
                </h1>
            </div>
            <div class="card-body">
                <form method="POST" novalidate
                      action="{{ $socio->exists ? route('socios.update', $socio) : route('socios.store') }}">
                    @csrf
                    @if ($socio->exists) @method('PUT') @endif

                    <div class="row g-3">
                        <x-input name="nombre" label="Nombre(s)" :value="$socio->nombre" required />
                        <x-input name="apellidos" label="Apellidos" :value="$socio->apellidos" required />
                        <x-input name="matricula" label="Matrícula" :value="$socio->matricula" col="col-md-4" required />
                        <x-input name="email" type="email" label="Correo electrónico" :value="$socio->email" col="col-md-8" required />
                        <x-input name="telefono" type="tel" label="Teléfono" :value="$socio->telefono" />
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" role="switch" id="activo" name="activo" value="1"
                                       @checked(old('activo', $socio->activo))>
                                <label class="form-check-label" for="activo">Socio activo (puede solicitar préstamos)</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('socios.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
