# Matriz decision-indicador-fuente (DSS) - BiblioHoy

## Pregunta base
¿Que libros necesita revisar HOY el bibliotecario para decidir si reponer o adquirir mas ejemplares?

## Matriz
| Decision | Frecuencia | Responsable | Indicador | Formula | Fuente de datos | Regla |
|---|---|---|---|---|---|---|
| Que reponer/adquirir hoy | Diaria | Bibliotecario / Direccion | Libros en alerta | `COUNT(*)` donde `disp < minimo` | `v_alertas` / dashboard | RN-04, RN-05 |
| Cuanto reponer por libro | Diaria | Bibliotecario | Brecha | `minimo_disponible - disponibilidad` | `v_alertas` | RN-04 |
| Prioridad de atencion | Diaria | Bibliotecario | Orden por criticidad | `ORDER BY brecha DESC` | panel (dashboard) | RN-04 |
| Si un libro se controla o no | Por configuracion | Bibliotecario | Umbral definido | `minimo_disponible IS NULL/NOT NULL` | `libros` | RN-05 |

## Resumen esperado (dataset dorado)
- Libros en alerta: **1**
- Brecha total: **1**
- Detalle: "Base de Datos" (disp 2, minimo 3, brecha 1). "Programacion I" igualdad => NO alerta. "Redes" NULL => NO alerta.
