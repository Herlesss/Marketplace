<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArtesanoController extends Controller
{
    public function dashboard()
    {
        $metricas = [
            'tienda' => 'Taller Textil y Cerámica Andina',
            'region' => 'Ayacucho',
            'ventas_mes' => 'S/ 1,840.00',
            'pedidos_pendientes' => 4,
            'producto_estrella' => 'Retablo Ayacuchano Tradicional',
        ];

        $pedidosRecientes = [
            ['codigo' => 'PED-101', 'comprador' => 'Lucía Torres', 'producto' => 'Retablo Ayacuchano', 'total' => 'S/ 180.00', 'estado' => 'En preparación'],
            ['codigo' => 'PED-102', 'comprador' => 'Carlos Gómez', 'producto' => 'Manta Tejida a Telar', 'total' => 'S/ 250.00', 'estado' => 'Pendiente'],
        ];

        return view('artesano.dashboard', compact('metricas', 'pedidosRecientes'));
    }

    public function productos()
    {
        $productos = [
            ['id' => 1, 'nombre' => 'Retablo Ayacuchano Tradicional', 'categoria' => 'Escultura', 'precio' => 'S/ 180.00', 'stock' => 6],
            ['id' => 2, 'nombre' => 'Manta Tejida en Alpaca', 'categoria' => 'Textilería', 'precio' => 'S/ 250.00', 'stock' => 10],
            ['id' => 3, 'nombre' => 'Vasija Ceremonial de Kotosh', 'categoria' => 'Cerámica', 'precio' => 'S/ 95.00', 'stock' => 12],
        ];

        return view('artesano.productos', compact('productos'));
    }

    public function crearProducto()
    {
        $categorias = ['Textilería', 'Cerámica', 'Escultura'];
        $regiones = ['Huánuco', 'Ayacucho', 'Cusco', 'Puno', 'Junín'];

        return view('artesano.crear-producto', compact('categorias', 'regiones'));
    }

    public function validarProducto(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'min:5', 'max:120'],
            'categoria' => ['required', 'string'],
            'region' => ['required', 'string'],
            'precio' => ['required', 'numeric', 'min:1'],
            'stock' => ['required', 'integer', 'min:1'],
            'descripcion' => ['required', 'string', 'min:15'],
        ]);

        return back()->with('success', 'Módulo del artesano pendiente de conexión a BD para el Hito 3.');
    }
}
