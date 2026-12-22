# Trello - Plan adaptado a la PLANTILLA OFICIAL (BiblioHoy / SIS-0321)

> **Puedo hacerlo yo?** No directamente: no tengo acceso a tu cuenta de Trello y no debo recibir tu API key/token.
> Lo que SI deje listo es este plan para que lo cargues rapido (copiando la plantilla) o para automatizarlo con el MCP de Trello.

## Opcion A (RECOMENDADA, 5-10 min) — copiar la plantilla oficial
1. Abre la plantilla: https://trello.com/b/4dHdW9v0/plantilla-proyecto-mipyme-sis-0321
2. Pulsa **"Crear tablero a partir de la plantilla"** (Menu -> Mas -> Copiar tablero).
3. Renombra el tablero: `SIS-0321 - BiblioHoy - Avalos Astorga`.
4. Muevelo al workspace: https://trello.com/w/sis0321/home
5. Elimina las tarjetas de ejemplo que no apliquen y crea/ajusta las de abajo.
6. Comparte el tablero con tu companero de revision y/o docente.

> No trabajes sobre la plantilla original: copiala primero.

## Opcion B — que OpenCode lo cree via MCP (requiere tus credenciales)
1. Sigue la guia que descargaste: `C:\Users\ADRIAN\Downloads\guia-mcp-trello.md`
2. Genera tu API key + token en https://trello.com/power-ups/admin (NO los compartas conmigo ni los subas a Git).
3. Guarda `trello.env` en `%USERPROFILE%\.config\opencode\secrets\trello.env`:
   - `TRELLO_API_KEY=...`
   - `TRELLO_TOKEN=...`
4. Configura el MCP `trello` en OpenCode (opcion B de la guia) y reinicia OpenCode.
5. Verifica: `opencode mcp list` debe mostrar `trello connected`.
6. Luego pideme: "crea las tarjetas del archivo docs/trello/trello-plan.md en mi tablero X" y lo ejecuto con las herramientas MCP.

---

## Estructura del tablero (plantilla oficial)
Listas (usar tal cual):
- **Por Hacer** (todo lo pendiente, priorizado)
- **En Curso** (max 2 tarjetas por persona)
- **En Revisión** (listo, pendiente de revision)
- **Hecho** (cumple criterios de aceptacion)

## Etiquetas (plantilla oficial)
- Backend (Azul) | Domain (Morado) | Database (Naranja) | Docs (Verde)
- Setup (Amarillo) | Testing (Celeste) | DevOps (Lima) | Bug Fix (Rojo)
(Toda tarjeta con al menos 1 etiqueta)

## Formato de cada tarjeta (obligatorio)
```
## Objetivo
(que se quiere lograr y para que)

## Criterios de aceptacion
- Condicion verificable 1
- Condicion verificable 2

## Entregable
- Archivo, endpoint, documento o demo que lo evidencia.
```

## Definition of Done (aplica al mover a Hecho)
- Cumple todos los criterios de aceptacion.
- Compila y arranca desde cero.
- No rompe otras funcionalidades.
- Documentado o con ejemplo de uso.
- Pruebas cuando corresponde.
- Otro integrante pudo verificarlo.
- Cambio subido al repositorio.

---

## Tarjetas a crear (adaptadas a BiblioHoy, 3 actores)

### 1. Definir caso de negocio y alcance (BiblioHoy)
- **Lista:** Por Hacer | **Etiqueta:** Docs
- **Objetivo:** Definir el caso BiblioHoy (biblioteca) y el alcance para eliminar islas de informacion.
- **Criterios de aceptacion:**
  - Pregunta base DSS definida: "¿Que libros necesita revisar HOY el bibliotecario para decidir si reponer o adquirir mas ejemplares?"
  - 3 actores definidos: Estudiante (consulta/solicita, mas interactua con bibliotecario), Bibliotecario (opera), Direccion (decide).
  - Alcance: integrar existencias + reposicion en una sola BD; prestamos modelado como extension.
  - RN-01..RN-05 redactadas.
- **Entregable:** `README.md` (seccion caso/actores/RN).

### 2. Modelar dominio y reglas (UML - 9 diagramas)
- **Lista:** Por Hacer | **Etiquetas:** Docs, Domain
- **Objetivo:** Modelar el sistema con los 9 diagramas UML coherentes con el caso y las RN.
- **Criterios de aceptacion:**
  - 9 diagramas en PlantUML: CU, Clases, Objetos, Secuencia, Actividades, Estados, Componentes, Paquetes, Despliegue.
  - 3 actores visibles en CU (Estudiante, Bibliotecario, Direccion) y reflejados en Secuencia/Actividades/Despliegue.
  - CU3/CU4 con <<include>> de validacion (RN-02); clases sin disponibilidad almacenada (RN-01); estados con guardas estrictas (RN-04/RN-05).
  - Dataset dorado dibujado (alerta/igualdad/null).
- **Entregable:** `docs/models-uml/*.puml` + `docs/uml/*.(png|svg)`.

### 3. Disenar esquema de base de datos (1 sola fuente)
- **Lista:** Por Hacer | **Etiquetas:** Database, Domain
- **Objetivo:** Disenar esquema relacional que soporte RN-01..RN-05.
- **Criterios de aceptacion:**
  - Tablas `libro` y `movimiento` (INGRESO/SALIDA), FK libro_id.
  - No existe columna `disponibilidad` almacenada (RN-01).
  - `minimo_disponible` NULL permitido, CHECK >= 0 (RN-05); cantidad > 0 (RN-03).
- **Entregable:** `sql/01_schema.sql` (o equivalente).

### 4. Implementar script/migracion inicial + dataset dorado
- **Lista:** Por Hacer | **Etiqueta:** Database
- **Objetivo:** Cargar datos de referencia para validar el caso.
- **Criterios de aceptacion:**
  - Seed con los 3 libros del dataset dorado (Base de Datos, Programacion I, Redes).
  - Calculo manual documentado: 1 alerta, brecha total 1.
- **Entregable:** `sql/02_seed.sql` + `docs/dss/dataset-dorado.md`.

### 5. H1-H2 Registrar libro e ingreso (corte vertical)
- **Lista:** Por Hacer | **Etiquetas:** Backend, Database
- **Objetivo:** Permitir al Bibliotecario registrar libros e ingresos (H1,H2).
- **Criterios de aceptacion:**
  - Alta de libro (campos obligatorios, UNIQUE, minimo NULL o >=0).
  - Registro de movimiento INGRESO (cantidad>0, fecha valida) persistido en BD.
- **Entregable:** endpoint/pantalla + evidencia de INSERT.

### 6. H3 Solicitud/salida-prestamo con rechazo (RN-02)
- **Lista:** Por Hacer | **Etiquetas:** Backend, Database, Testing
- **Objetivo:** Registrar salida/prestamo solo si hay disponibilidad (interaccion Estudiante-Bibliotecario).
- **Criterios de aceptacion:**
  - Estudiante solicita; Bibliotecario registra.
  - Transaccion con bloqueo: si disponibilidad >= cantidad => registra SALIDA (201).
  - Si disponibilidad < cantidad => 409 problem+json "disponibilidad insuficiente" y NO registra nada (rollback).
  - Sin sobreventa ante concurrencia (FOR UPDATE).
- **Entregable:** endpoint + prueba de rechazo 409 + prueba de exito.

### 7. H4 Disponibilidad derivada (RN-01)
- **Lista:** Por Hacer | **Etiquetas:** Database, Backend
- **Objetivo:** Consultar disponibilidad real derivada de movimientos.
- **Criterios de aceptacion:**
  - `disponibilidad = SUM(ingresos) - SUM(salidas)` en vista/consulta.
  - Ninguna columna de disponibilidad almacenada.
  - Resultado coincide con dataset dorado (2,2,4).
- **Entregable:** vista `v_disponibilidad` + calculo manual verificado.

### 8. H5 Configurar minimo disponible (RN-05)
- **Lista:** Por Hacer | **Etiquetas:** Backend, Domain
- **Objetivo:** Configurar umbral minimo por libro.
- **Criterios de aceptacion:**
  - Acepta NULL o entero >= 0; rechaza negativos.
  - El cambio se refleja en el estado/alerta.
- **Entregable:** endpoint UPDATE + prueba.

### 9. H6 Alertas con brecha (RN-04/RN-05) - DSS
- **Lista:** Por Hacer | **Etiquetas:** Database, Backend, Domain
- **Objetivo:** Generar alertas de reposicion basadas en evidencia.
- **Criterios de aceptacion:**
  - Alerta solo si `minimo IS NOT NULL` y `disponibilidad < minimo`.
  - La igualdad NO alerta; NULL no alerta.
  - `brecha = minimo - disponibilidad`.
  - Resultado dataset dorado: solo "Base de Datos" (brecha 1).
- **Entregable:** vista `v_alertas` + consulta.

### 10. H7-H8 Panel y resumen (DSS)
- **Lista:** Por Hacer | **Etiquetas:** Backend, Docs
- **Objetivo:** Mostrar panel ordenado y resumen del dia para la decision.
- **Criterios de aceptacion:**
  - Panel ordenado por brecha DESC (libro, disponibilidad, minimo, brecha).
  - Resumen: 1 libro en alerta, brecha total 1 (coincide con dataset).
  - DSS consume disponibilidad (no recalcula).
- **Entregable:** pantalla/endpoint + captura.

### 11. Pruebas (reglas y rechazo)
- **Lista:** Por Hacer | **Etiqueta:** Testing
- **Objetivo:** Verificar reglas criticas.
- **Criterios de aceptacion:**
  - Prueba de rechazo RN-02 (no inserta, responde 409).
  - Prueba de igualdad RN-04 (no alerta) y NULL RN-05 (no alerta).
  - Prueba de calculo RN-01 coincide con dataset dorado.
- **Entregable:** tests/casos ejecutados con evidencia.

### 12. Documentacion, demo y entrega
- **Lista:** Por Hacer | **Etiquetas:** Docs, DevOps
- **Objetivo:** Dejar el proyecto reproducible y presentable.
- **Criterios de aceptacion:**
  - README con como arrancar, RN, actores, dataset dorado y enlace a UML.
  - Demo muestra: rechazo RN-02 y alerta/brecha (dataset dorado).
  - Sin secretos en el repo; declaracion de uso de IA.
- **Entregable:** README + video/demo + repo/ZIP.

---

## Evidencias a dejar en Trello (segun plantilla)
- Tarjetas con descripcion y criterios de aceptacion.
- Comentarios con avance y enlaces a commits/archivos.
- Tarjetas en Hecho solo si cumplen criterios.
- Uso coherente de etiquetas.
- Adjuntar: `docs/uml/` (9 diagramas) y `docs/dss/dataset-dorado.md`.
