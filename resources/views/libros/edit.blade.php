@extends('layouts.app')
@section('title','Editar libro - BiblioHoy')
@section('content')
  <h1>Editar libro / configurar mínimo</h1>
  <p class="muted" style="margin-bottom:14px">Puedes actualizar los datos y definir el mínimo disponible. Si dejas el mínimo vacío, el libro no generará alerta.</p>
  <div class="card" style="max-width:640px">
    <div class="flash ok" style="margin-bottom:14px">
      Disponibilidad actual: <strong>{{ $libro->disponibilidad() }}</strong> &nbsp;|&nbsp; Estado: <strong>{{ $libro->estadoReposicion() }}</strong>
    </div>
    <form method="POST" action="{{ route('libros.update', $libro) }}">
      @csrf @method('PUT')
      <div class="field">
        <label for="titulo">Título *</label>
        <input type="text" id="titulo" name="titulo" value="{{ old('titulo', $libro->titulo) }}" required>
      </div>
      <div class="field">
        <label for="autor">Autor *</label>
        <input type="text" id="autor" name="autor" value="{{ old('autor', $libro->autor) }}" required>
      </div>
      <div class="field">
        <label for="isbn">ISBN</label>
        <input type="text" id="isbn" name="isbn" value="{{ old('isbn', $libro->isbn) }}">
      </div>
      <div class="field">
        <label for="minimo_disponible">Mínimo disponible (vacío = sin umbral)</label>
        <input type="number" id="minimo_disponible" name="minimo_disponible" min="0"
               value="{{ old('minimo_disponible', $libro->minimo_disponible) }}" placeholder="Vacío = sin umbral">
      </div>
      <div class="actions">
        <button class="btn" type="submit">Guardar cambios</button>
        <a class="btn gray" href="{{ route('libros.index') }}">Cancelar</a>
      </div>
    </form>
  </div>
@endsection
