<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Movimiento extends Model
{
    use HasFactory;

    public const TIPO_INGRESO = 'INGRESO';
    public const TIPO_SALIDA  = 'SALIDA';

    protected $fillable = ['libro_id', 'tipo', 'cantidad', 'fecha'];

    protected $casts = [
        'fecha' => 'date',
        'cantidad' => 'integer',
    ];

    public function libro(): BelongsTo
    {
        return $this->belongsTo(Libro::class);
    }
}
