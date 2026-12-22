@extends('layouts.app')
@section('title','Registrar libro - BiblioHoy')
@section('content')
  <h1>Registrar libro</h1>
  <p class="muted" style="margin-bottom:14px">Completa los datos del libro. El mínimo disponible es opcional (puedes configurarlo después).</p>
  <div class="card" style="max-width:640px">
    <form method="POST" action="{{ route('libros.store') }}">
      @csrf
      <div class="field">
        <label for="titulo">Título *</label>
        <input type="text" id="titulo" name="titulo" value="{{ old('titulo') }}" required>
      </div>
      <div class="field">
        <label for="autor">Autor *</label>
        <input type="text" id="autor" name="autor" value="{{ old('autor') }}" required>
      </div>
      <div class="field">
        <label for="isbn">ISBN</label>
        <input type="text" id="isbn" name="isbn" value="{{ old('isbn') }}">
      </div>
      <div class="field">
        <label for="minimo_disponible">Mínimo disponible (opcional)</label>
        <input type="number" id="minimo_disponible" name="minimo_disponible" min="0" value="{{ old('minimo_disponible') }}" placeholder="Dejar vacío si aún no se define">
      </div>
      <div class="actions">
        <button class="btn" type="submit">Guardar libro</button>
        <a class="btn gray" href="{{ route('libros.index') }}">Cancelar</a>
      </div>
    </form>
  </div>
@endsection
