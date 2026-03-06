<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Para borrar/guardar fotos
use Illuminate\Support\Facades\Validator; // Para validar

class UsuarioController extends Controller
{
    public function index() {
        return response()->json([
            'status' => 'success',
            'data' => Usuario::all()
        ], 200);
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'nombres' => 'required|string',
            'correo'  => 'required|email|unique:usuarios,correo',
            'imagen'  => 'nullable|image|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        $data = $request->all();

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('usuarios', 'public');
        }

        $usuario = Usuario::create($data);
        return response()->json(['status' => 'success', 'message' => 'Creado', 'data' => $usuario], 201);
    }

    public function update(Request $request, $id) {
        $usuario = Usuario::find($id);
        if (!$usuario) return response()->json(['status' => 'error', 'message' => 'No encontrado'], 404);

        $data = $request->all();

        if ($request->hasFile('imagen')) {
            if ($usuario->imagen) { Storage::disk('public')->delete($usuario->imagen); }
            $data['imagen'] = $request->file('imagen')->store('usuarios', 'public');
        }

        $usuario->update($data);
        return response()->json(['status' => 'success', 'data' => $usuario], 200);
    }

    public function destroy($id) {
        $usuario = Usuario::find($id);
        if ($usuario && $usuario->imagen) { Storage::disk('public')->delete($usuario->imagen); }
        Usuario::destroy($id);
        return response()->json(['status' => 'success', 'message' => 'Eliminado'], 200);
    }
}