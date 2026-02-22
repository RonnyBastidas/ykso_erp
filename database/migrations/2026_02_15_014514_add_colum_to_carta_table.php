<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('carta', function (Blueprint $table) {
            $table->string('nombre_comercial', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('carta', function (Blueprint $table) {
            $table->dropColumn('nombre_comercial');
        });
    }
};
