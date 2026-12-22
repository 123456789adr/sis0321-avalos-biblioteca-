# Sprint 1 - Backlog (H1-H4) | Corte vertical

**Meta del sprint:** entregar el corte vertical funcional contra BD real (maestro + eventos + rechazo + saldo derivado).  
**Duracion:** 07/12 - 11/12/2026  
**Capacidad (horas reales x 0.65):** ~10 h disponibles => 6.5 h comprometidas.

## Tareas (<= 4 h)

| ID | Historia | Tarea | Est. (h) | Estado |
|---|---|---|---:|---|
| T1 | H1 | Disenar/crear tabla `libros` (titulo, autor, isbn unico, minimo_disponible NULL) | 1.0 | Hecho |
| T2 | H1 | Formulario + controlador para registrar/editar libro (validacion) | 1.5 | Hecho |
| T3 | H2 | Tabla `movimientos` (tipo INGRESO/SALIDA, cantidad>0, fecha) + modelo | 1.0 | Hecho |
| T4 | H2 | Pantalla/controlador registrar INGRESO (validacion RN-03) | 1.0 | Hecho |
| T5 | H3 | Logica de SALIDA con transaccion + bloqueo y rechazo RN-02 | 2.0 | Hecho |
| T6 | H3 | Mensaje claro de rechazo en UI y no-registro (prueba manual) | 0.5 | Hecho |
| T7 | H4 | Calculo de disponibilidad derivada en modelo/vista (RN-01) | 1.0 | Hecho |
| T8 | H4 | Mostrar disponibilidad en listado/panel y verificar con dataset dorado | 0.5 | Hecho |
| T9 | H1-H4 | Carga de seed dataset dorado (3 libros) y verificacion manual | 0.5 | Hecho |

**Total estimado:** 9.0 h (plan) / ajustado a capacidad priorizando T1-T8.

## Definicion de hecho del sprint
H1-H4 demostrables en vivo contra MySQL real, con rechazo RN-02 y disponibilidad derivada (RN-01) coincidente con el dataset dorado.
