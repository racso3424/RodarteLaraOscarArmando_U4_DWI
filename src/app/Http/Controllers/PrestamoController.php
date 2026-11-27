<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use App\Models\Prestamo;
use App\Models\Socio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PrestamoController extends Controller
{
    public function index(Request $request)
    {
        $estado = $request->query('estado', 'activos');

        $prestamos = Prestamo::with(['libro', 'socio'])
            ->when($estado === 'activos', fn ($q) => $q->activos())
            ->when($estado === 'vencidos', fn ($q) => $q->vencidos())
            ->when($estado === 'devueltos', fn ($q) => $q->devueltos())
            ->latest('fecha_prestamo')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('prestamos.index', compact('prestamos', 'estado'));
    }

    public function create()
    {
        return view('prestamos.create', [
            'socios' => Socio::where('activo', true)->orderBy('apellidos')->get(),
            'libros' => Libro::where('ejemplares_disponibles', '>', 0)->orderBy('titulo')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'socio_id' => ['required', Rule::exists('socios', 'id')->where('activo', true)],
            'libro_id' => ['required', 'exists:libros,id'],
            'fecha_limite' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:'.today()->addDays(30)->toDateString()],
            'observaciones' => ['nullable', 'string', 'max:500'],
        ]);

        $socio = Socio::findOrFail($data['socio_id']);

        if ($socio->prestamos()->vencidos()->exists()) {
            return back()->withInput()
                ->with('error', "{$socio->nombre_completo} tiene préstamos vencidos. Debe devolverlos primero.");
        }

        if ($socio->prestamos()->activos()->count() >= Socio::MAX_PRESTAMOS) {
            return back()->withInput()
                ->with('error', "{$socio->nombre_completo} ya tiene ".Socio::MAX_PRESTAMOS.' préstamos activos (máximo permitido).');
        }

        $libro = DB::transaction(function () use ($data, $request) {
            // Bloqueo de fila: evita prestar el mismo ejemplar dos veces si ambos nodos atienden a la vez
            $libro = Libro::lockForUpdate()->findOrFail($data['libro_id']);

            if ($libro->ejemplares_disponibles < 1) {
                return null;
            }

            $libro->decrement('ejemplares_disponibles');

            Prestamo::create($data + [
                'user_id' => $request->user()->id,
                'fecha_prestamo' => today(),
            ]);

            return $libro;
        });

        if (! $libro) {
            return back()->withInput()->with('error', 'Ya no hay ejemplares disponibles de ese libro.');
        }

        return redirect()->route('prestamos.index')
            ->with('success', "Préstamo de «{$libro->titulo}» registrado para {$socio->nombre_completo}.");
    }

    public function devolver(Prestamo $prestamo)
    {
        if ($prestamo->fecha_devolucion) {
            return back()->with('warning', 'Este préstamo ya había sido devuelto.');
        }

        DB::transaction(function () use ($prestamo) {
            $prestamo->update(['fecha_devolucion' => today()]);
            $prestamo->libro()->increment('ejemplares_disponibles');
        });

        $retraso = $prestamo->fresh()->dias_retraso;

        return $retraso > 0
            ? back()->with('warning', "Devolución registrada con {$retraso} día(s) de retraso.")
            : back()->with('success', "Devolución de «{$prestamo->libro->titulo}» registrada a tiempo.");
    }
}
