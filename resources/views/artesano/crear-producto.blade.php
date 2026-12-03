@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Publicar Nuevo Producto Artesanal</h1>
    <form action="{{ route('artesano.productos.guardar') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="nombre">Nombre del Producto</label>
            <input type="text" name="nombre" id="nombre" value="{{ old('nombre') }}">
            @error('nombre') <div class="alert-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label for="categoria_id">Categoría</label>
            <select name="categoria_id" id="categoria_id">
                <option value="">-- Seleccione categoría --</option>
                @foreach($categorias as $cat)
                    <option value="{{ $cat->id }}" {{ old('categoria_id') == $cat->id ? 'selected' : '' }}>{{ $cat->nombre }}</option>
                @endforeach
            </select>
            @error('categoria_id') <div class="alert-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label for="region">Región de origen</label>
            <select name="region" id="region">
                <option value="">-- Seleccione región --</option>
                @foreach($regiones as $reg)
                    <option value="{{ $reg }}" {{ old('region') == $reg ? 'selected' : '' }}>{{ $reg }}</option>
                @endforeach
            </select>
            @error('region') <div class="alert-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label for="precio">Precio Unitario (S/)</label>
            <input type="number" step="0.01" name="precio" id="precio" value="{{ old('precio') }}">
            @error('precio') <div class="alert-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label for="stock">Stock Inicial</label>
            <input type="number" name="stock" id="stock" value="{{ old('stock') }}">
            @error('stock') <div class="alert-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label for="descripcion">Descripción detallada de la pieza</label>
            <textarea name="descripcion" id="descripcion" rows="3">{{ old('descripcion') }}</textarea>
            @error('descripcion') <div class="alert-error">{{ $message }}</div> @enderror
        </div>
        <button type="submit" class="btn">Guardar Producto</button>
        <a href="{{ route('artesano.productos') }}" class="btn btn-secundario">Cancelar</a>
    </form>
</div>
@endsection
