<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;

class Categoria extends Model
{
    protected $fillable = ['nombre', 'descripcion'];

    /**
     * 
     * @return Collection Lista de categorías
     */
    public static function obtenerTodas(): Collection
    {
        return self::orderBy('nombre')->get();
    }
}
