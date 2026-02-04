# Comandos para Configurar la Base de Datos

## 1. Limpiar caché de configuración
```bash
php artisan config:clear
```

## 2. Ejecutar migraciones
```bash
php artisan migrate
```

## 3. Poblar con datos iniciales
```bash
php artisan db:seed
```

## Verificar en PHPMyAdmin
- Abrir: http://localhost/phpmyadmin
- Base de datos: `serenazgo_db`
- Tablas creadas:
  - `tipos_incidencias` (7 registros)
  - `unidades` (9 registros)
  - `incidencias` (vacía, lista para reportes)
  - `asignaciones` (vacía)
  - `evidencias` (vacía)
