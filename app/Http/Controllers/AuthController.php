<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use App\Http\Requests\RegisterRequest;
use App\Models\User;

class AuthController extends Controller
{
    public function logout(Request $request)
    {
        $user = $request->user();
        $user->currentAccessToken()->delete();
        return [
            'user' => null,
            'message' => 'Logout exitoso'
        ];
    }
    public function login(LoginRequest $request)
    {
        $data = $request->validated();
        if (!Auth::attempt($data)) {
            return response([
                'errors' => [
                    'Credenciales no válidas'
                ]
            ], 422);
        }
        $user = Auth::user();
        return [
            'token' => $user->createToken('token')->plainTextToken,
            'user' => $user
        ];
    }
    public function register(RegisterRequest $request)
    {
        try {
            $data = $request->validated();
            $user = User::create($data);
            return response()->json([
                'message' => 'Usuario creado exitosamente',
                'user' => $user,
                'token' => $user->createToken('token')->plainTextToken
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Datos no válidos',
                'errors' => $e->errors(),
                'error_code' => 400
            ], 400);
        }
    }

    public function user(Request $request)
    {   
        return $request->user();
    }
}
