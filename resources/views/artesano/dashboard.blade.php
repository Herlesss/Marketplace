@extends('layouts.app')

@section('content')
<h1>Dashboard del Artesano: {{ $metricas['tienda'] }} ({{ $metricas['region'] }})</h1>

<div class="card">
    <h2>Resumen de Métricas y Ventas</h2>
    <table>
        <thead>
            <tr>
                <th>Ventas del Mes</th>
                <th>Pedidos Pendientes</th>
                <th>Producto Más Vendido</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $metricas['ventas_mes'] }}</td>
                <td>{{ $metricas['pedidos_pendientes'] }}</td>
                <td>{{ $metricas['producto_estrella'] }}</td>
            </tr>
        </tbody>
    </table>
</div>

<div class="card">
    <h2>Pedidos Recibidos Recientes</h2>
    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Comprador</th>
                <th>Producto</th>
                <th>Total</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pedidosRecientes as $pedido)
            <tr>
                <td>{{ $pedido['codigo'] }}</td>
                <td>{{ $pedido['comprador'] }}</td>
                <td>{{ $pedido['producto'] }}</td>
                <td>{{ $pedido['total'] }}</td>
                <td>{{ $pedido['estado'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
