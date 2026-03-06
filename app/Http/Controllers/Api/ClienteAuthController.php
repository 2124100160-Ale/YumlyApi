<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ClienteAuthController extends Controller
{
    public function register(Request $request) {
        $validator = Validator::make($request->all(), [
            'nombres' => 'required|string|max:255',
            'correo' => 'required|string|email|max:255|unique:clientes',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $cliente = Cliente::create([
            'nombres' => $request->nombres,
            'correo' => $request->correo,
            'password' => Hash::make($request->password),
        ]);

        return response()->json(['message' => 'Cliente registrado con éxito'], 201);
    }

    public function login(Request $request) {
        $cliente = Cliente::where('correo', $request->correo)->first();

        if (!$cliente || !Hash::check($request->password, $cliente->password)) {
            return response()->json(['message' => 'Credenciales incorrectas'], 401);
        }

        // Generar el Token de Passport
        $token = $cliente->createToken('YumlyToken')->accessToken;

        return response()->json([
            'status' => 'success',
            'token' => $token,
            'cliente' => $cliente
        ], 200);
    }

    public function profile() {
        return response()->json([
            'status' => 'success',
            'data' => auth()->guard('cliente')->user()
        ]);
    }

    public function updateProfile(Request $request) {
    $cliente = auth()->guard('cliente')->user(); // Obtenemos al cliente por su token

    $data = $request->validate([
        'nombres' => 'string|max:255',
        'imagen' => 'nullable|image|max:2048'
    ]);

    if ($request->hasFile('imagen')) {
        // Borrar imagen vieja si existe
        if ($cliente->imagen) {
            \Storage::disk('public')->delete($cliente->imagen);
        }
        $data['imagen'] = $request->file('imagen')->store('clientes', 'public');
    }

    $cliente->update($data);

    return response()->json([
        'status' => 'success',
        'message' => 'Perfil actualizado',
        'data' => $cliente
    ]);
}

// 1. Cierre de sesión (Logout)
public function logout(Request $request) {
    $request->user()->token()->revoke(); // Revoca el token de Passport
    return response()->json(['message' => 'Sesión cerrada con éxito']);
}

// 2. Cambiar contraseña
public function changePassword(Request $request) {
    $request->validate(['password' => 'required|min:6|confirmed']);
    $cliente = auth()->guard('cliente')->user();
    $cliente->update(['password' => Hash::make($request->password)]);
    return response()->json(['message' => 'Contraseña actualizada']);
}

// 3. Ver detalle de producto (Si no tienes ProductoController)
public function showProduct($id) {
    $producto = \App\Models\Producto::find($id); // Ajusta al nombre de tu modelo
    if (!$producto) return response()->json(['message' => 'No encontrado'], 404);
    return response()->json($producto);
}

}