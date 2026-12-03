@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Valorar Productos Artesanales Adquiridos</h1>
    <form action="{{ route('comprador.valoraciones.guardar') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="producto_id">Seleccione un producto comprado</label>
            <select name="producto_id" id="producto_id">
                <option value="">-- Seleccione producto --</option>
                @foreach($productosComprados as $prod)
                    <option value="{{ $prod->id }}" {{ old('producto_id') == $prod->id ? 'selected' : '' }}>
                        {{ $prod->nombre }} ({{ $prod->tienda->nombre_tienda }})
                    </option>
                @endforeach
            </select>
            @error('producto_id') <div class="alert-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label for="calificacion">Calificación (1 a 5 estrellas)</label>
            <select name="calificacion" id="calificacion">
                <option value="">-- Seleccione puntuación --</option>
                @for($i = 5; $i >= 1; $i--)
                    <option value="{{ $i }}" {{ old('calificacion') == $i ? 'selected' : '' }}>{{ $i }} estrella(s)</option>
                @endfor
            </select>
            @error('calificacion') <div class="alert-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label for="comentario">Reseña sobre la calidad artesanal</label>
            <textarea name="comentario" id="comentario" rows="3" placeholder="Cuéntanos tu experiencia con el producto...">{{ old('comentario') }}</textarea>
            @error('comentario') <div class="alert-error">{{ $message }}</div> @enderror
        </div>
        <button type="submit" class="btn">Publicar Valoración</button>
    </form>
</div>

<div class="card">
    <h2>Mis Valoraciones Publicadas</h2>
    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Producto</th>
                <th>Tienda</th>
                <th>Calificación</th>
                <th>Comentario</th>
            </tr>
        </thead>
        <tbody>
            @forelse($misValoraciones as $val)
            <tr>
                <td>{{ $val->created_at->format('d/m/Y') }}</td>
                <td>{{ $val->producto->nombre }}</td>
                <td>{{ $val->producto->tienda->nombre_tienda }}</td>
                <td><strong>{{ $val->calificacion }} / 5</strong></td>
                <td>{{ $val->comentario }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5">Todavía no has publicado reseñas.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
