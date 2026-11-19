@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Inventario de Mis Productos Artesanales</h1>
    <a href="{{ route('artesano.productos.crear') }}" class="btn">Publicar Nuevo Producto</a>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre del Producto</th>
                <th>Categoría</th>
                <th>Precio Unitario</th>
                <th>Stock Disponible</th>
            </tr>
        </thead>
        <tbody>
            @foreach($productos as $prod)
            <tr>
                <td>{{ $prod['id'] }}</td>
                <td>{{ $prod['nombre'] }}</td>
                <td>{{ $prod['categoria'] }}</td>
                <td>{{ $prod['precio'] }}</td>
                <td>{{ $prod['stock'] }} unidades</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
