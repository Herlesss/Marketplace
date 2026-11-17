@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Mis Pedidos Realizados</h1>
    <a href="{{ route('comprador.catalogo') }}" class="btn">Ir al Catálogo Artesanal</a>
    <table>
        <thead>
            <tr>
                <th>ID Pedido</th>
                <th>Producto Artesanal</th>
                <th>Tienda</th>
                <th>Cantidad</th>
                <th>Total Pagado</th>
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
                <td colspan="7">Aún no has registrado pedidos en el sistema.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
