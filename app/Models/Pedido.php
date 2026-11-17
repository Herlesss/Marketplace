<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;

class Pedido extends Model
{
    protected $fillable = [
        'comprador_id', 'producto_id', 'cantidad', 'total', 'direccion_envio', 'estado'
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
     * 
     * @param int $tiendaId ID de la tienda del artesano
     * @return Collection Lista de pedidos con datos de producto y comprador
     */
    public static function obtenerPorTienda(int $tiendaId): Collection
    {
        return self::with(['comprador', 'producto'])
            ->whereHas('producto', function ($q) use ($tiendaId) {
                $q->where('tienda_id', $tiendaId);
            })
            ->latest()
            ->get();
    }

    /**
     * 
     * @param int $compradorId ID del usuario comprador
     * @return Collection Lista de pedidos del cliente
     */
    public static function obtenerPorComprador(int $compradorId): Collection
    {
        return self::with(['producto.tienda'])->where('comprador_id', $compradorId)->latest()->get();
    }

    /**
     * 
     * @param array $datos Atributos del pedido
     * @return Pedido Instancia del pedido registrado
     */
    public static function crearPedido(array $datos): self
    {
        return self::create($datos);
    }

    /**
     * 
     * @param int $pedidoId ID del pedido
     * @param string $nuevoEstado Estado nuevo validado
     * @return bool Resultado de la operación
     */
    public static function cambiarEstado(int $pedidoId, string $nuevoEstado): bool
    {
        $pedido = self::findOrFail($pedidoId);
        $pedido->estado = $nuevoEstado;
        return $pedido->save();
    }
}
