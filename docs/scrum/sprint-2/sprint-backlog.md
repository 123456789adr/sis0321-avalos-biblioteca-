# Sprint 2 - Backlog (H5-H8) | Decision DSS

**Meta del sprint:** completar la decision (umbral configurable, alerta estricta, brecha, panel y resumen que responde la pregunta base).  
**Duracion:** 12/12 - 22/12/2026  
**Capacidad (horas reales x 0.65):** ~9 h disponibles => ~6 h comprometidas.

## Tareas (<= 4 h)

| ID | Historia | Tarea | Est. (h) | Estado |
|---|---|---|---:|---|
| T10 | H5 | UI/controlador para configurar `minimo_disponible` (acepta NULL o >=0) | 1.5 | Hecho |
| T11 | H5 | Validar persistencia y reflejo en estado (SinUmbral/EnNivel/BajoMinimo) | 0.5 | Hecho |
| T12 | H6 | Calcular alerta estricta y brecha (RN-04/RN-05) en modelo | 1.0 | Hecho |
| T13 | H6 | Listar alertas con brecha en dashboard (solo bajo minimo) | 1.0 | Hecho |
| T14 | H7 | Ordenar panel por brecha DESC | 0.5 | Hecho |
| T15 | H8 | Resumen: # libros en alerta + brecha total (responde pregunta base) | 0.5 | Hecho |
| T16 | H5-H8 | Verificacion contra dataset dorado (igualdad/NULL/alerta) | 1.0 | Hecho |
| T17 | Doc | Actualizar README, docs (vision, DSS, Scrum) y estructura de entrega | 2.0 | Hecho |

**Total estimado:** 8.0 h (se recorto alcance extra para mantener capacidad honesta).

## Definicion de hecho del sprint
Dashboard muestra alertas/brecha/panel ordenado y resumen correcto sobre el dataset dorado; igualdad y NULL no generan alerta.
