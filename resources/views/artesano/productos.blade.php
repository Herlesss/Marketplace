@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Inventario Real de Productos ({{ $tienda->nombre_tienda ?? 'Mi Tienda' }})</h1>
    <a href="{{ route('artesano.productos.crear') }}" class="btn">Publicar Nuevo Producto</a>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Región</th>
                <th>Precio</th>
                <th>Stock</th>
            </tr>
        </thead>
        <tbody>
            @forelse($productos as $prod)
            <tr>
                <td>{{ $prod->id }}</td>
                <td>{{ $prod->nombre }}</td>
                <td>{{ $prod->categoria->nombre }}</td>
                <td>{{ $prod->region }}</td>
                <td>S/ {{ number_format($prod->precio, 2) }}</td>
                <td>{{ $prod->stock }} unidades</td>
            </tr>
            @empty
            <tr>
                <td colspan="6">No tienes productos registrados aún.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
