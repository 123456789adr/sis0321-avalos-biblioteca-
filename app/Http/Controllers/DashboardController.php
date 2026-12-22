<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use App\Models\Movimiento;
use App\Models\Prestamo;
use App\Models\Solicitud;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $libros = Libro::with('movimientos')->orderBy('titulo')->get()->map(function (Libro $libro) {
            $disp = $libro->disponibilidad();
            $min = $libro->minimo_disponible;
            $alerta = $min !== null && $disp < $min;
            $brecha = $alerta ? ($min - $disp) : null;
            return (object) [
                'id' => $libro->id,
                'titulo' => $libro->titulo,
                'autor' => $libro->autor,
                'disponibilidad' => $disp,
                'minimo' => $min,
                'alerta' => $alerta,
                'brecha' => $brecha,
                'estado' => $libro->estadoReposicion(),
            ];
        });

        $enAlerta = $libros->filter(fn($l) => $l->alerta)->sortByDesc('brecha')->values();
        $resumen = (object) [
            'total_libros' => $libros->count(),
            'libros_en_alerta' => $enAlerta->count(),
            'brecha_total' => $enAlerta->sum('brecha'),
        ];

        $solicitudesPendientes = collect();
        $misSolicitudes = collect();
        $misPrestamos = collect();
        $prestamosActivos = collect();
        $prestamosMora = collect();
        $prestamosPorVencer = collect();
        $prestamosEnTolerancia = collect();
        $resumenPrestamos = null;

        $hoy = now()->startOfDay();
        $activos = Prestamo::with(['libro', 'estudiante'])->whereNull('fecha_devolucion')->get();

        $prestamosMora = $activos->filter(fn($p) => $hoy->gt($p->fecha_limite->copy()->addDays((int)$p->dias_tolerancia)))->values();
        $prestamosPorVencer = $activos->filter(function($p) use ($hoy) {
            $limite = $p->fecha_limite->copy();
            return $hoy->lte($limite) && $hoy->diffInDays($limite, false) <= 1;
        })->values();
        $prestamosEnTolerancia = $activos->filter(function($p) use ($hoy) {
            $limite = $p->fecha_limite->copy();
            $limiteReal = $limite->copy()->addDays((int)$p->dias_tolerancia);
            return $hoy->gt($limite) && $hoy->lte($limiteReal);
        })->values();

        $resumenPrestamos = (object) [
            'activos' => $activos->count(),
            'por_vencer' => $prestamosPorVencer->count(),
            'en_tolerancia' => $prestamosEnTolerancia->count(),
            'en_mora' => $prestamosMora->count(),
            'mora_total' => number_format($prestamosMora->sum(fn($p) => (float)$p->montoMora()), 2, '.', ''),
        ];

        if ($user->role === 'bibliotecario') {
            $solicitudesPendientes = Solicitud::with(['libro', 'estudiante'])
                ->where('estado', 'PENDIENTE')->latest()->take(10)->get();
        }
        if ($user->role === 'estudiante') {
            $misSolicitudes = Solicitud::with('libro')->where('user_id', $user->id)->latest()->take(10)->get();
            $misPrestamos = Prestamo::with('libro')->where('user_id', $user->id)->whereNull('fecha_devolucion')->latest()->get();
        }

        $movimientosRecientes = Movimiento::with('libro')->latest()->take(8)->get();

        return view('dashboard', compact(
            'libros', 'enAlerta', 'resumen', 'solicitudesPendientes', 'misSolicitudes',
            'movimientosRecientes', 'misPrestamos', 'resumenPrestamos',
            'prestamosMora', 'prestamosPorVencer', 'prestamosEnTolerancia'
        ));
    }
}
