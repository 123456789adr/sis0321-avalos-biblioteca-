# Docker (BiblioHoy / Laravel)

PHP-FPM (Laravel) + Nginx + MySQL 8.4. **No se necesita `php artisan serve`.**

## URL de acceso
- Web: **http://localhost:8080**
- MySQL (host): `localhost:3307`

## Configuracion (sin secretos en el repo)
1. Copiar `.env.example` a `.env` (`.env` esta en `.gitignore`).
2. Rellenar en `.env`:
   ```env
   DOCKER_DB_USERNAME=bibliohoy
   DOCKER_DB_PASSWORD=<tu_clave_local>
   DOCKER_MYSQL_ROOT_PASSWORD=<tu_clave_root_local>
   ```
   `docker-compose.yml` lee estas variables; no contiene credenciales fijas.

## Inicio rapido
```bash
docker compose up -d --build
```
El `entrypoint.sh` del servicio `app`:
- crea `.env` si no existe y genera `APP_KEY` si falta,
- espera a MySQL (`db:3306`),
- ejecuta `php artisan migrate --force`,
- ejecuta `php artisan db:seed --force` (`RUN_SEED=true`) → **carga automaticamente usuarios demo y dataset dorado**,
- arranca `php-fpm` (Nginx sirve `public/`).

Abrir **http://localhost:8080** e iniciar sesion con `bibliotecario@bibliohoy.test` / `password`.

## Restaurar dataset dorado (si se modifico durante pruebas)
```bash
docker compose down -v
docker compose up -d --build
```
`down -v` borra el volumen MySQL y vuelve a sembrar los 3 libros dorados (Base de Datos, Programacion I, Redes) con fechas fijas.

## Comandos utiles
```bash
docker compose ps
docker compose logs -f app
docker compose logs -f web
docker compose exec app php artisan migrate
docker compose exec app php artisan db:seed --force
docker compose exec app php artisan tinker
docker compose exec app bash
docker compose down        # detener (conserva datos)
```

## Servicios
| Servicio | Imagen | Funcion |
|---|---|---|
| `app` | `php:8.4-fpm-bookworm` (Dockerfile) | Laravel + entrypoint (migrate/seed) |
| `web` | `nginx:1.27-alpine` | Sirve `public/` en `:8080` |
| `db` | `mysql:8.4` | BD relacional, puerto host `:3307` |
| `node` | `node:20-alpine` (opcional `--profile dev`) | Vite HMR en `:5173` |

## Notas
- Si abres `http://localhost:8000` veras error de conexion: ese puerto corresponde a `php artisan serve` con el `.env` de Windows, **no a Docker**. Usa `:8080`.
- `vendor/`, `storage/` y `bootstrap/cache/` se montan como volumenes para no pisar los del host.
- Para produccion real, compilar assets (`npm run build`) y no montar el codigo fuente como bind-mount.
