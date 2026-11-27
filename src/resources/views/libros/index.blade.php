@extends('layouts.app')
@section('title', 'Libros')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h1 class="h3 fw-bold mb-0"><i class="bi bi-journals text-primary"></i> Catálogo de libros</h1>
    <a href="{{ route('libros.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Nuevo libro</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form class="row g-2 mb-3" method="GET">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Buscar por título, autor, ISBN o categoría">
                </div>
            </div>
            <div class="col-auto"><button class="btn btn-outline-primary">Buscar</button></div>
            @if ($q)<div class="col-auto"><a href="{{ route('libros.index') }}" class="btn btn-link">Limpiar</a></div>@endif
        </form>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr><th>Título</th><th>Autor</th><th>ISBN</th><th>Categoría</th><th class="text-center">Disponibles</th><th class="text-end">Acciones</th></tr>
                </thead>
                <tbody>
                @forelse ($libros as $libro)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $libro->titulo }}</div>
                            <small class="text-muted">{{ $libro->editorial }} {{ $libro->anio_publicacion ? "· {$libro->anio_publicacion}" : '' }}</small>
                        </td>
                        <td>{{ $libro->autor }}</td>
                        <td><code>{{ $libro->isbn }}</code></td>
                        <td><span class="badge text-bg-light border">{{ $libro->categoria }}</span></td>
                        <td class="text-center">
                            <span class="badge text-bg-{{ $libro->ejemplares_disponibles > 0 ? 'success' : 'secondary' }}">
                                {{ $libro->ejemplares_disponibles }} / {{ $libro->ejemplares_totales }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('libros.edit', $libro) }}" class="btn btn-sm btn-outline-primary" title="Editar"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('libros.destroy', $libro) }}" class="d-inline"
                                  data-confirm="¿Eliminar el libro «{{ $libro->titulo }}»? Esta acción no se puede deshacer.">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Eliminar"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No se encontraron libros.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $libros->links() }}
    </div>
</div>
@endsection
