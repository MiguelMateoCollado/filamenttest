<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\CarritoItem;
use App\Traits\HttpRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CarritoController extends Controller
{
    use HttpRequest;
    private function calcularTotalUnidades($userId = null, $sessionId = null)
    {
        $query = CarritoItem::query();

        if ($userId) {
            $query->where('usuario_id', $userId);
        } elseif ($sessionId) {
            $query->where('sesion_id', $sessionId);
        }

        return $query->sum('cantidad');
    }
    private function obtenerTotales($usuarioId, $sessionId)
    {
        $items = $usuarioId
            ? CarritoItem::where('usuario_id', $usuarioId)->get()
            : CarritoItem::where('sesion_id', $sessionId)->get();
    
        $productosApi = $this->HttpExternalApiGet('https://192.168.200.188:8443/producto/')
            ->json()['productos'];
    
        $carritoConProductos = $items->map(function ($item) use ($productosApi) {
            $producto = collect($productosApi)->firstWhere('id_producto', $item->id_producto);
            $precioUnitario = $producto['precio'] ?? 0;
            $totalItem = $precioUnitario * $item->cantidad;
    
            return [
                'id_producto' => $item->id_producto,
                'cantidad' => $item->cantidad,
                'producto' => $producto,
                'precio_unitario' => $precioUnitario,
                'total_item' => $totalItem,
            ];
        });
    
        $totalUnidades = $items->sum('cantidad');
        $totalPrecio = $carritoConProductos->sum('total_item');
    
        return [
            'data' => $carritoConProductos,
            'unidades_total' => $totalUnidades,
            'total_precio' => $totalPrecio,
        ];
    }
    
    public function index(Request $request)
    {
        $sessionId = $request->get('sesion_id');
        $userId = $request->get('usuario_id');
    
        if ($userId) {
            // Fusionar carrito temporal con usuario
            $temporalItems = CarritoItem::where('sesion_id', $sessionId)->get();
    
            foreach ($temporalItems as $item) {
                $existente = CarritoItem::where('usuario_id', $userId)
                    ->where('id_producto', $item->id_producto)
                    ->first();
    
                if ($existente) {
                    $existente->increment('cantidad', $item->cantidad);
                    $item->delete();
                } else {
                    $item->usuario_id = $userId;
                    $item->sesion_id = null;
                    $item->save();
                }
            }
    
            $items = CarritoItem::where('usuario_id', $userId)->get();
        } else {
            $items = CarritoItem::where('sesion_id', $sessionId)->get();
        }
    
        // 🔹 Obtener productos desde API externa
        $productosApi = $this->HttpExternalApiGet('https://192.168.200.188:8443/producto/')
            ->json()['productos'];
    
        $totales = $this->obtenerTotales($userId, $sessionId);
    
        // 🔹 Calcular totales
    
        return response()->json([
            'message' => 'Carrito obtenido correctamente',
            ...$totales,
        ]);
    }
    public function disminuir(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'sesion_id' => 'nullable|string',
            'usuario_id' => 'nullable|integer',
        ]);
    
        $idProducto = $request->id;
        $sessionId = $request->sesion_id;
        $userId = $request->usuario_id;
    
        // Buscar el item según si el usuario está logueado o no
        $query = CarritoItem::query();
    
        if ($userId) {
            $query->where('usuario_id', $userId);
        } else {
            $query->where('sesion_id', $sessionId);
        }
    
        $item = $query->where('id_producto', $idProducto)->first();
    
        if (!$item) {
            return response()->json([
                'message' => 'Producto no encontrado en el carrito',
                'unidades_total' => 0,
                'total_precio' => 0
            ], 404);
        }
    
        $eliminado = false;
    
        // Reducir la cantidad en 1 o eliminar si llega a 0
        if ($item->cantidad > 1) {
            $item->decrement('cantidad');
        } else {
            $item->delete();
            $eliminado = true;
        }
    
        // Recalcular totales después de modificar el carrito
        $totales = $this->obtenerTotales($userId, $sessionId);
    
        return response()->json([
            'message' => $eliminado
                ? 'Producto eliminado del carrito'
                : 'Cantidad actualizada correctamente',
            'data' => $eliminado ? null : $item->fresh(),
            'unidades_total' => $totales['unidades_total'],
            'total_precio' => $totales['total_precio'],
        ]);
    }
    

    public function store(Request $request)
    {
        $request->validate([
            'sesion_id' => 'required|string',
            'producto' => 'required|array',
        ]);

        $producto = $request->producto;
        $cantidadAgregar = (int) ($producto['cantidad'] ?? 1);

        if ($request->usuario_id) {
            $userId = $request->usuario_id;
            $sessionId = $request->sesion_id;

            // Revisamos si el producto ya existe en el carrito del usuario
            $item = CarritoItem::where('usuario_id', $userId)
                ->where('id_producto', $producto['id_producto'])
                ->first();

            if ($item) {
                // Si ya existe, sumamos cantidad
                $item->increment('cantidad', $cantidadAgregar);
            } else {
                // Si existe con la misma sesión, transferimos al usuario
                $temporal = CarritoItem::where('sesion_id', $sessionId)
                    ->where('id_producto', $producto['id_producto'])
                    ->first();

                if ($temporal) {
                    $temporal->usuario_id = $userId;
                    $temporal->sesion_id = null;
                    $temporal->increment('cantidad', $cantidadAgregar);
                    $temporal->save();
                } else {
                    // Si no existe en ningún lado, lo creamos
                    CarritoItem::create([
                        'usuario_id' => $userId,
                        'id_producto' => $producto['id_producto'],
                        'cantidad' => $cantidadAgregar,
                    ]);
                }
            }
        } else {
            // Usuario no logueado: carrito temporal por sesión
            $item = CarritoItem::firstOrCreate(
                [
                    'sesion_id' => $request->sesion_id,
                    'id_producto' => $producto['id_producto'],
                ],
                ['cantidad' => 0]
            );

            $item->increment('cantidad', $cantidadAgregar);
        }

        return response()->json([
            'message' => 'Producto agregado correctamente',
            ...$this->obtenerTotales($request->usuario_id, $request->sesion_id),
        ]);
    }


    public function eliminar(Request $request)
    {
        $data = $request->all();
    
        // Validación básica
        if (empty($data['id'])) {
            return response()->json(['error' => 'Falta el ID del producto'], 400);
        }
    
        $query = CarritoItem::where('id_producto', $data['id']);
    
        if (!empty($data['usuario_id'])) {
            $query->where('usuario_id', $data['usuario_id']);
        } elseif (!empty($data['sesion_id'])) {
            $query->where('sesion_id', $data['sesion_id']);
        } else {
            return response()->json(['error' => 'No se especificó usuario_id ni sesion_id'], 400);
        }
    
        // Eliminar producto del carrito
        $query->delete();
    
        // Obtener carrito actualizado
        $totales = $this->obtenerTotales($data['usuario_id'] ?? null, $data['sesion_id'] ?? null);
    
        return response()->json([
            'message' => 'Producto eliminado correctamente',
            'data' => $totales['items'],
            'unidades_total' => $totales['unidades_total'],
            'total_precio' => $totales['total_precio'],
        ]);
    }
    

    public function combinar(Request $request)
    {
        // Validación de la sesión
        $request->validate([
            'sesion_id' => 'required|string'
        ]);

        // Verificar si el usuario está autenticado
        if (!Auth::check()) {
            return response()->json(['error' => 'Usuario no autenticado'], 403);
        }

        // Obtener los productos del carrito local
        $itemsLocal = CarritoItem::where('sesion_id', $request->sesion_id)->get();

        foreach ($itemsLocal as $item) {
            // Verificamos si el carrito ya tiene ese producto
            $carritoItem = CarritoItem::where('usuario_id', Auth::id())
                ->where('id_producto', $item->id_producto)
                ->first();

            if ($carritoItem) {
                // Si el producto ya existe en el carrito del usuario, incrementamos la cantidad
                $carritoItem->increment('cantidad', $item->cantidad);
            } else {
                // Si no existe, lo creamos con la cantidad que ya tiene
                CarritoItem::create([
                    'usuario_id' => Auth::id(),
                    'id_producto' => $item->id_producto,
                    'cantidad' => $item->cantidad,
                    'sesion_id' => null, // Si lo estás combinando con el carrito autenticado, la sesión ya no es relevante
                ]);
            }
        }

        // Borrar los elementos del carrito local (no autenticado)
        CarritoItem::where('sesion_id', $request->sesion_id)->delete();

        return response()->json(['mensaje' => 'Carrito combinado correctamente']);
    }
}
