@extends('layouts.app')
@section('title','Libros - BiblioHoy')
@section('content')
  <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:14px;flex-wrap:wrap">
    <div>
      <h1>Libros</h1>
      <p class="muted">Consulta el catálogo y la disponibilidad actual de cada libro.</p>
    </div>
    @if(auth()->user()->role === 'bibliotecario')
      <a class="btn" href="{{ route('libros.create') }}">+ Registrar libro</a>
    @endif
  </div>

  <div class="card">
    <table>
      <thead>
        <tr><th>Título</th><th>Autor</th><th>ISBN</th><th>Disponibles</th><th>Mínimo</th><th>Estado</th><th>Acciones</th></tr>
      </thead>
      <tbody>
        @forelse($libros as $libro)
          @php $disp = $libro->disponibilidad(); $min = $libro->minimo_disponible; @endphp
          <tr>
            <td><strong>{{ $libro->titulo }}</strong></td>
            <td>{{ $libro->autor }}</td>
            <td class="muted">{{ $libro->isbn ?? '-' }}</td>
            <td>{{ $disp }}</td>
            <td>{{ $min ?? 'Sin definir' }}</td>
            <td>
              @if($min === null) <span class="badge b-mut">Sin umbral</span>
              @elseif($disp < $min) <span class="badge b-bad">Bajo mínimo</span>
              @else <span class="badge b-ok">En nivel</span> @endif
            </td>
            <td class="actions">
              @if(auth()->user()->role === 'bibliotecario')
                <a class="btn sm gray" href="{{ route('libros.edit', $libro) }}">Editar / Mínimo</a>
                <a class="btn sm green" href="{{ route('movimientos.create', ['tipo' => 'INGRESO', 'libro_id' => $libro->id]) }}">+ Ingreso</a>
                <a class="btn sm" href="{{ route('movimientos.create', ['tipo' => 'SALIDA', 'libro_id' => $libro->id]) }}">Registrar salida</a>
              @endif
              @if(auth()->user()->role === 'estudiante')
                <form method="POST" action="{{ route('solicitudes.store') }}" class="actions">
                  @csrf
                  <input type="hidden" name="libro_id" value="{{ $libro->id }}">
                  <input type="number" name="cantidad" value="1" min="1" style="width:70px;padding:5px">
                  <button class="btn sm" type="submit">Solicitar préstamo</button>
                </form>
              @endif
              @if(auth()->user()->role === 'direccion')
                <span class="muted">Solo consulta</span>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="muted">No hay libros registrados.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection
