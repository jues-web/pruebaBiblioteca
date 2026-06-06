@extends('layouts.app')

@section('title', 'Catálogo de Libros')

@section('content')
    <div style="text-align: center; margin-bottom: 3rem;">
        <h1>Catálogo de Libros</h1>
        <p>Explora nuestra colección de libros digitales disponibles para descarga gratuita.</p>
    </div>

    @if($books->isEmpty())
        <div class="alert" style="text-align: center; background: var(--card-bg);">
            No hay libros disponibles en este momento.
        </div>
    @else
        <div class="grid">
            @foreach($books as $book)
                <div class="card">
                    @if($book->cover_image && Storage::disk('public')->exists($book->cover_image))
                        <img src="{{ asset('storage/' . $book->cover_image) }}" alt="Portada de {{ $book->title }}" class="card-img">
                    @else
                        <div class="card-img" style="display: flex; align-items: center; justify-content: center; background: #e2e8f0; color: #94a3b8;">
                            Sin portada
                        </div>
                    @endif
                    <div class="card-body">
                        <h3 class="card-title">{{ $book->title }}</h3>
                        <div class="card-meta">
                            {{ $book->author }} &bull; {{ $book->year }}
                        </div>
                        <div class="card-footer" style="text-align: right;">
                            <a href="{{ route('books.show', $book) }}" class="btn">Ver Detalles</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
