@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Catálogo de Productos Artesanales</h1>
    <form action="{{ route('comprador.catalogo') }}" method="GET" style="display: flex; gap: 1rem; align-items: flex-end;">
        <div style="flex: 1;">
            <label for="categoria_id">Filtrar por Categoría</label>
            <select name="categoria_id" id="categoria_id">
                <option value="">Todas las categorías</option>
                @foreach($categorias as $cat)
                    <option value="{{ $cat->id }}" {{ request('categoria_id') == $cat->id ? 'selected' : '' }}>{{ $cat->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div style="flex: 1;">
            <label for="region">Filtrar por Región</label>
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
                <td>{{ $item->stock }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6">No se encontraron productos artesanales con esos filtros.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="card">
    <h2>Realizar Pedido Directo</h2>
    <form action="{{ route('comprador.pedidos.registrar') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="producto_id">Seleccione Producto Artesanal</label>
            <select name="producto_id" id="producto_id">
                <option value="">-- Seleccione producto --</option>
                @foreach($catalogo as $item)
                    <option value="{{ $item->id }}" {{ old('producto_id') == $item->id ? 'selected' : '' }}>
                        {{ $item->nombre }} - S/ {{ number_format($item->precio, 2) }} (Stock: {{ $item->stock }})
                    </option>
                @endforeach
            </select>
            @error('producto_id') <div class="alert-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label for="cantidad">Cantidad de unidades</label>
            <input type="number" name="cantidad" id="cantidad" min="1" value="{{ old('cantidad', 1) }}">
            @error('cantidad') <div class="alert-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label for="direccion_envio">Dirección de Envío Completa</label>
            <input type="text" name="direccion_envio" id="direccion_envio" value="{{ old('direccion_envio') }}">
            @error('direccion_envio') <div class="alert-error">{{ $message }}</div> @enderror
        </div>
        <button type="submit" class="btn">Confirmar Pedido</button>
    </form>
</div>
@endsection
