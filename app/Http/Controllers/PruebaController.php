<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class PruebaController extends Controller
{
    public function get()
    {
        $response = Http::withHeaders([
            'x-api-key' => "api-key-super-2024", // clave guardada en .env
        ])->get('https://192.168.200.188:8443/producto/');

        if ($response->successful()) {
            dd($response->json());
            return $response->json();
        }
        return response()->json([
            'error' => 'No se pudo conectar a la API',
            'status' => $response->status(),
            'body' => $response->body(),
        ], $response->status());
    }
}
