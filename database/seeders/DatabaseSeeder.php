<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Categoria;
use App\Models\Tienda;
use App\Models\Producto;
use App\Models\Pedido;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $artesano = User::create([
            'name' => 'Mateo Quispe (Artesano)',
            'email' => 'artesano@udh.edu.pe',
            'rol' => 'artesano',
            'password' => Hash::make('password123'),
        ]);

        $comprador = User::create([
            'name' => 'Lucía Torres (Compradora)',
            'email' => 'comprador@udh.edu.pe',
            'rol' => 'comprador',
            'password' => Hash::make('password123'),
        ]);

        $catEscultura = Categoria::create(['nombre' => 'Escultura', 'descripcion' => 'Tallados y retablos']);
        $catTextil = Categoria::create(['nombre' => 'Textilería', 'descripcion' => 'Tejidos a telar y alpaca']);
        $catCeramica = Categoria::create(['nombre' => 'Cerámica', 'descripcion' => 'Alfarería tradicional']);

        $tienda = Tienda::create([
            'user_id' => $artesano->id,
            'nombre_tienda' => 'Taller Textil y Cerámica Andina',
            'region' => 'Ayacucho',
            'descripcion' => 'Artesanía tradicional hecha a mano por maestros ayacuchanos y huanuqueños.',
        ]);

        $p1 = Producto::create([
            'tienda_id' => $tienda->id,
            'categoria_id' => $catEscultura->id,
            'nombre' => 'Retablo Ayacuchano Tradicional',
            'region' => 'Ayacucho',
            'descripcion' => 'Retablo de madera moldeado a mano con tintes naturales.',
            'precio' => 180.00,
            'stock' => 6,
        ]);

        $p2 = Producto::create([
            'tienda_id' => $tienda->id,
            'categoria_id' => $catTextil->id,
            'nombre' => 'Manta Tejida en Fibra de Alpaca',
            'region' => 'Cusco',
            'descripcion' => 'Manta tejida a telar de cintura con iconografía andina.',
            'precio' => 250.00,
            'stock' => 10,
        ]);

        Producto::create([
            'tienda_id' => $tienda->id,
            'categoria_id' => $catCeramica->id,
            'nombre' => 'Vasija Ceremonial de Kotosh',
            'region' => 'Huánuco',
            'descripcion' => 'Réplica artesanal en arcilla cocida y pulida a piedra.',
            'precio' => 95.00,
            'stock' => 12,
        ]);

        Pedido::create([
            'comprador_id' => $comprador->id,
            'producto_id' => $p1->id,
            'cantidad' => 1,
            'total' => 180.00,
            'direccion_envio' => 'Jr. Dos de Mayo 840, Huánuco',
            'estado' => 'En preparación',
        ]);

        Pedido::create([
            'comprador_id' => $comprador->id,
            'producto_id' => $p2->id,
            'cantidad' => 2,
            'total' => 500.00,
            'direccion_envio' => 'Av. Universitaria 450, Amarilis',
            'estado' => 'Pendiente',
        ]);
    }
}
