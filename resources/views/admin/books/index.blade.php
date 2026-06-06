@extends('layouts.app')

@section('title', 'Panel Admin - Libros')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1>Gestión de Libros</h1>
        <a href="{{ route('admin.books.create') }}" class="btn">Añadir Nuevo Libro</a>
    </div>

    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Portada</th>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>Año</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books as $book)
                    <tr>
                        <td>{{ $book->id }}</td>
                        <td>
                            @if($book->cover_image && Storage::disk('public')->exists($book->cover_image))
                                <img src="{{ asset('storage/' . $book->cover_image) }}" alt="Portada" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                            @else
                                <span style="color: var(--text-muted); font-size: 0.875rem;">Sin imagen</span>
                            @endif
                        </td>
                        <td style="font-weight: 600;">{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->year }}</td>
                        <td>
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('admin.books.edit', $book) }}" class="btn" style="padding: 0.5rem 1rem;">Editar</a>
                                <form action="{{ route('admin.books.destroy', $book) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este libro?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 0.5rem 1rem;">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: var(--text-muted);">No hay libros registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
