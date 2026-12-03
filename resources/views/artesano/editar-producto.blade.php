@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Editar Producto Artesanal #{{ $producto->id }}</h1>
    <form action="{{ route('artesano.productos.actualizar', $producto->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="nombre">Nombre del Producto</label>
            <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $producto->nombre) }}">
            @error('nombre') <div class="alert-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label for="categoria_id">Categoría</label>
            <select name="categoria_id" id="categoria_id">
                @foreach($categorias as $cat)
                    <option value="{{ $cat->id }}" {{ old('categoria_id', $producto->categoria_id) == $cat->id ? 'selected' : '' }}>{{ $cat->nombre }}</option>
                @endforeach
            </select>
            @error('categoria_id') <div class="alert-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label for="region">Región de origen</label>
            <select name="region" id="region">
                @foreach($regiones as $reg)
                    <option value="{{ $reg }}" {{ old('region', $producto->region) == $reg ? 'selected' : '' }}>{{ $reg }}</option>
                @endforeach
            </select>
            @error('region') <div class="alert-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label for="precio">Precio Unitario (S/)</label>
            <input type="number" step="0.01" name="precio" id="precio" value="{{ old('precio', $producto->precio) }}">
            @error('precio') <div class="alert-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label for="stock">Stock Disponible</label>
            <input type="number" name="stock" id="stock" value="{{ old('stock', $producto->stock) }}">
            @error('stock') <div class="alert-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label for="descripcion">Descripción detallada</label>
            <textarea name="descripcion" id="descripcion" rows="3">{{ old('descripcion', $producto->descripcion) }}</textarea>
            @error('descripcion') <div class="alert-error">{{ $message }}</div> @enderror
        </div>
        <button type="submit" class="btn">Guardar Cambios</button>
        <a href="{{ route('artesano.productos') }}" class="btn btn-secundario">Volver</a>
    </form>
</div>
@endsection
