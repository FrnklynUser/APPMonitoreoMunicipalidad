# Comandos para Ver el Diseño

## Problema: El diseño no se ve
El diseño usa **Tailwind CSS** y **Alpine.js** que necesitan ser compilados por Vite.

## Solución: Compilar assets

### Opción 1: Modo Desarrollo (Recomendado)
Abre una **segunda terminal** y ejecuta:
```bash
npm run dev
```
Deja esta terminal abierta. Vite compilará automáticamente cada vez que guardes cambios.

### Opción 2: Compilar una sola vez
```bash
npm run build
```

## Verificar
1. Abre http://localhost:8000/login
2. Deberías ver:
   - Fondo degradado azul oscuro
   - Card blanco centrado con bordes redondeados
   - Logo morado con ícono de escudo
   - Campos de entrada con íconos
   - Botón morado "Iniciar Sesión"

## Si aún no funciona
Limpia la caché del navegador (Ctrl + Shift + R) o abre en modo incógnito.
