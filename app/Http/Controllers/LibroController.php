<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    public function index()
    {
        $libros = Libro::with('movimientos')->orderBy('titulo')->get();
        return view('libros.index', compact('libros'));
    }

    public function create()
    {
        return view('libros.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'autor' => ['required', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:50', 'unique:libros,isbn'],
            'minimo_disponible' => ['nullable', 'integer', 'min:0'],
        ]);
        // Normalizar string vacio a null (RN-05)
        if ($data['minimo_disponible'] === '' || $data['minimo_disponible'] === null) {
            $data['minimo_disponible'] = null;
        }
        Libro::create($data);
        return redirect()->route('libros.index')->with('ok', 'Libro registrado correctamente.');
    }

    public function edit(Libro $libro)
    {
        return view('libros.edit', compact('libro'));
    }

    public function update(Request $request, Libro $libro)
    {
        $data = $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'autor' => ['required', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:50', 'unique:libros,isbn,' . $libro->id],
            'minimo_disponible' => ['nullable', 'integer', 'min:0'],
        ]);
        if (!array_key_exists('minimo_disponible', $data) || $data['minimo_disponible'] === '' || $data['minimo_disponible'] === null) {
            // allow explicit null to clear threshold (RN-05)
            $data['minimo_disponible'] = $request->filled('minimo_disponible') ? (int)$request->input('minimo_disponible') : null;
        }
        $libro->update($data);
        return redirect()->route('libros.index')->with('ok', 'Libro actualizado (mínimo configurado).');
    }
}
