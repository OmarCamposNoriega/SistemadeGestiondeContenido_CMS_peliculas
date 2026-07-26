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
