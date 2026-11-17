@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Bienvenido al Marketplace de Productos Artesanales</h1>
    <p>Conectamos a maestros artesanos del Perú directamente con compradores que valoran el arte hecho a mano.</p>
    <br>

    @guest
        <p>Inicia sesión o crea una cuenta como <strong>Artesano</strong> o <strong>Comprador</strong> para comenzar.</p>
        <br>
        <a href="{{ route('login') }}" class="btn">Iniciar Sesión</a>
        <a href="{{ route('register') }}" class="btn btn-secundario">Crear Cuenta</a>
    @endguest

    @auth
        <p>Has iniciado sesión como <strong>{{ auth()->user()->name }}</strong> con el rol de <strong>{{ strtoupper(auth()->user()->rol) }}</strong>.</p>
        <br>
        <a href="{{ route('dashboard') }}" class="btn">Ir a mi Panel Principal</a>
    @endauth
</div>
@endsection
