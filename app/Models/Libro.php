<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;

class Libro extends Model
{
    // Permitir guardar estos campos en la base de datos
    protected $fillable = ['titulo', 'autor', 'google_id'];

    /**
     * Realiza una consulta a la API de Google Books.
     */
    public static function buscar($texto, $startIndex = 0, $categoria = '') 
    {
        $apiKey = env('GOOGLE_BOOKS_API_KEY');

        // Si el usuario seleccionó una categoría, la combinamos en el parámetro 'q'
        $queryBusqueda = $texto;
        if (!empty($categoria)) {
            $queryBusqueda .= '+subject:' . $categoria;
        }

        $respuesta = Http::get('https://www.googleapis.com/books/v1/volumes', [
            'q'          => $queryBusqueda,
            'key'        => $apiKey,
            'startIndex' => $startIndex,
            'maxResults' => 10 
        ]);

        if ($respuesta->successful()) {
            return $respuesta->json();
        }

        return [];
    }
}