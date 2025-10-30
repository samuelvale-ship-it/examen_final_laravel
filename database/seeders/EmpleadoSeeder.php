<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmpleadoSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('empleados')->insert([
            ['nombre' => 'Ana', 'cargo' => 'Gerente', 'email' => 'ana@demo.com'],
            ['nombre' => 'Luis', 'cargo' => 'Contador', 'email' => 'luis@demo.com'],
            ['nombre' => 'Sofía', 'cargo' => 'Recepcionista', 'email' => 'sofia@demo.com'],
            ['nombre' => 'Carlos', 'cargo' => 'Chef', 'email' => 'carlos@demo.com'],
            ['nombre' => 'María', 'cargo' => 'Mesera', 'email' => 'maria@demo.com'],
            ['nombre' => 'Pedro', 'cargo' => 'Cajero', 'email' => 'pedro@demo.com'],
            ['nombre' => 'Lucía', 'cargo' => 'Administradora', 'email' => 'lucia@demo.com'],
            ['nombre' => 'Jorge', 'cargo' => 'Supervisor', 'email' => 'jorge@demo.com'],
            ['nombre' => 'Daniela', 'cargo' => 'Marketing', 'email' => 'daniela@demo.com'],
            ['nombre' => 'Miguel', 'cargo' => 'Seguridad', 'email' => 'miguel@demo.com'],
        ]);
    }
}
