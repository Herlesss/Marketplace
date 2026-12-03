<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Categoria;
use App\Models\Tienda;
use App\Models\Producto;
use App\Models\Pedido;
use App\Models\Pago;
use App\Models\Valoracion;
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

        $catEscultura = Categoria::create(['nombre' => 'Escultura', 'descripcion' => 'Tallados y retablos tradicionales']);
        $catTextil = Categoria::create(['nombre' => 'Textilería', 'descripcion' => 'Tejidos a telar de cintura y fibra de alpaca']);
        $catCeramica = Categoria::create(['nombre' => 'Cerámica', 'descripcion' => 'Alfarería ceremonial y utilitaria']);
        $catJoyeria = Categoria::create(['nombre' => 'Joyería Artesanal', 'descripcion' => 'Filigrana en plata y piedras andinas']);

        $tienda = Tienda::create([
            'user_id' => $artesano->id,
            'nombre_tienda' => 'Taller Textil y Cerámica Andina',
            'region' => 'Ayacucho',
            'descripcion' => 'Artesanía peruana elaborada a mano preservando técnicas ancestrales.',
        ]);

        $p1 = Producto::create([
            'tienda_id' => $tienda->id,
            'categoria_id' => $catEscultura->id,
            'nombre' => 'Retablo Ayacuchano Tradicional',
            'region' => 'Ayacucho',
            'descripcion' => 'Retablo de madera moldeado a mano con pigmentos naturales.',
            'precio' => 180.00,
            'stock' => 6,
        ]);

        $p2 = Producto::create([
            'tienda_id' => $tienda->id,
            'categoria_id' => $catTextil->id,
            'nombre' => 'Manta Tejida en Fibra de Alpaca',
            'region' => 'Cusco',
            'descripcion' => 'Manta tejida a telar con iconografía geométrica andina.',
            'precio' => 250.00,
            'stock' => 10,
        ]);

        $p3 = Producto::create([
            'tienda_id' => $tienda->id,
            'categoria_id' => $catCeramica->id,
            'nombre' => 'Vasija Ceremonial de Kotosh',
            'region' => 'Huánuco',
            'descripcion' => 'Réplica artesanal en arcilla cocida y bruñida a piedra.',
            'precio' => 95.00,
            'stock' => 12,
        ]);

        Producto::create([
            'tienda_id' => $tienda->id,
            'categoria_id' => $catJoyeria->id,
            'nombre' => 'Aretes de Filigrana en Plata 950',
            'region' => 'Junín',
            'descripcion' => 'Joyería fina tejida en hilos de plata hechos a mano.',
            'precio' => 140.00,
            'stock' => 8,
        ]);

        $ped1 = Pedido::create([
            'comprador_id' => $comprador->id,
            'producto_id' => $p1->id,
            'cantidad' => 1,
            'total' => 180.00,
            'direccion_envio' => 'Jr. Dos de Mayo 840, Huánuco',
            'estado' => 'Entregado',
        ]);

        Pago::create([
            'pedido_id' => $ped1->id,
            'metodo_pago' => 'Yape',
            'codigo_operacion' => 'OP-20261115-A1B2C3',
            'monto' => 180.00,
            'estado' => 'Aprobado',
        ]);

        $ped2 = Pedido::create([
            'comprador_id' => $comprador->id,
            'producto_id' => $p2->id,
            'cantidad' => 2,
            'total' => 500.00,
            'direccion_envio' => 'Av. Universitaria 450, Amarilis',
            'estado' => 'En preparación',
        ]);

        Pago::create([
            'pedido_id' => $ped2->id,
            'metodo_pago' => 'Tarjeta de Crédito/Débito',
            'codigo_operacion' => 'OP-20261120-D4E5F6',
            'monto' => 500.00,
            'estado' => 'Aprobado',
        ]);

        Valoracion::create([
            'comprador_id' => $comprador->id,
            'producto_id' => $p1->id,
            'calificacion' => 5,
            'comentario' => 'Excelente nivel de detalle en las figuras y llegó perfectamente embalado.',
        ]);

        Valoracion::create([
            'comprador_id' => $comprador->id,
            'producto_id' => $p3->id,
            'calificacion' => 4,
            'comentario' => 'Muy buen acabado en arcilla tradicional huanuqueña, totalmente recomendado.',
        ]);
    }
}
