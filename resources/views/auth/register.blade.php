@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Registro de Usuario</h1>
    <form action="{{ route('register.post') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name">Nombre completo o Taller</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required>
            @error('name') <div class="alert-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label for="email">Correo electrónico</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required>
            @error('email') <div class="alert-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label for="rol">Tipo de Usuario</label>
            <select name="rol" id="rol" required>
                <option value="comprador" {{ old('rol') == 'comprador' ? 'selected' : '' }}>Comprador</option>
                <option value="artesano" {{ old('rol') == 'artesano' ? 'selected' : '' }}>Artesano (Vendedor)</option>
            </select>
            @error('rol') <div class="alert-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label for="password">Contraseña (mínimo 8 caracteres)</label>
            <input type="password" name="password" id="password" required>
            @error('password') <div class="alert-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label for="password_confirmation">Confirmar Contraseña</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required>
        </div>
        <button type="submit" class="btn">Completar Registro</button>
    </form>
</div>
@endsection
