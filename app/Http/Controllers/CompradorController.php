<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Pedido;
use Illuminate\Http\Request;

class CompradorController extends Controller
{
    /**
     * 
     * @return 
     */
    public function dashboard()
    {
        $pedidos = Pedido::obtenerPorComprador(auth()->id());
        return view('comprador.dashboard', compact('pedidos'));
    }

    /**
     * Muestra el catálogo de productos con filtros por categoría y región.
     * @param Request $request Parámetros de filtrado GET
     * @return \Illuminate\View\View Vista del catálogo filtrado
     */
    public function catalogo(Request $request)
    {
        $categoriaId = $request->filled('categoria_id') ? (int) $request->categoria_id : null;
        $region = $request->filled('region') ? $request->region : null;

        $catalogo = Producto::filtrarCatalogo($categoriaId, $region);
        $categorias = Categoria::obtenerTodas();
        $regiones = ['Huánuco', 'Ayacucho', 'Cusco', 'Puno', 'Junín'];

        return view('comprador.catalogo', compact('catalogo', 'categorias', 'regiones'));
    }

    /**
     * 
     * @param Request $request Datos de cantidad y dirección de envío
     * @return \Illuminate\Http\RedirectResponse Redirección a mis pedidos
     */
    public function registrarPedido(Request $request)
    {
        $request->validate([
            'producto_id' => ['required', 'exists:productos,id'],
            'cantidad' => ['required', 'integer', 'min:1'],
            'direccion_envio' => ['required', 'string', 'min:8', 'max:200'],
        ]);

        $producto = Producto::findOrFail($request->producto_id);

        if ($request->cantidad > $producto->stock) {
            return back()->withErrors([
                'cantidad' => 'La cantidad solicitada supera el stock disponible (' . $producto->stock . ' unidades).'
            ])->withInput();
        }

        Pedido::crearPedido([
            'comprador_id' => auth()->id(),
            'producto_id' => $producto->id,
            'cantidad' => $request->cantidad,
            'total' => $producto->precio * $request->cantidad,
            'direccion_envio' => $request->direccion_envio,
            'estado' => 'Pendiente',
        ]);

        Producto::descontarStock($producto->id, $request->cantidad);

        return redirect()->route('comprador.dashboard')
            ->with('success', 'Pedido registrado con éxito y stock actualizado en la base de datos.');
    }
}
