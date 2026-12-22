<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'BiblioHoy')</title>
  <style>
    :root { --bg:#f6f8fb; --card:#fff; --ink:#1f2937; --muted:#6b7280; --pri:#1d4ed8; --pri2:#1e40af; --ok:#166534; --okbg:#dcfce7; --bad:#991b1b; --badbg:#fee2e2; --warn:#92400e; --warnbg:#fef3c7; --line:#e5e7eb; }
    *{box-sizing:border-box} body{margin:0;font-family:Segoe UI,Arial,sans-serif;background:var(--bg);color:var(--ink);}
    a{color:var(--pri);text-decoration:none} a:hover{text-decoration:underline}
    .top{background:#0f172a;color:#fff;padding:12px 20px;display:flex;align-items:center;gap:18px;flex-wrap:wrap}
    .top .brand{font-weight:700;font-size:18px;margin-right:auto;color:#fff}
    .top a{color:#cbd5e1;font-size:14px} .top a:hover{color:#fff}
    .top .user{font-size:13px;color:#94a3b8}
    .top form{display:inline} .top button.link{background:none;border:none;color:#fca5a5;cursor:pointer;font-size:14px}
    .wrap{max-width:1100px;margin:24px auto;padding:0 16px}
    .card{background:var(--card);border:1px solid var(--line);border-radius:10px;padding:18px;margin-bottom:18px}
    h1{margin:0 0 6px;font-size:22px} h2{margin:0 0 12px;font-size:17px}
    .muted{color:var(--muted);font-size:13px}
    .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin-bottom:18px}
    .kpi{background:var(--card);border:1px solid var(--line);border-radius:10px;padding:16px}
    .kpi .n{font-size:28px;font-weight:700} .kpi .l{font-size:13px;color:var(--muted)}
    .kpi.danger .n{color:var(--bad)} .kpi.ok .n{color:var(--ok)}
    table{width:100%;border-collapse:collapse;font-size:14px}
    th,td{padding:9px 10px;border-bottom:1px solid var(--line);text-align:left;vertical-align:top}
    th{background:#f8fafc;color:#374151;font-size:12px;text-transform:uppercase;letter-spacing:.04em}
    .badge{display:inline-block;padding:2px 9px;border-radius:999px;font-size:12px;font-weight:600}
    .b-ok{background:var(--okbg);color:var(--ok)} .b-bad{background:var(--badbg);color:var(--bad)}
    .b-warn{background:var(--warnbg);color:var(--warn)} .b-mut{background:#f3f4f6;color:#6b7280}
    .btn{display:inline-block;background:var(--pri);color:#fff;padding:8px 14px;border-radius:6px;border:none;cursor:pointer;font-size:14px}
    .btn:hover{background:var(--pri2);text-decoration:none} .btn.sm{padding:5px 10px;font-size:12px}
    .btn.gray{background:#475569} .btn.red{background:#dc2626} .btn.green{background:#16a34a}
    .row{display:flex;gap:10px;flex-wrap:wrap;align-items:end}
    label{display:block;font-size:13px;color:#374151;margin-bottom:4px;font-weight:600}
    input[type=text],input[type=email],input[type=password],input[type=number],input[type=date],select{
      width:100%;padding:9px 10px;border:1px solid #cbd5e1;border-radius:6px;font-size:14px}
    .field{margin-bottom:14px} .field.inline{min-width:180px;flex:1}
    .flash{padding:10px 14px;border-radius:8px;margin-bottom:14px;font-size:14px}
    .flash.ok{background:var(--okbg);color:var(--ok);border:1px solid #86efac}
    .flash.err{background:var(--badbg);color:var(--bad);border:1px solid #fca5a5}
    .errlist{margin:6px 0 0;padding-left:18px}
    .actions{display:flex;gap:6px;flex-wrap:wrap}
    nav.pager{margin-top:12px}
  </style>
</head>
<body>
  @auth
  <div class="top">
    <a class="brand" href="{{ route('dashboard') }}">BiblioHoy</a>
    <a href="{{ route('dashboard') }}">Inicio</a>
    <a href="{{ route('libros.index') }}">Libros</a>
    @if(auth()->user()->role === 'bibliotecario')
      <a href="{{ route('movimientos.index') }}">Movimientos</a>
      <a href="{{ route('solicitudes.pendientes') }}">Solicitudes</a>
      <a href="{{ route('prestamos.index') }}">Préstamos / Moras</a>
    @endif
    @if(auth()->user()->role === 'estudiante')
      <a href="{{ route('solicitudes.index') }}">Solicitar préstamo</a>
      <a href="{{ route('prestamos.mis') }}">Mis préstamos</a>
    @endif
    <span class="user">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
    <form method="POST" action="{{ route('logout') }}">@csrf <button class="link" type="submit">Salir</button></form>
  </div>
  @endauth
  <div class="wrap">
    @if(session('ok')) <div class="flash ok">{{ session('ok') }}</div> @endif
    @if(session('error')) <div class="flash err">{{ session('error') }}</div> @endif
    @if($errors->any())
      <div class="flash err"><strong>Revisa los datos:</strong>
        <ul class="errlist">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
      </div>
    @endif
    @yield('content')
  </div>
</body>
</html>
