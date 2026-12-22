# Bitacora Scrum (personal)

Registro por sesion. Rol SM: identificar impedimentos y accion. Rol Dev: tarea ejecutada y evidencia.

| Fecha | Sesion | Rol activo | Tarea / avance | Impedimento | Accion / evidencia (commit) |
|---|---:|---|---|---|---|
| 2026-12-07 | 1 | SM/Dev | Setup Laravel + MySQL + migraciones base | Configuracion MySQL local | .env + migrate |
| 2026-12-08 | 2 | Dev | H1 maestro Libro (form + validacion) | ISBN duplicado (prueba) | Validacion unique |
| 2026-12-09 | 3 | Dev | H2 INGRESO + RN-03 | Fechas/cantidades invalidas | Reglas de validacion |
| 2026-12-10 | 4 | Dev | H3 SALIDA con transaccion + rechazo RN-02 | Riesgo de sobreventa | lockForUpdate + mensaje claro |
| 2026-12-11 | 5 | Dev/SM | H4 disponibilidad derivada + seed dorado + review S1 | Verificar RN-01 (sin campo almacenado) | Calculo en modelo/vista |
| 2026-12-12 | 6 | Dev | H5 configurar minimo (NULL permitido) | Confusion NULL vs 0 | Normalizacion a NULL (RN-05) |
| 2026-12-15 | 7 | Dev | H6 alerta estricta + brecha | Igualdad generaria falso positivo | Comparacion estricta `<` (RN-04) |
| 2026-12-18 | 8 | Dev | H7 panel ordenado + H8 resumen | Orden/total inconsistentes | sortByDesc + sum brecha |
| 2026-12-20 | 9 | PO/Dev | Verificacion dataset dorado y recorte alcance | Tiempo limitado | Congelar alcance al nucleo SUA |
| 2026-12-22 | 10 | SM/Dev | Documentacion final + review/retro S2 | Completar evidencias de entrega | README + docs/scrum + db |

## Observacion de revision (revisor cruzado)
- Revisor (par): ____________________  Fecha: ____/____/2026
- Observacion: _______________________________________________________
- Resultado: [ ] Conforme  [ ] Requiere correccion
