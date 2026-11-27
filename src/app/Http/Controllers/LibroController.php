<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LibroController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $libros = Libro::query()
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('titulo', 'like', "%{$q}%")
                ->orWhere('autor', 'like', "%{$q}%")
                ->orWhere('isbn', 'like', "%{$q}%")
                ->orWhere('categoria', 'like', "%{$q}%")))
            ->orderBy('titulo')
            ->paginate(10)
            ->withQueryString();

        return view('libros.index', compact('libros', 'q'));
    }

    public function create()
    {
        return view('libros.form', ['libro' => new Libro(['ejemplares_totales' => 1])]);
    }

    public function store(Request $request)
    {
        $data = $this->validar($request);
        $data['ejemplares_disponibles'] = $data['ejemplares_totales'];

        Libro::create($data);

        return redirect()->route('libros.index')
            ->with('success', "Libro «{$data['titulo']}» registrado correctamente.");
    }

    public function edit(Libro $libro)
    {
        return view('libros.form', compact('libro'));
    }

    public function update(Request $request, Libro $libro)
    {
        $data = $this->validar($request, $libro);
        $prestados = $libro->ejemplares_totales - $libro->ejemplares_disponibles;

        if ($data['ejemplares_totales'] < $prestados) {
            return back()->withInput()
                ->with('error', "No puede haber menos de {$prestados} ejemplares: están prestados actualmente.");
        }

        $data['ejemplares_disponibles'] = $data['ejemplares_totales'] - $prestados;
        $libro->update($data);

        return redirect()->route('libros.index')
            ->with('success', "Libro «{$libro->titulo}» actualizado.");
    }

    public function destroy(Libro $libro)
    {
        if ($libro->prestamos()->exists()) {
            return back()->with('error', 'No se puede eliminar: el libro tiene préstamos registrados.');
        }

        $libro->delete();

        return back()->with('success', "Libro «{$libro->titulo}» eliminado.");
    }

    private function validar(Request $request, ?Libro $libro = null): array
    {
        return $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'autor' => ['required', 'string', 'max:255'],
            'isbn' => ['required', 'string', 'max:20', Rule::unique('libros', 'isbn')->ignore($libro?->id)],
            'editorial' => ['nullable', 'string', 'max:255'],
            'anio_publicacion' => ['nullable', 'integer', 'min:1450', 'max:'.date('Y')],
            'categoria' => ['required', Rule::in(Libro::CATEGORIAS)],
            'ejemplares_totales' => ['required', 'integer', 'min:1', 'max:999'],
        ]);
    }
}
