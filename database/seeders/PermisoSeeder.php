<?php

namespace Database\Seeders;

use App\Models\Permiso;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\RelacionPermisoUsuario;
use Illuminate\Database\Seeder;

class PermisoSeeder extends Seeder
{
    private $permisos = [
        '1' => 'Empresa',
        '2' => 'Inventario',
        '3' => 'Operaciones',
        '4' => 'Finanzas',
        '5' => 'ProduccionCocina',
        '6' => 'Sala',
    ];

    public function run(): void
    {
        foreach ($this->permisos as $index => $permiso) {
            Permiso::create([
                'id' => $index,
                'nombre' => $permiso
            ]);

            RelacionPermisoUsuario::create([
                'user_id' => 1,
                'permiso_id' => $index,
            ]);
        }
    }
}
