<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Usuario;
use App\Models\Pedido;

class ConsultasController extends Controller
{
    public function probar()
    {
        // 1. Insertar datos (solo como ejemplo, comentar después de usar)
        /*
        Usuario::create(['nombre' => 'Roberto', 'correo' => 'rob@gmail.com', 'telefono' => '7777']);
        Usuario::create(['nombre' => 'Ricardo', 'correo' => 'ric@gmail.com', 'telefono' => '8888']);
        Usuario::create(['nombre' => 'Ana', 'correo' => 'ana@gmail.com', 'telefono' => '9999']);
        Usuario::create(['nombre' => 'Rosa', 'correo' => 'rosa@gmail.com', 'telefono' => '1111']);
        Usuario::create(['nombre' => 'Mario', 'correo' => 'mario@gmail.com', 'telefono' => '2222']);

        Pedido::create(['producto' => 'Mouse', 'cantidad' => 1, 'total' => 120, 'id_usuario' => 2]);
        Pedido::create(['producto' => 'Teclado', 'cantidad' => 1, 'total' => 240, 'id_usuario' => 2]);
        Pedido::create(['producto' => 'Laptop', 'cantidad' => 1, 'total' => 850, 'id_usuario' => 5]);
        Pedido::create(['producto' => 'Audífonos', 'cantidad' => 1, 'total' => 80, 'id_usuario' => 3]);
        Pedido::create(['producto' => 'Monitor', 'cantidad' => 1, 'total' => 200, 'id_usuario' => 4]);
        */

        // 2. Recuperar todos los pedidos del usuario con ID 2
        $consulta2 = Pedido::where('id_usuario', 2)->get();

        // 3. Información de pedidos + nombre y correo del usuario
        $consulta3 = Pedido::with('usuario:id,nombre,correo')->get();

        // 4. Pedidos cuyo total esté entre $100 y $250
        $consulta4 = Pedido::whereBetween('total', [100, 250])->get();

        // 5. Usuarios cuyo nombre comienza con "R"
        $consulta5 = Usuario::where('nombre', 'LIKE', 'R%')->get();

        // 6. Total de pedidos del usuario con ID 5
        $consulta6 = Pedido::where('id_usuario', 5)->count();

        // 7. Pedidos + usuario ordenados por total desc
        $consulta7 = Pedido::with('usuario')->orderBy('total', 'desc')->get();

        // 8. Suma total del campo "total" en pedidos
        $consulta8 = Pedido::sum('total');

        // 9. Pedido más económico + usuario
        $consulta9 = Pedido::with('usuario')->orderBy('total', 'asc')->first();

        // 10. Producto, cantidad y total agrupados por usuario
        $consulta10 = DB::table('pedidos')
            ->join('usuarios', 'pedidos.id_usuario', '=', 'usuarios.id')
            ->select('usuarios.nombre', DB::raw('SUM(pedidos.total) AS total_gastado'), DB::raw('COUNT(*) AS cantidad_pedidos'))
            ->groupBy('usuarios.id', 'usuarios.nombre')
            ->get();

        return response()->json([
            '2_pedidos_usuario_2' => $consulta2,
            '3_pedidos_con_usuario' => $consulta3,
            '4_pedidos_100_250' => $consulta4,
            '5_usuarios_letra_R' => $consulta5,
            '6_total_pedidos_usuario_5' => $consulta6,
            '7_pedidos_ordenados_desc' => $consulta7,
            '8_suma_totales' => $consulta8,
            '9_pedido_mas_economico' => $consulta9,
            '10_agrupado_por_usuario' => $consulta10
        ]);
    }
}
