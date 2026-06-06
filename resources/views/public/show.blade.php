@extends('layouts.app')

@section('title', $book->title . ' - Biblioteca Digital')

@section('content')
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('home') }}" class="btn-text">&larr; Volver al catálogo</a>
    </div>

    <div class="detail-grid">
        <div class="detail-img-container">
            @if($book->cover_image && Storage::disk('public')->exists($book->cover_image))
                <img src="{{ asset('storage/' . $book->cover_image) }}" alt="Portada de {{ $book->title }}" class="detail-img">
            @else
                <div class="detail-img" style="display: flex; align-items: center; justify-content: center; background: #e2e8f0; color: #94a3b8; height: 400px;">
                    Sin portada
                </div>
            @endif
        </div>

        <div class="detail-info">
            <h1>{{ $book->title }}</h1>
            <p style="font-size: 1.25rem; font-weight: 500; color: var(--primary); margin-bottom: 0.5rem;">{{ $book->author }}</p>
            <p style="color: var(--text-muted); margin-bottom: 2rem;">Publicado en {{ $book->year }}</p>

            <h2 style="font-size: 1.25rem; margin-bottom: 1rem;">Descripción</h2>
            <div style="line-height: 1.8; margin-bottom: 3rem; white-space: pre-line;">
                {{ $book->description ?: 'No hay descripción disponible para este libro.' }}
            </div>

            @if($book->file_path && Storage::disk('public')->exists($book->file_path))
                <a href="{{ route('books.download', $book) }}" class="btn" style="display: flex; align-items: center; justify-content: center; gap: 0.5rem;">
                    <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Descargar Libro
                </a>
            @else
                <div class="alert error" style="margin-bottom: 0;">El archivo de este libro no está disponible para descargar.</div>
            @endif
        </div>
    </div>
@endsection
