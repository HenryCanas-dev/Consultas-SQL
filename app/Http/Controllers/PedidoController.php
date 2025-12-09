<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Usuario;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    // Mostrar pedidos
    public function index()
    {
        $pedidos = Pedido::with('usuario')->get();
        return view('pedidos.index', compact('pedidos'));
    }

    // Formulario para crear pedido
    public function create()
    {
        $usuarios = Usuario::all(); // seleccionar usuario para el pedido
        return view('pedidos.create', compact('usuarios'));
    }

    // Guardar pedido
    public function store(Request $request)
    {
        Pedido::create([
            'producto' => $request->producto,
            'cantidad' => $request->cantidad,
            'total' => $request->total,
            'id_usuario' => $request->id_usuario,
        ]);

        return redirect()->route('pedidos.index')
                         ->with('success', 'Pedido creado correctamente');
    }

    // Editar pedido
    public function edit($id)
    {
        $pedido = Pedido::findOrFail($id);
        $usuarios = Usuario::all();
        return view('pedidos.edit', compact('pedido', 'usuarios'));
    }

    // Actualizar pedido
    public function update(Request $request, $id)
    {
        $pedido = Pedido::findOrFail($id);

        $pedido->update([
            'producto' => $request->producto,
            'cantidad' => $request->cantidad,
            'total' => $request->total,
            'id_usuario' => $request->id_usuario,
        ]);

        return redirect()->route('pedidos.index')
                         ->with('success', 'Pedido actualizado');
    }

    // Eliminar pedido
    public function destroy($id)
    {
        $pedido = Pedido::findOrFail($id);
        $pedido->delete();

        return redirect()->route('pedidos.index')
                         ->with('success', 'Pedido eliminado');
    }
}
