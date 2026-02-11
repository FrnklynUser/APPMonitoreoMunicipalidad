@extends('layouts.app_auth')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Seguimiento de Mi Reporte</h1>
                <p class="mt-2 text-gray-600">Código: {{ $incidencia->codigo_incidencia }}</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('ciudadano.incidencias.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Mis Reportes
                </a>
            </div>
        </div>
    </div>

    <!-- Tracking Status Card -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Estado de Seguimiento</h3>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    @if($incidencia->estado == 'pendiente')
                        <div class="w-16 h-16 rounded-full bg-yellow-100 flex items-center justify-center">
                            <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    @elseif($incidencia->estado == 'en_proceso')
                        <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                        </div>
                    @elseif($incidencia->estado == 'cerrado')
                        <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                    @else
                        <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center">
                            <svg class="w-8 h-8 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                    @endif
                </div>
                <div class="ml-4">
                    <h4 class="text-lg font-medium text-gray-900">Estado Actual</h4>
                    <p class="text-2xl font-bold mt-1">
                        @if($incidencia->estado == 'pendiente')
                            <span class="text-yellow-600">En Evaluación</span>
                        @elseif($incidencia->estado == 'en_proceso')
                            <span class="text-blue-600">En Proceso</span>
                        @elseif($incidencia->estado == 'cerrado')
                            <span class="text-green-600">Resuelto</span>
                        @else
                            <span class="text-gray-600">{{ ucfirst($incidencia->estado) }}</span>
                        @endif
                    </p>
                    <p class="mt-2 text-gray-600">
                        @if($incidencia->estado == 'pendiente')
                            Su reporte ha sido recibido y está en evaluación por la municipalidad.
                        @elseif($incidencia->estado == 'en_proceso')
                            Su reporte está siendo procesado. Pronto recibirá actualizaciones.
                        @elseif($incidencia->estado == 'cerrado')
                            Su reporte ha sido cerrado. Gracias por su colaboración.
                        @else
                            El reporte está en proceso de revisión.
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Basic Information -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Información General</h3>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Código de Seguimiento</h4>
                    <p class="mt-1 text-sm text-gray-500 font-mono bg-gray-50 px-2 py-1 rounded">{{ $incidencia->codigo_incidencia }}</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Fecha de Reporte</h4>
                    <p class="mt-1 text-sm text-gray-500">{{ $incidencia->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Tipo de Incidente</h4>
                    <p class="mt-1 text-sm text-gray-500">{{ $incidencia->tipoIncidencia->nombre ?? 'N/A' }}</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Última Actualización</h4>
                    <p class="mt-1 text-sm text-gray-500">{{ $incidencia->updated_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- GPS Location -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Ubicación del Reporte</h3>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <!-- Descripción del Incidente -->
            <div class="mb-6">
                <h4 class="text-sm font-medium text-gray-500 mb-2">Descripción del Incidente</h4>
                <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                    <p class="text-sm text-gray-500">{{ $incidencia->descripcion }}</p>
                </div>
            </div>
            
            <!-- Dirección -->
            <div class="mb-6">
                <h4 class="text-sm font-medium text-gray-500 mb-2 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    Dirección Aproximada
                </h4>
                <div id="direccion-container" class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                    <p id="direccion-texto" class="text-sm text-blue-900 font-medium">
                        <svg class="w-4 h-4 inline mr-2 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Obteniendo dirección...
                    </p>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Latitud</h4>
                    <p class="mt-1 text-sm text-gray-500 font-mono">{{ $incidencia->latitud }}</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Longitud</h4>
                    <p class="mt-1 text-sm text-gray-500 font-mono">{{ $incidencia->longitud }}</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Precisión GPS</h4>
                    <p class="mt-1 text-sm text-gray-900">
                        @if($incidencia->precision_gps == 'alta')
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                                ✓ Alta (1-10 mts)
                            </span>
                        @elseif($incidencia->precision_gps == 'media')
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                                ~ Media (11-50 mts)
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">
                                ⚠ Baja (>50 mts)
                            </span>
                        @endif
                    </p>
                </div>
            </div>
            
            <!-- Map Visualization -->
            <div class="mt-4">
                <h4 class="text-sm font-medium text-gray-500 mb-3">Visualización en Mapa</h4>
                <div id="map" style="height: 350px; width: 100%; border-radius: 0.5rem; border: 1px solid #e5e7eb;" data-lat="{{ $incidencia->latitud }}" data-lng="{{ $incidencia->longitud }}" data-codigo="{{ $incidencia->codigo_incidencia }}" data-tipo="{{ $incidencia->tipoIncidencia->nombre ?? 'N/A' }}" data-estado="{{ $incidencia->estado }}" data-precision="{{ $incidencia->precision_gps }}"></div>
            </div>
        </div>
    </div>

    <!-- Assignment Status (if applicable) -->
    @if($incidencia->asignaciones->count() > 0)
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Asignación</h3>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="flow-root">
                <ul class="divide-y divide-gray-200">
                    @foreach($incidencia->asignaciones as $asignacion)
                    <li class="py-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4 min-w-0 flex-1">
                                <p class="text-sm font-medium text-gray-900">
                                    Asignado a unidad de respuesta
                                </p>
                                <p class="text-sm text-gray-500">
                                    Fecha de asignación: {{ $asignacion->created_at->format('d/m/Y H:i') }}
                                </p>
                                @if($asignacion->unidad)
                                <p class="text-sm text-gray-500">
                                    Unidad: {{ $asignacion->unidad->nombre ?? 'Unidad asignada' }}
                                </p>
                                @endif
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    <!-- Timeline -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Línea de Tiempo</h3>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="flow-root">
                <ul class="relative border-l border-gray-200 ml-3">
                    <!-- Registration -->
                    <li class="mb-10 ml-6">
                        <div class="absolute -left-1.5 mt-1.5 h-3 w-3 rounded-full border border-white bg-blue-500"></div>
                        <time class="mb-1 text-sm font-normal leading-none text-gray-400">{{ $incidencia->created_at->format('d/m/Y H:i') }}</time>
                        <h3 class="text-lg font-semibold text-gray-900">Reporte Registrado</h3>
                        <p class="mb-4 text-base font-normal text-gray-500">Su incidente ha sido registrado en el sistema con el código {{ $incidencia->codigo_incidencia }}</p>
                    </li>

                    <!-- Processing -->
                    @if($incidencia->estado !== 'pendiente')
                    <li class="mb-10 ml-6">
                        <div class="absolute -left-1.5 mt-1.5 h-3 w-3 rounded-full border border-white bg-yellow-500"></div>
                        <time class="mb-1 text-sm font-normal leading-none text-gray-400">
                            @if($incidencia->asignaciones->first())
                                {{ $incidencia->asignaciones->first()->created_at->format('d/m/Y H:i') }}
                            @else
                                En proceso...
                            @endif
                        </time>
                        <h3 class="text-lg font-semibold text-gray-900">En Evaluación</h3>
                        <p class="text-base font-normal text-gray-500">El reporte está siendo evaluado por el equipo municipal</p>
                    </li>
                    @endif

                    <!-- Assignment -->
                    @if($incidencia->asignaciones->count() > 0)
                    <li class="mb-10 ml-6">
                        <div class="absolute -left-1.5 mt-1.5 h-3 w-3 rounded-full border border-white bg-indigo-500"></div>
                        <time class="mb-1 text-sm font-normal leading-none text-gray-400">{{ $incidencia->asignaciones->first()->created_at->format('d/m/Y H:i') }}</time>
                        <h3 class="text-lg font-semibold text-gray-900">Unidad Asignada</h3>
                        <p class="text-base font-normal text-gray-500">Una unidad de respuesta ha sido asignada a su reporte</p>
                    </li>
                    @endif

                    <!-- Resolution -->
                    @if($incidencia->estado === 'cerrado')
                    <li class="ml-6">
                        <div class="absolute -left-1.5 mt-1.5 h-3 w-3 rounded-full border border-white bg-green-500"></div>
                        <time class="mb-1 text-sm font-normal leading-none text-gray-400">
                            @if($incidencia->updated_at)
                                {{ $incidencia->updated_at->format('d/m/Y H:i') }}
                            @endif
                        </time>
                        <h3 class="text-lg font-semibold text-gray-900">Resuelto</h3>
                        <p class="text-base font-normal text-gray-500">El incidente ha sido cerrado. Gracias por su colaboración ciudadana.</p>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>

    <!-- Contact Information -->
    <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-blue-800">¿Necesita ayuda adicional?</h3>
                <div class="mt-2 text-sm text-blue-700">
                    <p>Para consultas sobre su reporte, puede contactar al centro de atención ciudadana al teléfono <span class="font-medium">XXX-XXX-XXXX</span> indicando el código de seguimiento: <span class="font-mono font-medium">{{ $incidencia->codigo_incidencia }}</span></p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Leaflet CSS and JS for maps -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const mapElement = document.getElementById('map');
        if (!mapElement) return;
        
        const lat = parseFloat(mapElement.getAttribute('data-lat'));
        const lng = parseFloat(mapElement.getAttribute('data-lng'));
        const codigo = mapElement.getAttribute('data-codigo');
        const tipo = mapElement.getAttribute('data-tipo');
        const estado = mapElement.getAttribute('data-estado');
        const precision = mapElement.getAttribute('data-precision');
        
        // Geocodificación inversa - obtener dirección desde coordenadas
        const direccionElement = document.getElementById('direccion-texto');
        const direccionContainer = document.getElementById('direccion-container');
        
        if (direccionElement && !isNaN(lat) && !isNaN(lng)) {
            // Usar Nominatim (OpenStreetMap) para geocodificación inversa
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`, {
                headers: {
                    'Accept-Language': 'es'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data && data.display_name) {
                    // Formatear dirección - simplificar
                    let direccion = data.display_name;
                    // Limpiar dirección (remover códigos postales y partes redundantes)
                    direccion = direccion.replace(/,\s*\d{5,}\s*,/g, ','); // Remover códigos postales
                    direccion = direccion.replace(/,\s*Peru/g, ''); // Remover Perú al final
                    
                    // Mostrar dirección formateada
                    direccionElement.innerHTML = `
                        <svg class="w-4 h-4 inline mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        ${direccion}
                    `;
                } else {
                    throw new Error('No se encontró dirección');
                }
            })
            .catch(error => {
                console.error('Error obteniendo dirección:', error);
                direccionElement.innerHTML = `
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    Coordenadas: ${lat.toFixed(6)}, ${lng.toFixed(6)}
                `;
                direccionContainer.classList.remove('bg-blue-50', 'border-blue-200');
                direccionContainer.classList.add('bg-gray-50', 'border-gray-200');
            });
        }
        
        // Colores según tipo de incidencia
        const colorPorTipo = {
            'Robo': '#DC2626',
            'Accidente': '#F97316',
            'Vandalismo': '#7C3AED',
            'Disturbio': '#EAB308',
            'Incendio': '#EF4444',
            'Inundación': '#3B82F6',
            'Default': '#6B7280'
        };
        
        const colorMarcador = colorPorTipo[tipo] || colorPorTipo['Default'];
        
        // Radio según precisión GPS
        const radioPrecision = { 'alta': 20, 'media': 50, 'baja': 100 };
        
        // Initialize map
        const map = L.map('map').setView([lat, lng], 16);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19,
        }).addTo(map);
        
        // Icono personalizado
        const createCustomIcon = (color) => {
            return L.divIcon({
                className: 'custom-marker',
                html: `<div style="width: 36px; height: 36px; background: ${color}; border: 3px solid white; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); box-shadow: 0 4px 12px rgba(0,0,0,0.3); display: flex; align-items: center; justify-content: center;"><svg style="width: 18px; height: 18px; transform: rotate(45deg); fill: white;" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg></div>`,
                iconSize: [36, 36],
                iconAnchor: [18, 36],
                popupAnchor: [0, -36]
            });
        };
        
        // Círculo de precisión
        const precisionRadio = radioPrecision[precision] || 50;
        L.circle([lat, lng], {
            color: colorMarcador,
            fillColor: colorMarcador,
            fillOpacity: 0.1,
            weight: 2,
            radius: precisionRadio,
            dashArray: '5, 10'
        }).addTo(map);
        
        // Marcador
        const marker = L.marker([lat, lng], { icon: createCustomIcon(colorMarcador) }).addTo(map);
        
        // Estado badge
        const estadoLabels = {
            'pendiente': 'En Evaluación',
            'asignado': 'Asignado',
            'en_proceso': 'En Proceso',
            'atendido': 'Atendido',
            'cerrado': 'Resuelto'
        };
        
        const precisionInfo = {
            'alta': { text: 'Alta precisión', color: '#10B981' },
            'media': { text: 'Precisión media', color: '#F59E0B' },
            'baja': { text: 'Baja precisión', color: '#EF4444' }
        };
        const prec = precisionInfo[precision] || { text: precision, color: '#6B7280' };
        
        // Popup
        marker.bindPopup(`
            <div style="font-family: system-ui, sans-serif; min-width: 200px; padding: 4px;">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid ${colorMarcador};">
                    <div style="width: 10px; height: 10px; background: ${colorMarcador}; border-radius: 50%;"></div>
                    <h3 style="margin: 0; font-size: 15px; font-weight: 700; color: #111827;">${tipo}</h3>
                </div>
                <div style="margin-bottom: 6px;">
                    <span style="color: #6B7280; font-size: 11px; font-weight: 600;">CÓDIGO</span>
                    <p style="margin: 2px 0 0 0; font-size: 13px; font-weight: 600; color: #374151;">${codigo}</p>
                </div>
                <div style="margin-bottom: 6px;">
                    <span style="color: #6B7280; font-size: 11px; font-weight: 600;">ESTADO</span>
                    <p style="margin: 2px 0 0 0; font-size: 13px; color: #374151;">${estadoLabels[estado] || estado}</p>
                </div>
                <div>
                    <span style="color: #6B7280; font-size: 11px; font-weight: 600;">GPS</span>
                    <p style="margin: 2px 0 0 0; font-size: 12px; color: ${prec.color}; font-weight: 600;">${prec.text} (~${precisionRadio}m)</p>
                </div>
            </div>
        `).openPopup();
    });
</script>

@endsection