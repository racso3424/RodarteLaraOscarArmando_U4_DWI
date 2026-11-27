@extends('layouts.app')
@section('title', 'Préstamos')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h1 class="h3 fw-bold mb-0"><i class="bi bi-arrow-left-right text-primary"></i> Préstamos</h1>
    <a href="{{ route('prestamos.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Nuevo préstamo</a>
</div>

<ul class="nav nav-pills mb-3">
    @foreach (['activos' => 'Activos', 'vencidos' => 'Vencidos', 'devueltos' => 'Devueltos', 'todos' => 'Todos'] as $clave => $texto)
        <li class="nav-item">
            <a @class(['nav-link', 'active' => $estado === $clave]) href="{{ route('prestamos.index', ['estado' => $clave]) }}">{{ $texto }}</a>
        </li>
    @endforeach
</ul>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr><th>#</th><th>Libro</th><th>Socio</th><th>Préstamo</th><th>Límite</th><th>Devolución</th><th>Estado</th><th class="text-end">Acción</th></tr>
                </thead>
                <tbody>
                @forelse ($prestamos as $p)
                    <tr>
                        <td class="text-muted">{{ $p->id }}</td>
                        <td class="fw-semibold">{{ $p->libro->titulo }}</td>
                        <td>{{ $p->socio->nombre_completo }}<br><small class="text-muted">{{ $p->socio->matricula }}</small></td>
                        <td>{{ $p->fecha_prestamo->format('d/m/Y') }}</td>
                        <td>{{ $p->fecha_limite->format('d/m/Y') }}</td>
                        <td>{{ $p->fecha_devolucion?->format('d/m/Y') ?? '—' }}</td>
                        <td>
                            @include('prestamos._estado', ['prestamo' => $p])
                            @if ($p->dias_retraso > 0)<small class="text-danger d-block">{{ $p->dias_retraso }} día(s) de retraso</small>@endif
                        </td>
                        <td class="text-end">
                            @unless ($p->fecha_devolucion)
                                <form method="POST" action="{{ route('prestamos.devolver', $p) }}"
                                      data-confirm="¿Confirmas la devolución de «{{ $p->libro->titulo }}» por {{ $p->socio->nombre_completo }}?">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-success"><i class="bi bi-box-arrow-in-left"></i> Devolver</button>
                                </form>
                            @endunless
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No hay préstamos en esta categoría.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $prestamos->links() }}
    </div>
</div>
@endsection
