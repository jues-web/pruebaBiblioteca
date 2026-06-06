@extends('layouts.app')

@section('title', 'Ingresar - Panel Admin')

@section('content')
    <div style="max-width: 400px; margin: 4rem auto;">
        <div class="card" style="padding: 2rem;">
            <h1 style="text-align: center; font-size: 1.75rem;">Acceso Admin</h1>
            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="form-group">
                    <label for="email" class="form-label">Correo Electrónico</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                    @error('email')
                        <div style="color: #dc2626; font-size: 0.875rem; margin-top: 0.5rem;">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="password" class="form-label">Contraseña</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn" style="width: 100%;">Entrar</button>
            </form>
        </div>
    </div>
@endsection
