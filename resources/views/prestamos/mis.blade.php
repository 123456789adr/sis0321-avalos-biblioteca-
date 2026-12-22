@extends('layouts.app')
@section('title','Mis préstamos - BiblioHoy')
@section('content')
  <h1>Mis préstamos</h1>
  <p class="muted" style="margin-bottom:14px">Revisa tus fechas límite, días de tolerancia y posibles moras.</p>

  <div class="card">
    <table>
      <thead>
        <tr><th>Libro</th><th>Cant.</th><th>Fecha préstamo</th><th>Fecha límite</th><th>Tolerancia</th><th>Estado</th><th>Retraso</th><th>Mora</th></tr>
      </thead>
      <tbody>
        @forelse($prestamos as $p)
          @php $estado = $p->estadoReal(); @endphp
          <tr>
            <td><strong>{{ $p->libro->titulo }}</strong></td>
            <td>{{ $p->cantidad }}</td>
            <td>{{ $p->fecha_prestamo->format('Y-m-d') }}</td>
            <td>{{ $p->fecha_limite->format('Y-m-d') }}</td>
            <td>{{ $p->dias_tolerancia }} día(s)</td>
            <td>
              @if($estado === 'DEVUELTO') <span class="badge b-ok">DEVUELTO</span>
              @elseif($estado === 'EN_MORA') <span class="badge b-bad">EN MORA</span>
              @elseif($estado === 'EN_TOLERANCIA') <span class="badge b-warn">EN TOLERANCIA</span>
              @elseif($estado === 'POR_VENCER') <span class="badge b-warn">POR VENCER</span>
              @else <span class="badge b-ok">ACTIVO</span> @endif
            </td>
            <td>{{ $p->diasRetraso() }} día(s)</td>
            <td>Bs {{ $p->montoMora() }}</td>
          </tr>
        @empty
          <tr><td colspan="8" class="muted">No tienes préstamos.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection
