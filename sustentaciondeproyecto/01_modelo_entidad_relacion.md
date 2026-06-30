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
