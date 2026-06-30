# Documentación Técnica — Catálogo de Películas
**Curso:** Desarrollo de Aplicaciones en Internet  
**Framework:** Laravel 12 · PHP 8.2 · SQLite · Docker

---

Esta carpeta contiene toda la documentación técnica del proyecto para efectos de sustentación, auditoría y onboarding de nuevos desarrolladores.

## Índice de Documentos

| # | Documento | Descripción |
|---|---|---|
| 1 | [01_modelo_entidad_relacion.md](./01_modelo_entidad_relacion.md) | Diagrama DER + descripción de tablas y reglas de negocio implementadas en la BD |
| 2 | [02_arquitectura_sistema.md](./02_arquitectura_sistema.md) | Stack tecnológico, diagrama MVC, estructura de carpetas y decisiones de diseño |
| 3 | [03_flujos_casos_de_uso.md](./03_flujos_casos_de_uso.md) | Diagramas de flujo por rol (Visitante, Usuario, Admin) y tabla de rutas completa |
| 4 | [04_manual_despliegue.md](./04_manual_despliegue.md) | Instrucciones paso a paso para levantar el proyecto desde cero con Docker |

---

## Resumen del Proyecto

**Catálogo de Películas** es una aplicación web full-stack que implementa un sistema de gestión de contenido (CMS) con dos tipos de roles de usuario.

### Funcionalidades implementadas

**Portal Público (todos los visitantes):**
- Catálogo de películas con grid de tarjetas y paginación (8 por página)
- Buscador por título y género
- Vista de detalle por película con promedio de calificaciones y reseñas

**Usuarios Registrados:**
- Sistema de registro e inicio de sesión (Laravel Breeze)
- Formulario para dejar reseña con rating (1–5 estrellas) y comentario
- Restricción de 1 reseña por usuario por película

**Panel de Administración (`/admin/*`):**
- CRUD completo de películas (Crear, Leer, Actualizar, Eliminar)
- Subida y reemplazo de imágenes (almacenadas en `storage/`)
- Búsqueda rápida en el panel
- Soft Delete (las películas eliminadas desaparecen del portal pero persisten en el panel)
- Acceso restringido mediante `AdminMiddleware`

### Credenciales de prueba rápida

| Rol | Email | Contraseña |
|---|---|---|
| Admin | `admin@test.com` | `password` |
| Usuario Demo | `user@mail.com` | `dedocasa12T#` |

### Comando para levantar el servidor

```powershell
docker run --rm -it -p 8000:8000 -v "${PWD}:/app" -w "/app" php:8.2-cli php artisan serve --host=0.0.0.0
```

Accede en: **http://localhost:8000**
