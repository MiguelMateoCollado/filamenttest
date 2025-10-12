<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\CarritoItem;
use App\Models\Orden;
use App\Traits\HttpRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    use HttpRequest;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // 1️⃣ Validar los datos
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'address' => 'required|integer',
            'items'   => 'required|array|min:1',
            'items.*.id_producto' => 'required|integer', // ejemplo: id de producto
            'items.*.cantidad' => 'required|integer|min:1',
            'items..producto.*.precio' => 'required|numeric|min:0',
            'total'   => 'required|numeric|min:0',
        ]);
        // 2️⃣ Generar número de orden único
        $orderNumber = 'ORD-' . strtoupper(Str::random(8));
        // encontrar direccion por id
        $address = Address::where('id', $request->address)->value('address');


        // 3️⃣ Crear la orden
        $orden = Orden::create([
            'order_number' => $orderNumber,
            'user_id'      => $validated['user_id'],
            'address'      => $address ?? null,
            'items'        => $validated['items'], // se guarda como JSON automáticamente
            'total'        => $validated['total'],
            'status'       => 'pending',
        ]);
        CarritoItem::where('usuario_id', $request->user_id)->delete();
        // 4️⃣ (Opcional) devolver respuesta JSON
        return response()->json([
            'message' => 'Orden creada exitosamente',
            'data' => $orden,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Orden $orden)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Orden $orden)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Orden $orden)
    {
        //
    }
}
