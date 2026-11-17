@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Iniciar Sesión</h1>
    <form action="{{ route('login.post') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="email">Correo electrónico</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required>
            @error('email') <div class="alert-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label for="password">Contraseña</label>
            <input type="password" name="password" id="password" required>
            @error('password') <div class="alert-error">{{ $message }}</div> @enderror
        </div>
        <button type="submit" class="btn">Ingresar al Sistema</button>
    </form>
</div>
@endsection
