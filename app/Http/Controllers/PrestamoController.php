<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrestamoController extends Controller
{
    public function index()
    {
        $prestamos = Prestamo::with(['libro', 'estudiante'])->latest()->paginate(25);

        $activos = Prestamo::with(['libro','estudiante'])->whereNull('fecha_devolucion')->get();
        $hoy = now()->startOfDay();

        $enMora = $activos->filter(fn($p) => $hoy->gt($p->fecha_limite->copy()->addDays((int)$p->dias_tolerancia)))->values();
        $porVencer = $activos->filter(function($p) use ($hoy) {
            $limite = $p->fecha_limite->copy();
            return $hoy->lte($limite) && $hoy->diffInDays($limite, false) <= 1;
        })->values();
        $enTolerancia = $activos->filter(function($p) use ($hoy) {
            $limite = $p->fecha_limite->copy();
            $limiteReal = $limite->copy()->addDays((int)$p->dias_tolerancia);
            return $hoy->gt($limite) && $hoy->lte($limiteReal);
        })->values();

        $resumen = [
            'activos' => $activos->count(),
            'por_vencer' => $porVencer->count(),
            'en_tolerancia' => $enTolerancia->count(),
            'en_mora' => $enMora->count(),
            'mora_total' => number_format($enMora->sum(fn($p) => (float)$p->montoMora()), 2, '.', ''),
        ];

        return view('prestamos.index', compact('prestamos', 'resumen', 'enMora', 'porVencer'));
    }

    public function misPrestamos()
    {
        $prestamos = Prestamo::with('libro')
            ->where('user_id', auth()->id())
            ->latest()->get();
        return view('prestamos.mis', compact('prestamos'));
    }

    public function devolver(Request $request, Prestamo $prestamo)
    {
        if ($prestamo->fecha_devolucion) {
            return back()->with('error', 'Este préstamo ya fue devuelto.');
        }

        $data = $request->validate([
            'mora_pagada' => ['nullable', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($prestamo, $data) {
            $prestamo->update([
                'fecha_devolucion' => now()->toDateString(),
                'mora_pagada' => $data['mora_pagada'] ?? 0,
                'nota' => $prestamo->nota,
            ]);

            // Registrar ingreso por devolución (devuelve el ejemplar al stock)
            \App\Models\Movimiento::create([
                'libro_id' => $prestamo->libro_id,
                'tipo' => 'INGRESO',
                'cantidad' => $prestamo->cantidad,
                'fecha' => now()->toDateString(),
            ]);
        });

        return back()->with('ok', 'Devolución registrada correctamente.');
    }
}
