# Gestor de Proyectos y Tareas

Aplicación web full stack desarrollada en **Laravel** para la administración de proyectos, clasificación mediante etiquetas con datos en tabla pivote, control de acceso basado en roles, gestión de archivos adjuntos, notificaciones por correo electrónico y pruebas automatizadas.

## Características Principales

- **Autenticación y Roles:** Registro e inicio de sesión con Laravel Breeze y diferenciación de roles (`admin` y `user`).
- **Autorización con Políticas (`ProjectPolicy`):** Los administradores pueden visualizar, editar y eliminar cualquier proyecto; los usuarios estándar solo pueden modificar o eliminar los proyectos de su propiedad.
- **Relaciones de Base de Datos:**
  - `1:N` entre `User` y `Project`.
  - `1:N` entre `Project` y `Attachment` (archivos adjuntos).
  - `N:M` entre `Project` y `Tag` con columna adicional (`assigned_note`) en la tabla pivote `project_tag`.
- **Optimización de Consultas:** Implementación de Eager Loading (`with(['user', 'tags', 'attachments'])`) para evitar el problema N+1 y uso de `SoftDeletes`.
- **Gestión de Archivos:** Carga múltiple, descarga segura y eliminación de documentos adjuntos por proyecto.
- **Notificaciones por Correo:** Envío automático de correo en formato Markdown (`ProjectCreatedMail`) al registrar un nuevo proyecto.
- **Testing Automatizado:** Suite de pruebas de características escrita con **Pest PHP**.

## Requisitos del Entorno

- PHP >= 8.2
- Composer
- Node.js y NPM

## Instalación y Puesta en Marcha

1. **Clonar el repositorio:**
   ```bash
   git clone <URL_DE_TU_REPOSITORIO>
   cd gestor-proyectos