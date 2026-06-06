@extends('layouts.app')

@section('title', 'Editar Libro - Panel Admin')

@section('content')
    <div style="max-width: 800px; margin: 0 auto;">
        <div style="margin-bottom: 2rem;">
            <a href="{{ route('admin.books.index') }}" class="btn-text">&larr; Volver al listado</a>
        </div>

        <div class="card" style="padding: 2rem;">
            <h1 style="margin-bottom: 2rem;">Editar Libro</h1>

            <form action="{{ route('admin.books.update', $book) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid" style="grid-template-columns: 1fr 1fr; margin-bottom: 1.5rem;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="title" class="form-label">Título *</label>
                        <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $book->title) }}" required>
                        @error('title') <div style="color: #dc2626; font-size: 0.875rem; margin-top: 0.5rem;">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="author" class="form-label">Autor *</label>
                        <input type="text" id="author" name="author" class="form-control" value="{{ old('author', $book->author) }}" required>
                        @error('author') <div style="color: #dc2626; font-size: 0.875rem; margin-top: 0.5rem;">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="year" class="form-label">Año de Publicación *</label>
                    <input type="number" id="year" name="year" class="form-control" value="{{ old('year', $book->year) }}" required style="width: 200px;">
                    @error('year') <div style="color: #dc2626; font-size: 0.875rem; margin-top: 0.5rem;">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Descripción</label>
                    <textarea id="description" name="description" class="form-control" rows="5">{{ old('description', $book->description) }}</textarea>
                    @error('description') <div style="color: #dc2626; font-size: 0.875rem; margin-top: 0.5rem;">{{ $message }}</div> @enderror
                </div>

                <div class="grid" style="grid-template-columns: 1fr 1fr; margin-bottom: 2rem;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="cover_image" class="form-label">Imagen de Portada</label>
                        <input type="file" id="cover_image" name="cover_image" class="form-control" accept="image/*">
                        <small style="color: var(--text-muted); display: block; margin-top: 0.5rem;">Dejar en blanco para mantener la actual.</small>
                        @error('cover_image') <div style="color: #dc2626; font-size: 0.875rem; margin-top: 0.5rem;">{{ $message }}</div> @enderror
                        @if($book->cover_image)
                            <div style="margin-top: 1rem;">
                                <p style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 0.25rem;">Portada actual:</p>
                                <img src="{{ asset('storage/' . $book->cover_image) }}" alt="Portada" style="height: 100px; border-radius: 4px; object-fit: cover;">
                            </div>
                        @endif
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="file_path" class="form-label">Archivo del Libro</label>
                        <input type="file" id="file_path" name="file_path" class="form-control" accept=".pdf,.epub,.doc,.docx">
                        <small style="color: var(--text-muted); display: block; margin-top: 0.5rem;">Dejar en blanco para mantener el actual.</small>
                        @error('file_path') <div style="color: #dc2626; font-size: 0.875rem; margin-top: 0.5rem;">{{ $message }}</div> @enderror
                        @if($book->file_path)
                            <div style="margin-top: 1rem;">
                                <p style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 0.25rem;">Archivo actual:</p>
                                <a href="{{ route('books.download', $book) }}" class="btn-text">Descargar archivo guardado</a>
                            </div>
                        @endif
                    </div>
                </div>

                <div style="text-align: right;">
                    <button type="submit" class="btn">Actualizar Libro</button>
                </div>
            </form>
        </div>
    </div>
@endsection
