# Album UML - BiblioHoy (SIS-0321)

**Proyecto:** SIS-0321 - BiblioHoy (Biblioteca) - disponibilidad y reposicion de ejemplares  
**Dominio:** control de disponibilidad de libros y apoyo a la decision de reposicion/adquisicion.

> **Fuentes editables:** [`../models-uml/`](../models-uml/) (`.puml`)  
> **Exportados:** `*.png` y `*.svg` en esta carpeta.  
> **Convenciones:** `enum` con un valor por linea; opcionalidad `[0..1]`; dependencia `..>` con `<<use>>`; composicion con rombo relleno.

## Actores principales (3) — presentes en todos los diagramas relevantes
- **Estudiante:** quien mas interactua con el bibliotecario. Consulta disponibilidad y solicita prestamo (CU, Actividades, Secuencia). Tambien es usuario del sistema en despliegue.
- **Bibliotecario:** atiende al estudiante, registra libros/ingresos/salidas, valida disponibilidad, configura minimo, consulta alertas/panel (CU, Secuencia, Actividades). Opera el sistema (despliegue).
- **Direccion:** recibe alertas/panel y toma la decision de reponer/adquirir (CU, Actividades). Usuario del sistema (despliegue).

## Los 9 diagramas (segun informe)
1. **01-casos-de-uso** - que hace el sistema y para quien (**3 actores**: Estudiante, Bibliotecario, Direccion).
2. **02-clases** - estructura estatica; la disponibilidad NO se almacena (RN-01).
3. **03-objetos** - dataset dorado (alerta / igualdad / null).
4. **04-secuencia** - caso critico con **3 actores**: Estudiante solicita -> Bibliotecario registra -> Sistema valida (RN-02, `alt` rechazo).
5. **05-actividades** - flujo con **3 swimlanes** (Estudiante, Bibliotecario, Direccion) + Sistema (decision humana = DSS).
6. **06-estados** - estados de reposicion del libro con guardas estrictas (RN-04/RN-05).
7. **07-componentes** - modulos; DSS consume disponibilidad (una sola fuente de verdad).
8. **08-paquetes** - Arquitectura Limpia (dependencias hacia adentro).
9. **09-despliegue** - nodo de usuario incluye **Bibliotecario / Estudiante / Direccion**; .NET 10 LTS + PostgreSQL 18.7.

## Trazabilidad rapida
| Historia | CU | Diagramas |
|---|---|---|
| H1 Registrar libro | CU1 | CU, Clases |
| H2 Registrar ingreso | CU2 | CU, Clases, Secuencia |
| H3 Solicitud/salida-prestamo con rechazo | CU3a+CU3+CU4 | CU, Secuencia (alt), Estados, Actividades |
| H4 Disponibilidad derivada | CU5 | Clases (RN-01), Objetos |
| H5 Configurar minimo | CU6 | Estados |
| H6 Alertas con brecha | CU7 | Estados, Actividades |
| H7 Panel ordenado | CU8 | Actividades, Componentes |
| H8 Resumen del dia | CU8 | Componentes, Despliegue |

## Regenerar imagenes
Las fuentes `.puml` son la verdad; las imagenes son una exportacion.

```bash
plantuml -tpng -o ../uml ../models-uml/0[1-9]-*.puml
plantuml -tsvg -o ../uml ../models-uml/0[1-9]-*.puml
```
