# Manual de Despliegue y Configuración
**Proyecto:** Catálogo de Películas — Laravel 12 en Docker  
**Prerequisito único:** Tener [Docker Desktop](https://www.docker.com/products/docker-desktop/) instalado y corriendo.

> [!IMPORTANT]
> Este proyecto sigue la regla de **no instalar nada globalmente** (ni PHP, ni Composer, ni Node.js). Todo se ejecuta mediante contenedores Docker efímeros.

---

## Paso 1: Navegar a la carpeta del proyecto

Abre una terminal (PowerShell en Windows) y sitúate en la carpeta del proyecto:

```powershell
# Cambia esta ruta a donde tengas el proyecto
cd \catalogo-peliculas
```

---

## Paso 2: Instalar dependencias de PHP

```powershell
docker run --rm -v "${PWD}:/app" -w "/app" composer:latest install
```

> Descarga e instala todos los paquetes de `composer.json` en la carpeta `vendor/`.

---

## Paso 3: Instalar dependencias de JavaScript y compilar CSS

```powershell
docker run --rm -v "${PWD}:/app" -w "/app" node:22-alpine sh -c "corepack enable && pnpm install && pnpm run build"
```

> Instala paquetes de Node.js y compila los archivos CSS con Tailwind vía Vite. Los archivos compilados se guardan en `public/build/`.

---

## Paso 4: Configurar el archivo de entorno

El archivo `.env` ya existe en el repositorio con la configuración necesaria para desarrollo local. No requiere cambios si se ejecuta en local. Verificar que estas líneas estén presentes:

```env
APP_NAME="Catálogo de Películas"
APP_ENV=local
APP_KEY=base64:...        # ya generado
DB_CONNECTION=sqlite
DB_DATABASE=/app/database/database.sqlite
```

---

## Paso 5: Ejecutar migraciones y seeders

Este comando crea la base de datos SQLite, ejecuta todas las migraciones y carga los datos de ejemplo (8 películas + 1 usuario admin + 1 usuario demo):

```powershell
docker run --rm -v "${PWD}:/app" -w "/app" php:8.2-cli php artisan migrate --seed
```

> ⚠️ Si la base de datos ya existe y quieres empezar desde cero, usa:
> ```powershell
> docker run --rm -v "${PWD}:/app" -w "/app" php:8.2-cli php artisan migrate:fresh --seed
> ```

---

## Paso 6: Crear el enlace simbólico de Storage

Para que las imágenes subidas sean accesibles públicamente desde el navegador:

```powershell
docker run --rm -v "${PWD}:/app" -w "/app" php:8.2-cli php artisan storage:link
```

> Solo se necesita ejecutar **una vez**. Crea el acceso directo `public/storage` → `storage/app/public`.

---

## Paso 7: Levantar el servidor de desarrollo

```powershell
docker run --rm -it -p 8000:8000 -v "${PWD}:/app" -w "/app" php:8.2-cli php artisan serve --host=0.0.0.0
```

Abre tu navegador en: **http://localhost:8000**

> Para detener el servidor, presiona `Ctrl + C` en la terminal.

---

## Credenciales de Prueba

| Tipo de Usuario | Email | Contraseña | Acceso |
|---|---|---|---|
| **Administrador** | `admin@test.com` | `password` | Panel admin `/admin/dashboard` + portal público |
| **Usuario Demo** | `user@mail.com` | `password` | Solo portal público + reseñas |
| **Nuevo Registro** | Tu correo | Tu contraseña | Igual que usuario demo |

---

## Comandos de Utilidad

| Comando | Descripción |
|---|---|
| `php artisan optimize` | Limpia y regenera el caché de vistas, rutas y configuración |
| `php artisan migrate:fresh --seed` | Resetea y recrea toda la BD con datos de ejemplo |
| `php artisan route:list` | Lista todas las rutas registradas |
| `php artisan make:seeder NombreSeeder` | Crea un nuevo seeder |
| `php artisan make:migration nombre` | Crea una nueva migración |

> Para ejecutar cualquiera de estos comandos usa la forma Docker:
> ```powershell
> docker run --rm -v "${PWD}:/app" -w "/app" php:8.2-cli php artisan [comando]
> ```

---

## Estructura de Archivos Clave para Desarrollo

```
catalogo-peliculas/
├── .env                    # Variables de entorno (APP_KEY, DB_CONNECTION...)
├── composer.json           # Dependencias PHP
├── package.json            # Dependencias JS
├── vite.config.js          # Configuración del compilador CSS/JS
├── database/
│   └── database.sqlite     # Archivo de base de datos (se crea con migrate)
└── storage/
    └── app/public/movies/  # Aquí se guardan las imágenes subidas
```

---

## Solución de Problemas Frecuentes

| Síntoma | Solución |
|---|---|
| Error 500 al cargar la web | Ejecutar `php artisan optimize` para limpiar la caché |
| "No application encryption key" | El archivo `.env` no tiene `APP_KEY`. Ejecutar `php artisan key:generate` |
| Las imágenes no se ven | El enlace de Storage no existe. Ejecutar `php artisan storage:link` |
| "No such table: movies" | Las migraciones no se ejecutaron. Ejecutar `php artisan migrate --seed` |
| Error 403 al entrar al admin | El usuario no tiene `role = admin`. Verificar credenciales del seeder |
| Estilos CSS no se aplican | El CSS no está compilado. Ejecutar `pnpm run build` |
