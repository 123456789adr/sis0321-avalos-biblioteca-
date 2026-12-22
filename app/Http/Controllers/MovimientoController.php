<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use App\Models\Movimiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MovimientoController extends Controller
{
    public function index()
    {
        $movimientos = Movimiento::with('libro')->latest('fecha')->latest('id')->paginate(20);
        return view('movimientos.index', compact('movimientos'));
    }

    public function create(Request $request)
    {
        $libros = Libro::orderBy('titulo')->get();
        $tipo = $request->query('tipo', 'INGRESO');
        $libro_id = $request->query('libro_id');
        return view('movimientos.create', compact('libros', 'tipo', 'libro_id'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'libro_id' => ['required', 'exists:libros,id'],
            'tipo' => ['required', 'in:INGRESO,SALIDA'],
            'cantidad' => ['required', 'integer', 'min:1'], // RN-03
            'fecha' => ['required', 'date', 'before_or_equal:today'], // RN-03
        ]);

        try {
            DB::transaction(function () use ($data) {
                // Bloqueo de fila para evitar carrera (consistente con secuencia RN-02)
                $libro = Libro::where('id', $data['libro_id'])->lockForUpdate()->firstOrFail();
                $disponibilidad = $libro->disponibilidad();

                if ($data['tipo'] === Movimiento::TIPO_SALIDA && $disponibilidad < (int) $data['cantidad']) {
                    // RN-02: rechazo obligatorio, no se registra nada
                    throw ValidationException::withMessages([
                        'cantidad' => "Disponibilidad insuficiente (disponible: {$disponibilidad}, solicitado: {$data['cantidad']}). No se registró la salida (RN-02).",
                    ]);
                }

                Movimiento::create($data);
            });
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        $msg = $data['tipo'] === 'INGRESO' ? 'Ingreso registrado correctamente.' : 'Salida/préstamo registrada correctamente.';
        return redirect()->route('movimientos.index')->with('ok', $msg);
    }
}
