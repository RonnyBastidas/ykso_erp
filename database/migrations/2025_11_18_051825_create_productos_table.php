<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('descripcion', 500)->nullable();
            $table->unsignedBigInteger('categoria_id');
            $table->unsignedBigInteger('unidad_medida_id');
            $table->decimal('cantidad', 10, 2)->default(0);
            $table->decimal('cantidad_min', 10, 2)->default(0);
            $table->decimal('precio_unitario', 10, 2)->default(0); // Aqui guardaré el mas alto.
            $table->decimal('impuesto', 10, 2)->default(0); // Aqui guardaré el mas alto.
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
