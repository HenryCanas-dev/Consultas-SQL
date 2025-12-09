<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatosSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar tablas
        DB::table('pedidos')->truncate();
        DB::table('usuarios')->truncate();

        // Insertar usuarios
        DB::table('usuarios')->insert([
            ['id' => 1, 'nombre' => 'Roberto Ramos', 'correo' => 'roberto@gmail.com', 'telefono' => '77778888'],
            ['id' => 2, 'nombre' => 'Rosa Martínez', 'correo' => 'rosa@gmail.com', 'telefono' => '55556666'],
            ['id' => 3, 'nombre' => 'Carlos Rivera', 'correo' => 'carlos@gmail.com', 'telefono' => '22223333'],
            ['id' => 4, 'nombre' => 'María López', 'correo' => 'maria@gmail.com', 'telefono' => '11112222'],
            ['id' => 5, 'nombre' => 'Ricardo Torres', 'correo' => 'ricardo@gmail.com', 'telefono' => '99990000'],
        ]);

        // Insertar pedidos
        DB::table('pedidos')->insert([
            ['id' => 1, 'producto' => 'Mouse Gamer', 'cantidad' => 1, 'total' => 25.50, 'id_usuario' => 1],
            ['id' => 2, 'producto' => 'Teclado Mecánico', 'cantidad' => 1, 'total' => 85.00, 'id_usuario' => 1],
            ['id' => 3, 'producto' => 'Audífonos Bluetooth', 'cantidad' => 1, 'total' => 45.99, 'id_usuario' => 2],
            ['id' => 4, 'producto' => 'Laptop Dell', 'cantidad' => 1, 'total' => 650.00, 'id_usuario' => 3],
            ['id' => 5, 'producto' => 'USB 128GB', 'cantidad' => 2, 'total' => 30.00, 'id_usuario' => 3],
            ['id' => 6, 'producto' => 'Monitor 24"', 'cantidad' => 1, 'total' => 120.00, 'id_usuario' => 5],
            ['id' => 7, 'producto' => 'Webcam HD', 'cantidad' => 1, 'total' => 49.99, 'id_usuario' => 5],
        ]);
    }
}
