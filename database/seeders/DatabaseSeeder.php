<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Roles
        DB::table('roles')->insert([
            ['nombre' => 'Administrador', 'descripcion' => 'Acceso total al sistema'],
            ['nombre' => 'Vendedor', 'descripcion' => 'Acceso limitado al módulo de ventas'],
        ]);

        // Métodos de pago
        DB::table('metodos_pago')->insert([
            ['nombre' => 'Efectivo', 'descripcion' => 'Pago en efectivo'],
            ['nombre' => 'Yape', 'descripcion' => 'Pago vía Yape'],
            ['nombre' => 'Plin', 'descripcion' => 'Pago vía Plin'],
            ['nombre' => 'Tarjeta', 'descripcion' => 'Pago con tarjeta'],
        ]);
    }
}
