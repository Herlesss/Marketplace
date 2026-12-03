<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    protected $fillable = [
        'pedido_id', 'metodo_pago', 'codigo_operacion', 'monto', 'estado'
    ];

    public function pedido()
    {
        return $this->belongsTo(Pedido::class);
    }

    /**
     * Registra la transacción de pago simulada vinculada a un pedido.
     * @param array $datos Datos del pago (pedido_id, metodo_pago, monto)
     * @return Pago Instancia del pago registrado con código único de operación
     */
    public static function registrarPago(array $datos): self
    {
        $datos['codigo_operacion'] = 'OP-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
        $datos['estado'] = 'Aprobado';

        return self::create($datos);
    }
}
