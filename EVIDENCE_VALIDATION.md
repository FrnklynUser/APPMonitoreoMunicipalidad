# Validación de Evidencia para Ciudadanos

## 📋 Descripción General

Se ha implementado un sistema completo de validación de evidencia para usuarios ciudadanos que reportan incidencias, cumpliendo con los requisitos especificados:

**Restricciones Principales:**
- Evidencia fotográfica o audiovisual clara, legible y coherente
- Prohibición de imágenes borrosas, manipuladas o irrelevantes
- Contenido apropiado y relacionado con el incidente
- Sistema de rechazo automático de archivos que no cumplan criterios

## 🔧 Componentes Implementados

### 1. Backend Validation (IncidenciaController.php)

**Validaciones Mejoradas:**
- Dimensiones mínimas: 400×300 píxeles para fotos
- Formatos permitidos: JPG, PNG, GIF para fotos / MP4, MOV, AVI, WMV, WEBM para videos
- Tamaños máximos: 10MB para fotos, 50MB para videos
- Validación de integridad de archivos
- Detección de contenido sospechoso por nombre de archivo

**Métodos de Validación:**
```php
private function validateCitizenEvidence($file, $type, $fail)
private function validatePhotoQuality($file, $fail)  
private function validateVideoQuality($file, $fail)
private function basicContentModerationSimple($file, $fail)
```

### 2. Frontend Improvements (create.blade.php)

**Indicadores Visuales:**
- Panel informativo amarillo con requisitos detallados
- Mensajes específicos en campos de carga
- Guías claras para usuarios sobre expectativas

### 3. Características de Seguridad

**Detección Automática:**
- Archivos corruptos o vacíos
- Nombres de archivo sospechosos (placeholders, samples, etc.)
- Formatos inválidos
- Tamaños excesivos
- Dimensiones insuficientes

**Mensajes de Error Claros:**
- Feedback específico sobre qué está mal
- Instrucciones para corregir problemas
- Validación en tiempo real cuando es posible

## 🎯 Casos de Uso Cubiertos

### ✅ Aceptado:
- Foto clara de 800×600 píxeles, bien enfocada
- Video MP4 de 30 segundos del incidente real
- Imagen con buena iluminación y contraste
- Archivo con nombre descriptivo del incidente

### ❌ Rechazado:
- Imagen borrosa o pixelada
- Captura de pantalla en lugar de foto real
- Video que excede 50MB
- Archivo con nombre "default.jpg" o "placeholder.png"
- Imagen menor a 400×300 píxeles
- Formato no permitido (BMP, TIFF, etc.)

## 🛡️ Beneficios de la Implementación

1. **Calidad de Datos:** Solo evidencia útil llega al sistema
2. **Prevención de Abusos:** Dificulta envío de contenido falso o inapropiado  
3. **Experiencia de Usuario:** Feedback claro sobre requisitos
4. **Eficiencia Operativa:** Reduce trabajo manual de moderación
5. **Cumplimiento Normativo:** Sigue estándares municipales de calidad

## 📱 Interfaz de Usuario

Los ciudadanos ven ahora:
- Aviso amarillo con requisitos antes de cargar archivos
- Mensajes específicos bajo cada campo de carga
- Errores detallados si algo falla la validación
- Indicación clara de límites de tamaño y formato

## 🔧 Tecnología Utilizada

- **Laravel Validation:** Reglas personalizadas con callbacks
- **PHP GD/Image Functions:** Validación básica de imágenes
- **MIME Type Checking:** Verificación de formatos reales
- **Client-side Hints:** Mejoras en la experiencia de usuario

## 🚀 Pruebas Recomendadas

1. Intentar subir imagen < 400×300 píxeles
2. Subir archivo con nombre "screenshot.png"  
3. Subir imagen corrupta o vacía
4. Exceder límites de tamaño de archivo
5. Usar formatos no permitidos

El sistema ahora proporciona validación robusta que asegura que solo evidencia de calidad y relevante sea aceptada en el sistema de reportes municipales.