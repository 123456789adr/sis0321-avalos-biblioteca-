@extends('layouts.app')
@section('title','Solicitar préstamo - BiblioHoy')
@section('content')
  <h1>Solicitar préstamo de libro</h1>
  <p class="muted" style="margin-bottom:14px">Consulta la disponibilidad y envía tu solicitud. El bibliotecario definirá la fecha límite y los días de tolerancia al atenderla.</p>

  <div class="card">
    <h2>Catálogo de libros</h2>
    <table>
      <thead><tr><th>Libro</th><th>Autor</th><th>Disponibilidad</th><th>Solicitar</th></tr></thead>
      <tbody>
        @foreach($libros as $libro)
          @php $disp = $libro->disponibilidad(); @endphp
          <tr>
            <td><strong>{{ $libro->titulo }}</strong></td>
            <td>{{ $libro->autor }}</td>
            <td>
              @if($disp > 0) <span class="badge b-ok">{{ $disp }} disponible(s)</span>
              @else <span class="badge b-bad">No disponible</span> @endif
            </td>
            <td>
              <form method="POST" action="{{ route('solicitudes.store') }}" class="actions">
                @csrf
                <input type="hidden" name="libro_id" value="{{ $libro->id }}">
                <input type="number" name="cantidad" value="1" min="1" style="width:70px;padding:5px">
                <button class="btn sm" type="submit">Solicitar</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="card">
    <h2>Mis solicitudes</h2>
    @if($misSolicitudes->isEmpty())
      <p class="muted">No has realizado solicitudes.</p>
    @else
      <table>
        <thead><tr><th>Fecha</th><th>Libro</th><th>Cant.</th><th>Estado</th><th>Nota</th></tr></thead>
        <tbody>
          @foreach($misSolicitudes as $s)
            <tr>
              <td>{{ $s->created_at->format('Y-m-d H:i') }}</td>
              <td>{{ $s->libro->titulo }}</td>
              <td>{{ $s->cantidad }}</td>
              <td>
                @if($s->estado === 'PENDIENTE') <span class="badge b-warn">PENDIENTE</span>
                @elseif($s->estado === 'ATENDIDA') <span class="badge b-ok">ATENDIDA</span>
                @else <span class="badge b-bad">RECHAZADA</span> @endif
              </td>
              <td class="muted">{{ $s->nota }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @endif
  </div>
@endsection
