# Estructura del Proyecto MonitoreoReportesMunicipalidad

Este documento describe la estructura del proyecto Laravel para el sistema de monitoreo y reportes de la municipalidad.

## Descripción General
Este es un proyecto Laravel que implementa un sistema de gestión de incidencias, asignaciones y evidencias para monitoreo municipal. Utiliza PHP en el backend, con JavaScript/Node.js para el frontend.

## Estructura de Carpetas

### Raíz del Proyecto
- **artisan**: Archivo ejecutable PHP que contiene el bootstrap de la consola de Laravel. Con esto, el proyecto carga la aplicación y permite ejecutar comandos como `php artisan migrate` para gestionar la base de datos.
- **composer.json**: Archivo JSON que contiene las dependencias PHP del proyecto y scripts de Composer. Con esto, el proyecto instala paquetes como Laravel y sus componentes mediante `composer install`.
- **package.json**: Archivo JSON que contiene las dependencias JavaScript/Node.js y scripts npm. Con esto, el proyecto instala paquetes como Vite y Tailwind mediante `npm install`.
- **phpunit.xml**: Archivo de configuración XML para PHPUnit. Contiene la configuración de pruebas unitarias y de integración. Con esto, el proyecto ejecuta pruebas con comandos como `phpunit` o `./vendor/bin/phpunit`.
- **vite.config.js**: Archivo JavaScript que contiene la configuración del bundler Vite. Define cómo compilar assets del frontend. Con esto, el proyecto construye y sirve archivos CSS/JS optimizados.
- **tailwind.config.js**: Archivo JavaScript que contiene la configuración de Tailwind CSS. Define temas, plugins y utilidades personalizadas. Con esto, el proyecto genera estilos CSS basados en clases utilitarias.
- **postcss.config.js**: Archivo JavaScript que contiene la configuración de PostCSS. Define plugins como Autoprefixer. Con esto, el proyecto procesa CSS para compatibilidad con navegadores.
- **docker-compose.yml**: Archivo YAML que define servicios Docker (PHP, Nginx, base de datos). Con esto, el proyecto se ejecuta en contenedores mediante `docker-compose up`.
- **setup.sh**: Script Bash que automatiza la configuración inicial. Contiene comandos para instalar dependencias, configurar permisos y preparar el entorno. Con esto, el proyecto se configura rápidamente en un nuevo entorno.
- **README.md**: Archivo Markdown con documentación principal. Contiene instrucciones de instalación, uso y contribución. Con esto, los desarrolladores entienden cómo trabajar en el proyecto.
- **COMANDOS_DB.md**: Archivo Markdown con documentación de comandos de base de datos. Contiene ejemplos de migraciones, seeders y consultas. Con esto, el proyecto facilita la gestión de datos.
- **COMPILAR_ASSETS.md**: Archivo Markdown con guía para compilar assets. Contiene comandos para Vite y Tailwind. Con esto, el proyecto asegura que los assets se compilen correctamente.
- **EVIDENCE_VALIDATION.md**: Archivo Markdown sobre validación de evidencias. Contiene reglas y lógica para validar archivos subidos. Con esto, el proyecto mantiene la integridad de las evidencias.
- **MIGRATION_FIX.md**: Archivo Markdown con notas sobre correcciones en migraciones. Contiene soluciones a problemas comunes. Con esto, el proyecto resuelve issues en cambios de base de datos.
- **SECURITY_ARCHITECTURE.md**: Archivo Markdown sobre arquitectura de seguridad. Contiene políticas, encriptación y medidas de protección. Con esto, el proyecto asegura la confidencialidad de datos.
- **test_integrity.php**: Script PHP que verifica la integridad de pruebas. Contiene funciones para validar tests. Con esto, el proyecto asegura que las pruebas sean confiables.

### app/
Contiene el código principal de la aplicación Laravel.
- **Http/Controllers/**: Controladores que manejan solicitudes HTTP. Cada controlador contiene métodos que procesan rutas y devuelven respuestas. Con esto, el proyecto maneja la lógica de negocio y respuestas API/web.
- **Http/Middleware/**: Middleware que intercepta y procesa solicitudes HTTP. Contienen lógica para autenticación, CORS, etc. Con esto, el proyecto filtra y modifica solicitudes antes de llegar a controladores.
- **Http/Requests/**: Clases de validación de formularios. Contienen reglas de validación para datos entrantes. Con esto, el proyecto valida inputs antes de procesarlos.
- **Models/**: Modelos Eloquent que representan tablas de base de datos. Contienen relaciones, mutadores y métodos. Con esto, el proyecto interactúa con la base de datos de forma orientada a objetos.
- **Policies/**: Políticas de autorización. Contienen lógica para determinar permisos de usuario. Con esto, el proyecto controla acceso a recursos basado en roles.
- **Providers/**: Proveedores de servicios que registran componentes. Contienen bindings para el contenedor de dependencias. Con esto, el proyecto configura servicios como autenticación y cache.

### bootstrap/
Archivos de inicialización de Laravel.
- **app.php**: Archivo PHP que configura la aplicación. Contiene el registro de providers y configuración inicial. Con esto, el proyecto arranca correctamente.
- **providers.php**: Archivo PHP que lista providers a registrar. Simplifica la configuración. Con esto, el proyecto carga servicios esenciales.
- **cache/**: Directorio con archivos de cache compilados. Contiene rutas, config y servicios cacheados. Con esto, el proyecto mejora rendimiento al evitar recompilación.

### config/
Archivos de configuración de la aplicación.
- **app.php**: Configuración general (nombre, timezone, etc.). Contiene arrays de configuración. Con esto, el proyecto personaliza comportamiento global.
- **auth.php**: Configuración de autenticación (guards, providers). Define cómo manejar login/logout. Con esto, el proyecto gestiona usuarios y sesiones.
- **database.php**: Configuración de conexiones a base de datos. Contiene credenciales y drivers. Con esto, el proyecto conecta a MySQL/PostgreSQL/etc.
- **cache.php**, **cors.php**, **filesystems.php**, **logging.php**, **mail.php**, **queue.php**, **services.php**, **session.php**: Configuraciones específicas. Cada uno contiene opciones para su componente. Con esto, el proyecto configura mail, logging, etc.

### database/
Todo relacionado con la base de datos.
- **migrations/**: Archivos PHP de migración. Contienen esquemas de tablas. Con esto, el proyecto crea/modifica estructura de BD mediante `php artisan migrate`.
- **seeders/**: Archivos PHP para poblar BD. Contienen datos iniciales. Con esto, el proyecto inserta datos de prueba con `php artisan db:seed`.
- **factories/**: Archivos PHP para generar datos falsos. Usan Faker. Con esto, el proyecto crea datos de prueba para tests.

### docker/
Configuraciones Docker.
- **nginx/**: Archivos de configuración para Nginx. Contienen server blocks y proxy. Con esto, el proyecto sirve la aplicación web.
- **php/**: Dockerfile y configs para PHP. Contienen extensiones y settings. Con esto, el proyecto ejecuta código PHP en contenedor.

### public/
Archivos accesibles públicamente.
- **index.php**: Punto de entrada PHP. Carga Laravel y maneja requests. Con esto, el proyecto inicia el procesamiento de cada solicitud.
- **storage/**: Enlace simbólico a storage/app. Permite acceso público a archivos subidos. Con esto, el proyecto sirve evidencias/imágenes.
- **build/**: Assets compilados (CSS/JS). Generados por Vite. Con esto, el proyecto entrega frontend optimizado.
- **img/**: Imágenes públicas. Logos, icons, etc. Con esto, el proyecto carga recursos estáticos.

### resources/
Recursos del frontend.
- **css/**: Hojas de estilo CSS. Contienen estilos personalizados. Con esto, el proyecto aplica diseño visual.
- **js/**: Archivos JavaScript. Contienen lógica frontend. Con esto, el proyecto añade interactividad.
- **lang/**: Archivos de traducción. Contienen arrays de strings. Con esto, el proyecto soporta múltiples idiomas.
- **views/**: Plantillas Blade. Contienen HTML con lógica PHP. Con esto, el proyecto renderiza páginas dinámicas.

### routes/
Definiciones de rutas.
- **api.php**: Rutas API REST. Contienen endpoints JSON. Con esto, el proyecto expone datos para frontend/SPA.
- **web.php**: Rutas web tradicionales. Contienen rutas con vistas. Con esto, el proyecto maneja navegación web.
- **console.php**: Rutas de comandos. Contienen definiciones de Artisan. Con esto, el proyecto registra comandos personalizados.

### storage/
Archivos generados por la aplicación.
- **app/**: Archivos de aplicación. Subidas de usuario, etc. Con esto, el proyecto almacena datos persistentes.
- **framework/**: Cache y sesiones. Contiene archivos temporales. Con esto, el proyecto optimiza rendimiento.
- **logs/**: Archivos de log. Registros de errores. Con esto, el proyecto facilita debugging.

### tests/
Pruebas de la aplicación.
- **TestCase.php**: Clase base para tests. Extiende PHPUnit. Con esto, el proyecto configura entorno de pruebas.
- **Feature/**: Tests end-to-end. Simulan requests completas. Con esto, el proyecto valida flujos completos.
- **Unit/**: Tests unitarios. Prueban clases individuales. Con esto, el proyecto asegura funcionalidad de componentes.

### vendor/
Dependencias PHP instaladas por Composer. Contiene paquetes como Laravel, Symfony, etc. Con esto, el proyecto carga librerías externas (no versionado).

## Arquitectura del Sistema
- **Backend**: Laravel (PHP) con base de datos relacional. Maneja lógica de negocio, API y autenticación.
- **Frontend**: Vite + Tailwind CSS para assets modernos. Compila y optimiza CSS/JS.
- **Base de Datos**: Migraciones para tablas de usuarios, incidencias, asignaciones, evidencias, etc. Gestiona datos relacionales.
- **Autenticación**: Sistema integrado de Laravel. Maneja login, roles y permisos.
- **Autorización**: Políticas para controlar permisos. Protege recursos sensibles.
- **API**: Endpoints REST para comunicación. Facilita integración con frontend.
- **Testing**: PHPUnit para pruebas automatizadas. Asegura calidad del código.
- **Despliegue**: Docker para contenerización. Simplifica deployment en diferentes entornos.