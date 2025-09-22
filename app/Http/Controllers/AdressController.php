<?php

namespace App\Http\Controllers;

use App\Traits\FilterByUser;
use App\Models\Address;
use Illuminate\Http\Request;

class AdressController extends Controller
{
    use FilterByUser;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $this->filterByUser($request->user_id, Address::class)->orderBy('default', 'desc');
        return $query->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $address = Address::create([
            'user_id' => $request->user_id,
            'address' => $request->direccion,
            'name' => $request->nombre,
            'default' => $request->default ?? false,
        ]);
        return response()->json([
            'address' => $address,
            'message' => 'Address created successfully',
        ], 201);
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
        //
    }
}
