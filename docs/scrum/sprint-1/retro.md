# Sprint 1 - Retrospectiva

## Que salio bien
- El corte vertical (BD -> logica -> pantalla) se logro con Laravel + MySQL.
- El rechazo RN-02 se implemento con transaccion y `lockForUpdate`, evitando sobreventa.
- El saldo se calculo derivado (RN-01), sin columna almacenada.

## Que no salio tan bien
- Se invirtio tiempo extra en detalles de UI/roles (extension de prestamos) que no eran el nucleo SUA.
- El caso mezcla dominio "prestamos" y "reposicion"; hubo que re-enfocar la pregunta base DSS.

## Mejora accionable (Sprint 2)
- **Congelar alcance al nucleo SUA (H5-H8)** y validar cada historia contra el dataset dorado antes de agregar funciones extra. Criterio de cierre: ejecutar checklist RN-01..RN-05 en la demo.
