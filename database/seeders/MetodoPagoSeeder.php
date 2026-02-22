<?php

namespace Database\Seeders;

use App\Models\MetodoPago;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MetodoPagoSeeder extends Seeder
{
    private $metodosPago = [
        'Efectivo',
        'Transferencia bancaria',
        'Tarjeta de crédito/débito',
        'Domiciliación bancaria',
        'PayPal',
        'Stripe',
        'Bizum',
        'Cheque',
        'Apple Pay / Google Pay',
        'Otros'
    ];

    public function run(): void
    {
        foreach ($this->metodosPago as $metodo) {
            MetodoPago::create([
                'nombre' => $metodo
            ]);
        }
    }
}
