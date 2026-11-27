@extends('layouts.app')
@section('title', 'Inicio')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h1 class="h3 fw-bold mb-0">Panel de control</h1>
        <span class="text-muted">{{ now()->translatedFormat('l j \d\e F \d\e Y') }}</span>
    </div>
    <a href="{{ route('prestamos.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Nuevo préstamo</a>
</div>

{{-- Tarjetas de estadísticas --}}
<div class="row g-3 mb-4">
    @php
        $tarjetas = [
            ['Títulos', $totalLibros, 'bi-journals', 'primary', route('libros.index')],
            ['Ejemplares disponibles', "$disponibles / $totalEjemplares", 'bi-bookshelf', 'success', route('libros.index')],
            ['Socios activos', $totalSocios, 'bi-people', 'info', route('socios.index')],
            ['Préstamos activos', $activos, 'bi-arrow-left-right', 'warning', route('prestamos.index')],
            ['Préstamos vencidos', $vencidos->count(), 'bi-exclamation-triangle', 'danger', route('prestamos.index', ['estado' => 'vencidos'])],
        ];
    @endphp
    @foreach ($tarjetas as [$titulo, $valor, $icono, $color, $link])
        <div class="col-6 col-lg">
            <a href="{{ $link }}" class="text-decoration-none">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="stat-icon bg-{{ $color }}-subtle text-{{ $color }}"><i class="bi {{ $icono }}"></i></div>
                        <div>
                            <div class="fs-4 fw-bold text-dark">{{ $valor }}</div>
                            <div class="small text-muted">{{ $titulo }}</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>

<div class="row g-4">
    {{-- Préstamos vencidos --}}
    <div class="col-lg-7">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3 fw-semibold"><i class="bi bi-exclamation-triangle text-danger"></i> Préstamos vencidos</div>
            <div class="card-body p-0">
                @forelse ($vencidos as $p)
                    @if ($loop->first)<div class="table-responsive"><table class="table table-hover mb-0"><thead class="table-light"><tr><th>Libro</th><th>Socio</th><th>Límite</th><th>Retraso</th><th></th></tr></thead><tbody>@endif
                    <tr>
                        <td>{{ $p->libro->titulo }}</td>
                        <td>{{ $p->socio->nombre_completo }}</td>
                        <td>{{ $p->fecha_limite->format('d/m/Y') }}</td>
                        <td><span class="badge text-bg-danger">{{ $p->dias_retraso }} día(s)</span></td>
                        <td>
                            <form method="POST" action="{{ route('prestamos.devolver', $p) }}" data-confirm="¿Registrar la devolución de «{{ $p->libro->titulo }}»?">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-success"><i class="bi bi-box-arrow-in-left"></i></button>
                            </form>
                        </td>
                    </tr>
                    @if ($loop->last)</tbody></table></div>@endif
                @empty
                    <p class="text-center text-muted py-4 mb-0"><i class="bi bi-emoji-smile"></i> No hay préstamos vencidos.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Balanceo de cargas --}}
    <div class="col-lg-5">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3 fw-semibold"><i class="bi bi-diagram-3 text-primary"></i> Infraestructura</div>
            <div class="card-body">
                <p class="mb-2">Esta página fue generada por el servidor de aplicaciones <span class="badge text-bg-primary fs-6">{{ gethostname() }}</span></p>
                <ul class="small text-muted">
                    <li>Balanceador: Nginx (least_conn) &rarr; app1, app2</li>
                    <li>Base de datos: MySQL 8 (sesiones compartidas)</li>
                    <li>Protocolo: {{ request()->secure() ? 'HTTPS 🔒' : 'HTTP' }} &mdash; Dominio: {{ request()->getHost() }}</li>
                </ul>
                <button id="probar-balanceo" class="btn btn-outline-primary w-100"><i class="bi bi-shuffle"></i> Probar balanceo de cargas</button>
                <div id="resultado-balanceo" class="mt-3"></div>
            </div>
        </div>
    </div>

    {{-- Últimos préstamos --}}
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 fw-semibold"><i class="bi bi-clock-history text-primary"></i> Últimos movimientos</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light"><tr><th>Libro</th><th>Socio</th><th>Préstamo</th><th>Límite</th><th>Estado</th></tr></thead>
                    <tbody>
                    @forelse ($recientes as $p)
                        <tr>
                            <td>{{ $p->libro->titulo }}</td>
                            <td>{{ $p->socio->nombre_completo }}</td>
                            <td>{{ $p->fecha_prestamo->format('d/m/Y') }}</td>
                            <td>{{ $p->fecha_limite->format('d/m/Y') }}</td>
                            <td>@include('prestamos._estado', ['prestamo' => $p])</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Sin movimientos.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Realiza 6 peticiones al balanceador y muestra qué nodo respondió cada una
    document.getElementById('probar-balanceo').addEventListener('click', async () => {
        const contenedor = document.getElementById('resultado-balanceo');
        contenedor.innerHTML = '';
        const conteo = {};
        for (let i = 1; i <= 6; i++) {
            try {
                const r = await fetch(@json(route('servidor')) + '?t=' + Date.now(), { cache: 'no-store' });
                const d = await r.json();
                conteo[d.servidor] = (conteo[d.servidor] || 0) + 1;
                contenedor.insertAdjacentHTML('beforeend',
                    `<span class="badge text-bg-${d.servidor === 'app1' ? 'primary' : 'success'} me-1 mb-1">#${i} &rarr; ${d.servidor}</span>`);
            } catch (e) {
                alertify.error('Error al consultar el servidor');
            }
        }
        const resumen = Object.entries(conteo).map(([s, n]) => `<b>${s}</b>: ${n}`).join(' &nbsp; ');
        alertify.notify('Peticiones distribuidas &rarr; ' + resumen, 'success', 6);
    });
</script>
@endpush
