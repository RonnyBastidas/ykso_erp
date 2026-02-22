<?php

namespace Database\Seeders;

use App\Models\UnidadMedida;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UnidadMedidaSeeder extends Seeder
{
    private $unidadesMedida = [
        'Unidades',
        'Cajas',
        'Paquetes',
        'Docena',
        'Kilogramos',
        'Gramos',
        'Toneladas',
        'Litros',
        'Mililitros',
        'Metros',
        'Centímetros',
        'Milímetros',
        'Metros cuadrados',
        'Pares',
        'Juegos',
        'Rollos',
        'Barriles',
        'Bidónes',
        'Latas',
        'Botellas'
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->unidadesMedida as $unidad) {
            UnidadMedida::updateOrCreate([
                'nombre' => $unidad
            ]);
        }
    }
}
