# Sprint 2 - Review / Demo

**Fecha:** 2026-12-22  
**Objetivo:** demostrar H5-H8 (decision DSS) sobre el dataset dorado.

## Demo (guion)
1. Mostrar dataset dorado cargado (Base de Datos, Programacion I, Redes).
2. H5: editar "Redes" para configurar/quitar umbral (NULL = sin alerta) y mostrar "Base de Datos" con minimo 3.
3. H6: ver alertas -> solo "Base de Datos" (disp 2 < min 3), brecha 1. "Programacion I" (2 == 2) NO alerta. "Redes" (NULL) NO alerta.
4. H7: panel de alertas ordenado por brecha DESC.
5. H8: resumen responde la pregunta base: **1 libro en alerta, brecha total 1**.

## Resultado
- H5-H8: **Cumplidas**.
- RN-04 (igualdad no alerta) y RN-05 (NULL no alerta) demostradas con el dataset dorado.

## Feedback / acuerdos
- Mantener la fecha_corte/valores del dataset fijos para reproducibilidad.
- Enfatizar en el video el calculo manual previo al SQL/pantalla.
