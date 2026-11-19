@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Mis Pedidos Registrados (Datos Reales en BD)</h1>
    <div style="margin-bottom: 1rem;">
        <a href="{{ route('comprador.catalogo') }}" class="btn btn-secundario">Explorar Catálogo</a>
        <a href="{{ route('comprador.pedidos.crear') }}" class="btn">Registrar Nuevo Pedido</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Producto Artesanal</th>
                <th>Tienda</th>
                <th>Cantidad</th>
                <th>Total</th>
                <th>Dirección de Envío</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pedidos as $ped)
            <tr>
                <td>#{{ $ped->id }}</td>
                <td>{{ $ped->producto->nombre }}</td>
                <td>{{ $ped->producto->tienda->nombre_tienda }}</td>
                <td>{{ $ped->cantidad }}</td>
                <td>S/ {{ number_format($ped->total, 2) }}</td>
                <td>{{ $ped->direccion_envio }}</td>
                <td><strong>{{ $ped->estado }}</strong></td>
            </tr>
            @empty
            <tr>
                <td colspan="7">Aún no has registrado pedidos. Explora el catálogo para comprar.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
