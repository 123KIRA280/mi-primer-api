<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscador de Libros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <h1 class="text-center mb-4 display-6 fw-bold text-primary">Buscador de Libros</h1>

    <!-- Formulario con Filtro de Categorías -->
    <div class="row justify-content-center mb-4">
        <div class="col-md-10">
            <form method="GET" action="{{ route('libros.index') }}" class="row g-2">
                <div class="col-md-6">
                    <input type="text" name="buscar" class="form-control form-control-lg shadow-sm" 
                           placeholder="Ej: Programación, Historia..." 
                           value="{{ $buscar ?? '' }}" required>
                </div>
                <div class="col-md-4">
                    <select name="categoria" class="form-select form-control-lg shadow-sm">
                        <option value="">Todas las categorías</option>
                        <option value="Computers" {{ (isset($categoria) && $categoria == 'Computers') ? 'selected' : '' }}>Computación</option>
                        <option value="History" {{ (isset($categoria) && $categoria == 'History') ? 'selected' : '' }}>Historia</option>
                        <option value="Science" {{ (isset($categoria) && $categoria == 'Science') ? 'selected' : '' }}>Ciencia</option>
                        <option value="Fiction" {{ (isset($categoria) && $categoria == 'Fiction') ? 'selected' : '' }}>Ficción</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-lg w-100 shadow-sm">Buscar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Resultados -->
    @if(isset($libros['items']) && count($libros['items']) > 0)
        <div class="row row-cols-1 row-cols-md-3 g-4">
            @foreach($libros['items'] as $libro)
                @php
                    $info = $libro['volumeInfo'] ?? [];
                    $portada = $info['imageLinks']['thumbnail'] ?? 'https://via.placeholder.com/128x192?text=Sin+Portada';
                @endphp
                <div class="col">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="text-center pt-3 bg-white">
                            <img src="{{ $portada }}" class="card-img-top img-fluid" style="height: 200px; object-fit: contain;" alt="Portada">
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-truncate">{{ $info['title'] ?? 'Sin título' }}</h5>
                            <p class="card-text text-muted small mb-1">
                                <strong>Autor:</strong> {{ isset($info['authors']) ? implode(', ', $info['authors']) : 'Desconocido' }}
                            </p>
                            <p class="card-text text-muted small mb-3">
                                <strong>Editorial:</strong> {{ $info['publisher'] ?? 'No disponible' }}
                            </p>

                            <div class="mt-auto">
                                @if(isset($info['infoLink']))
                                    <a href="{{ $info['infoLink'] }}" target="_blank" class="btn btn-outline-primary btn-sm mb-2 w-100">Ver en Google Books</a>
                                @endif

                                <!-- Botón para Guardar en Base de Datos -->
                                <form action="{{ route('libros.guardar') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="titulo" value="{{ $info['title'] ?? 'Sin título' }}">
                                    <input type="hidden" name="autor" value="{{ isset($info['authors']) ? implode(', ', $info['authors']) : 'Desconocido' }}">
                                    <input type="hidden" name="google_id" value="{{ $libro['id'] ?? '' }}">
                                    <button type="submit" class="btn btn-success btn-sm w-100">Guardar en mi DB</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Botones de Paginación -->
        <div class="d-flex justify-content-between my-5">
            @php
                $startIndex = $startIndex ?? 0;
                $prev = max(0, $startIndex - 10);
                $next = $startIndex + 10;
                $catParam = $categoria ?? '';
            @endphp

            @if($startIndex > 0)
                <a href="{{ route('libros.index', ['buscar' => $buscar, 'categoria' => $catParam, 'startIndex' => $prev]) }}" class="btn btn-secondary">⬅️ Anterior</a>
            @else
                <div></div>
            @endif

            <a href="{{ route('libros.index', ['buscar' => $buscar, 'categoria' => $catParam, 'startIndex' => $next]) }}" class="btn btn-primary">Siguiente ➡️</a>
        </div>

    @elseif($buscar)
        <div class="alert alert-warning text-center" role="alert">
            No se encontraron libros que coincidan con la búsqueda.
        </div>
    @endif
</div>

</body>
</html>