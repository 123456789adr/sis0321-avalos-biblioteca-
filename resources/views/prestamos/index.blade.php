@extends('layouts.app')
@section('title','Préstamos y moras - BiblioHoy')
@section('content')
  <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:14px;flex-wrap:wrap">
    <div>
      <h1>Préstamos y control de mora</h1>
      <p class="muted">Control de fechas límite, días de tolerancia, retrasos y mora.</p>
    </div>
  </div>

  <div class="grid">
    <div class="kpi"><div class="n">{{ $resumen['activos'] }}</div><div class="l">Préstamos activos</div></div>
    <div class="kpi {{ $resumen['por_vencer'] > 0 ? 'danger' : '' }}"><div class="n">{{ $resumen['por_vencer'] }}</div><div class="l">Por vencer (hoy/mañana)</div></div>
    <div class="kpi {{ $resumen['en_tolerancia'] > 0 ? 'danger' : '' }}"><div class="n">{{ $resumen['en_tolerancia'] }}</div><div class="l">En tolerancia</div></div>
    <div class="kpi {{ $resumen['en_mora'] > 0 ? 'danger' : 'ok' }}"><div class="n">{{ $resumen['en_mora'] }}</div><div class="l">En mora</div></div>
    <div class="kpi {{ (float)$resumen['mora_total'] > 0 ? 'danger' : 'ok' }}"><div class="n">Bs {{ $resumen['mora_total'] }}</div><div class="l">Mora total acumulada</div></div>
  </div>

  <div class="card">
    <h2>Alertas de préstamos</h2>
    @if($porVencer->isEmpty() && $enMora->isEmpty())
      <p class="flash ok" style="margin:0">No hay préstamos por vencer ni en mora.</p>
    @else
      <table>
        <thead><tr><th>Estudiante</th><th>Libro</th><th>Fecha límite</th><th>Tolerancia</th><th>Estado</th><th>Días mora</th><th>Mora</th></tr></thead>
        <tbody>
          @foreach($enMora as $p)
            <tr>
              <td>{{ $p->estudiante->name }}</td>
              <td>{{ $p->libro->titulo }}</td>
              <td>{{ $p->fecha_limite->format('Y-m-d') }}</td>
              <td>{{ $p->dias_tolerancia }} día(s)</td>
              <td><span class="badge b-bad">EN MORA</span></td>
              <td>{{ $p->diasMora() }}</td>
              <td>Bs {{ $p->montoMora() }}</td>
            </tr>
          @endforeach
          @foreach($porVencer as $p)
            <tr>
              <td>{{ $p->estudiante->name }}</td>
              <td>{{ $p->libro->titulo }}</td>
              <td>{{ $p->fecha_limite->format('Y-m-d') }}</td>
              <td>{{ $p->dias_tolerancia }} día(s)</td>
              <td><span class="badge b-warn">POR VENCER</span></td>
              <td>0</td>
              <td>Bs 0.00</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @endif
  </div>

  <div class="card">
    <h2>Todos los préstamos</h2>
    <table>
      <thead>
        <tr>
          <th>Estudiante</th><th>Libro</th><th>Cant.</th><th>Préstamo</th><th>Límite</th><th>Tolerancia</th>
          <th>Devolución</th><th>Estado</th><th>Retraso</th><th>Mora</th><th>Acción</th>
        </tr>
      </thead>
      <tbody>
        @forelse($prestamos as $p)
          @php $estado = $p->estadoReal(); @endphp
          <tr>
            <td>{{ $p->estudiante->name }}</td>
            <td>{{ $p->libro->titulo }}</td>
            <td>{{ $p->cantidad }}</td>
            <td>{{ $p->fecha_prestamo->format('Y-m-d') }}</td>
            <td>{{ $p->fecha_limite->format('Y-m-d') }}</td>
            <td>{{ $p->dias_tolerancia }} día(s)</td>
            <td>{{ $p->fecha_devolucion ? $p->fecha_devolucion->format('Y-m-d') : '-' }}</td>
            <td>
              @if($estado === 'DEVUELTO') <span class="badge b-ok">DEVUELTO</span>
              @elseif($estado === 'EN_MORA') <span class="badge b-bad">EN MORA</span>
              @elseif($estado === 'EN_TOLERANCIA') <span class="badge b-warn">EN TOLERANCIA</span>
              @elseif($estado === 'POR_VENCER') <span class="badge b-warn">POR VENCER</span>
              @else <span class="badge b-ok">ACTIVO</span> @endif
            </td>
            <td>{{ $p->diasRetraso() }} día(s)</td>
            <td>Bs {{ $p->montoMora() }}</td>
            <td>
              @if(!$p->fecha_devolucion)
                <form method="POST" action="{{ route('prestamos.devolver', $p) }}" class="actions">
                  @csrf
                  <input type="number" step="0.01" min="0" name="mora_pagada" placeholder="Mora pagada" style="width:110px;padding:5px">
                  <button class="btn sm green" type="submit">Registrar devolución</button>
                </form>
              @else
                <span class="muted">Pagado: Bs {{ number_format($p->mora_pagada,2) }}</span>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="11" class="muted">No hay préstamos registrados.</td></tr>
        @endforelse
      </tbody>
    </table>
    <div style="margin-top:12px">{{ $prestamos->links() }}</div>
  </div>
@endsection
