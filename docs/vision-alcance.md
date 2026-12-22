# Vision y alcance - BiblioHoy

## Problema
En una biblioteca pequena el control se maneja con registros aislados: una planilla para existencias de ejemplares y decisiones de reposicion/adquisicion hechas por intuicion. Esto provoca faltantes no detectados a tiempo, compras innecesarias y falta de evidencia para decidir.

## Usuario / responsable
- **Bibliotecario**: opera el registro diario y necesita saber que revisar hoy.
- **Direccion**: usa el resumen para decidir reposicion/adquisicion.
- **Estudiante**: actor de apoyo que consulta disponibilidad y solicita prestamos (interactua con el bibliotecario).

## Pregunta base (DSS)
**¿Que libros necesita revisar HOY el bibliotecario para decidir si reponer o adquirir mas ejemplares?**

## Alcance (MVP - patron SUA)
El sistema implementa el patron **Saldo-Umbral-Alerta (SUA)** aplicado al dominio biblioteca:

| Elemento SUA | Aplicacion en BiblioHoy |
|---|---|
| Maestro | Libro (catalogo) |
| Evento | Movimiento (INGRESO / SALIDA) |
| Saldo derivado | Disponibilidad = SUM(ingresos) - SUM(salidas) (no se almacena) |
| Regla de rechazo | Si la salida supera la disponibilidad, se rechaza y no registra nada |
| Umbral configurable | `minimo_disponible` por libro (NULL = sin umbral) |
| Alerta estricta | Alerta solo si `disponibilidad < minimo_disponible` (igualdad NO alerta) |
| Brecha | `minimo_disponible - disponibilidad` |
| Panel + resumen | Panel ordenado por brecha DESC; resumen responde la pregunta base |

## Fuera de alcance (recorte honesto)
- No es un sistema completo de biblioteca (no gestiona multas reales contables, reservas avanzadas ni catalogacion MARC).
- El modulo de prestamos/mora se incluye como extension operativa del flujo, pero la decision DSS central es reposicion por stock.
- No hay API REST publica separada; la app web MVC cumple el corte vertical BD -> logica -> pantalla.

## Criterio de exito
Con el dataset dorado cargado, el panel muestra **1 libro en alerta** ("Base de Datos", brecha 1), **"Programacion I" sin alerta por igualdad** y **"Redes" sin alerta por umbral NULL**. El resumen responde la pregunta base con evidencia.
