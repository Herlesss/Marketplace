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

    /**
     * 
     * @param int $tiendaId ID de la tienda del artesano
     * @return Collection Lista de productos con su categoría
     */
    public static function listarPorTienda(int $tiendaId): Collection
    {
        return self::with('categoria')->where('tienda_id', $tiendaId)->latest()->get();
    }

    /**
     * 
     * @param int|null $categoriaId ID de categoría opcional
     * @param string|null $region Nombre de región opcional
     * @return Collection Productos disponibles con stock mayor a cero
     */
    public static function filtrarCatalogo(?int $categoriaId, ?string $region): Collection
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

    /**
     * 
     * @param array $datos Datos validados del producto
     * @return Producto Producto creado
     */
    public static function registrarProducto(array $datos): self
    {
        return self::create($datos);
    }

    /**
     * 
     * @param int $productoId ID del producto comprado
     * @param int $cantidad Unidades adquiridas
     * @return bool True si se actualizó correctamente
     */
    public static function descontarStock(int $productoId, int $cantidad): bool
    {
        $producto = self::findOrFail($productoId);
        $producto->stock -= $cantidad;
        return $producto->save();
    }
}
