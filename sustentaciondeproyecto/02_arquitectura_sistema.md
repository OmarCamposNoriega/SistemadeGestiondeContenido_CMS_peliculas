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
| **Frontend CSS** | Tailwind CSS | 4.x | Estilos utilitarios |
| **Motor de Vistas** | Blade (Laravel) | — | Plantillas del lado servidor |
| **Compilador Frontend** | Vite | 6.x | Compilación de CSS/JS |
| **Gestor de Paquetes JS** | pnpm | 11.x | Dependencias de Node |
| **Gestor de Paquetes PHP** | Composer | 2.x | Dependencias de PHP |
| **Entorno de Ejecución** | Docker | — | Contenedor efímero (sin instalación global) |

---

## Diagrama de Arquitectura MVC

```mermaid
graph TB
    subgraph "Navegador (Cliente)"
        Browser["Navegador Web"]
    end

    subgraph "Servidor Laravel (Docker - php:8.2-cli)"
        Router["Router<br/>routes/web.php"]

        subgraph "Capa de Middleware"
            AuthMW["auth<br/>(Laravel Breeze)"]
            AdminMW["admin<br/>(AdminMiddleware)"]
        end

        subgraph "Controladores (Controller)"
            MC["MovieController<br/>index · show"]
            RC["ReviewController<br/>store"]
            AMC["AdminMovieController<br/>index·create·store·edit·update·destroy"]
        end

        subgraph "Modelos (Model / Eloquent ORM)"
            UM["User<br/>isAdmin()"]
            MM["Movie<br/>SoftDeletes · averageRating()"]
            RM["Review<br/>user() · movie()"]
        end

        subgraph "Vistas (View / Blade Templates)"
            V_HOME["movies/index.blade.php<br/>(Catálogo Público)"]
            V_SHOW["movies/show.blade.php<br/>(Detalle + Reseñas)"]
            V_ADMIN["admin/movies/*.blade.php<br/>(Panel Backoffice)"]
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
│   │   │       └── AdminMovieController.php  # Backoffice (CRUD)
│   │   ├── Middleware/
│   │   │   └── AdminMiddleware.php        # Protección del panel admin
│   │   └── Requests/
│   │       └── MovieRequest.php           # Validación de formularios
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
│       │   ├── index.blade.php            # Home / Catálogo público
│       │   └── show.blade.php             # Detalle de película
│       └── admin/movies/
│           ├── index.blade.php            # Dashboard admin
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
SQLite no requiere un servidor de base de datos separado como MySQL o PostgreSQL. El archivo `database.sqlite` es autocontenido y fácilmente transportable(util en github y replicacion).

### ¿Por qué Docker en lugar de instalar PHP globalmente?
Docker permite levantar un entorno PHP limpio y reproducible sin "contaminar" el sistema operativo del desarrollador. Cada ejecución es efímera (`--rm`).

### ¿Por qué Soft Deletes en Movies?
El Soft Delete permite al administrador "eliminar" una película visualmente (desaparece del portal público) sin perder el registro histórico de reseñas y datos asociados.
