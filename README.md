# mi-proyecto-php

Entorno de desarrollo PHP en Docker con PHP-FPM, Nginx y MySQL. Proyecto pensado para usar Laravel (aún sin instalar).

## Servicios

| Servicio | Imagen | Puerto |
|----------|--------|--------|
| `php`    | `php:8.3-fpm` (build propio desde `docker/php/Dockerfile`) | — |
| `nginx`  | `nginx:alpine` | `8080` → `80` |
| `mysql`  | `mysql:8.0` | `3307` → `3306` |

La imagen de PHP incluye:

- Extensiones: `pdo_mysql`, `zip`, `gd`
- Composer 2
- Xdebug
- Utilidades: `git`, `curl`, `unzip`, `zip`

## Estructura

```
mi-proyecto-php/
├── docker-compose.yml
├── docker/
│   ├── mysql/
│   │   └── init/
│   │       └── 01-grants.sql   # Privilegios del usuario "alumno"
│   ├── nginx/
│   │   └── default.conf        # Configuración de Nginx
│   ├── php/
│   │   ├── Dockerfile          # Imagen de PHP
│   │   └── xdebug.ini          # Configuración de Xdebug
│   └── scripts/                # Montada en /scripts en los contenedores php y mysql
└── src/
    └── index.php               # Comprueba la conexión a la base de datos
```

## Puesta en marcha

```bash
docker compose up -d --build
```

Después abre <http://localhost:8080>. Si la conexión funciona, mostrará "Conexión exitosa a la base de datos!".

Para parar los contenedores:

```bash
docker compose down
```

## Base de datos

| Parámetro | Valor |
|-----------|-------|
| Host (desde los contenedores) | `mysql` |
| Puerto (desde los contenedores) | `3306` |
| Puerto (desde el host) | `3307` |
| Base de datos | `test` |
| Usuario | `alumno` |
| Contraseña | `alumno` |
| Contraseña de root | `administrador` |

- Los datos se guardan en el volumen `dbdata`.
- `docker/mysql/init/01-grants.sql` concede todos los privilegios a `alumno` y se ejecuta solo la primera vez que se crea el volumen.
- El contenedor `php` recibe las variables `MYSQL_HOST`, `MYSQL_USER`, `MYSQL_PASSWORD` y `MYSQL_DB`, que `src/index.php` usa para conectarse con PDO.

## Nginx

Configuración en `docker/nginx/default.conf`:

- Raíz del sitio: `/var/www/html` (carpeta `src/`, montada en solo lectura)
- Los archivos `.php` se pasan a `php:9000` (PHP-FPM)

## Xdebug

Configuración en `docker/php/xdebug.ini`:

```ini
xdebug.mode=debug
xdebug.start_with_request=yes
xdebug.client_host=host.docker.internal
xdebug.client_port=9003
xdebug.log_level=0
```

El IDE debe escuchar en el puerto `9003`.
