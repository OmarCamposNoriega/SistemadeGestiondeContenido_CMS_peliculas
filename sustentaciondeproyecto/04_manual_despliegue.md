# Manual de Despliegue y Configuración
**Proyecto:** Catálogo de Películas — Laravel 12  
**Entornos Soportados:** Nativo (Windows) y Docker

> [!TIP]
> Este proyecto soporta dos modos de ejecución. Puedes elegir el **Modo Nativo** si ya tienes PHP y Node instalados, o el **Modo Docker** si prefieres un entorno limpio sin instalaciones globales.

---

## Paso 1: Navegar a la carpeta del proyecto

Abre una terminal (PowerShell en Windows) y sitúate en la carpeta del proyecto:

```powershell
cd catalogo-peliculas
```

---

## Paso 2: Instalar dependencias de PHP

**Opción A (Nativo en Windows):**
Requiere tener Composer instalado globalmente.
```powershell
composer install
```

**Opción B (Docker):**
```powershell
docker run --rm -v "${PWD}:/app" -w "/app" composer:latest install
```

---

## Paso 3: Instalar dependencias de JavaScript y compilar CSS

**Opción A (Nativo en Windows):**
Requiere tener Node.js y pnpm instalados globalmente.
```powershell
pnpm install
pnpm run build
```

**Opción B (Docker):**
```powershell
docker run --rm -v "${PWD}:/app" -w "/app" node:22-alpine sh -c "corepack enable && pnpm install && pnpm run build"
```

---

## Paso 4: Configurar el archivo de entorno

El archivo `.env` ya existe en el repositorio con la configuración necesaria para desarrollo local. Verificar que estas líneas estén presentes:

```env
APP_NAME="Catálogo de Películas"
APP_ENV=local
APP_KEY=base64:...        # ya generado
APP_URL=http://localhost:8000
APP_LOCALE=es
APP_FALLBACK_LOCALE=es
DB_CONNECTION=sqlite
```

*(En modo nativo Windows, Laravel 12 maneja la ruta de SQLite automáticamente. En Docker, puede que necesites ajustar `DB_DATABASE` a una ruta absoluta dentro del contenedor).*

---

## Paso 5: Ejecutar migraciones y seeders

Este comando crea la base de datos SQLite, ejecuta todas las migraciones y carga los datos de ejemplo (8 películas + 1 usuario admin + 1 usuario demo):

**Opción A (Nativo en Windows):**
```powershell
php artisan migrate --seed
```

**Opción B (Docker):**
```powershell
docker run --rm -v "${PWD}:/app" -w "/app" php:8.2-cli php artisan migrate --seed
```

> Si la base de datos ya existe y quieres empezar desde cero, añade `:fresh` (ej. `php artisan migrate:fresh --seed`).

---

## Paso 6: Crear el enlace simbólico de Storage

Para que las imágenes subidas sean accesibles públicamente desde el navegador:

**Opción A (Nativo en Windows):**
```powershell
php artisan storage:link
```

**Opción B (Docker):**
```powershell
docker run --rm -v "${PWD}:/app" -w "/app" php:8.2-cli php artisan storage:link
```

---

## Paso 7: Levantar el servidor de desarrollo

**Opción A (Nativo en Windows):**
```powershell
php artisan serve
```

**Opción B (Docker):**
```powershell
docker run --rm -it -p 8000:8000 -v "${PWD}:/app" -w "/app" php:8.2-cli php artisan serve --host=0.0.0.0
```

Abre tu navegador en: **http://localhost:8000**
> Para detener el servidor, presiona `Ctrl + C` en la terminal.

---

## Credenciales de Prueba

| Tipo de Usuario | Email | Contraseña | Acceso |
|---|---|---|---|
| **Administrador** | `admin@catalogo.com` | `password` | Panel admin `/admin/dashboard` + portal público |
| **Usuario Demo** | `user@catalogo.com` | `password` | Solo portal público + reseñas |
| **Nuevo Registro** | Tu correo | Tu contraseña | Igual que usuario demo |

---

## Comandos Rápidos (Resumen)

| Tarea | Modo Nativo | Modo Docker |
|---|---|---|
| Instalar PHP | `composer install` | `docker run --rm -v "${PWD}:/app" -w "/app" composer:latest install` |
| Instalar JS | `pnpm install` | `docker run --rm -v "${PWD}:/app" -w "/app" node:22-alpine sh -c "corepack enable && pnpm install"` |
| Compilar CSS/JS | `pnpm run build` | (incluido arriba) |
| Migrar + Sembrar | `php artisan migrate --seed` | `docker run --rm -v "${PWD}:/app" -w "/app" php:8.2-cli php artisan migrate --seed` |
| Link de Storage | `php artisan storage:link` | `docker run --rm -v "${PWD}:/app" -w "/app" php:8.2-cli php artisan storage:link` |
| Servir | `php artisan serve` | `docker run --rm -it -p 8000:8000 -v "${PWD}:/app" -w "/app" php:8.2-cli php artisan serve --host=0.0.0.0` |

---

## Solución de Problemas Frecuentes

| Síntoma | Solución |
|---|---|
| Error 500 al cargar la web | Ejecutar `php artisan optimize` para limpiar la caché |
| "No application encryption key" | El archivo `.env` no tiene `APP_KEY`. Ejecutar `php artisan key:generate` |
| Las imágenes no se ven | El enlace de Storage no existe. Ejecutar `php artisan storage:link` |
| "No such table: movies" | Las migraciones no se ejecutaron. Ejecutar `php artisan migrate --seed` |
| Error 403 al entrar al admin | El usuario no tiene `role = admin`. Verificar credenciales del seeder |
| Estilos CSS no se aplican | El CSS no está compilado. Ejecutar `pnpm run build` o correr `pnpm run dev` en otra terminal |
| Error con pnpm y esbuild | Ejecutar `pnpm approve-builds esbuild` y luego `pnpm install` nuevamente |
