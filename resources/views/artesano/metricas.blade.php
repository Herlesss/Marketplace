@extends('layouts.app')

@section('content')
<h1>Panel de Métricas y Valoraciones - {{ $tienda->nombre_tienda ?? 'Mi Tienda' }}</h1>

<div class="grid-kpi">
    <div class="kpi-box">
        <div>Ingresos Totales</div>
        <div class="kpi-num">S/ {{ number_format($metricas['ingresos_totales'], 2) }}</div>
    </div>
    <div class="kpi-box">
        <div>Pedidos Recibidos</div>
        <div class="kpi-num">{{ $metricas['total_pedidos'] }}</div>
    </div>
    <div class="kpi-box">
        <div>Unidades Vendidas</div>
        <div class="kpi-num">{{ $metricas['unidades_vendidas'] }}</div>
    </div>
    <div class="kpi-box">
        <div>Calificación Promedio</div>
        <div class="kpi-num">{{ $promedioEstrellas }} / 5.0</div>
    </div>
</div>

<div class="card">
    <h2>Distribución de Pedidos por Estado</h2>
    <table>
        <thead>
            <tr>
                <th>Pendiente</th>
                <th>En preparación</th>
                <th>Enviado</th>
                <th>Entregado</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $metricas['pendientes'] }}</td>
                <td>{{ $metricas['en_preparacion'] }}</td>
                <td>{{ $metricas['enviados'] }}</td>
                <td>{{ $metricas['entregados'] }}</td>
            </tr>
        </tbody>
    </table>
</div>

<div class="card">
    <h2>Ranking de Productos Más Vendidos</h2>
    <table>
        <thead>
            <tr>
                <th>Producto Artesanal</th>
                <th>Categoría</th>
                <th>Unidades Vendidas</th>
                <th>Ingresos Generados</th>
            </tr>
        </thead>
        <tbody>
            @forelse($metricas['top_productos'] as $top)
            <tr>
                <td>{{ $top['nombre'] }}</td>
                <td>{{ $top['categoria'] }}</td>
                <td>{{ $top['unidades'] }} u.</td>
                <td>S/ {{ number_format($top['ingresos'], 2) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4">Aún no se registran ventas para calcular el ranking.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="card">
    <h2>Reseñas Recientes de Compradores</h2>
    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Comprador</th>
                <th>Calificación</th>
                <th>Comentario</th>
            </tr>
        </thead>
        <tbody>
            @forelse($valoraciones as $val)
            <tr>
                <td>{{ $val->producto->nombre }}</td>
                <td>{{ $val->comprador->name }}</td>
                <td><strong>{{ $val->calificacion }} / 5</strong></td>
                <td>{{ $val->comentario }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4">Todavía no has recibido valoraciones de compradores.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
