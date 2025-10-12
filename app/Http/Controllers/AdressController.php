<?php

namespace App\Http\Controllers;

use App\Traits\FilterByUser;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdressController extends Controller
{
    use FilterByUser;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $addresses = Address::all(); // Devuelve una colección Eloquent

        $userId = $request->user()->id; // ejemplo: ?user_id=123
        // dd($addresses);
        // dd($userId );
        $query = $this->filterByUser($userId, Address::class)->orderBy(
            "default",
            "desc",
        );

        return response()->json($addresses);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //  return response()->json([
        //     'address' => $request->all(),
        //     'message' => 'Address created successfully',
        // ], 201);

        $address = Address::create([
            "user_id" => $request->user()->id,
            "address" => $request->address,
            "name" => $request->label,
            "default" => $request->default ?? false,
        ]);
        return response()->json(
            [
                "address" => $address,
                "message" => "Address created successfully",
            ],
            201,
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(Address $address)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Address $address)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Address $address)
    {
        // Elimina la dirección
        $address->delete();

        // Retorna respuesta JSON
        return response()->json(
            [
                "message" => "Dirección eliminada correctamente",
            ],
            200,
        );
    }
}
