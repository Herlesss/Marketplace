<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;

class Producto extends Model
{
    protected $fillable = [
        'tienda_id', 'categoria_id', 'nombre', 'region', 'descripcion', 'precio', 'stock'
    ];

    public function tienda()
    {
        return $this->belongsTo(Tienda::class);
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public static function listarDisponibles(?int $categoriaId = null, ?string $region = null): Collection
    {
        $query = self::with(['tienda', 'categoria'])->where('stock', '>', 0);

        if (!empty($categoriaId)) {
            $query->where('categoria_id', $categoriaId);
        }

        if (!empty($region)) {
            $query->where('region', $region);
        }

        return $query->latest()->get();
    }

    public static function descontarStock(int $productoId, int $cantidad): bool
    {
        $producto = self::findOrFail($productoId);
        $producto->stock -= $cantidad;
        return $producto->save();
    }
}
