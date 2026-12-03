@extends('layouts.app')

@section('content')
<h1>Panel del Artesano</h1>

<div class="card">
    <h2>Configuración de Mi Tienda Personal</h2>
    <form action="{{ route('artesano.tienda.guardar') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="nombre_tienda">Nombre de la Tienda</label>
            <input type="text" name="nombre_tienda" id="nombre_tienda" value="{{ old('nombre_tienda', $tienda->nombre_tienda ?? '') }}">
            @error('nombre_tienda') <div class="alert-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label for="region">Región de Origen</label>
            <input type="text" name="region" id="region" value="{{ old('region', $tienda->region ?? '') }}">
            @error('region') <div class="alert-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label for="descripcion">Descripción del Taller</label>
            <textarea name="descripcion" id="descripcion" rows="2">{{ old('descripcion', $tienda->descripcion ?? '') }}</textarea>
            @error('descripcion') <div class="alert-error">{{ $message }}</div> @enderror
        </div>
        <button type="submit" class="btn">Guardar Configuración</button>
    </form>
</div>

<div class="card">
    <h2>Gestión de Pedidos Recibidos</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Comprador</th>
                <th>Producto</th>
                <th>Cant.</th>
                <th>Total / Pago</th>
                <th>Dirección</th>
                <th>Estado / Acción</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pedidos as $pedido)
            <tr>
                <td>#{{ $pedido->id }}</td>
                <td>{{ $pedido->comprador->name }}</td>
                <td>{{ $pedido->producto->nombre }}</td>
                <td>{{ $pedido->cantidad }}</td>
                <td>S/ {{ number_format($pedido->total, 2) }}<br><small>{{ $pedido->pago->metodo_pago ?? 'Sin registro' }}</small></td>
                <td>{{ $pedido->direccion_envio }}</td>
                <td>
                    <form action="{{ route('artesano.pedidos.estado', $pedido->id) }}" method="POST">
                        @csrf
                        <select name="estado" style="width: auto; padding: 0.3rem;">
                            @foreach(['Pendiente', 'En preparación', 'Enviado', 'Entregado'] as $est)
                                <option value="{{ $est }}" {{ $pedido->estado === $est ? 'selected' : '' }}>{{ $est }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-sm">Actualizar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7">Aún no se han recibido pedidos en tu tienda.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
