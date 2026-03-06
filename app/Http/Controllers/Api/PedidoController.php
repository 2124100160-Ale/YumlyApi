<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    // Ver historial de pedidos de un cliente (GET)
    public function index()
    {
        $cliente = auth()->user(); // Obtenemos al cliente autenticado por Token
        $pedidos = Pedido::where('cliente_id', $cliente->id)->get();
        return response()->json(['status' => 'success', 'data' => $pedidos], 200);
    }

    // Crear pedido (POST)
    public function store(Request $request)
    {
        $request->validate([
            'producto_nombre' => 'required',
            'cantidad' => 'required|integer',
            'total' => 'required|numeric'
        ]);

        $pedido = Pedido::create([
            'cliente_id' => auth()->user()->id,
            'producto_nombre' => $request->producto_nombre,
            'cantidad' => $request->cantidad,
            'total' => $request->total,
            'estado' => 'pendiente'
        ]);

        return response()->json(['message' => 'Pedido creado correctamente', 'pedido' => $pedido], 201);
    }

    // Ver detalle de un pedido (GET)
    public function show($id)
    {
        $pedido = Pedido::where('cliente_id', auth()->user()->id)->findOrFail($id);
        return response()->json($pedido);
    }

    // Cancelar pedido (DELETE o PUT)
    // El profesor pide DELETE para "Cancelar", pero técnicamente suele ser un PUT para cambiar estado.
    // Usaremos DESTROY como pide la rúbrica:
    public function destroy($id)
    {
        $pedido = Pedido::where('cliente_id', auth()->user()->id)->findOrFail($id);
        $pedido->delete(); // O puedes hacer $pedido->update(['estado' => 'cancelado']);
        
        return response()->json(['message' => 'Pedido eliminado/cancelado con éxito']);
    }
}
