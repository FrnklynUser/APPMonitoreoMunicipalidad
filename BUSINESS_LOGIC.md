# Lógica de Negocio del Proyecto MonitoreoReportesMunicipalidad

Este documento describe la lógica de negocio del sistema de monitoreo y reportes para la municipalidad, enfocándose en el dominio del negocio y no en la implementación técnica.

## Descripción General del Negocio
El sistema está diseñado para gestionar el monitoreo y reporte de incidencias en diferentes unidades municipales. Permite a los usuarios reportar problemas, asignar responsabilidades y recopilar evidencias para seguimiento y resolución.

## Entidades Principales y su Lógica

### Usuario (User)
- **Rol en el negocio**: Representa a empleados municipales, supervisores o administradores que interactúan con el sistema.
- **Funciones**: Pueden crear incidencias, asignar tareas, subir evidencias y revisar reportes.
- **Lógica de negocio**: Los usuarios tienen roles que determinan sus permisos (ej. supervisor puede asignar incidencias, empleado solo puede reportar).

### Tipo de Incidencia (TipoIncidencia)
- **Rol en el negocio**: Categoriza los diferentes tipos de problemas que pueden ocurrir (ej. infraestructura, limpieza, seguridad).
- **Funciones**: Sirve para clasificar incidencias y aplicar reglas específicas según el tipo.
- **Lógica de negocio**: Cada tipo puede tener prioridades diferentes, tiempos de respuesta y responsables asignados por defecto.

### Unidad (Unidad)
- **Rol en el negocio**: Representa las diferentes áreas o departamentos municipales (ej. parques, calles, edificios públicos).
- **Funciones**: Agrupa incidencias por ubicación geográfica o funcional.
- **Lógica de negocio**: Las unidades tienen supervisores responsables y métricas de rendimiento basadas en resolución de incidencias.

### Incidencia (Incidencia)
- **Rol en el negocio**: Es el problema principal reportado en el sistema.
- **Atributos clave**:
  - Descripción del problema
  - Ubicación
  - Fecha de reporte
  - Estado (abierta, en proceso, cerrada)
  - Prioridad (baja, media, alta)
  - Tipo de incidencia
  - Unidad afectada
- **Lógica de negocio**:
  - Se crea cuando un usuario reporta un problema.
  - Puede escalarse si no se resuelve en tiempo.
  - Tiene un ciclo de vida: reporte → asignación → resolución → cierre con evidencia.

### Asignación (Asignacion)
- **Rol en el negocio**: Vincula una incidencia con el responsable de resolverla.
- **Atributos clave**:
  - Incidencia asignada
  - Usuario asignado
  - Fecha de asignación
  - Fecha límite
  - Estado de la asignación
- **Lógica de negocio**:
  - Un supervisor asigna incidencias a empleados.
  - Puede reasignarse si el responsable actual no puede resolverla.
  - Incluye seguimiento de progreso y alertas de vencimiento.

### Evidencia (Evidencia)
- **Rol en el negocio**: Documenta la resolución o el estado de una incidencia.
- **Atributos clave**:
  - Archivo adjunto (foto, video, documento)
  - Descripción
  - Fecha de subida
  - Usuario que la subió
  - Incidencia relacionada
- **Lógica de negocio**:
  - Se requiere evidencia para cerrar incidencias.
  - Valida que el problema fue resuelto correctamente.
  - Sirve como respaldo legal y para auditorías.

## Flujos de Negocio Principales

### 1. Reporte de Incidencia
1. Usuario identifica un problema en una unidad municipal.
2. Crea una incidencia con descripción, ubicación y tipo.
3. El sistema asigna automáticamente una prioridad basada en el tipo.
4. Se notifica a supervisores de la unidad afectada.

### 2. Asignación de Responsabilidades
1. Supervisor revisa incidencias pendientes.
2. Asigna la incidencia a un empleado disponible.
3. Establece fecha límite basada en prioridad.
4. Empleado recibe notificación de la asignación.

### 3. Resolución y Validación
1. Empleado trabaja en resolver la incidencia.
2. Sube evidencias del progreso y resolución.
3. Supervisor valida las evidencias.
4. Si es satisfactorio, cierra la incidencia.
5. Si no, solicita correcciones o reasigna.

### 4. Reportes y Monitoreo
1. Sistema genera reportes por unidad, tipo de incidencia y período.
2. Métricas incluyen tiempo de resolución, tasa de éxito, etc.
3. Ayuda a identificar patrones y mejorar procesos.

## Reglas de Negocio
- **Priorización**: Incidencias críticas (seguridad, salud) tienen prioridad alta y tiempos de respuesta cortos.
- **Escalamiento**: Si una incidencia no se resuelve en el tiempo límite, se escala automáticamente al supervisor superior.
- **Validación obligatoria**: No se puede cerrar una incidencia sin evidencia verificable.
- **Acceso basado en roles**: Empleados ven solo sus asignaciones, supervisores ven todas las de su unidad.
- **Auditoría**: Todas las acciones quedan registradas para trazabilidad.

## Objetivos del Sistema
- **Mejorar respuesta**: Reducir tiempos de resolución de incidencias municipales.
- **Transparencia**: Proporcionar visibilidad del estado de problemas a ciudadanos y autoridades.
- **Eficiencia**: Optimizar asignación de recursos humanos y materiales.
- **Calidad**: Asegurar que las resoluciones cumplan estándares mediante validación de evidencias.
- **Prevención**: Identificar patrones para prevenir incidencias recurrentes.