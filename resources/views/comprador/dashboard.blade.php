@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Mis Pedidos y Comprobantes</h1>
    <div style="margin-bottom: 1rem;">
        <a href="{{ route('comprador.catalogo') }}" class="btn">Explorar Catálogo y Comprar</a>
        <a href="{{ route('comprador.valoraciones') }}" class="btn btn-secundario">Dejar Valoración</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Producto Artesanal</th>
                <th>Tienda</th>
                <th>Cant.</th>
                <th>Total</th>
                <th>Pago</th>
                <th>Estado</th>
                <th>Comprobante</th>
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
                <td>{{ $ped->pago->metodo_pago ?? '-' }}</td>
                <td><strong>{{ $ped->estado }}</strong></td>
                <td>
                    <a href="{{ route('comprador.comprobante', $ped->id) }}" class="btn btn-secundario btn-sm">Ver Comprobante</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8">Aún no has realizado pedidos en Sumaq Maki.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
