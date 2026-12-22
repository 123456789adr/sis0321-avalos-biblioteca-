# Sprint 1 - Review / Demo

**Fecha:** 2026-12-11  
**Objetivo:** demostrar corte vertical H1-H4 contra BD real (MySQL).

## Demo (guion)
1. Mostrar BD `bibliohoy` y tablas `libros`/`movimientos` (migraciones).
2. H1: registrar un libro (validacion ISBN unico, minimo NULL permitido).
3. H2: registrar INGRESO (cantidad > 0, fecha valida).
4. H3: intentar SALIDA mayor a disponibilidad -> **rechazo con mensaje claro, sin registro** (RN-02). Luego SALIDA valida.
5. H4: mostrar disponibilidad derivada en listado/panel (coincide con calculo manual / dataset dorado).

## Resultado
- H1-H4: **Cumplidas** (corte vertical BD -> logica -> pantalla).
- Evidencia: migraciones + seed dorado + pantallas de libros/movimientos/panel.

## Feedback / acuerdos
- Mantener el mensaje de rechazo RN-02 explicito (muestra disponible vs solicitado).
- Para Sprint 2: enfocar en umbral/alerta estricta/brecha/panel-resumen (H5-H8) y en la reproducibilidad del demo.
