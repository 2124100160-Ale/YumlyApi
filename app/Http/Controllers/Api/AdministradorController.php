<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Administrador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // ESTO ES PARA MANEJAR ARCHIVOS
use Illuminate\Support\Facades\Validator; // PARA LAS VALIDACIONES

class AdministradorController extends Controller
{
    public function index()
    {
        // Esto es lo que mostrarás en Postman al principio del video
        return response()->json(Administrador::all(), 200);
    }

    public function store(Request $request) 
    {
        // 1. IMPLEMENTAR VALIDACIONES (Requisito de la actividad)
        $validator = Validator::make($request->all(), [
            'nombres'   => 'required|string|max:255',
            'correo'    => 'required|email|unique:administradores,correo',
            'usuario'   => 'required|unique:administradores,usuario',
            'contraseña'=> 'required|min:4',
            'imagen'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // Max 2MB
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Error de validación',
                'errors'  => $validator->errors()
            ], 422);
        }

        $data = $request->all();

        // 2. GESTIÓN DE IMÁGENES
        if ($request->hasFile('imagen')) {
            // Guarda la foto en storage/app/public/admins y nos da la ruta
            $path = $request->file('imagen')->store('admins', 'public');
            // Guardamos esa ruta en el campo 'imagen' de la base de datos
            $data['imagen'] = $path; 
        }

        $admin = Administrador::create($data);

        // 3. RESPUESTA JSON CON FORMATO (Requisito de la actividad)
        return response()->json([
            'status'  => 'success',
            'message' => 'Administrador creado con éxito',
            'data'    => $admin
        ], 201);
    }

    // --- NUEVO: MÉTODO PARA EDITAR (PUT) ---
    public function update(Request $request, $id)
{
    $admin = Administrador::find($id);

    if (!$admin) {
        return response()->json([
            'status' => 'error',
            'message' => 'Administrador no encontrado'
        ], 404);
    }

    // 1. Validaciones del lado del servidor
    $validator = Validator::make($request->all(), [
        'nombres' => 'string|max:255',
        'correo'  => 'email|unique:administradores,correo,' . $id, // Ignora el correo del admin actual
        'usuario' => 'unique:administradores,usuario,' . $id,
        'imagen'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'errors' => $validator->errors()
        ], 422);
    }

    $data = $request->all();

    // 2. Gestión de Imágenes (Actualización)
    if ($request->hasFile('imagen')) {
        // Borrar la imagen anterior si existe
        if ($admin->imagen) {
            Storage::disk('public')->delete($admin->imagen);
        }

        // Guardar la nueva imagen
        $path = $request->file('imagen')->store('admins', 'public');
        $data['imagen'] = $path;
    }

    $admin->update($data);

    return response()->json([
        'status' => 'success',
        'message' => 'Registro actualizado correctamente',
        'data' => $admin
    ], 200);
}

    // --- NUEVO: MÉTODO PARA ELIMINAR (DELETE) ---
    public function destroy($id) {
        $admin = Administrador::find($id);
        if (!$admin) {
            return response()->json(['message' => 'No encontrado'], 404);
        }
        $admin->delete(); // Lo borra de la base de datos
        return response()->json(['message' => 'Administrador eliminado'], 200);
    }

}
