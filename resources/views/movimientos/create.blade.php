@extends('layouts.app')
@section('title','Registrar movimiento - BiblioHoy')
@section('content')
  <h1>Registrar {{ $tipo === 'SALIDA' ? 'salida / préstamo' : 'ingreso' }}</h1>
  <p class="muted" style="margin-bottom:14px">
    @if($tipo === 'SALIDA')
      Si la disponibilidad es insuficiente, el sistema rechazará el registro.
    @else
      Registra la entrada de ejemplares al inventario.
    @endif
  </p>
  <div class="card" style="max-width:640px">
    <form method="POST" action="{{ route('movimientos.store') }}">
      @csrf
      <div class="field">
        <label for="libro_id">Libro *</label>
        <select id="libro_id" name="libro_id" required>
          <option value="">-- Selecciona --</option>
          @foreach($libros as $libro)
            <option value="{{ $libro->id }}" @selected(old('libro_id', $libro_id) == $libro->id)>
              {{ $libro->titulo }} (disponibles: {{ $libro->disponibilidad() }})
            </option>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label for="tipo">Tipo *</label>
        <select id="tipo" name="tipo" required>
          <option value="INGRESO" @selected(old('tipo', $tipo) === 'INGRESO')>INGRESO</option>
          <option value="SALIDA" @selected(old('tipo', $tipo) === 'SALIDA')>SALIDA (préstamo)</option>
        </select>
      </div>
      <div class="field">
        <label for="cantidad">Cantidad *</label>
        <input type="number" id="cantidad" name="cantidad" min="1" value="{{ old('cantidad', 1) }}" required>
      </div>
      <div class="field">
        <label for="fecha">Fecha *</label>
        <input type="date" id="fecha" name="fecha" value="{{ old('fecha', now()->toDateString()) }}" required>
      </div>
      <div class="actions">
        <button class="btn" type="submit">Registrar movimiento</button>
        <a class="btn gray" href="{{ route('movimientos.index') }}">Cancelar</a>
      </div>
    </form>
  </div>
@endsection
