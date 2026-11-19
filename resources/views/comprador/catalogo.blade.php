@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Catálogo de Productos Artesanales</h1>
    <form action="{{ route('comprador.catalogo') }}" method="GET" style="display: flex; gap: 1rem; align-items: flex-end;">
        <div style="flex: 1;">
            <label for="categoria_id">Categoría</label>
            <select name="categoria_id" id="categoria_id">
                <option value="">Todas las categorías</option>
                @foreach($categorias as $cat)
                    <option value="{{ $cat->id }}" {{ request('categoria_id') == $cat->id ? 'selected' : '' }}>{{ $cat->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div style="flex: 1;">
            <label for="region">Región</label>
            <select name="region" id="region">
                <option value="">Todas las regiones</option>
                @foreach($regiones as $reg)
                    <option value="{{ $reg }}" {{ request('region') == $reg ? 'selected' : '' }}>{{ $reg }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-secundario">Filtrar Catálogo</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Pieza Artesanal</th>
                <th>Tienda</th>
                <th>Región</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Stock</th>
            </tr>
        </thead>
        <tbody>
            @forelse($catalogo as $item)
            <tr>
                <td><strong>{{ $item->nombre }}</strong><br><small>{{ $item->descripcion }}</small></td>
                <td>{{ $item->tienda->nombre_tienda }}</td>
                <td>{{ $item->region }}</td>
                <td>{{ $item->categoria->nombre }}</td>
                <td>S/ {{ number_format($item->precio, 2) }}</td>
                <td>{{ $item->stock }} unidades</td>
            </tr>
            @empty
            <tr>
                <td colspan="6">No se encontraron productos artesanales con los filtros seleccionados.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <br>
    <a href="{{ route('comprador.pedidos.crear') }}" class="btn">Realizar un Pedido</a>
</div>
@endsection
