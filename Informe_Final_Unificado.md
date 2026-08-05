# Arquitectura del Sistema
**Proyecto:** Catálogo de Películas  
**Patrón:** MVC (Modelo - Vista - Controlador)

---

## Stack Tecnológico

| Capa | Tecnología | Versión | Rol |
|---|---|---|---|
| **Lenguaje de Backend** | PHP | 8.2 | Motor del servidor |
| **Framework Backend** | Laravel | 12.x | MVC, ORM, Routing, Auth |
| **Base de Datos** | SQLite | 3 | Almacenamiento relacional local |
| **ORM** | Eloquent (Laravel) | — | Mapeo objeto-relacional |
| **Auth Scaffolding** | Laravel Breeze | — | Login, Registro, Perfil |
| **Frontend CSS** | Tailwind CSS | 3.x | Estilos utilitarios |
| **Motor de Vistas** | Blade (Laravel) | — | Plantillas del lado servidor |
| **Compilador Frontend** | Vite | 6.x | Compilación de CSS/JS |
| **Gestor de Paquetes JS** | pnpm | — | Dependencias de Node |
| **Gestor de Paquetes PHP** | Composer | 2.x | Dependencias de PHP |
| **Entorno de Ejecución** | Docker / Nativo | — | Soporte dual para ejecución |

---

## Diagrama de Arquitectura MVC

```mermaid
graph TB
    subgraph "Navegador (Cliente)"
        Browser["Navegador Web"]
    end

    subgraph "Servidor Laravel (Docker o Nativo Windows)"
        Router["Router<br/>routes/web.php"]

        subgraph "Capa de Middleware"
            AuthMW["auth<br/>(Laravel Breeze)"]
            AdminMW["admin<br/>(AdminMiddleware)"]
        end

        subgraph "Controladores (Controller)"
            MC["MovieController<br/>index · show"]
            RC["ReviewController<br/>store"]
            AMC["AdminMovieController<br/>index·create·store·edit·update·destroy·restore"]
        end

        subgraph "Form Requests"
            MR["MovieRequest<br/>Validación CRUD películas"]
            RR["ReviewRequest<br/>Validación de reseñas"]
        end

        subgraph "Modelos (Model / Eloquent ORM)"
            UM["User<br/>isAdmin()"]
            MM["Movie<br/>SoftDeletes · averageRating()"]
            RM["Review<br/>user() · movie()"]
        end

        subgraph "Vistas (View / Blade Templates)"
            V_HOME["movies/index.blade.php<br/>(Hero + Catálogo con grid)"]
            V_SHOW["movies/show.blade.php<br/>(Detalle + Estrellas SVG + Reseñas)"]
            V_ADMIN["admin/movies/*.blade.php<br/>(Panel Backoffice + Restore)"]
        end

        Storage["Storage<br/>storage/app/public/movies/"]
    end

    subgraph "Base de Datos"
        DB[("SQLite<br/>database.sqlite")]
    end

    Browser -- "HTTP Request" --> Router
    Router --> AuthMW
    AuthMW --> AdminMW
    Router --> MC & RC
    AdminMW --> AMC
    MC --> MM --> DB
    RC --> RM --> DB
    AMC --> MM
    AMC --> Storage
    MC --> V_HOME
    MC --> V_SHOW
    AMC --> V_ADMIN
    V_HOME & V_SHOW & V_ADMIN -- "HTML Response" --> Browser
```

---

## Estructura de Carpetas del Proyecto

```
catalogo-peliculas/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── MovieController.php        # Portal público
│   │   │   ├── ReviewController.php       # Reseñas de usuarios
│   │   │   └── Admin/
│   │   │       └── AdminMovieController.php  # Backoffice (CRUD + Restore)
│   │   ├── Middleware/
│   │   │   └── AdminMiddleware.php        # Protección del panel admin
│   │   └── Requests/
│   │       ├── MovieRequest.php           # Validación de películas
│   │       └── ReviewRequest.php          # Validación de reseñas
│   └── Models/
│       ├── User.php                       # Modelo usuario + isAdmin()
│       ├── Movie.php                      # Modelo película + SoftDeletes
│       └── Review.php                     # Modelo reseña
├── bootstrap/
│   └── app.php                            # Registro del alias 'admin' del middleware
├── database/
│   ├── migrations/                        # Definición del esquema de BD
│   └── seeders/
│       ├── AdminSeeder.php                # Crea usuario admin de prueba
│       ├── MovieSeeder.php                # 8 películas de ejemplo
│       └── DatabaseSeeder.php             # Orquestador de seeders
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── navigation.blade.php       # Barra de navegación adaptable
│       ├── movies/
│       │   ├── index.blade.php            # Hero + Catálogo público (grid 3 cols)
│       │   └── show.blade.php             # Detalle + Estrellas SVG + Reseñas
│       └── admin/movies/
│           ├── index.blade.php            # Dashboard con stats, tabla y restore
│           ├── create.blade.php           # Formulario de creación
│           ├── edit.blade.php             # Formulario de edición
│           └── _form.blade.php            # Parcial de campos compartidos
├── routes/
│   └── web.php                            # Definición de todas las rutas
└── storage/
    └── app/public/movies/                 # Imágenes subidas por el admin
```

---

## Decisiones de Diseño

### ¿Por qué SQLite?
SQLite no requiere un servidor de base de datos separado como MySQL o PostgreSQL. El archivo `database.sqlite` es autocontenido y fácilmente transportable (útil en GitHub y replicación).

### ¿Por qué soporte dual (Docker y Nativo)?
Se implementó un soporte dual para asegurar que la aplicación sea **flexible**.
- **Docker** se usa para mantener un entorno limpio y portátil, permitiendo levantar el proyecto sin ensuciar el sistema con dependencias globales.
- **Nativo (Windows)** permite aprovechar las instalaciones existentes de PHP y Composer del desarrollador, mejorando la velocidad y eliminando la barrera de entrada para quienes no están familiarizados con Docker.

### ¿Por qué Soft Deletes en Movies?
El Soft Delete permite al administrador "eliminar" una película visualmente (desaparece del portal público) sin perder el registro histórico de reseñas y datos asociados. El admin puede restaurar películas eliminadas directamente desde el panel con un botón "Restaurar".

### ¿Por qué Form Requests?
La validación se maneja mediante Form Requests dedicados (`MovieRequest`, `ReviewRequest`) en lugar de validación inline en los controladores. Esto mantiene la lógica de validación separada, es reutilizable y facilita las pruebas.

### ¿Por qué estrellas SVG en lugar de texto?
Las calificaciones se muestran con estrellas SVG (llenas/vacías) en lugar del carácter `★`. Esto garantiza consistencia visual entre navegadores y plataformas, y permite interactividad en el formulario de reseña donde el usuario selecciona su calificación haciendo clic en las estrellas.
# Diagrama Entidad-Relación (DER)
**Proyecto:** Catálogo de Películas  
**Framework:** Laravel 12 · Base de Datos: SQLite  

---

## Diagrama

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email
        string password
        string role "default: user | admin"
        timestamp email_verified_at
        timestamps created_at
        timestamps updated_at
    }

    MOVIES {
        bigint id PK
        string title
        text description
        string genre
        string director
        integer year
        string image "nullable - ruta en storage"
        timestamp deleted_at "nullable - Soft Delete"
        timestamps created_at
        timestamps updated_at
    }

    REVIEWS {
        bigint id PK
        bigint user_id FK
        bigint movie_id FK
        text comment
        integer rating "entre 1 y 5"
        timestamps created_at
        timestamps updated_at
    }

    USERS ||--o{ REVIEWS : "escribe"
    MOVIES ||--o{ REVIEWS : "recibe"
```

---

## Descripción de Tablas

### `users`
Tabla generada por Laravel Breeze. Extendida con el campo `role` mediante una migración adicional.

| Campo | Tipo | Descripción |
|---|---|---|
| `id` | BIGINT (PK) | Identificador único auto-incremental |
| `name` | VARCHAR | Nombre del usuario |
| `email` | VARCHAR (UNIQUE) | Correo electrónico único |
| `password` | VARCHAR | Contraseña hasheada (bcrypt) |
| `role` | VARCHAR | Rol del usuario: `user` (default) o `admin` |
| `created_at / updated_at` | TIMESTAMP | Auditoría de creación y modificación |

### `movies`
Tabla principal del catálogo. Implementa **Soft Deletes** (`deleted_at`) para no perder el registro al eliminar.

| Campo | Tipo | Descripción |
|---|---|---|
| `id` | BIGINT (PK) | Identificador único auto-incremental |
| `title` | VARCHAR | Título de la película |
| `description` | TEXT | Sinopsis de la película |
| `genre` | VARCHAR | Género cinematográfico |
| `director` | VARCHAR | Nombre del director |
| `year` | INTEGER | Año de estreno |
| `image` | VARCHAR (nullable) | Ruta relativa al archivo de imagen en `storage/app/public/movies/` |
| `deleted_at` | TIMESTAMP (nullable) | Si es `NULL`, la película está activa. Si tiene fecha, fue eliminada (Soft Delete) |

### `reviews`
Tabla de reseñas que actúa como tabla intermedia entre `users` y `movies`. Tiene una **clave única compuesta** `(user_id, movie_id)` para garantizar que un mismo usuario solo pueda dejar una reseña por película.

| Campo | Tipo | Descripción |
|---|---|---|
| `id` | BIGINT (PK) | Identificador único auto-incremental |
| `user_id` | BIGINT (FK → users.id) | Usuario que dejó la reseña. Si el usuario se elimina, la reseña también (CASCADE) |
| `movie_id` | BIGINT (FK → movies.id) | Película reseñada. Si la película se elimina, la reseña también (CASCADE) |
| `comment` | TEXT | Texto del comentario (mínimo 10 caracteres) |
| `rating` | INTEGER | Calificación del 1 al 5 |

---

## Reglas de Negocio Implementadas

- ✅ **Un usuario = máximo 1 reseña por película** (enforced en BD via `UNIQUE(user_id, movie_id)` y en controlador).
- ✅ **Imágenes no se guardan en la BD**, solo su ruta relativa. El archivo físico vive en `storage/app/public/movies/`.
- ✅ **Soft Delete en Movies**: Al eliminar una película, el campo `deleted_at` se rellena con la fecha actual. La película desaparece del portal público pero el admin la sigue viendo con estado "Eliminada".
- ✅ **Eliminación en cascada en Reviews**: Si se borra un usuario o una película de la BD, sus reseñas asociadas se eliminan automáticamente.
# Flujos de Usuario y Casos de Uso
**Proyecto:** Catálogo de Películas  

---

## Roles del Sistema

| Rol | Descripción | Acceso |
|---|---|---|
| **Visitante** | Usuario no autenticado | Solo lectura del catálogo público |
| **Usuario Registrado** | Tiene cuenta creada | Lectura + puede dejar reseñas |
| **Administrador** | Rol `admin` asignado manualmente | Acceso total al backoffice (CRUD + Restore) |

---

## Flujo 1: Visitante (No Autenticado)

```mermaid
flowchart TD
    A(["Visitante llega al sitio"]) --> B["GET / — Hero + Catálogo"]
    B --> C{"¿Busca por título o género?"}
    C -- Sí --> D["Escribe en buscador del hero\n?buscar=..."]
    D --> B
    C -- No --> E["Selecciona una película del grid"]
    E --> F["GET /peliculas/:id — Vista de Detalle"]
    F --> G["Lee información de la película\n(calificación con estrellas SVG)\ny reseñas existentes"]
    G --> H{"¿Quiere dejar una reseña?"}
    H -- Sí --> I["Ve el mensaje: 'Inicia sesión para dejar una reseña'"]
    I --> J["Clic en 'Inicia sesión'"]
    J --> K["GET /login — Formulario de Login"]
    K --> L{"¿Tiene cuenta?"}
    L -- No --> M["GET /register — Formulario de Registro"]
    M --> N["Crea su cuenta\nRol asignado automáticamente: 'user'"]
    N --> F
    L -- Sí --> O["Ingresa credenciales"]
    O --> F
    H -- No --> B
```

---

## Flujo 2: Usuario Registrado (Autenticado)

```mermaid
flowchart TD
    A(["Usuario inicia sesión"]) --> B["Redirigido al Catálogo (Home)"]
    B --> C["Selecciona una película"]
    C --> D["GET /peliculas/:id — Vista de Detalle"]
    D --> E{"¿Ya dejó una reseña en esta película?"}
    E -- No --> F["Ve el formulario de reseña\n(estrellas SVG clickeables + textarea)"]
    F --> G["Hace clic en las estrellas para calificar (1-5)\ny escribe comentario (mín. 10 chars)"]
    G --> H["Envía: POST /peliculas/:id/resena"]
    H --> I{"¿Validación OK?"}
    I -- No --> J["Laravel devuelve errores de validación\nal formulario (sin perder los datos)"]
    J --> G
    I -- Sí --> K["Reseña guardada en BD\nRedirige de vuelta con mensaje de éxito"]
    K --> D
    E -- Sí --> L["Ve mensaje: 'Ya enviaste una reseña'\nFormulario NO se muestra de nuevo"]
    D --> M["Puede navegar de vuelta al catálogo\n← Volver al catálogo"]
```

---

## Flujo 3: Administrador (Backoffice)

```mermaid
flowchart TD
    A(["Admin inicia sesión\nadmin@catalogo.com"]) --> B["Navbar muestra link 'Admin'"]
    B --> C["GET /admin/dashboard\nAdminMiddleware valida rol = admin"]
    C --> D["Ve tarjetas de stats (total, activas, eliminadas)\ny tabla con TODAS las películas"]
    
    D --> E{"¿Qué acción toma?"}

    E -- "Crear película" --> F["GET /admin/peliculas/create"]
    F --> G["Llena formulario: título, descripción,\ngénero, director, año, imagen"]
    G --> H["POST /admin/peliculas"]
    H --> I{"¿Validación OK?"}
    I -- No --> J["Errores mostrados en formulario"]
    J --> G
    I -- Sí --> K["Película creada, imagen guardada\nen storage. Redirige al dashboard."]
    K --> D

    E -- "Editar película" --> L["GET /admin/peliculas/:id/edit"]
    L --> M["Modifica campos deseados\n(puede o no cambiar imagen)"]
    M --> N["PUT /admin/peliculas/:id"]
    N --> O["Película actualizada\nSi hay nueva imagen, reemplaza la anterior"]
    O --> D

    E -- "Eliminar película" --> P["Confirmación de eliminación"]
    P --> Q["DELETE /admin/peliculas/:id"]
    Q --> R["Soft Delete: se llena deleted_at\nPelícula desaparece del portal público\npero sigue visible en el panel con estado Eliminada"]
    R --> D

    E -- "Restaurar película" --> T["PATCH /admin/peliculas/:id/restore"]
    T --> U["Se limpia deleted_at\nPelícula vuelve a aparecer en el portal público\ncon estado Activa"]
    U --> D

    E -- "Buscar" --> S["Escribe en buscador del panel\n(busca por título o género)"]
    S --> D
```

---

## Flujo 4: Control de Acceso (Middleware)

```mermaid
flowchart LR
    Request["HTTP Request\na /admin/*"] --> AuthCheck{"¿Está autenticado?(Middleware: auth)"}
    AuthCheck -- No --> Login["Redirige a /login"]
    AuthCheck -- Sí --> RoleCheck{"¿Es admin?(Middleware: AdminMiddleware\nuser->isAdmin())"}
    RoleCheck -- No --> Error403["Abort 403 Unauthorized Action"]
    RoleCheck -- Sí --> Controller["Accede al AdminMovieController"]
```

---

## Tabla de Rutas del Sistema

| Método | URL | Middleware | Controlador | Descripción |
|---|---|---|---|---|
| GET | `/` | — | MovieController@index | Hero + Catálogo público con paginación, búsqueda por título/género (3 cols) |
| GET | `/peliculas/{id}` | — | MovieController@show | Detalle de película con estrellas SVG + reseñas |
| POST | `/peliculas/{id}/resena` | auth | ReviewController@store | Guardar reseña (validada con ReviewRequest, 1 por usuario/película) |
| GET | `/admin/dashboard` | auth, admin | AdminMovieController@index | Panel con stats + tabla de películas (incluye eliminadas), búsqueda por título/género |
| GET | `/admin/peliculas/create` | auth, admin | AdminMovieController@create | Formulario nueva película |
| POST | `/admin/peliculas` | auth, admin | AdminMovieController@store | Guardar nueva película (validada con MovieRequest) |
| GET | `/admin/peliculas/{id}/edit` | auth, admin | AdminMovieController@edit | Formulario editar película |
| PUT | `/admin/peliculas/{id}` | auth, admin | AdminMovieController@update | Actualizar película |
| DELETE | `/admin/peliculas/{id}` | auth, admin | AdminMovieController@destroy | Soft delete de película |
| PATCH | `/admin/peliculas/{id}/restore` | auth, admin | AdminMovieController@restore | Restaurar película eliminada |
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
