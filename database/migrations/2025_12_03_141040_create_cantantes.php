<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cantantes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_artistico',40);
            $table->date('fecha_nacimiento');
            $table->boolean('activo');
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('cantantes');
    }
};
