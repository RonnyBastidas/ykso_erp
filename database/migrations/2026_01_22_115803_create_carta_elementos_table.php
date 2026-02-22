<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carta_receta', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('carta_id');
            $table->unsignedBigInteger('receta_id');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carta_receta');
    }
};
