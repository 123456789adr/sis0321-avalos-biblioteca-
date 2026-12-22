<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prestamo extends Model
{
    use HasFactory;

    protected $fillable = [
        'libro_id', 'user_id', 'solicitud_id', 'cantidad',
        'fecha_prestamo', 'fecha_limite', 'dias_tolerancia',
        'fecha_devolucion', 'tarifa_mora_por_dia', 'mora_pagada', 'nota',
    ];

    protected $casts = [
        'fecha_prestamo' => 'date',
        'fecha_limite' => 'date',
        'fecha_devolucion' => 'date',
        'tarifa_mora_por_dia' => 'decimal:2',
        'mora_pagada' => 'decimal:2',
    ];

    public function libro(): BelongsTo { return $this->belongsTo(Libro::class); }
    public function estudiante(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
    public function solicitud(): BelongsTo { return $this->belongsTo(Solicitud::class); }

    public function getFechaLimiteRealAttribute(): Carbon
    {
        // La mora se calcula después de la fecha límite + días de tolerancia
        return $this->fecha_limite->copy()->addDays((int) $this->dias_tolerancia);
    }

    public function diasRetraso(): int
    {
        $referencia = $this->fecha_devolucion ? $this->fecha_devolucion->copy() : Carbon::today();
        if ($referencia->lte($this->fecha_limite)) {
            return 0;
        }
        return (int) $this->fecha_limite->diffInDays($referencia);
    }

    public function diasMora(): int
    {
        $referencia = $this->fecha_devolucion ? $this->fecha_devolucion->copy() : Carbon::today();
        $limiteReal = $this->fecha_limite_real;
        if ($referencia->lte($limiteReal)) {
            return 0;
        }
        return (int) $limiteReal->diffInDays($referencia);
    }

    public function montoMora(): string
    {
        $monto = $this->diasMora() * (float) $this->tarifa_mora_por_dia;
        return number_format($monto, 2, '.', '');
    }

    public function estadoReal(): string
    {
        if ($this->fecha_devolucion) {
            return 'DEVUELTO';
        }
        $hoy = Carbon::today();
        if ($hoy->gt($this->fecha_limite_real)) {
            return 'EN_MORA';
        }
        if ($hoy->gt($this->fecha_limite)) {
            return 'EN_TOLERANCIA';
        }
        if ($hoy->diffInDays($this->fecha_limite, false) <= 1) {
            return 'POR_VENCER';
        }
        return 'ACTIVO';
    }
}
