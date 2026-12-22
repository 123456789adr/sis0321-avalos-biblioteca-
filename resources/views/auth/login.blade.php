@extends('layouts.app')
@section('title','Ingresar - BiblioHoy')
@section('content')
<div style="max-width:420px;margin:50px auto">
  <div class="card">
    <h1>BiblioHoy</h1>
    <p class="muted" style="margin-bottom:18px">Sistema de disponibilidad y reposición de biblioteca (SIS-0321)</p>
    <form method="POST" action="{{ route('login.post') }}">
      @csrf
      <div class="field">
        <label for="email">Correo</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
      </div>
      <div class="field">
        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" required>
      </div>
      <div class="field" style="display:flex;gap:8px;align-items:center">
        <input type="checkbox" id="remember" name="remember" value="1" style="width:auto">
        <label for="remember" style="margin:0;font-weight:400">Recordarme</label>
      </div>
      <button class="btn" type="submit" style="width:100%">Ingresar</button>
    </form>
    <div class="muted" style="margin-top:16px;line-height:1.7">
      <strong>Usuarios demo:</strong><br>
      bibliotecario@bibliohoy.test / password<br>
      direccion@bibliohoy.test / password<br>
      estudiante@bibliohoy.test / password
    </div>
  </div>
</div>
@endsection
