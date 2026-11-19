@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Registrar Nuevo Pedido Artesanal</h1>
    <form action="{{ route('comprador.pedidos.guardar') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="producto_id">Producto Artesanal Disponible</label>
            <select name="producto_id" id="producto_id">
                <option value="">-- Seleccione un producto --</option>
                @foreach($productos as $prod)
                    <option value="{{ $prod->id }}" {{ old('producto_id') == $prod->id ? 'selected' : '' }}>
                        {{ $prod->nombre }} ({{ $prod->region }}) - S/ {{ number_format($prod->precio, 2) }} | Stock: {{ $prod->stock }}
                    </option>
                @endforeach
            </select>
            @error('producto_id') <div class="alert-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="cantidad">Cantidad de unidades</label>
            <input type="number" name="cantidad" id="cantidad" value="{{ old('cantidad', 1) }}">
            @error('cantidad') <div class="alert-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="direccion_envio">Dirección de Envío Completa</label>
            <input type="text" name="direccion_envio" id="direccion_envio" placeholder="Ej. Jr. Dos de Mayo 840, Huánuco" value="{{ old('direccion_envio') }}">
            @error('direccion_envio') <div class="alert-error">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn">Confirmar y Guardar Pedido</button>
        <a href="{{ route('comprador.dashboard') }}" class="btn btn-secundario">Volver a Mis Pedidos</a>
    </form>
</div>
@endsection
