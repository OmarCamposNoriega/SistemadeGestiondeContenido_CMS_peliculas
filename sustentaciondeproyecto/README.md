# Documentación Técnica — Catálogo de Películas
**Curso:** Desarrollo de Aplicaciones en Internet  
**Framework:** Laravel 12 · PHP 8.2 · SQLite · Soporte Dual (Docker / Nativo)

---

Esta carpeta contiene toda la documentación técnica del proyecto para efectos de sustentación, auditoría y onboarding de nuevos desarrolladores.

## Índice de Documentos

| # | Documento | Descripción |
|---|---|---|
| 1 | [01_modelo_entidad_relacion.md](./01_modelo_entidad_relacion.md) | Diagrama DER + descripción de tablas y reglas de negocio implementadas en la BD |
| 2 | [02_arquitectura_sistema.md](./02_arquitectura_sistema.md) | Stack tecnológico, diagrama MVC, estructura de carpetas y decisiones de diseño |
| 3 | [03_flujos_casos_de_uso.md](./03_flujos_casos_de_uso.md) | Diagramas de flujo por rol (Visitante, Usuario, Admin) y tabla de rutas completa |
| 4 | [04_manual_despliegue.md](./04_manual_despliegue.md) | Instrucciones paso a paso para levantar el proyecto desde cero con Docker o modo nativo |

---

## Resumen del Proyecto

**Catálogo de Películas** es una aplicación web full-stack que implementa un sistema de gestión de contenido (CMS) con dos tipos de roles de usuario.

### Funcionalidades implementadas

**Portal Público (todos los visitantes):**
- Hero section con buscador integrado (busca por título y género)
- Catálogo de películas con grid de tarjetas (3 columnas en desktop), paginación (8 por página)
- Tarjetas con imagen, badge de género, estrella SVG de calificación y descripción truncada
- Vista de detalle por película con estrellas SVG visuales, metadata (año, director) y reseñas
- Footer con créditos del proyecto

**Usuarios Registrados:**
- Sistema de registro e inicio de sesión (Laravel Breeze)
- Formulario para dejar reseña con estrellas SVG clickeables (1–5) y comentario
- Validación mediante `ReviewRequest` (Form Request dedicado)
- Restricción de 1 reseña por usuario por película

**Panel de Administración (`/admin/*`):**
- CRUD completo de películas (Crear, Leer, Actualizar, Eliminar)
- Subida y reemplazo de imágenes (almacenadas en `storage/`)
- Búsqueda por título y género en el panel
- Tarjetas de estadísticas (total, activas, eliminadas)
- Soft Delete con botón de **Restaurar** para recuperar películas eliminadas
- Acceso restringido mediante `AdminMiddleware`
- Validación mediante `MovieRequest` (Form Request dedicado)

### Credenciales de prueba rápida

| Rol | Email | Contraseña |
|---|---|---|
| Admin | `admin@catalogo.com` | `password` |
| Usuario Demo | `user@catalogo.com` | `password` |

### Comando para levantar el servidor

**Opción A (Nativo en Windows):**
```powershell
php artisan serve
```

**Opción B (Docker):**
```powershell
docker run --rm -it -p 8000:8000 -v "${PWD}:/app" -w "/app" php:8.2-cli php artisan serve --host=0.0.0.0
```

Accede en: **http://localhost:8000**
