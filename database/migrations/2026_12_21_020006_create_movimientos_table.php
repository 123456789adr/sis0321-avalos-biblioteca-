<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('libro_id')->constrained('libros')->cascadeOnDelete();
            $table->enum('tipo', ['INGRESO', 'SALIDA']);
            $table->unsignedInteger('cantidad'); // RN-03: > 0 validado en app/DB
            $table->date('fecha');              // RN-03
            $table->timestamps();

            $table->index(['libro_id', 'tipo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos');
    }
};
