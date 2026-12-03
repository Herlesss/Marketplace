<?php

namespace App\Http\Controllers;

use App\Models\Tienda;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Pedido;
use App\Models\Valoracion;
use Illuminate\Http\Request;

class ArtesanoController extends Controller
{
    private array $regiones = ['Huánuco', 'Ayacucho', 'Cusco', 'Puno', 'Junín'];

    /**
     * Muestra el panel del artesano con la configuración de su tienda y pedidos recibidos.
     */
    public function dashboard()
    {
        $tienda = Tienda::obtenerPorArtesano(auth()->id());
        $pedidos = $tienda ? Pedido::obtenerPorTienda($tienda->id) : collect();

        return view('artesano.dashboard', compact('tienda', 'pedidos'));
    }

    /**
     * Guarda o actualiza los datos de la tienda del artesano.
     * @param Request $request Datos validados de la tienda
     */
    public function guardarTienda(Request $request)
    {
        $datos = $request->validate([
            'nombre_tienda' => ['required', 'string', 'min:4', 'max:120'],
            'region' => ['required', 'string', 'max:80'],
            'descripcion' => ['required', 'string', 'min:10'],
        ]);

        Tienda::guardarConfiguracion(auth()->id(), $datos);

        return back()->with('success', 'Datos de la tienda artesanal actualizados correctamente.');
    }

    /**
     * Muestra el inventario de productos registrados por la tienda del artesano.
     */
    public function productos()
    {
        $tienda = Tienda::obtenerPorArtesano(auth()->id());
        $productos = $tienda ? Producto::listarPorTienda($tienda->id) : collect();

        return view('artesano.productos', compact('productos', 'tienda'));
    }

    /**
     * Muestra el formulario para registrar un nuevo producto artesanal.
     */
    public function crearProducto()
    {
        $categorias = Categoria::obtenerTodas();
        $regiones = $this->regiones;

        return view('artesano.crear-producto', compact('categorias', 'regiones'));
    }

    /**
     * Valida y guarda un nuevo producto en la base de datos.
     * @param Request $request Campos del formulario de producto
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
            ->with('success', 'Producto artesanal publicado correctamente en el catálogo.');
    }

    /**
     * Muestra el formulario de edición para un producto perteneciente al artesano.
     * @param int $id ID del producto a editar
     */
    public function editarProducto(int $id)
    {
        $tienda = Tienda::obtenerPorArtesano(auth()->id());
        $producto = Producto::buscarDeTienda($id, $tienda->id);
        $categorias = Categoria::obtenerTodas();
        $regiones = $this->regiones;

        return view('artesano.editar-producto', compact('producto', 'categorias', 'regiones'));
    }

    /**
     * Valida y actualiza los atributos de un producto artesanal existente.
     * @param Request $request Campos modificados
     * @param int $id ID del producto
     */
    public function actualizarProducto(Request $request, int $id)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'min:5', 'max:120'],
            'categoria_id' => ['required', 'exists:categorias,id'],
            'region' => ['required', 'string'],
            'precio' => ['required', 'numeric', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
            'descripcion' => ['required', 'string', 'min:10'],
        ]);

        $tienda = Tienda::obtenerPorArtesano(auth()->id());
        Producto::actualizarProducto($id, $tienda->id, $datos);

        return redirect()->route('artesano.productos')
            ->with('success', 'Producto artesanal actualizado correctamente.');
    }

    /**
     * Elimina un producto del inventario del artesano.
     * @param int $id ID del producto a eliminar
     */
    public function eliminarProducto(int $id)
    {
        $tienda = Tienda::obtenerPorArtesano(auth()->id());
        Producto::eliminarProducto($id, $tienda->id);

        return redirect()->route('artesano.productos')
            ->with('success', 'Producto eliminado del inventario.');
    }

    /**
     * Cambia el estado de un pedido recibido por la tienda.
     * @param Request $request Nuevo estado seleccionado
     * @param int $id ID del pedido
     */
    public function actualizarEstadoPedido(Request $request, int $id)
    {
        $request->validate([
            'estado' => ['required', 'in:Pendiente,En preparación,Enviado,Entregado'],
        ]);

        $tienda = Tienda::obtenerPorArtesano(auth()->id());
        Pedido::cambiarEstado($id, $tienda->id, $request->estado);

        return back()->with('success', 'Estado del pedido #' . $id . ' actualizado a ' . $request->estado . '.');
    }

    /**
     * Muestra el panel de métricas reales de ingresos, pedidos y reseñas de la tienda.
     */
    public function metricas()
    {
        $tienda = Tienda::obtenerPorArtesano(auth()->id());
        $metricas = $tienda ? Pedido::resumenMetricas($tienda->id) : [
            'total_pedidos' => 0, 'unidades_vendidas' => 0, 'ingresos_totales' => 0,
            'pendientes' => 0, 'en_preparacion' => 0, 'enviados' => 0, 'entregados' => 0,
            'top_productos' => collect(),
        ];
        $promedioEstrellas = $tienda ? Valoracion::promedioPorTienda($tienda->id) : 0.0;
        $valoraciones = $tienda ? Valoracion::listarPorTienda($tienda->id) : collect();

        return view('artesano.metricas', compact('tienda', 'metricas', 'promedioEstrellas', 'valoraciones'));
    }
}
