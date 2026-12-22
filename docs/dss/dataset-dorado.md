# Dataset dorado - BiblioHoy

**Regla de disponibilidad (RN-01):** `disponibilidad = SUM(ingresos) - SUM(salidas)` (derivada, no almacenada).  
**Regla de alerta (RN-04/RN-05):** alerta solo si `minimoDisponible IS NOT NULL` y `disponibilidad < minimoDisponible`. La igualdad NO alerta.

## 1. Calculo manual (antes de SQL)

| Libro | Ingresos | Salidas | Disponibilidad | Minimo | ¿Alerta? | Brecha (min - disp) |
|---|---:|---:|---:|---:|---|---:|
| Base de Datos | 5 | 3 | **2** | 3 | **SI** | **1** |
| Programacion I | 2 | 0 | **2** | 2 | **NO** (igualdad) | - |
| Redes | 4 | 0 | **4** | NULL | **NO** (sin umbral) | - |

**Resumen esperado:** 1 libro en alerta · brecha total = 1.

### Verificacion
- **Base de Datos:** `5 - 3 = 2`. `2 < 3` => alerta. Brecha: `3 - 2 = 1`.
- **Programacion I:** `2 - 0 = 2`. `2 = 2` => **no** alerta (la igualdad no cruza el umbral, RN-04).
- **Redes:** `4 - 0 = 4`. Minimo `NULL` => **no** alerta (no se inventa umbral, RN-05).

## 2. Decisiones que apoya (DSS)
| Decision | Frecuencia | Responsable | Indicador | Formula | Fuente |
|---|---|---|---|---|---|
| ¿Que reponer/adquirir hoy? | Diaria | Bibliotecario/Direccion | Libros bajo minimo | `count(*) where disponibilidad < minimo` | `v_alertas` |
| ¿Cuanto reponer? | Diaria | Bibliotecario/Direccion | Brecha | `minimo - disponibilidad` | `v_alertas` |
| ¿Que dejar de comprar? | Semanal | Direccion | Rotacion (salidas del periodo) | `SUM(salidas) por libro` | `movimiento` |

## 3. Correspondencia con el modelo
| Concepto | Clase UML | Tabla / vista | Restriccion clave |
|---|---|---|---|
| Maestro | `Libro` | `libro` | `minimo_disponible NULL CHECK (>=0)` (RN-05) |
| Evento | `Movimiento` | `movimiento` | `cantidad > 0`, fecha valida (RN-03); FK a libro |
| Saldo derivado | (nota RN-01) | `v_disponibilidad` | **no** existe columna `disponibilidad` (RN-01) |
| Alerta + brecha | Estado `BajoMinimo` | `v_alertas` | `disponibilidad < minimo` estricto (RN-04); excluye NULL (RN-05) |

> Si en el codigo/BD aparece una columna `disponibilidad` almacenada, se contradice RN-01 y el diagrama de clases.
