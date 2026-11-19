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

    public static function listarPorComprador(int $compradorId): Collection
    {
        return self::with(['producto.tienda', 'producto.categoria'])
            ->where('comprador_id', $compradorId)
            ->latest()
            ->get();
    }

    public static function registrar(array $datos): self
    {
        return self::create($datos);
    }
}
