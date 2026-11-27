<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use App\Models\Prestamo;
use App\Models\Socio;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('dashboard', [
            'totalLibros' => Libro::count(),
            'totalEjemplares' => (int) Libro::sum('ejemplares_totales'),
            'disponibles' => (int) Libro::sum('ejemplares_disponibles'),
            'totalSocios' => Socio::where('activo', true)->count(),
            'activos' => Prestamo::activos()->count(),
            'vencidos' => Prestamo::vencidos()->with(['libro', 'socio'])->orderBy('fecha_limite')->get(),
            'recientes' => Prestamo::with(['libro', 'socio'])->latest()->take(5)->get(),
        ]);
    }
}
