<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;

class Valoracion extends Model
{
    protected $table = 'valoraciones';

    protected $fillable = [
        'comprador_id', 'producto_id', 'calificacion', 'comentario'
    ];

    public function comprador()
    {
        return $this->belongsTo(User::class, 'comprador_id');
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }

    /**
     * Obtiene todas las valoraciones realizadas por un comprador.
     * @param int $compradorId ID del usuario comprador
     * @return Collection Lista de valoraciones con su producto
     */
    public static function listarPorComprador(int $compradorId): Collection
    {
        return self::with('producto.tienda')
            ->where('comprador_id', $compradorId)
            ->latest()
            ->get();
    }

    /**
     * Obtiene todas las reseñas recibidas por los productos de una tienda.
     * @param int $tiendaId ID de la tienda del artesano
     * @return Collection Lista de valoraciones
     */
    public static function listarPorTienda(int $tiendaId): Collection
    {
        return self::with(['comprador', 'producto'])
            ->whereHas('producto', function ($q) use ($tiendaId) {
                $q->where('tienda_id', $tiendaId);
            })
            ->latest()
            ->get();
    }

    /**
     * Calcula la calificación promedio de todos los productos de una tienda.
     * @param int $tiendaId ID de la tienda
     * @return float Promedio redondeado a 1 decimal
     */
    public static function promedioPorTienda(int $tiendaId): float
    {
        $avg = self::whereHas('producto', function ($q) use ($tiendaId) {
            $q->where('tienda_id', $tiendaId);
        })->avg('calificacion');

        return $avg ? round((float) $avg, 1) : 0.0;
    }

    /**
     * Guarda una nueva calificación y reseña en la base de datos.
     * @param array $datos Campos validados de la valoración
     * @return Valoracion Instancia persistida
     */
    public static function registrarValoracion(array $datos): self
    {
        return self::create($datos);
    }
}
