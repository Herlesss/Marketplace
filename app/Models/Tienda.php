<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tienda extends Model
{
    protected $fillable = ['user_id', 'nombre_tienda', 'region', 'descripcion'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function productos()
    {
        return $this->hasMany(Producto::class);
    }

    /**
     * Obtiene la tienda asociada a un usuario artesano.
     * @param int $userId ID del artesano autenticado
     * @return Tienda|null Instancia de la tienda o null si aún no existe
     */
    public static function obtenerPorArtesano(int $userId): ?self
    {
        return self::where('user_id', $userId)->first();
    }

    /**
     * Crea o actualiza la configuración de la tienda del artesano.
     * @param int $userId ID del usuario artesano
     * @param array $datos Datos validados de la tienda
     * @return Tienda Instancia persistida
     */
    public static function guardarConfiguracion(int $userId, array $datos): self
    {
        return self::updateOrCreate(['user_id' => $userId], $datos);
    }
}
