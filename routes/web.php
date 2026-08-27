<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LibroController;

// 1. Ruta por defecto de Laravel (opcional, muestra la pantalla de bienvenida)
Route::get('/', function () {
    return view('welcome');
});

// 2. La ruta principal para tu buscador de libros
Route::get('/libros', [LibroController::class, 'index'])->name('libros.index');

Route::post('/libros/guardar', [LibroController::class, 'guardar'])->name('libros.guardar');