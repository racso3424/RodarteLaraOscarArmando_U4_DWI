@extends('layouts.app')
@section('title', $libro->exists ? 'Editar libro' : 'Nuevo libro')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h1 class="h5 mb-0">
                    <i class="bi bi-journal-{{ $libro->exists ? 'text' : 'plus' }} text-primary"></i>
                    {{ $libro->exists ? 'Editar libro' : 'Registrar nuevo libro' }}
                </h1>
            </div>
            <div class="card-body">
                <form method="POST" novalidate
                      action="{{ $libro->exists ? route('libros.update', $libro) : route('libros.store') }}">
                    @csrf
                    @if ($libro->exists) @method('PUT') @endif

                    <div class="row g-3">
                        <x-input name="titulo" label="Título" :value="$libro->titulo" col="col-md-8" required />
                        <x-input name="isbn" label="ISBN" :value="$libro->isbn" col="col-md-4" required maxlength="20" />
                        <x-input name="autor" label="Autor" :value="$libro->autor" required />
                        <x-input name="editorial" label="Editorial" :value="$libro->editorial" />

                        <div class="col-md-4">
                            <label for="categoria" class="form-label">Categoría <span class="text-danger">*</span></label>
                            <select id="categoria" name="categoria" @class(['form-select', 'is-invalid' => $errors->has('categoria')])>
                                <option value="">Selecciona...</option>
                                @foreach (\App\Models\Libro::CATEGORIAS as $cat)
                                    <option value="{{ $cat }}" @selected(old('categoria', $libro->categoria) === $cat)>{{ $cat }}</option>
                                @endforeach
                            </select>
                            @error('categoria')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <x-input name="anio_publicacion" type="number" label="Año de publicación" :value="$libro->anio_publicacion" col="col-md-4" min="1450" :max="date('Y')" />
                        <x-input name="ejemplares_totales" type="number" label="Ejemplares" :value="$libro->ejemplares_totales" col="col-md-4" required min="1" max="999" />

                        @if ($libro->exists)
                            <div class="col-12">
                                <div class="alert alert-info small mb-0">
                                    <i class="bi bi-info-circle"></i>
                                    Prestados actualmente: <b>{{ $libro->ejemplares_totales - $libro->ejemplares_disponibles }}</b>.
                                    Los disponibles se recalculan automáticamente.
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('libros.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
