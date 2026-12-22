# Definition of Done (DoD) - BiblioHoy

Una historia se considera **Done** solo si cumple TODO lo siguiente:

- [ ] Cumple sus criterios de aceptacion (Dado/Cuando/Entonces) verificados manualmente.
- [ ] Respeta las reglas de negocio aplicables (RN-01 a RN-05) sin contradicciones.
- [ ] Corte vertical completo cuando aplica: BD (migracion/esquema) -> logica (modelo/controlador) -> pantalla (vista).
- [ ] Compila/arranca desde cero (`composer install`, `php artisan migrate --seed`, `php artisan serve`).
- [ ] No rompe otras funcionalidades (flujo principal probado).
- [ ] Sin credenciales/secretos en el repo; `.env` no versionado; `.env.example` actualizado.
- [ ] Codigo y nombres consistentes con el dominio (Libro, Movimiento, disponibilidad, minimo, brecha).
- [ ] Cambio subido al repositorio con commit descriptivo.
- [ ] Documentacion/README actualizado cuando la historia lo requiere.
- [ ] Probado contra el dataset dorado cuando la historia afecta el calculo/alerta.

## Nota Scrum personal
El rol de "revisor cruzado" se simula con: (1) verificacion contra dataset dorado, (2) checklist DoD, y (3) revision por par en sustentacion. La observacion de revision se registra en la bitacora.
