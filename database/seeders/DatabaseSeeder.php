<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Colocar los Seeder
     */
    public function run(): void
    {
        $this->call([
            IsoSeeder::class,
            UnidadMedidaSeeder::class,
            EstadoFacturaSeeder::class,
            MetodoPagoSeeder::class,
            EmpresaSeeder::class,
            LiquidacionSeeder::class,
            UserSeeder::class,
            PermisoSeeder::class,
            CartaTipoSeeder::class
        ]);
    }
}
