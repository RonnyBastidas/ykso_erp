<?php

namespace Database\Seeders;

use App\Models\CartaTipo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CartaTipoSeeder extends Seeder
{
    private $tipos = [
        'Plato',
        'Bebida',
        'Postre',
        'Menú'
    ];

    public function run(): void
    {
        foreach ($this->tipos as $tipo) {
            CartaTipo::create([
                'nombre' => $tipo,
            ]);
        }
    }
}
