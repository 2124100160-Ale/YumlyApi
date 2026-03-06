<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Administrador; 
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request) {
    $request->validate([
        'usuario' => 'required',
        'contraseña' => 'required',
    ]);

    $admin = Administrador::where('usuario', $request->usuario)->first();

    // Nota: Aquí comparamos texto plano por ahora, pero lo ideal es Hash::check
    if (!$admin || $request->contraseña !== $admin->contraseña) {
        return response()->json(['message' => 'Credenciales incorrectas'], 401);
    }

    $token = $admin->createToken('auth_token')->plainTextToken;

    return response()->json([
        'access_token' => $token,
        'token_type' => 'Bearer',
        'admin' => $admin
    ]);
}

public function logout(Request $request) {
        // Esta es la función que te faltaba y causaba el error 500
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Sesión cerrada exitosamente'], 200);
    }

}
