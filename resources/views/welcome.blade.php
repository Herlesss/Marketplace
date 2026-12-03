@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Bienvenido a Sumaq Maki - Marketplace de Productos Artesanales</h1>
    <p>Plataforma web diseñada para conectar a maestros artesanos del Perú con compradores que valoran piezas únicas hechas a mano.</p>
    <br>

    @guest
        <p>Inicia sesión o regístrate como <strong>Artesano</strong> o <strong>Comprador</strong> para acceder a los módulos del sistema.</p>
        <br>
        <a href="{{ route('login') }}" class="btn">Iniciar Sesión</a>
        <a href="{{ route('register') }}" class="btn btn-secundario">Crear Cuenta</a>
    @endguest

    @auth
        <p>Sesión activa como <strong>{{ auth()->user()->name }}</strong> ({{ strtoupper(auth()->user()->rol) }}).</p>
        <br>
        <a href="{{ route('dashboard') }}" class="btn">Ir a mi Panel Principal</a>
    @endauth
</div>
@endsection
