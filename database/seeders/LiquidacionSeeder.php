<?php

namespace Database\Seeders;

use App\Models\Liquidacion;
use App\Services\RangoFechasService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LiquidacionSeeder extends Seeder
{
    private $rangoFechasService;

    public function __construct(RangoFechasService $rangoFechasService)
    {
        $this->rangoFechasService = $rangoFechasService;
    }

    public function run(): void
    {
        $trimestre = $this->rangoFechasService->getTrimestre();
        $fechaInicioFin = $this->rangoFechasService->getRangoActual();

        Liquidacion::create([
            'ano' => date('Y'),
            'trimestre' => $trimestre,
            'fecha_inicio' => $fechaInicioFin['fecha_inicio'],
            'fecha_fin' => $fechaInicioFin['fecha_fin'],
        ]);
    }
}
