<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Libro extends Model
{
    use HasFactory;

    protected $fillable = ['titulo', 'autor', 'isbn', 'minimo_disponible'];

    protected $casts = [
        'minimo_disponible' => 'integer',
    ];

    public function movimientos(): HasMany
    {
        return $this->hasMany(Movimiento::class);
    }

    /**
     * RN-01: La disponibilidad se deriva de los movimientos; no se almacena.
     */
    public function disponibilidad(): int
    {
        $ingresos = (int) $this->movimientos()->where('tipo', 'INGRESO')->sum('cantidad');
        $salidas  = (int) $this->movimientos()->where('tipo', 'SALIDA')->sum('cantidad');
        return $ingresos - $salidas;
    }

    /**
     * RN-04/RN-05: alerta solo si minimo != null y disponibilidad < minimo.
     * La igualdad NO alerta. Null => sin alerta.
     */
    public function enAlerta(): bool
    {
        if ($this->minimo_disponible === null) {
            return false;
        }
        return $this->disponibilidad() < $this->minimo_disponible;
    }

    public function brecha(): ?int
    {
        if ($this->minimo_disponible === null) {
            return null;
        }
        $d = $this->disponibilidad();
        return $d < $this->minimo_disponible ? ($this->minimo_disponible - $d) : null;
    }

    /**
     * Estado de reposición (diagrama de estados).
     */
    public function estadoReposicion(): string
    {
        if ($this->minimo_disponible === null) {
            return 'SinUmbral';
        }
        return $this->disponibilidad() < $this->minimo_disponible ? 'BajoMinimo' : 'EnNivel';
    }
}
