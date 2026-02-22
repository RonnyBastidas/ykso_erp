<?php

namespace Database\Seeders;

use App\Models\EstadoFactura;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EstadoFacturaSeeder extends Seeder
{
    private $estadosFactura = [
        'Pagada',
        'Pendiente',
        'Cancelada',
        'Reembolsada'
    ];

    public function run(): void
    {
        foreach ($this->estadosFactura as $estado) {
            EstadoFactura::create([
                'nombre' => $estado
            ]);
        }
    }
}
