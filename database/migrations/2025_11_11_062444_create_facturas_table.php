<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('facturas', function (Blueprint $table) {
            $table->id();
            $table->string('numero_factura');
            $table->date('fecha_emision');

            //emisor
            $table->string('nombre_emisor');
            $table->string('cifnif_emisor');
            $table->string('domicilio_emisor');

            //cliente
            $table->string('nombre_cliente');
            $table->string('cifnif_cliente');
            $table->string('domicilio_cliente');

            //Se rellena mediante lineas
            $table->decimal('importe_base', 10, 2);
            $table->decimal('importe_total', 10, 2);
            $table->decimal('impuestos', 10, 2)->default(0);

            $table->string('metodo_pago')->nullable();
            $table->string('moneda', 3)->default('EUR');

            $table->string('estado')->default('pendiente');
            $table->string('tipo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facturas');
    }
};
