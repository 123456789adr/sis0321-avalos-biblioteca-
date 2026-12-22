@extends('layouts.app')
@section('title','Solicitudes pendientes - BiblioHoy')
@section('content')
  <h1>Solicitudes de préstamo</h1>
  <p class="muted" style="margin-bottom:14px">Al atender una solicitud se registra la salida y se crea el préstamo con fecha límite y días de tolerancia. Si no hay disponibilidad suficiente, se rechaza automáticamente.</p>

  <div class="card">
    <table>
      <thead><tr><th>Fecha</th><th>Estudiante</th><th>Libro</th><th>Cant.</th><th>Disp. actual</th><th>Estado</th><th>Nota</th><th>Atender / Rechazar</th></tr></thead>
      <tbody>
        @forelse($solicitudes as $s)
          @php $disp = $s->libro->disponibilidad(); @endphp
          <tr>
            <td>{{ $s->created_at->format('Y-m-d H:i') }}</td>
            <td>{{ $s->estudiante->name }}</td>
            <td>{{ $s->libro->titulo }}</td>
            <td>{{ $s->cantidad }}</td>
            <td>{{ $disp }}</td>
            <td>
              @if($s->estado === 'PENDIENTE') <span class="badge b-warn">PENDIENTE</span>
              @elseif($s->estado === 'ATENDIDA') <span class="badge b-ok">ATENDIDA</span>
              @else <span class="badge b-bad">RECHAZADA</span> @endif
            </td>
            <td class="muted">{{ $s->nota }}</td>
            <td>
              @if($s->estado === 'PENDIENTE')
                <form method="POST" action="{{ route('solicitudes.atender', $s) }}" style="display:flex;gap:6px;flex-wrap:wrap;align-items:end">
                  @csrf
                  <div>
                    <label style="font-size:11px">Días préstamo</label>
                    <input type="number" name="dias_prestamo" value="3" min="1" style="width:70px;padding:5px">
                  </div>
                  <div>
                    <label style="font-size:11px">Tolerancia (días)</label>
                    <input type="number" name="dias_tolerancia" value="2" min="0" style="width:70px;padding:5px">
                  </div>
                  <div>
                    <label style="font-size:11px">Mora/día (Bs)</label>
                    <input type="number" step="0.5" name="tarifa_mora_por_dia" value="1.00" min="0" style="width:80px;padding:5px">
                  </div>
                  <button class="btn sm green" type="submit">Atender</button>
                </form>
                <form method="POST" action="{{ route('solicitudes.rechazar', $s) }}" style="margin-top:6px">@csrf <button class="btn sm red" type="submit">Rechazar</button></form>
              @else
                <span class="muted">—</span>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="8" class="muted">No hay solicitudes.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection
