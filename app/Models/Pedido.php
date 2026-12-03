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

    public function pago()
    {
        return $this->hasOne(Pago::class);
    }

    /**
     * Obtiene todos los pedidos recibidos por una tienda artesanal.
     * @param int $tiendaId ID de la tienda
     * @return Collection Lista de pedidos con comprador, producto y pago
     */
    public static function obtenerPorTienda(int $tiendaId): Collection
    {
        return self::with(['comprador', 'producto', 'pago'])
            ->whereHas('producto', function ($q) use ($tiendaId) {
                $q->where('tienda_id', $tiendaId);
            })
            ->latest()
            ->get();
    }

    /**
     * Obtiene el historial de pedidos de un comprador autenticado.
     * @param int $compradorId ID del usuario comprador
     * @return Collection Lista de pedidos del comprador
     */
    public static function obtenerPorComprador(int $compradorId): Collection
    {
        return self::with(['producto.tienda', 'pago'])
            ->where('comprador_id', $compradorId)
            ->latest()
            ->get();
    }

    /**
     * Obtiene el detalle completo de un pedido para emitir su comprobante.
     * @param int $pedidoId ID del pedido
     * @param int $compradorId ID del comprador propietario
     * @return Pedido Instancia del pedido con sus relaciones
     */
    public static function obtenerComprobante(int $pedidoId, int $compradorId): self
    {
        return self::with(['comprador', 'producto.tienda', 'producto.categoria', 'pago'])
            ->where('id', $pedidoId)
            ->where('comprador_id', $compradorId)
            ->firstOrFail();
    }

    /**
     * Registra un nuevo pedido en la base de datos.
     * @param array $datos Campos validados del pedido
     * @return Pedido Pedido registrado
     */
    public static function crearPedido(array $datos): self
    {
        return self::create($datos);
    }

    /**
     * Actualiza el estado logístico de un pedido perteneciente a una tienda.
     * @param int $pedidoId ID del pedido
     * @param int $tiendaId ID de la tienda del artesano
     * @param string $nuevoEstado Nuevo estado validado
     * @return bool Resultado de la actualización
     */
    public static function cambiarEstado(int $pedidoId, int $tiendaId, string $nuevoEstado): bool
    {
        $pedido = self::where('id', $pedidoId)
            ->whereHas('producto', function ($q) use ($tiendaId) {
                $q->where('tienda_id', $tiendaId);
            })
            ->firstOrFail();

        $pedido->estado = $nuevoEstado;
        return $pedido->save();
    }

    /**
     * Calcula métricas de ventas, ingresos, distribución por estado y ranking de productos.
     * @param int $tiendaId ID de la tienda del artesano
     * @return array Arreglo asociativo con indicadores clave
     */
    public static function resumenMetricas(int $tiendaId): array
    {
        $pedidos = self::obtenerPorTienda($tiendaId);

        $topProductos = $pedidos->groupBy('producto_id')->map(function ($grupo) {
            $producto = $grupo->first()->producto;
            return [
                'nombre' => $producto->nombre,
                'categoria' => $producto->categoria->nombre ?? '-',
                'unidades' => $grupo->sum('cantidad'),
                'ingresos' => $grupo->sum('total'),
            ];
        })->sortByDesc('unidades')->values();

        return [
            'total_pedidos' => $pedidos->count(),
            'unidades_vendidas' => $pedidos->sum('cantidad'),
            'ingresos_totales' => $pedidos->sum('total'),
            'pendientes' => $pedidos->where('estado', 'Pendiente')->count(),
            'en_preparacion' => $pedidos->where('estado', 'En preparación')->count(),
            'enviados' => $pedidos->where('estado', 'Enviado')->count(),
            'entregados' => $pedidos->where('estado', 'Entregado')->count(),
            'top_productos' => $topProductos,
        ];
    }
}
