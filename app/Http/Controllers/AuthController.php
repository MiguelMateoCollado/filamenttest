<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use App\Traits\HttpRequest;

class AuthController extends Controller
{

    use HttpRequest;
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Sesión cerrada correctamente'
        ]);
    }
    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json(
                [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'token' => $token
                    ],
                    'message' => "Bienvenido, disfruta tu estadia!"
                ]
            );
        }
        abort(401, 'Credenciales no válidas');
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

    public function registerByPhone(Request $request)
    {
        try {
            $phone = $request->phone;
            $confirmUser = $this->HttpExternalApiGet('https://192.168.200.188:8443/usuario/')->json();

            // Asegúrate de que sea una colección de Laravel
            $usuarios = collect($confirmUser['usuarios']);

            $usuarioFiltrado = $usuarios->where('telefono', $phone);

            return response()->json([
                "telefono" => $phone,
                "usuario" => $usuarioFiltrado
            ]);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function user(Request $request)
    {
        return $request->user();
    }
}
