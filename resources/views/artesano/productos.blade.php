@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Inventario de Productos ({{ $tienda->nombre_tienda ?? 'Mi Tienda' }})</h1>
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
                <th>Rating</th>
                <th>Acciones</th>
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
                <td>{{ $prod->stock }} u.</td>
                <td>{{ $prod->valoraciones_avg_calificacion ? number_format($prod->valoraciones_avg_calificacion, 1) . ' / 5' : 'Sin reseñas' }}</td>
                <td>
                    <a href="{{ route('artesano.productos.editar', $prod->id) }}" class="btn btn-secundario btn-sm">Editar</a>
                    <form action="{{ route('artesano.productos.eliminar', $prod->id) }}" method="POST" class="inline-form" onsubmit="return confirm('¿Deseas eliminar este producto?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-peligro btn-sm">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8">No tienes productos publicados aún.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
