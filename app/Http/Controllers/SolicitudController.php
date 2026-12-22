<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use App\Models\Movimiento;
use App\Models\Prestamo;
use App\Models\Solicitud;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SolicitudController extends Controller
{
    // Estudiante: ver catálogo y sus solicitudes
    public function index()
    {
        $libros = Libro::with('movimientos')->orderBy('titulo')->get();
        $misSolicitudes = Solicitud::with('libro')
            ->where('user_id', auth()->id())->latest()->get();
        return view('solicitudes.index', compact('libros', 'misSolicitudes'));
    }

    // Estudiante: crear solicitud (CU3a)
    public function store(Request $request)
    {
        $data = $request->validate([
            'libro_id' => ['required', 'exists:libros,id'],
            'cantidad' => ['required', 'integer', 'min:1'],
        ]);
        $data['user_id'] = auth()->id();
        $data['estado'] = 'PENDIENTE';
        Solicitud::create($data);
        return back()->with('ok', 'Solicitud enviada al bibliotecario.');
    }

    // Bibliotecario: listar solicitudes pendientes
    public function pendientes()
    {
        $solicitudes = Solicitud::with(['libro.movimientos', 'estudiante'])
            ->orderByRaw("FIELD(estado,'PENDIENTE','ATENDIDA','RECHAZADA')")
            ->latest()->get();
        return view('solicitudes.pendientes', compact('solicitudes'));
    }

    // Bibliotecario: atender solicitud -> registra SALIDA + crea PRESTAMO (con fecha límite y tolerancia)
    public function atender(Request $request, Solicitud $solicitud)
    {
        if ($solicitud->estado !== 'PENDIENTE') {
            return back()->with('error', 'La solicitud ya fue atendida.');
        }

        $diasPrestamo = (int) $request->input('dias_prestamo', 3);
        $diasTolerancia = (int) $request->input('dias_tolerancia', 2);
        $tarifaMora = (float) $request->input('tarifa_mora_por_dia', 1.00);
        if ($diasPrestamo < 1) $diasPrestamo = 3;
        if ($diasTolerancia < 0) $diasTolerancia = 0;
        if ($tarifaMora < 0) $tarifaMora = 0;

        try {
            DB::transaction(function () use ($solicitud, $diasPrestamo, $diasTolerancia, $tarifaMora) {
                $libro = Libro::where('id', $solicitud->libro_id)->lockForUpdate()->firstOrFail();
                $disponibilidad = $libro->disponibilidad();

                if ($disponibilidad < $solicitud->cantidad) {
                    $solicitud->update(['estado' => 'RECHAZADA', 'nota' => "Rechazada: disponibilidad insuficiente ({$disponibilidad})."]);
                    throw ValidationException::withMessages([
                        'solicitud' => "Disponibilidad insuficiente (disponible: {$disponibilidad}, solicitado: {$solicitud->cantidad}). Solicitud rechazada. No se registró salida.",
                    ]);
                }

                Movimiento::create([
                    'libro_id' => $solicitud->libro_id,
                    'tipo' => Movimiento::TIPO_SALIDA,
                    'cantidad' => $solicitud->cantidad,
                    'fecha' => now()->toDateString(),
                ]);

                $fechaPrestamo = now()->toDateString();
                $fechaLimite = now()->addDays($diasPrestamo)->toDateString();

                Prestamo::create([
                    'libro_id' => $solicitud->libro_id,
                    'user_id' => $solicitud->user_id,
                    'solicitud_id' => $solicitud->id,
                    'cantidad' => $solicitud->cantidad,
                    'fecha_prestamo' => $fechaPrestamo,
                    'fecha_limite' => $fechaLimite,
                    'dias_tolerancia' => $diasTolerancia,
                    'tarifa_mora_por_dia' => $tarifaMora,
                ]);

                $solicitud->update(['estado' => 'ATENDIDA', 'nota' => "Préstamo registrado. Límite: {$fechaLimite} (tolerancia {$diasTolerancia} día(s))."]);
            });
        } catch (ValidationException $e) {
            $msg = $e->errors()['solicitud'][0] ?? 'No se pudo atender.';
            return back()->with('error', $msg);
        }

        return back()->with('ok', 'Solicitud atendida: préstamo registrado con fecha límite y control de mora.');
    }

    // Bibliotecario: rechazar manualmente
    public function rechazar(Solicitud $solicitud)
    {
        if ($solicitud->estado !== 'PENDIENTE') {
            return back()->with('error', 'La solicitud ya fue atendida.');
        }
        $solicitud->update(['estado' => 'RECHAZADA', 'nota' => 'Rechazada por el bibliotecario.']);
        return back()->with('ok', 'Solicitud rechazada.');
    }
}
