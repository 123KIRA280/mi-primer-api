<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Libro;

class LibroController extends Controller
{
    /**
     * Muestra la pantalla principal y procesa la búsqueda de libros.
     */
public function index(Request $request)
    {
        $buscar = $request->input('buscar');
        $startIndex = $request->input('startIndex', 0);
        $categoria = $request->input('categoria', ''); // Capturamos la categoría
        
        $libros = [];

        if ($buscar) {
            // Pasamos la categoría al modelo
            $libros = Libro::buscar($buscar, $startIndex, $categoria);
        }

        return view('libros.index', compact('buscar', 'libros', 'startIndex', 'categoria'));
    }

    public function guardar(Request $request)
{
    // Validamos que vengan los datos
    $libro = \App\Models\Libro::create([
        'titulo'    => $request->titulo,
        'autor'     => $request->autor,
        'google_id' => $request->google_id,
    ]);

    return back()->with('success', '¡Libro guardado en tu colección!');
}
    
}