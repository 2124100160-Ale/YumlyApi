<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RecetaController;
use App\Http\Controllers\Api\UsuarioController;
use App\Http\Controllers\Api\AdministradorController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClienteAuthController;
use App\Models\Producto;
use App\Http\Controllers\Api\PedidoController;

/*
| RUTAS PARA ADMINISTRADORES (SANCTUM)
*/
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('administradores', AdministradorController::class);
    Route::apiResource('usuarios', UsuarioController::class);
    Route::apiResource('recetas', RecetaController::class);
});

/*
| RUTAS PARA CLIENTES (PASSPORT)
*/

// Rutas públicas de Clientes
Route::post('cliente/register', [ClienteAuthController::class, 'register']); // No olvides esta para el video
Route::post('cliente/login', [ClienteAuthController::class, 'login']);

// Rutas Protegidas por Passport
Route::middleware('auth:cliente')->group(function () {
    // Gestión de Cuenta
    Route::get('cliente/perfil', [ClienteAuthController::class, 'profile']);
    Route::put('cliente/update', [ClienteAuthController::class, 'updateProfile']);
    Route::post('cliente/password', [ClienteAuthController::class, 'changePassword']);
    Route::post('cliente/logout', [ClienteAuthController::class, 'logout']);

    // Gestión de Productos (Directo para evitar errores de controlador)
    Route::get('productos', function() {
        return response()->json(['status' => 'success', 'data' => Producto::all()]);
    });

    Route::get('productos/{id}', function($id) {
        $producto = Producto::find($id);
        if (!$producto) return response()->json(['message' => 'No encontrado'], 404);
        return response()->json(['status' => 'success', 'data' => $producto]);
    });

    Route::middleware('auth:cliente')->group(function () {
    // ... tus rutas anteriores ...

    // Rutas de Pedidos
    Route::get('pedidos', [PedidoController::class, 'index']);      // Historial
    Route::post('pedidos', [PedidoController::class, 'store']);     // Crear
    Route::get('pedidos/{id}', [PedidoController::class, 'show']);  // Detalle
    Route::delete('pedidos/{id}', [PedidoController::class, 'destroy']); // Cancelar
});
});