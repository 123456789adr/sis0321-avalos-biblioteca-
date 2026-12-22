# Product Backlog - BiblioHoy (Scrum personal)

Proyecto: BiblioHoy (SIS-0321)  
Rol PO/SM/Dev: Adrián (declarado, Scrum personal)  
Capacidad estimada: horas reales disponibles x 0.65 (capacidad honesta; alcance recortado al patron SUA).

## Historias (8) con criterios de aceptacion (Dado/Cuando/Entonces)

### H1 - Registrar el maestro (libro) con nombre unico
- **Como** bibliotecario **quiero** registrar libros **para** mantener el catalogo base.
- **Criterios**
  - Dado el formulario de libro, cuando registro titulo/autor/ISBN valido, entonces el libro se guarda.
  - Dado un ISBN ya existente, cuando intento guardar, entonces el sistema rechaza el duplicado.
  - Dado el campo minimo vacio, cuando guardo, entonces se guarda como NULL (sin umbral).
- **Prioridad:** 1 | **Estimacion:** 2 h

### H2 - Registrar el evento que suma (INGRESO)
- **Como** bibliotecario **quiero** registrar ingresos **para** aumentar la disponibilidad.
- **Criterios**
  - Dado un libro existente, cuando registro un INGRESO con cantidad > 0 y fecha valida, entonces el movimiento se guarda.
  - Dado cantidad 0 o negativa / fecha invalida, cuando intento guardar, entonces se rechaza (RN-03).
- **Prioridad:** 2 | **Estimacion:** 2 h

### H3 - Registrar el evento que resta (SALIDA) con rechazo
- **Como** bibliotecario **quiero** registrar salidas/prestamos **para** descontar disponibilidad sin sobreventa.
- **Criterios (RN-02)**
  - Dado disponibilidad suficiente, cuando registro una SALIDA valida, entonces se guarda y el saldo baja.
  - Dado disponibilidad insuficiente, cuando registro una SALIDA, entonces el sistema muestra error claro y **no registra nada**.
- **Prioridad:** 3 | **Estimacion:** 3 h

### H4 - Consultar saldo derivado (disponibilidad)
- **Como** bibliotecario **quiero** ver la disponibilidad por libro **para** conocer el stock real.
- **Criterios (RN-01)**
  - Dado movimientos registrados, cuando consulto libros/panel, entonces la disponibilidad se calcula como SUM(ingresos)-SUM(salidas).
  - Dado cualquier libro, entonces no existe campo de disponibilidad editable/almacenado.
- **Prioridad:** 4 | **Estimacion:** 2 h

### H5 - Configurar umbral por registro
- **Como** bibliotecario **quiero** configurar el minimo disponible por libro **para** definir cuando alertar.
- **Criterios**
  - Dado un libro, cuando guardo un minimo >= 0, entonces se actualiza.
  - Dado el minimo vacio, cuando guardo, entonces queda NULL (RN-05).
- **Prioridad:** 5 | **Estimacion:** 1.5 h

### H6 - Consultar alertas con brecha (alerta estricta)
- **Como** bibliotecario/direccion **quiero** ver alertas con brecha **para** priorizar reposicion.
- **Criterios (RN-04/RN-05)**
  - Dado disponibilidad < minimo, cuando consulto alertas, entonces el libro aparece con brecha = minimo - disponibilidad.
  - Dado disponibilidad == minimo, cuando consulto alertas, entonces NO aparece (igualdad no alerta).
  - Dado minimo NULL, cuando consulto alertas, entonces NO aparece.
- **Prioridad:** 6 | **Estimacion:** 2 h

### H7 - Panel ordenado por brecha descendente
- **Como** bibliotecario/direccion **quiero** un panel ordenado por brecha **para** atender primero lo mas critico.
- **Criterios**
  - Dado libros en alerta, cuando abro el panel, entonces se listan ordenados por brecha DESC.
  - Dado libros sin alerta, entonces no aparecen en la tabla de alertas.
- **Prioridad:** 7 | **Estimacion:** 1.5 h

### H8 - Resumen que responde la pregunta base
- **Como** direccion **quiero** ver un resumen del dia **para** decidir reposicion/adquisicion.
- **Criterios**
  - Dado el dataset cargado, cuando veo el resumen, entonces muestra numero de libros en alerta y brecha total.
  - Dado el dataset dorado, entonces responde: 1 libro en alerta, brecha total 1.
- **Prioridad:** 8 | **Estimacion:** 1 h

## Orden del backlog (justificacion PO)
Se priorizo el corte vertical (H1-H4) primero para tener valor usable y demostrable: catalogo + movimientos + rechazo + saldo derivado. Luego la capa de decision DSS (H5-H8): umbral, alerta estricta, panel y resumen. Esto reduce riesgo tecnico y permite validar RN-01..RN-05 temprano.
