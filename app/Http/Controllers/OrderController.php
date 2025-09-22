<?php

namespace App\Http\Controllers;

use App\Traits\FilterByUser;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
class OrderController extends Controller
{
    use FilterByUser;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user_id = $request->user_id;
        $query = $this->filterByUser($user_id, Order::class)->with('products');
        return $query->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // $request->validate([
        //     'user_id'   => 'required|exists:users,id',
        //     'products'  => 'required|array|min:1',
        //     'products.*.id'       => 'required|exists:products,id',
        //     'products.*.quantity' => 'required|integer|min:1',
        //     'products.*.price'    => 'required|numeric|min:0',
        // ]);

        DB::beginTransaction();

        try {
            // Crear la orden (el order_number se genera en el boot del modelo)
            $order = Order::create([
                'user_id' => $request->user_id,
                'status'  => 'pending', // o el estado inicial que uses
                'total'   => $request->total,
            ]);
            $total = 0;
            // Insertar los productos en la tabla pivote
            $products = collect($request->products)->mapWithKeys(function ($product) use (&$total) {
                return [
                    $product['id'] => [
                        'quantity' => $product['quantity'],
                        'price'    => $product['price'],
                    ],
                ];
            });
            
            $order->products()->attach($products);

            // Recalcular total (se guarda en el boot al hacer saving)
            $order->save();

            DB::commit();

            return response()->json([
                'message' => 'Orden creada con éxito',
                'order'   => $order->load('products'),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Error al crear la orden',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }
}
