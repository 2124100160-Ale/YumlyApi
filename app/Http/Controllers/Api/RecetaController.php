<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Receta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class RecetaController extends Controller
{
    public function index() {
        return response()->json(['status' => 'success', 'data' => Receta::all()], 200);
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string',
            'ingredientes' => 'required',
            'imagen' => 'nullable|image|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        $data = $request->all();

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('recetas', 'public');
        }

        $receta = Receta::create($data);
        return response()->json(['status' => 'success', 'data' => $receta], 201);
    }

    public function update(Request $request, $id) {
        $receta = Receta::find($id);
        if (!$receta) return response()->json(['status' => 'error', 'message' => 'No encontrada'], 404);

        $data = $request->all();

        if ($request->hasFile('imagen')) {
            if ($receta->imagen) { Storage::disk('public')->delete($receta->imagen); }
            $data['imagen'] = $request->file('imagen')->store('recetas', 'public');
        }

        $receta->update($data);
        return response()->json(['status' => 'success', 'data' => $receta], 200);
    }

    public function destroy($id) {
        $receta = Receta::find($id);
        if ($receta && $receta->imagen) { Storage::disk('public')->delete($receta->imagen); }
        $receta->delete();
        return response()->json(['status' => 'success', 'message' => 'Eliminada'], 200);
    }
}