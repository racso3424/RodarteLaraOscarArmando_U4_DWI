<?php

namespace App\Http\Controllers;

use App\Models\Socio;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SocioController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $socios = Socio::query()
            ->withCount(['prestamos as prestamos_activos_count' => fn ($p) => $p->whereNull('fecha_devolucion')])
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('nombre', 'like', "%{$q}%")
                ->orWhere('apellidos', 'like', "%{$q}%")
                ->orWhere('matricula', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%")))
            ->orderBy('apellidos')
            ->paginate(10)
            ->withQueryString();

        return view('socios.index', compact('socios', 'q'));
    }

    public function create()
    {
        return view('socios.form', ['socio' => new Socio(['activo' => true])]);
    }

    public function store(Request $request)
    {
        $socio = Socio::create($this->validar($request));

        return redirect()->route('socios.index')
            ->with('success', "Socio {$socio->nombre_completo} registrado correctamente.");
    }

    public function edit(Socio $socio)
    {
        return view('socios.form', compact('socio'));
    }

    public function update(Request $request, Socio $socio)
    {
        $socio->update($this->validar($request, $socio));

        return redirect()->route('socios.index')
            ->with('success', "Socio {$socio->nombre_completo} actualizado.");
    }

    public function destroy(Socio $socio)
    {
        if ($socio->prestamos()->exists()) {
            return back()->with('error', 'No se puede eliminar: el socio tiene préstamos registrados. Puedes desactivarlo.');
        }

        $socio->delete();

        return back()->with('success', "Socio {$socio->nombre_completo} eliminado.");
    }

    private function validar(Request $request, ?Socio $socio = null): array
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:150'],
            'matricula' => ['required', 'string', 'max:20', Rule::unique('socios')->ignore($socio?->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('socios')->ignore($socio?->id)],
            'telefono' => ['nullable', 'string', 'max:20'],
        ]);
        $data['activo'] = $request->boolean('activo');

        return $data;
    }
}
