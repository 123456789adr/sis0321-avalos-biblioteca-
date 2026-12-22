@extends('layouts.app')
@section('title','Movimientos - BiblioHoy')
@section('content')
  <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:14px;flex-wrap:wrap">
    <div>
      <h1>Movimientos</h1>
      <p class="muted">Registro de ingresos y salidas/préstamos de ejemplares.</p>
    </div>
    <div class="actions">
      <a class="btn green" href="{{ route('movimientos.create', ['tipo' => 'INGRESO']) }}">+ Registrar ingreso</a>
      <a class="btn" href="{{ route('movimientos.create', ['tipo' => 'SALIDA']) }}">+ Registrar salida</a>
    </div>
  </div>

  <div class="card">
    <table>
      <thead><tr><th>Fecha</th><th>Libro</th><th>Tipo</th><th>Cantidad</th><th>Registrado</th></tr></thead>
      <tbody>
        @forelse($movimientos as $m)
          <tr>
            <td>{{ $m->fecha->format('Y-m-d') }}</td>
            <td>{{ $m->libro->titulo }}</td>
            <td>
              @if($m->tipo === 'INGRESO') <span class="badge b-ok">INGRESO</span>
              @else <span class="badge b-warn">SALIDA</span> @endif
            </td>
            <td>{{ $m->cantidad }}</td>
            <td class="muted">{{ $m->created_at->format('Y-m-d H:i') }}</td>
          </tr>
        @empty
          <tr><td colspan="5" class="muted">No hay movimientos.</td></tr>
        @endforelse
      </tbody>
    </table>
    <div style="margin-top:12px">{{ $movimientos->links() }}</div>
  </div>
@endsection
