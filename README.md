# BiblioHoy - Sistema de apoyo a la toma de decisiones (SUA)

> Proyecto personal - SIS-0321 Sistemas de Informacion II  
> Estudiante: Cristian Adrian Avalos Astorga  |  Docente: Msc. Lic. Andres Grover Albino Chambi  
> Modalidad: individual (Scrum personal)  |  Periodo: 07/12 al 23/12/2026

## 1. Problema
En una biblioteca pequena el control se maneja con registros aislados: una planilla para existencias de ejemplares y decisiones de reposicion/adquisicion hechas por intuicion. Esto provoca faltantes no detectados a tiempo, compras innecesarias y falta de evidencia para decidir.

## 2. Pregunta base (DSS)
**¿Que libros necesita revisar HOY el bibliotecario para decidir si reponer o adquirir mas ejemplares?**

## 3. Patron implementado: Saldo - Umbral - Alerta (SUA)
| # | Elemento SUA | Implementacion en BiblioHoy |
|---|---|---|
| 1 | Maestro | `Libro` (catalogo) |
| 2 | Evento | `Movimiento` (INGRESO suma / SALIDA resta) |
| 3 | Saldo derivado | Disponibilidad = SUM(ingresos) - SUM(salidas). **No se almacena** (RN-01) |
| 4 | Regla de rechazo | Si SALIDA > disponibilidad => rechaza y no registra nada (RN-02) |
| 5 | Umbral configurable | `minimo_disponible` por libro, configurable (NULL = sin umbral) (RN-05) |
| 6 | Alerta estricta | Alerta solo si `disponibilidad < minimo_disponible`. Igualdad NO alerta (RN-04) |
| 7 | Brecha | `minimo_disponible - disponibilidad` |
| 8 | Panel + resumen | Panel ordenado por brecha DESC; resumen: # en alerta + brecha total |

### Sentido de comparacion
Dominio por **defecto** (stock): alerta cuando `disponibilidad < minimo_disponible`. La igualdad NO alerta.

## 4. Reglas de negocio (obligatorias)
- **RN-01 (Saldo derivado):** la disponibilidad se calcula desde los movimientos; no se almacena ni se edita.
- **RN-02 (Rechazo):** una salida/prestamo invalido se rechaza con mensaje claro y no altera el saldo.
- **RN-03 (Cantidad valida):** cantidades > 0; sin fechas imposibles.
- **RN-04 (Alerta estricta):** comparacion estricta; `disponibilidad == minimo` => sin alerta.
- **RN-05 (Sin umbral, sin alerta):** `minimo_disponible = NULL` => sin alerta hasta configurarlo.

## 5. Actores
- **Estudiante:** consulta disponibilidad y solicita prestamo.
- **Bibliotecario:** registra libros/ingresos/salidas, atiende solicitudes, configura minimo, consulta alertas/panel.
- **Direccion:** consulta alertas y resumen para decidir reposicion/adquisicion.

## 6. Stack
- **Backend:** PHP 8.2+ / Laravel 12 (MVC por capas: migraciones/modelos/controladores/vistas)
- **Base de datos:** MySQL 8 (relacional) — configurable por `.env`
- **Frontend:** Blade (server-rendered) + HTML/CSS
- **Autenticacion:** sesion con roles (`estudiante`, `bibliotecario`, `direccion`)

## 7. Instalacion y reproduccion desde cero

### Opcion A (RECOMENDADA): Docker — sin instalar PHP ni MySQL local
No requiere `php artisan serve`. Levanta Nginx + PHP-FPM + MySQL 8 y **carga automaticamente el dataset dorado**.

1. Copiar `.env.example` a `.env` y rellenar `DOCKER_DB_USERNAME`, `DOCKER_DB_PASSWORD`, `DOCKER_MYSQL_ROOT_PASSWORD` (valores locales, nunca versionar).
2. Levantar:
   ```bash
   docker compose up -d --build
   ```
3. Abrir: **http://localhost:8080** (NO `:8000`).
4. Login demo: `bibliotecario@bibliohoy.test` / `password`.

> Reiniciar el dataset dorado si se ensucio con pruebas:
> `docker compose down -v && docker compose up -d --build`

### Opcion B: PHP + MySQL local
Requisitos: PHP 8.2+, Composer, MySQL 8 (o MariaDB), Node opcional (no requerido para la demo).

Pasos:
1. Clonar/copiar el proyecto y entrar a la carpeta.
2. Crear archivo de entorno:
   ```bash
   cp .env.example .env
   ```
3. Configurar MySQL en `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=bibliohoy
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Crear la base de datos vacia en MySQL:
   ```sql
   CREATE DATABASE bibliohoy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
5. Instalar dependencias y preparar la app:
   ```bash
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
6. Abrir: http://localhost:8000

### Usuarios demo (seeder)
| Rol | Email | Password |
|---|---|---|
| Bibliotecario | bibliotecario@bibliohoy.test | password |
| Direccion | direccion@bibliohoy.test | password |
| Estudiante | estudiante@bibliohoy.test | password |

### Scripts SQL (evidencia de BD)
En `db/` se incluyen los scripts solicitados:
- `db/01_schema.sql` — esquema
- `db/02_seed.sql` — dataset dorado (fechas fijas)
- `db/03_vistas.sql` — vistas `v_disponibilidad`, `v_alertas`, `v_resumen`

> Recomendacion de ejecucion: usar `php artisan migrate --seed` (reproduce el mismo dataset). Los SQL son la evidencia portable del modelo.

## 8. Dataset dorado (obligatorio y verificable)
**Regla:** `disponibilidad = SUM(ingresos) - SUM(salidas)` (derivada, no almacenada).  
**Alerta:** solo si `minimo_disponible IS NOT NULL` y `disponibilidad < minimo_disponible` (igualdad NO alerta).

| Libro | Ingresos | Salidas | Disponibilidad | Minimo | Alerta | Brecha (min-disp) |
|---|---:|---:|---:|---:|---|---:|
| Base de Datos | 5 | 3 | **2** | 3 | **SI** | **1** |
| Programacion I | 2 | 0 | **2** | 2 | **NO** (igualdad, RN-04) | - |
| Redes | 4 | 0 | **4** | NULL | **NO** (sin umbral, RN-05) | - |

**Resumen esperado (responde la pregunta base):** 1 libro en alerta, brecha total = 1.

Calculo manual (antes de SQL/pantalla):
- Base de Datos: 5-3 = 2; 2 < 3 => alerta; brecha 3-2 = 1.
- Programacion I: 2-0 = 2; 2 == 2 => NO alerta (igualdad).
- Redes: 4-0 = 4; minimo NULL => NO alerta.

Detalle completo: `docs/dss/dataset-dorado.md`. Matriz DSS: `docs/dss/matriz-decision-indicador.md`.

## 9. Historias implementadas (H1-H8)
| ID | Historia | Evidencia |
|---|---|---|
| H1 | Registrar maestro (libro, nombre/ISBN unico) | `LibroController`, vista `libros/create` |
| H2 | Registrar evento que suma (INGRESO) | `MovimientoController@store` tipo INGRESO |
| H3 | Registrar evento que resta (SALIDA) con rechazo | `MovimientoController@store` transaccion + lockForUpdate (RN-02) |
| H4 | Consultar saldo derivado | `Libro::disponibilidad()`; vista libros/dashboard (RN-01) |
| H5 | Configurar umbral por registro | `LibroController@update` (minimo NULL o >=0) |
| H6 | Consultar alertas con brecha (estricta) | `Libro::enAlerta()/brecha()`, dashboard (RN-04/RN-05) |
| H7 | Panel ordenado por brecha DESC | Dashboard: `$enAlerta->sortByDesc('brecha')` |
| H8 | Resumen que responde la pregunta base | Dashboard: libros en alerta + brecha total |

## 10. Estructura del repositorio
```text
├── README.md
├── docs/
│   ├── vision-alcance.md
│   ├── album-uml/                 # album UML (indice)
│   ├── dss/                       # dataset dorado + matriz decision-indicador-fuente
│   └── scrum/                     # product-backlog, dod, sprint-1/, sprint-2/, bitacora
├── models/                        # fuentes editables UML (.puml)
├── db/                            # 01_schema.sql · 02_seed.sql · 03_vistas.sql
├── app/ database/ resources/ routes/  # codigo Laravel (corte vertical BD->logica->pantalla)
└── ...
```

## 11. UML (9 diagramas)
Fuentes editables: `models/` (y `docs/models-uml/`). Imagenes: `docs/uml/`. Album/indice: `docs/album-uml/README.md`.
Diagramas: Casos de uso, Clases, Objetos, Secuencia, Actividades, Estados, Componentes, Paquetes, Despliegue.

## 12. Scrum personal (evidencia)
Artefactos en `docs/scrum/`:
- `product-backlog.md` (8 historias con Dado/Cuando/Entonces)
- `dod.md` (Definition of Done)
- `sprint-1/` y `sprint-2/` (sprint-backlog, burndown, review, retro)
- `bitacora.md`

> Declaracion: Scrum aplicado de forma **personal**. Los roles PO/SM/Dev fueron conmutados por la misma persona segun la actividad (se declara en la defensa).

## 13. Video de defensa
- Enlace (YouTube no listado / Drive): **[PENDIENTE - pegar enlace aqui]**
- Guion: problema/pregunta base -> modelos -> demo (saldo, rechazo, umbral, alerta, panel, resumen) -> proceso Scrum -> conclusiones.

## 14. Uso de IA (declaracion)
- **Herramienta:** OpenCode (agente IA) + modelo GPT-5.4 (segun entorno).
- **Proposito:** verificacion de cumplimiento del enunciado, generacion/organizacion de documentacion (README, Scrum, DSS, scripts SQL) y apoyo en redaccion.
- **Alcance:** la logica del sistema (migraciones, modelos, controladores, vistas) fue implementada y revisada en el proyecto; los calculos del dataset dorado fueron verificados manualmente (ver seccion 8). Cualquier linea puede ser explicada y defendida por el autor.
- **No delegado a IA:** definicion de la pregunta base, validacion manual del dataset dorado, decisiones de alcance y verificacion final.

## 15. Nota de reproducibilidad
- Umbral del dominio stock (no depende del tiempo) => no requiere `fecha_corte`; las fechas del seed son fijas.
- No se versiona `.env` ni credenciales. `.gitignore` configurado.
