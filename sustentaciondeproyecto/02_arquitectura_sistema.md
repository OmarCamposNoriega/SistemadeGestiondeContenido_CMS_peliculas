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
