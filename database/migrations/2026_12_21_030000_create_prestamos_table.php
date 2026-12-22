<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prestamos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('libro_id')->constrained('libros')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // estudiante
            $table->foreignId('solicitud_id')->nullable()->constrained('solicituds')->nullOnDelete();
            $table->unsignedInteger('cantidad')->default(1);
            $table->date('fecha_prestamo');
            $table->date('fecha_limite');
            $table->unsignedInteger('dias_tolerancia')->default(2);
            $table->date('fecha_devolucion')->nullable();
            $table->decimal('tarifa_mora_por_dia', 8, 2)->default(1.00);
            $table->decimal('mora_pagada', 8, 2)->default(0);
            $table->string('nota')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'fecha_devolucion']);
            $table->index('fecha_limite');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestamos');
    }
};
