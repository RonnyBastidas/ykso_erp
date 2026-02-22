<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recetas_preparacion', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('receta_id');
            $table->integer('orden');
            $table->string('nombre', 250);
            $table->string('preparacion', 2000);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recetas_preparacion');
    }
};
