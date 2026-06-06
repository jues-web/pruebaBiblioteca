# Biblioteca Digital

Una aplicación web sencilla para la gestión y descarga de libros digitales, construida con Laravel 11.

## Requisitos
- Docker y Docker Compose
- (No se requiere tener PHP o Composer instalados localmente)

## Instalación y Ejecución

1. Clonar este repositorio y navegar al directorio raíz.
2. Iniciar los contenedores usando Docker Compose:
   ```bash
   docker compose up -d
   ```
3. Instalar las dependencias de PHP (si no se han instalado):
   ```bash
   docker compose exec app composer install
   ```
4. Ejecutar las migraciones y seeders para preparar la base de datos:
   ```bash
   docker compose exec app php artisan migrate --seed
   ```
5. Crear el enlace simbólico para poder ver las portadas de los libros:
   ```bash
   docker compose exec app php artisan storage:link
   ```

La aplicación estará disponible en [http://localhost:8000](http://localhost:8000).

## Credenciales de Administrador
Para acceder al panel de administración y gestionar (crear, editar, eliminar) los libros, ingresa a `/login` con:

- **Email:** `admin@biblioteca.com`
- **Contraseña:** `admin123`

## Características
- **Catálogo Público:** Listado completo de libros con portada, título, autor y año.
- **Detalle de Libro:** Vista individual con la descripción del libro y opción de descargar el archivo.
- **Panel de Administrador:** CRUD completo (Crear, Leer, Actualizar, Eliminar) para libros, incluyendo subida de portadas (imágenes) y archivos de libros (PDF, EPUB, etc).
- **Diseño Responsivo:** Interfaz moderna y adaptable a dispositivos móviles utilizando CSS puro.
