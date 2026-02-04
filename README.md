# Sistema de Gestión de Incidencias - Serenazgo Distrital

Este proyecto utiliza una arquitectura de **Monolito Modular** con Laravel 11, optimizada para rendimiento y mantenibilidad usando principios de DDD (Domain Driven Design).

## Arquitectura
- `app/Dominio`: Lógica de negocio pura (independiente de Laravel).
- `app/Infraestructura`: Persistencia (Eloquent), Servicios Externos, Repositorios.
- `app/Models`: Modelos Eloquent estándar.
- `resources/views`: Interfaz de usuario basada en Blade + Tailwind CSS.
- `routes/web.php`: Rutas para la aplicación web.
- `routes/api.php`: Endpoints para integraciones o móvil.

## Entorno de Desarrollo (Docker)

### Prerrequisitos
- Docker Desktop instalado y corriendo.

### Instalación
1. Clonar el repositorio.
2. Levantar los contenedores:
   ```bash
   docker-compose up -d --build
   ```
3. Instalar dependencias (primera vez):
   ```bash
   docker-compose exec app composer install
   docker-compose exec app npm install
   docker-compose exec app npm run build
   ```
4. Ejecutar migraciones:
   ```bash
   docker-compose exec app php artisan migrate
   ```

### Accesos Rápidos
- **Web Frontend**: [http://localhost:8080](http://localhost:8080)
- **API Backend**: [http://localhost:8000](http://localhost:8000)
- **PHPMyAdmin**: [http://localhost:8081](http://localhost:8081)

## Tecnologías
- **Backend**: Laravel 11 (PHP 8.2)
- **Frontend**: Blade, Tailwind CSS, Vite
- **Base de Datos**: MySQL 8.0
- **Caché**: Redis
