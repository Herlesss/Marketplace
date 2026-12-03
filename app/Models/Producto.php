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

    public function pedidos()
    {
        return $this->hasMany(Pedido::class);
    }

    public function valoraciones()
    {
        return $this->hasMany(Valoracion::class);
    }

    /**
     * Lista todos los productos de una tienda con su categoría y promedio de calificación.
     * @param int $tiendaId ID de la tienda del artesano
     * @return Collection Lista de productos
     */
    public static function listarPorTienda(int $tiendaId): Collection
    {
        return self::with('categoria')
            ->withAvg('valoraciones', 'calificacion')
            ->where('tienda_id', $tiendaId)
            ->latest()
            ->get();
    }

    /**
     * Filtra el catálogo disponible (stock > 0) por categoría y región.
     * @param int|null $categoriaId ID de categoría opcional
     * @param string|null $region Nombre de región opcional
     * @return Collection Productos disponibles filtrados
     */
    public static function filtrarCatalogo(?int $categoriaId, ?string $region): Collection
    {
        $query = self::with(['tienda', 'categoria'])
            ->withAvg('valoraciones', 'calificacion')
            ->withCount('valoraciones')
            ->where('stock', '>', 0);

        if (!empty($categoriaId)) {
            $query->where('categoria_id', $categoriaId);
        }

        if (!empty($region)) {
            $query->where('region', $region);
        }

        return $query->latest()->get();
    }

    /**
     * Registra un nuevo producto artesanal en base de datos.
     * @param array $datos Datos validados del producto
     * @return Producto Instancia creada
     */
    public static function registrarProducto(array $datos): self
    {
        return self::create($datos);
    }

    /**
     * Busca un producto verificando que pertenezca a la tienda del artesano.
     * @param int $productoId ID del producto
     * @param int $tiendaId ID de la tienda propietaria
     * @return Producto Instancia encontrada o lanza 404
     */
    public static function buscarDeTienda(int $productoId, int $tiendaId): self
    {
        return self::where('id', $productoId)->where('tienda_id', $tiendaId)->firstOrFail();
    }

    /**
     * Actualiza los datos de un producto existente perteneciente a la tienda.
     * @param int $productoId ID del producto
     * @param int $tiendaId ID de la tienda propietaria
     * @param array $datos Datos validados a actualizar
     * @return bool Resultado de la actualización
     */
    public static function actualizarProducto(int $productoId, int $tiendaId, array $datos): bool
    {
        $producto = self::buscarDeTienda($productoId, $tiendaId);
        return $producto->update($datos);
    }

    /**
     * Elimina un producto perteneciente a la tienda.
     * @param int $productoId ID del producto
     * @param int $tiendaId ID de la tienda propietaria
     * @return bool Resultado de la eliminación
     */
    public static function eliminarProducto(int $productoId, int $tiendaId): bool
    {
        $producto = self::buscarDeTienda($productoId, $tiendaId);
        return (bool) $producto->delete();
    }

    /**
     * Descuenta unidades del stock tras confirmarse una compra.
     * @param int $productoId ID del producto comprado
     * @param int $cantidad Unidades adquiridas
     * @return bool True si se guardó el nuevo stock
     */
    public static function descontarStock(int $productoId, int $cantidad): bool
    {
        $producto = self::findOrFail($productoId);
        $producto->stock -= $cantidad;
        return $producto->save();
    }
}
