<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Biblioteca Digital')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <nav class="navbar">
        <div class="container nav-container">
            <a href="{{ route('home') }}" class="brand">Biblioteca Digital</a>
            <div class="nav-links">
                <a href="{{ route('home') }}">Catálogo</a>
                @auth
                    <a href="{{ route('admin.books.index') }}">Panel Admin</a>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn-text">Salir</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Ingresar</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="main-content container">
        @if (session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif
        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        <p>&copy; {{ date('Y') }} Biblioteca Digital. Todos los derechos reservados.</p>
    </footer>
</body>
</html>
