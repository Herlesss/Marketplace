<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tienda extends Model
{
    protected $fillable = ['user_id', 'nombre_tienda', 'region', 'descripcion'];

    public function productos()
    {
        return $this->hasMany(Producto::class);
    }

    /**
     * 
     * @param int $userId ID del usuario artesano
     * @return Tienda|null Instancia de la tienda o null
     */
    public static function obtenerPorArtesano(int $userId): ?self
    {
        return self::where('user_id', $userId)->first();
    }

    /**
     * 
     * @param int $userId ID del usuario artesano
     * @param array $datos Campos validados de la tienda
     * @return Tienda Tienda actualizada o creada
     */
    public static function guardarConfiguracion(int $userId, array $datos): self
    {
        return self::updateOrCreate(
            ['user_id' => $userId],
            $datos
        );
    }
}
