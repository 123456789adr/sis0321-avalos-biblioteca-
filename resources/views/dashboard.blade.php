@extends('layouts.app')
@section('title','Panel - BiblioHoy')
@section('content')

  <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap;margin-bottom:10px">
    <div>
      <h1>Panel principal</h1>
      <p class="muted" style="margin:0">Bienvenido, <strong>{{ auth()->user()->name }}</strong>.
        @if(auth()->user()->role === 'bibliotecario')
          Aquí gestionas libros, préstamos, moras y solicitudes.
        @elseif(auth()->user()->role === 'direccion')
          Aquí revisas alertas y el resumen para decidir reposiciones.
        @else
          Aquí puedes consultar disponibilidad, solicitar préstamos y ver tus moras.
        @endif
      </p>
    </div>
    <span class="badge b-mut" style="font-size:13px;padding:6px 12px">Rol: {{ auth()->user()->role }}</span>
  </div>

  {{-- ===================== ESTUDIANTE ===================== --}}
  @if(auth()->user()->role === 'estudiante')

    <div class="grid">
      <div class="kpi"><div class="n">{{ $libros->count() }}</div><div class="l">Libros en catálogo</div></div>
      <div class="kpi ok"><div class="n">{{ $libros->where('disponibilidad', '>', 0)->count() }}</div><div class="l">Libros con disponibilidad</div></div>
      <div class="kpi {{ $misPrestamos->filter(fn($p)=>$p->estadoReal()==='EN_MORA')->count() > 0 ? 'danger' : '' }}">
        <div class="n">{{ $misPrestamos->filter(fn($p)=>$p->estadoReal()==='EN_MORA')->count() }}</div>
        <div class="l">Mis préstamos en mora</div>
      </div>
      <div class="kpi"><div class="n">{{ $misSolicitudes->where('estado','PENDIENTE')->count() }}</div><div class="l">Solicitudes pendientes</div></div>
    </div>

    <div class="card">
      <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:10px">
        <h2 style="margin:0">Mis préstamos activos</h2>
        <a class="btn sm" href="{{ route('prestamos.mis') }}">Ver todos mis préstamos</a>
      </div>
      @if($misPrestamos->isEmpty())
        <p class="muted">No tienes préstamos activos.</p>
      @else
        <table>
          <thead><tr><th>Libro</th><th>Fecha límite</th><th>Tolerancia</th><th>Estado</th><th>Retraso</th><th>Mora</th></tr></thead>
          <tbody>
            @foreach($misPrestamos as $p)
              @php $estado = $p->estadoReal(); @endphp
              <tr>
                <td><strong>{{ $p->libro->titulo }}</strong></td>
                <td>{{ $p->fecha_limite->format('Y-m-d') }}</td>
                <td>{{ $p->dias_tolerancia }} día(s)</td>
                <td>
                  @if($estado === 'EN_MORA') <span class="badge b-bad">EN MORA</span>
                  @elseif($estado === 'EN_TOLERANCIA') <span class="badge b-warn">EN TOLERANCIA</span>
                  @elseif($estado === 'POR_VENCER') <span class="badge b-warn">POR VENCER</span>
                  @else <span class="badge b-ok">ACTIVO</span> @endif
                </td>
                <td>{{ $p->diasRetraso() }} día(s)</td>
                <td>Bs {{ $p->montoMora() }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @endif
    </div>

    <div class="card">
      <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:10px">
        <h2 style="margin:0">Consultar disponibilidad de libros</h2>
        <a class="btn sm" href="{{ route('solicitudes.index') }}">Ir a solicitar préstamo</a>
      </div>
      <table>
        <thead><tr><th>Libro</th><th>Autor</th><th>Disponibilidad</th><th>Acción</th></tr></thead>
        <tbody>
          @foreach($libros as $l)
            <tr>
              <td><strong>{{ $l->titulo }}</strong></td>
              <td>{{ $l->autor }}</td>
              <td>
                @if($l->disponibilidad > 0) <span class="badge b-ok">{{ $l->disponibilidad }} disponible(s)</span>
                @else <span class="badge b-bad">No disponible</span> @endif
              </td>
              <td>
                <form method="POST" action="{{ route('solicitudes.store') }}" class="actions">
                  @csrf
                  <input type="hidden" name="libro_id" value="{{ $l->id }}">
                  <input type="number" name="cantidad" value="1" min="1" style="width:70px;padding:5px">
                  <button class="btn sm" type="submit">Solicitar</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

  {{-- ===================== BIBLIOTECARIO ===================== --}}
  @elseif(auth()->user()->role === 'bibliotecario')

    <p class="muted" style="margin-bottom:18px">
      <strong>Pregunta DSS:</strong> ¿Qué libros necesita revisar HOY el bibliotecario para decidir si reponer o adquirir más ejemplares?
    </p>

    <div class="grid">
      <div class="kpi {{ $resumen->libros_en_alerta > 0 ? 'danger' : 'ok' }}"><div class="n">{{ $resumen->libros_en_alerta }}</div><div class="l">Libros en alerta</div></div>
      <div class="kpi {{ $resumen->brecha_total > 0 ? 'danger' : 'ok' }}"><div class="n">{{ $resumen->brecha_total }}</div><div class="l">Brecha total</div></div>
      <div class="kpi {{ ($resumenPrestamos->en_mora ?? 0) > 0 ? 'danger' : 'ok' }}"><div class="n">{{ $resumenPrestamos->en_mora ?? 0 }}</div><div class="l">Préstamos en mora</div></div>
      <div class="kpi {{ ($resumenPrestamos->por_vencer ?? 0) > 0 ? 'danger' : '' }}"><div class="n">{{ $resumenPrestamos->por_vencer ?? 0 }}</div><div class="l">Por vencer / tolerancia</div></div>
      <div class="kpi {{ (float)($resumenPrestamos->mora_total ?? 0) > 0 ? 'danger' : 'ok' }}"><div class="n">Bs {{ $resumenPrestamos->mora_total ?? '0.00' }}</div><div class="l">Mora total acumulada</div></div>
    </div>

    <div class="card">
      <h2>Alertas de préstamos (mora y por vencer)</h2>
      @if($prestamosMora->isEmpty() && $prestamosPorVencer->isEmpty() && $prestamosEnTolerancia->isEmpty())
        <p class="flash ok" style="margin:0">No hay préstamos en mora ni por vencer.</p>
      @else
        <table>
          <thead><tr><th>Estudiante</th><th>Libro</th><th>Fecha límite</th><th>Tolerancia</th><th>Estado</th><th>Días retraso</th><th>Mora</th></tr></thead>
          <tbody>
            @foreach($prestamosMora as $p)
              <tr>
                <td>{{ $p->estudiante->name }}</td>
                <td>{{ $p->libro->titulo }}</td>
                <td>{{ $p->fecha_limite->format('Y-m-d') }}</td>
                <td>{{ $p->dias_tolerancia }} día(s)</td>
                <td><span class="badge b-bad">EN MORA</span></td>
                <td>{{ $p->diasRetraso() }}</td>
                <td>Bs {{ $p->montoMora() }}</td>
              </tr>
            @endforeach
            @foreach($prestamosEnTolerancia as $p)
              <tr>
                <td>{{ $p->estudiante->name }}</td>
                <td>{{ $p->libro->titulo }}</td>
                <td>{{ $p->fecha_limite->format('Y-m-d') }}</td>
                <td>{{ $p->dias_tolerancia }} día(s)</td>
                <td><span class="badge b-warn">EN TOLERANCIA</span></td>
                <td>{{ $p->diasRetraso() }}</td>
                <td>Bs 0.00</td>
              </tr>
            @endforeach
            @foreach($prestamosPorVencer as $p)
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
        <p style="margin-top:10px"><a href="{{ route('prestamos.index') }}">Ver todos los préstamos &rarr;</a></p>
      @endif
    </div>

    <div class="card">
      <h2>Solicitudes pendientes de estudiantes</h2>
      @if($solicitudesPendientes->isEmpty())
        <p class="muted">No hay solicitudes pendientes.</p>
      @else
        <table>
          <thead><tr><th>Fecha</th><th>Estudiante</th><th>Libro</th><th>Cant.</th><th>Disp.</th><th>Acción</th></tr></thead>
          <tbody>
            @foreach($solicitudesPendientes as $s)
              <tr>
                <td>{{ $s->created_at->format('Y-m-d H:i') }}</td>
                <td>{{ $s->estudiante->name }}</td>
                <td>{{ $s->libro->titulo }}</td>
                <td>{{ $s->cantidad }}</td>
                <td>{{ $s->libro->disponibilidad() }}</td>
                <td class="actions">
                  <a class="btn sm" href="{{ route('solicitudes.pendientes') }}">Atender</a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @endif
    </div>

    <div class="card">
      <h2>Alertas de reposición (stock)</h2>
      @if($enAlerta->isEmpty())
        <p class="flash ok" style="margin:0">No hay libros en alerta. Operación normal.</p>
      @else
        <table>
          <thead><tr><th>Libro</th><th>Disp.</th><th>Mínimo</th><th>Brecha</th><th>Acción sugerida</th></tr></thead>
          <tbody>
          @foreach($enAlerta as $l)
            <tr>
              <td><strong>{{ $l->titulo }}</strong></td>
              <td>{{ $l->disponibilidad }}</td>
              <td>{{ $l->minimo }}</td>
              <td><span class="badge b-bad">{{ $l->brecha }}</span></td>
              <td>Reponer/adquirir {{ $l->brecha }} ejemplar(es)</td>
            </tr>
          @endforeach
          </tbody>
        </table>
      @endif
    </div>

  {{-- ===================== DIRECCION ===================== --}}
  @elseif(auth()->user()->role === 'direccion')

    <p class="muted" style="margin-bottom:18px">
      <strong>Pregunta DSS:</strong> ¿Qué libros necesita revisar HOY el bibliotecario para decidir si reponer o adquirir más ejemplares?
    </p>

    <div class="grid">
      <div class="kpi {{ $resumen->libros_en_alerta > 0 ? 'danger' : 'ok' }}"><div class="n">{{ $resumen->libros_en_alerta }}</div><div class="l">Libros en alerta</div></div>
      <div class="kpi {{ $resumen->brecha_total > 0 ? 'danger' : 'ok' }}"><div class="n">{{ $resumen->brecha_total }}</div><div class="l">Brecha total</div></div>
      <div class="kpi {{ ($resumenPrestamos->en_mora ?? 0) > 0 ? 'danger' : 'ok' }}"><div class="n">{{ $resumenPrestamos->en_mora ?? 0 }}</div><div class="l">Préstamos en mora</div></div>
      <div class="kpi {{ (float)($resumenPrestamos->mora_total ?? 0) > 0 ? 'danger' : 'ok' }}"><div class="n">Bs {{ $resumenPrestamos->mora_total ?? '0.00' }}</div><div class="l">Mora total acumulada</div></div>
    </div>

    <div class="card">
      <h2>Libros que requieren reposición</h2>
      @if($enAlerta->isEmpty())
        <p class="flash ok" style="margin:0">No hay libros en alerta. No se requiere compra por ahora.</p>
      @else
        <table>
          <thead><tr><th>Libro</th><th>Disponibilidad</th><th>Mínimo</th><th>Brecha</th><th>Decisión sugerida</th></tr></thead>
          <tbody>
          @foreach($enAlerta as $l)
            <tr>
              <td><strong>{{ $l->titulo }}</strong><div class="muted">{{ $l->autor }}</div></td>
              <td>{{ $l->disponibilidad }}</td>
              <td>{{ $l->minimo }}</td>
              <td><span class="badge b-bad">{{ $l->brecha }}</span></td>
              <td>Adquirir/reponer {{ $l->brecha }} ejemplar(es)</td>
            </tr>
          @endforeach
          </tbody>
        </table>
      @endif
    </div>

    <div class="card">
      <h2>Resumen de moras (seguimiento)</h2>
      @if($prestamosMora->isEmpty())
        <p class="muted">No hay préstamos en mora actualmente.</p>
      @else
        <table>
          <thead><tr><th>Estudiante</th><th>Libro</th><th>Fecha límite</th><th>Días retraso</th><th>Mora</th></tr></thead>
          <tbody>
            @foreach($prestamosMora as $p)
              <tr>
                <td>{{ $p->estudiante->name }}</td>
                <td>{{ $p->libro->titulo }}</td>
                <td>{{ $p->fecha_limite->format('Y-m-d') }}</td>
                <td>{{ $p->diasRetraso() }}</td>
                <td>Bs {{ $p->montoMora() }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @endif
    </div>

  @endif

@endsection
