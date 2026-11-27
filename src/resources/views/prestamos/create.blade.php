@extends('layouts.app')
@section('title', 'Nuevo préstamo')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h1 class="h5 mb-0"><i class="bi bi-journal-arrow-up text-primary"></i> Registrar préstamo</h1>
            </div>
            <div class="card-body">
                @if ($libros->isEmpty() || $socios->isEmpty())
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i>
                        Se necesita al menos un socio activo y un libro con ejemplares disponibles.
                    </div>
                @endif

                <form method="POST" action="{{ route('prestamos.store') }}" id="form-prestamo" novalidate>
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="socio_id" class="form-label">Socio <span class="text-danger">*</span></label>
                            <select id="socio_id" name="socio_id" @class(['form-select', 'is-invalid' => $errors->has('socio_id')])>
                                <option value="">Selecciona un socio...</option>
                                @foreach ($socios as $s)
                                    <option value="{{ $s->id }}" @selected(old('socio_id') == $s->id)>{{ $s->apellidos }}, {{ $s->nombre }} ({{ $s->matricula }})</option>
                                @endforeach
                            </select>
                            @error('socio_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label for="libro_id" class="form-label">Libro <span class="text-danger">*</span></label>
                            <select id="libro_id" name="libro_id" @class(['form-select', 'is-invalid' => $errors->has('libro_id')])>
                                <option value="">Selecciona un libro...</option>
                                @foreach ($libros as $l)
                                    <option value="{{ $l->id }}" @selected(old('libro_id') == $l->id)>{{ $l->titulo }} — {{ $l->autor }} ({{ $l->ejemplares_disponibles }} disp.)</option>
                                @endforeach
                            </select>
                            @error('libro_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <x-input name="fecha_limite" type="date" label="Fecha límite de devolución" col="col-md-6" required
                                 :value="today()->addDays(7)->toDateString()"
                                 :min="today()->toDateString()" :max="today()->addDays(30)->toDateString()" />
                        <div class="col-md-6 d-flex align-items-end">
                            <small class="text-muted mb-2"><i class="bi bi-info-circle"></i> Plazo máximo: 30 días. Máximo {{ \App\Models\Socio::MAX_PRESTAMOS }} préstamos por socio.</small>
                        </div>
                        <div class="col-12">
                            <label for="observaciones" class="form-label">Observaciones</label>
                            <textarea id="observaciones" name="observaciones" rows="2" maxlength="500"
                                      @class(['form-control', 'is-invalid' => $errors->has('observaciones')])>{{ old('observaciones') }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('prestamos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button class="btn btn-primary"><i class="bi bi-check2-circle"></i> Registrar préstamo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Validación rápida en el cliente con Alertify antes de enviar
    document.getElementById('form-prestamo').addEventListener('submit', function (e) {
        const faltan = [];
        if (!this.socio_id.value) faltan.push('socio');
        if (!this.libro_id.value) faltan.push('libro');
        if (!this.fecha_limite.value) faltan.push('fecha límite');
        if (faltan.length) {
            e.preventDefault();
            e.stopImmediatePropagation();
            alertify.warning('Falta seleccionar: ' + faltan.join(', '));
        }
    });
</script>
@endpush
