<?php

namespace App\Http\Controllers;

use App\Models\Tienda;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Pedido;
use Illuminate\Http\Request;

class ArtesanoController extends Controller
{
    /**
     * 
     * @return \Illuminate\View\View Vista del dashboard del artesano
     */
    public function dashboard()
    {
        $tienda = Tienda::obtenerPorArtesano(auth()->id());
        $pedidos = $tienda ? Pedido::obtenerPorTienda($tienda->id) : collect();

        return view('artesano.dashboard', compact('tienda', 'pedidos'));
    }

    /**
     * 
     * @param Request $request Datos del formulario de tienda
     * @return \Illuminate\Http\RedirectResponse Redirección con mensaje de éxito
     */
    public function guardarTienda(Request $request)
    {
        $datos = $request->validate([
            'nombre_tienda' => ['required', 'string', 'min:4', 'max:120'],
            'region' => ['required', 'string'],
            'descripcion' => ['required', 'string', 'min:10'],
        ]);

        Tienda::guardarConfiguracion(auth()->id(), $datos);

        return back()->with('success', 'Configuración de la tienda actualizada en la base de datos.');
    }

    /**
     * 
     * @return \Illuminate\View\View Vista con tabla de inventario
     */
    public function productos()
    {
        $tienda = Tienda::obtenerPorArtesano(auth()->id());
        $productos = $tienda ? Producto::listarPorTienda($tienda->id) : collect();

        return view('artesano.productos', compact('productos', 'tienda'));
    }

    /**
     * 
     * @return \Illuminate\View\View Formulario con categorías y regiones
     */
    public function crearProducto()
    {
        $categorias = Categoria::obtenerTodas();
        $regiones = ['Huánuco', 'Ayacucho', 'Cusco', 'Puno', 'Junín'];

        return view('artesano.crear-producto', compact('categorias', 'regiones'));
    }

    /**
     * 
     * @param Request $request Datos del producto a publicar
     * @return \Illuminate\Http\RedirectResponse Redirección al inventario
     */
    public function guardarProducto(Request $request)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'min:5', 'max:120'],
            'categoria_id' => ['required', 'exists:categorias,id'],
            'region' => ['required', 'string'],
            'precio' => ['required', 'numeric', 'min:1'],
            'stock' => ['required', 'integer', 'min:1'],
            'descripcion' => ['required', 'string', 'min:10'],
        ]);

        $tienda = Tienda::obtenerPorArtesano(auth()->id());
        if (!$tienda) {
            $tienda = Tienda::guardarConfiguracion(auth()->id(), [
                'nombre_tienda' => 'Taller de ' . auth()->user()->name,
                'region' => $datos['region'],
                'descripcion' => 'Taller artesanal registrado.',
            ]);
        }
        $datos['tienda_id'] = $tienda->id;

        Producto::registrarProducto($datos);

        return redirect()->route('artesano.productos')
            ->with('success', 'Producto artesanal registrado exitosamente en la base de datos.');
    }

    /**
     * 
     * @param 
     * @param int 
     * @return \Illuminate\Http\RedirectResponse Redirección al panel
     */
    public function actualizarEstadoPedido(Request $request, int $id)
    {
        $request->validate([
            'estado' => ['required', 'in:Pendiente,En preparación,Enviado,Entregado'],
        ]);

        Pedido::cambiarEstado($id, $request->estado);

        return back()->with('success', 'Estado del pedido actualizado correctamente.');
    }
}
