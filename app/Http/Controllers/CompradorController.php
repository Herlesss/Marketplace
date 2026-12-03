<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Pedido;
use App\Models\Pago;
use App\Models\Valoracion;
use Illuminate\Http\Request;

class CompradorController extends Controller
{
    /**
     * Muestra el historial de pedidos realizados por el comprador con enlace a su comprobante.
     */
    public function dashboard()
    {
        $pedidos = Pedido::obtenerPorComprador(auth()->id());
        return view('comprador.dashboard', compact('pedidos'));
    }

    /**
     * Muestra el catálogo público filtrado por categoría y región, con formulario de compra y pago.
     * @param Request $request Parámetros opcionales de filtrado GET
     */
    public function catalogo(Request $request)
    {
        $categoriaId = $request->filled('categoria_id') ? (int) $request->categoria_id : null;
        $region = $request->filled('region') ? $request->region : null;

        $catalogo = Producto::filtrarCatalogo($categoriaId, $region);
        $categorias = Categoria::obtenerTodas();
        $regiones = ['Huánuco', 'Ayacucho', 'Cusco', 'Puno', 'Junín'];
        $metodosPago = ['Yape', 'Plin', 'Tarjeta de Crédito/Débito', 'Transferencia Bancaria'];

        return view('comprador.catalogo', compact('catalogo', 'categorias', 'regiones', 'metodosPago'));
    }

    /**
     * Valida stock, registra el pedido, procesa el pago simulado y descuenta inventario.
     * @param Request $request Datos de compra y método de pago
     */
    public function registrarPedido(Request $request)
    {
        $request->validate([
            'producto_id' => ['required', 'exists:productos,id'],
            'cantidad' => ['required', 'integer', 'min:1'],
            'direccion_envio' => ['required', 'string', 'min:8', 'max:200'],
            'metodo_pago' => ['required', 'in:Yape,Plin,Tarjeta de Crédito/Débito,Transferencia Bancaria'],
        ]);

        $producto = Producto::findOrFail($request->producto_id);

        if ($request->cantidad > $producto->stock) {
            return back()->withErrors([
                'cantidad' => 'La cantidad solicitada supera el stock disponible (' . $producto->stock . ' unidades).'
            ])->withInput();
        }

        $total = $producto->precio * $request->cantidad;

        $pedido = Pedido::crearPedido([
            'comprador_id' => auth()->id(),
            'producto_id' => $producto->id,
            'cantidad' => $request->cantidad,
            'total' => $total,
            'direccion_envio' => $request->direccion_envio,
            'estado' => 'Pendiente',
        ]);

        Pago::registrarPago([
            'pedido_id' => $pedido->id,
            'metodo_pago' => $request->metodo_pago,
            'monto' => $total,
        ]);

        Producto::descontarStock($producto->id, $request->cantidad);

        return redirect()->route('comprador.comprobante', $pedido->id)
            ->with('success', 'Pago aprobado y pedido #' . $pedido->id . ' registrado con éxito.');
    }

    /**
     * Muestra el comprobante detallado de compra y código de operación de pago.
     * @param int $id ID del pedido del comprador
     */
    public function comprobante(int $id)
    {
        $pedido = Pedido::obtenerComprobante($id, auth()->id());
        return view('comprador.comprobante', compact('pedido'));
    }

    /**
     * Muestra el formulario para valorar productos adquiridos y el historial de reseñas.
     */
    public function valoraciones()
    {
        $pedidos = Pedido::obtenerPorComprador(auth()->id());
        $productosComprados = $pedidos->pluck('producto')->unique('id')->values();
        $misValoraciones = Valoracion::listarPorComprador(auth()->id());

        return view('comprador.valoraciones', compact('productosComprados', 'misValoraciones'));
    }

    /**
     * Valida y guarda una valoración con calificación (1 a 5 estrellas) y comentario.
     * @param Request $request Datos del formulario de reseña
     */
    public function guardarValoracion(Request $request)
    {
        $request->validate([
            'producto_id' => ['required', 'exists:productos,id'],
            'calificacion' => ['required', 'integer', 'min:1', 'max:5'],
            'comentario' => ['required', 'string', 'min:10', 'max:400'],
        ]);

        Valoracion::registrarValoracion([
            'comprador_id' => auth()->id(),
            'producto_id' => $request->producto_id,
            'calificacion' => $request->calificacion,
            'comentario' => $request->comentario,
        ]);

        return back()->with('success', '¡Gracias! Tu valoración artesanal ha sido publicada correctamente.');
    }
}
