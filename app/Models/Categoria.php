<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;

class Categoria extends Model
{
    protected $fillable = ['nombre', 'descripcion'];

    public function productos()
    {
        return $this->hasMany(Producto::class);
    }

    /**
     * Obtiene todas las categorías ordenadas alfabéticamente.
     * @return Collection Lista de categorías registradas
     */
    public static function obtenerTodas(): Collection
    {
        return self::orderBy('nombre')->get();
    }
}
