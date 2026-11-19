<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Pedido;
use Illuminate\Http\Request;

class CompradorController extends Controller
{
    // Funcionalidad 1: Consultar pedidos reales del comprador desde la base de datos
    public function dashboard()
    {
        $pedidos = Pedido::listarPorComprador(auth()->id());
        return view('comprador.dashboard', compact('pedidos'));
    }

    // Funcionalidad 2: Consultar listado real de productos artesanales con filtros
    public function catalogo(Request $request)
    {
        $categoriaId = $request->filled('categoria_id') ? (int) $request->categoria_id : null;
        $region = $request->filled('region') ? $request->region : null;

        $catalogo = Producto::listarDisponibles($categoriaId, $region);
        $categorias = Categoria::obtenerTodas();
        $regiones = ['Huánuco', 'Ayacucho', 'Cusco', 'Puno', 'Junín'];

        return view('comprador.catalogo', compact('catalogo', 'categorias', 'regiones'));
    }

    // Funcionalidad 3: Mostrar formulario para registrar un pedido real
    public function crearPedido()
    {
        $productos = Producto::listarDisponibles();
        return view('comprador.crear-pedido', compact('productos'));
    }

    // Guardar pedido en base de datos, validar entradas y descontar stock
    public function guardarPedido(Request $request)
    {
        $request->validate([
            'producto_id' => ['required', 'exists:productos,id'],
            'cantidad' => ['required', 'integer', 'min:1'],
            'direccion_envio' => ['required', 'string', 'min:8', 'max:200'],
        ], [
            'producto_id.required' => 'Debe seleccionar un producto artesanal.',
            'cantidad.required' => 'Ingrese la cantidad deseada.',
            'cantidad.min' => 'La cantidad mínima por pedido es 1 unidad.',
            'direccion_envio.required' => 'La dirección de envío es obligatoria.',
            'direccion_envio.min' => 'La dirección de envío debe tener al menos 8 caracteres.',
        ]);

        $producto = Producto::findOrFail($request->producto_id);

        if ($request->cantidad > $producto->stock) {
            return back()->withErrors([
                'cantidad' => 'La cantidad solicitada supera el stock disponible (' . $producto->stock . ' unidades).'
            ])->withInput();
        }

        Pedido::registrar([
            'comprador_id' => auth()->id(),
            'producto_id' => $producto->id,
            'cantidad' => $request->cantidad,
            'total' => $producto->precio * $request->cantidad,
            'direccion_envio' => $request->direccion_envio,
            'estado' => 'Pendiente',
        ]);

        Producto::descontarStock($producto->id, $request->cantidad);

        return redirect()->route('comprador.dashboard')
            ->with('success', 'Pedido registrado correctamente en la base de datos y stock actualizado.');
    }
}
