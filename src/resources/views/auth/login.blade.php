@extends('layouts.app')
@section('title', 'Iniciar sesión')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 70vh">
    <div class="col-sm-10 col-md-7 col-lg-5">
        <div class="text-center mb-4">
            <i class="bi bi-book-half text-primary" style="font-size: 3.5rem"></i>
            <h1 class="h3 fw-bold mt-2">Biblioteca DWI</h1>
            <p class="text-muted">Sistema de préstamo de libros</p>
        </div>

        <div class="card shadow border-0">
            <div class="card-body p-4">
                <form method="POST" action="{{ url('/login') }}" novalidate>
                    @csrf
                    <div class="row g-3">
                        <x-input name="email" type="email" label="Correo electrónico" col="col-12" required autofocus
                                 placeholder="admin@biblioteca.com" />
                        <x-input name="password" type="password" label="Contraseña" col="col-12" required />
                        <div class="col-12 form-check ms-2">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label" for="remember">Recordarme</label>
                        </div>
                        <div class="col-12 d-grid">
                            <button class="btn btn-primary btn-lg"><i class="bi bi-box-arrow-in-right"></i> Entrar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <p class="text-center text-muted small mt-3">
            Demo: <code>admin@biblioteca.com</code> / <code>password</code>
        </p>
    </div>
</div>
@endsection
