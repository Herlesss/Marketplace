@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Comprobante de Pedido #{{ str_pad($pedido->id, 5, '0', STR_PAD_LEFT) }}</h1>
    <p><strong>Marketplace:</strong> Sumaq Maki - Productos Artesanales del Perú</p>
    <p><strong>Fecha de emisión:</strong> {{ $pedido->created_at->format('d/m/Y H:i') }}</p>
    <p><strong>Cliente:</strong> {{ $pedido->comprador->name }} ({{ $pedido->comprador->email }})</p>
    <p><strong>Dirección de envío:</strong> {{ $pedido->direccion_envio }}</p>
    <p><strong>Estado del pedido:</strong> {{ $pedido->estado }}</p>

    <table>
        <thead>
            <tr>
                <th>Producto Artesanal</th>
                <th>Tienda / Región</th>
                <th>Precio Unit.</th>
                <th>Cantidad</th>
                <th>Total Pagado</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $pedido->producto->nombre }}</td>
                <td>{{ $pedido->producto->tienda->nombre_tienda }} ({{ $pedido->producto->region }})</td>
                <td>S/ {{ number_format($pedido->producto->precio, 2) }}</td>
                <td>{{ $pedido->cantidad }}</td>
                <td><strong>S/ {{ number_format($pedido->total, 2) }}</strong></td>
            </tr>
        </tbody>
    </table>

    @if($pedido->pago)
    <br>
    <h2>Detalle de Pago Verificado</h2>
    <p><strong>Método de pago:</strong> {{ $pedido->pago->metodo_pago }}</p>
    <p><strong>Código de operación:</strong> {{ $pedido->pago->codigo_operacion }}</p>
    <p><strong>Estado de transacción:</strong> {{ $pedido->pago->estado }}</p>
    @endif

    <br>
    <div class="no-print">
        <button onclick="window.print()" class="btn">Imprimir / Guardar PDF</button>
        <a href="{{ route('comprador.dashboard') }}" class="btn btn-secundario">Volver a Mis Pedidos</a>
    </div>
</div>
@endsection
