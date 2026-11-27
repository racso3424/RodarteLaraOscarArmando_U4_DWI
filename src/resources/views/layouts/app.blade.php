<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Inicio') | Biblioteca DWI</title>

    {{-- Bootstrap 5 + Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    {{-- AlertifyJS (notificaciones y diálogos) con tema Bootstrap --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/css/alertify.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/css/themes/bootstrap.min.css">

    <style>
        body { background: #f4f6fb; }
        .stat-card { border: 0; border-radius: 1rem; transition: transform .15s; }
        .stat-card:hover { transform: translateY(-3px); }
        .stat-icon { width: 3.2rem; height: 3.2rem; border-radius: .8rem; display: grid; place-items: center; font-size: 1.5rem; }
        .table > :not(caption) > * > * { vertical-align: middle; }
        .card { border-radius: 1rem; }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

@auth
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
            <i class="bi bi-book-half me-1"></i> Biblioteca DWI
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a @class(['nav-link', 'active' => request()->routeIs('dashboard')]) href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> Inicio</a>
                </li>
                <li class="nav-item">
                    <a @class(['nav-link', 'active' => request()->routeIs('libros.*')]) href="{{ route('libros.index') }}"><i class="bi bi-journals"></i> Libros</a>
                </li>
                <li class="nav-item">
                    <a @class(['nav-link', 'active' => request()->routeIs('socios.*')]) href="{{ route('socios.index') }}"><i class="bi bi-people"></i> Socios</a>
                </li>
                <li class="nav-item">
                    <a @class(['nav-link', 'active' => request()->routeIs('prestamos.*')]) href="{{ route('prestamos.index') }}"><i class="bi bi-arrow-left-right"></i> Préstamos</a>
                </li>
            </ul>
            <span class="navbar-text text-white me-3"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" data-confirm="¿Deseas cerrar tu sesión?">
                @csrf
                <button class="btn btn-outline-light btn-sm"><i class="bi bi-box-arrow-right"></i> Salir</button>
            </form>
        </div>
    </div>
</nav>
@endauth

<main class="container py-4 flex-grow-1">
    @yield('content')
</main>

<footer class="bg-dark text-white-50 py-3 small mt-auto">
    <div class="container d-flex flex-wrap justify-content-between gap-2">
        <span>&copy; {{ date('Y') }} Biblioteca DWI &mdash; Oscar Armando Rodarte Lara</span>
        <span>
            <i class="bi bi-hdd-network"></i> Atendido por el servidor:
            <strong class="text-info" id="nodo-actual">{{ gethostname() }}</strong>
            @if(request()->secure()) <i class="bi bi-lock-fill text-success ms-2" title="Conexión segura HTTPS"></i> HTTPS @endif
        </span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/alertify.min.js"></script>
<script>
    // ---------- Configuración global de AlertifyJS ----------
    alertify.defaults.transition = 'zoom';
    alertify.defaults.theme.ok = 'btn btn-primary';
    alertify.defaults.theme.cancel = 'btn btn-outline-secondary';
    alertify.defaults.theme.input = 'form-control';
    alertify.defaults.glossary = { title: 'Biblioteca DWI', ok: 'Aceptar', cancel: 'Cancelar' };
    alertify.set('notifier', 'position', 'top-right');
    alertify.set('notifier', 'delay', 5);

    // ---------- Mensajes flash del servidor ----------
    @if (session('success')) alertify.success(@json(session('success'))); @endif
    @if (session('error'))   alertify.error(@json(session('error')));     @endif
    @if (session('warning')) alertify.warning(@json(session('warning'))); @endif
    @foreach ($errors->all() as $mensaje) alertify.error(@json($mensaje)); @endforeach

    // ---------- Confirmación con Alertify para formularios con data-confirm ----------
    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (!form.dataset.confirm) return;
        e.preventDefault();
        alertify.confirm('Confirmar acción', form.dataset.confirm,
            () => form.submit(),
            () => alertify.message('Operación cancelada'));
    });
</script>
@stack('scripts')
</body>
</html>
