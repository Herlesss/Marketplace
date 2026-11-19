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
}
