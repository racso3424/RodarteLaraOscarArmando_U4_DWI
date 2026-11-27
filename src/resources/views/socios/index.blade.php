@extends('layouts.app')
@section('title', 'Socios')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h1 class="h3 fw-bold mb-0"><i class="bi bi-people text-primary"></i> Socios de la biblioteca</h1>
    <a href="{{ route('socios.create') }}" class="btn btn-primary"><i class="bi bi-person-plus"></i> Nuevo socio</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form class="row g-2 mb-3" method="GET">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Buscar por nombre, matrícula o correo">
                </div>
            </div>
            <div class="col-auto"><button class="btn btn-outline-primary">Buscar</button></div>
            @if ($q)<div class="col-auto"><a href="{{ route('socios.index') }}" class="btn btn-link">Limpiar</a></div>@endif
        </form>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr><th>Matrícula</th><th>Nombre</th><th>Correo</th><th>Teléfono</th><th class="text-center">Préstamos activos</th><th>Estado</th><th class="text-end">Acciones</th></tr>
                </thead>
                <tbody>
                @forelse ($socios as $socio)
                    <tr>
                        <td><code>{{ $socio->matricula }}</code></td>
                        <td class="fw-semibold">{{ $socio->nombre_completo }}</td>
                        <td>{{ $socio->email }}</td>
                        <td>{{ $socio->telefono ?? '—' }}</td>
                        <td class="text-center"><span class="badge text-bg-light border">{{ $socio->prestamos_activos_count }} / {{ \App\Models\Socio::MAX_PRESTAMOS }}</span></td>
                        <td>
                            <span class="badge text-bg-{{ $socio->activo ? 'success' : 'secondary' }}">{{ $socio->activo ? 'Activo' : 'Inactivo' }}</span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('socios.edit', $socio) }}" class="btn btn-sm btn-outline-primary" title="Editar"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('socios.destroy', $socio) }}" class="d-inline"
                                  data-confirm="¿Eliminar al socio {{ $socio->nombre_completo }}?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Eliminar"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No se encontraron socios.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $socios->links() }}
    </div>
</div>
@endsection
