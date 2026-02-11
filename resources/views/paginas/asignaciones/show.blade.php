@extends('layouts.app_auth')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Detalle de Asignación</h1>
                <p class="mt-2 text-gray-600">Asignación de unidad al incidente</p>
            </div>
            <div class="flex space-x-3">
                @if(isset($asignacion) && $asignacion->id)
                <a href="{{ route('control-municipal.asignaciones.edit', ['asignacion' => $asignacion->id]) }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Editar
                </a>
                @endif
                <a href="{{ route('control-municipal.asignaciones.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Volver
                </a>
            </div>
        </div>
    </div>

    <!-- Assignment Details -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Detalles de la Asignación</h3>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Incidente</h4>
                    <p class="mt-1 text-sm text-gray-500">{{ $asignacion->incidencia->codigo_incidencia ?? 'N/A' }}</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Unidad Asignada</h4>
                    <p class="mt-1 text-sm text-gray-500">{{ $asignacion->unidad->nombre ?? 'N/A' }} ({{ $asignacion->unidad->tipo_unidad ?? 'N/A' }})</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Registrado por</h4>
                    <p class="mt-1 text-sm text-gray-500">{{ $asignacion->usuarioRegistro->name ?? 'N/A' }}</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Fecha de Asignación</h4>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ $asignacion->fecha_asignacion ? $asignacion->fecha_asignacion->format('d/m/Y H:i') : 'N/A' }}
                    </p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Estado Actual</h4>
                    <p class="mt-1 text-sm">
                        @if($asignacion && $asignacion->estado_actual == 'asignado')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Asignado</span>
                        @elseif($asignacion && $asignacion->estado_actual == 'en_proceso')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">En Proceso</span>
                        @elseif($asignacion && $asignacion->estado_actual == 'atendido')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Atendido</span>
                        @elseif($asignacion && $asignacion->estado_actual == 'no_procede')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">No Procede</span>
                        @elseif($asignacion && $asignacion->estado_actual == 'cerrado')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Cerrado</span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">{{ ucfirst($asignacion->estado_actual ?? 'N/A') }}</span>
                        @endif
                    </p>
                </div>
                <div class="md:col-span-2">
                    <h4 class="text-sm font-medium text-gray-500">Mensaje</h4>
                    <p class="mt-1 text-sm text-gray-500">{{ $asignacion->mensaje ?? 'Sin mensaje' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- GPS Location Section -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Ubicación GPS del Incidente</h3>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <!-- Descripción del Incidente -->
            <div class="mb-6">
                <h4 class="text-sm font-medium text-gray-500 mb-2">Descripción del Incidente</h4>
                <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                    <p class="text-sm text-gray-500">{{ $asignacion->incidencia->descripcion ?? 'N/A' }}</p>
                </div>
            </div>
            
            <!-- Dirección Aproximada -->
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

            <!-- GPS Coordinates -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Latitud</h4>
                    <p class="mt-1 text-sm text-gray-500 font-mono">{{ $asignacion->incidencia->latitud ?? 'N/A' }}</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Longitud</h4>
                    <p class="mt-1 text-sm text-gray-500 font-mono">{{ $asignacion->incidencia->longitud ?? 'N/A' }}</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Precisión GPS</h4>
                    <p class="mt-1 text-sm text-gray-500">
                        @if($asignacion->incidencia && $asignacion->incidencia->precision_gps == 'alta')
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">✓ Alta (1-10 mts)</span>
                        @elseif($asignacion->incidencia && $asignacion->incidencia->precision_gps == 'media')
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">~ Media (11-50 mts)</span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">⚠ Baja (>50 mts)</span>
                        @endif
                    </p>
                </div>
            </div>
            
            <!-- Map Visualization -->
            <div>
                <h4 class="text-sm font-medium text-gray-500 mb-3">Visualización en Mapa</h4>
                <div id="map" style="height: 300px; width: 100%; border-radius: 0.5rem; border: 1px solid #e5e7eb;" data-lat="{{ $asignacion->incidencia->latitud }}" data-lng="{{ $asignacion->incidencia->longitud }}" data-codigo="{{ $asignacion->incidencia->codigo_incidencia }}" data-tipo="{{ $asignacion->incidencia->tipoIncidencia->nombre ?? 'N/A' }}" data-estado="{{ $asignacion->incidencia->estado }}" data-precision="{{ $asignacion->incidencia->precision_gps }}"></div>
                <p class="mt-2 text-xs text-gray-500">El punto indica la ubicación exacta reportada por el ciudadano. El círculo muestra el radio de precisión GPS.</p>
            </div>
        </div>
    </div>

    <!-- Related Incident Details -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Detalles del Incidente</h3>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Código de Incidencia</h4>
                    <p class="mt-1 text-sm text-gray-500">{{ $asignacion->incidencia->codigo_incidencia ?? 'N/A' }}</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Tipo de Incidencia</h4>
                    <p class="mt-1 text-sm text-gray-500">{{ $asignacion->incidencia->tipoIncidencia->nombre ?? 'N/A' }}</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Estado del Incidente</h4>
                    <p class="mt-1 text-sm">
                        @if($asignacion->incidencia && $asignacion->incidencia->estado == 'pendiente')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pendiente</span>
                        @elseif($asignacion->incidencia && $asignacion->incidencia->estado == 'asignado')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Asignado</span>
                        @elseif($asignacion->incidencia && $asignacion->incidencia->estado == 'en_proceso')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">En Proceso</span>
                        @elseif($asignacion->incidencia && $asignacion->incidencia->estado == 'atendido')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Atendido</span>
                        @elseif($asignacion->incidencia && $asignacion->incidencia->estado == 'no_procede')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">No Procede</span>
                        @elseif($asignacion->incidencia && $asignacion->incidencia->estado == 'cerrado')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Cerrado</span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">{{ ucfirst($asignacion->incidencia->estado ?? 'N/A') }}</span>
                        @endif
                    </p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Fecha de Registro</h4>
                    <p class="mt-1 text-sm text-gray-500">
                        @if($asignacion->incidencia && $asignacion->incidencia->fecha_registro)
                            {{ $asignacion->incidencia->fecha_registro->format('d/m/Y H:i') }}
                        @else
                            N/A
                        @endif
                    </p>
                </div>
                <div class="md:col-span-2">
                    <h4 class="text-sm font-medium text-gray-500">Descripción</h4>
                    <p class="mt-1 text-sm text-gray-500">{{ $asignacion->incidencia->descripcion ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Citizen Information -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Información del Ciudadano Reportante</h3>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Nombre Completo</h4>
                    <p class="mt-1 text-sm text-gray-500">{{ $asignacion->incidencia->usuario->nombres ?? $asignacion->incidencia->usuario->name ?? 'N/A' }} {{ $asignacion->incidencia->usuario->apellidos ?? '' }}</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">DNI</h4>
                    <p class="mt-1 text-sm text-gray-500">{{ $asignacion->incidencia->usuario->dni ?? 'Pendiente de validación' }}</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Email</h4>
                    <p class="mt-1 text-sm text-gray-500">{{ $asignacion->incidencia->usuario->email ?? 'N/A' }}</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Teléfono</h4>
                    <p class="mt-1 text-sm text-gray-500">{{ $asignacion->incidencia->usuario->telefono ?? 'No registrado' }}</p>
                </div>
                <div class="md:col-span-2">
                    <h4 class="text-sm font-medium text-gray-500">Domicilio</h4>
                    <p class="mt-1 text-sm text-gray-500">{{ $asignacion->incidencia->usuario->domicilio ?? 'No registrado' }}</p>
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
        // Get the coordinates from data attributes
        const mapElement = document.getElementById('map');
        if (!mapElement) return;
        
        const lat = parseFloat(mapElement.getAttribute('data-lat'));
        const lng = parseFloat(mapElement.getAttribute('data-lng'));
        const codigo = mapElement.getAttribute('data-codigo');
        const tipo = mapElement.getAttribute('data-tipo');
        const estado = mapElement.getAttribute('data-estado');
        const precision = mapElement.getAttribute('data-precision');
        
        if (isNaN(lat) || isNaN(lng)) {
            mapElement.innerHTML = '<div class="flex items-center justify-center h-full text-gray-500">Ubicación no disponible</div>';
            return;
        }
        
        // Initialize the map
        const map = L.map('map').setView([lat, lng], 15);
        
        // Add OpenStreetMap tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 19,
        }).addTo(map);
        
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
        const precisionRadio = radioPrecision[precision] || 50;
        
        // Círculo de precisión
        L.circle([lat, lng], {
            color: colorMarcador,
            fillColor: colorMarcador,
            fillOpacity: 0.1,
            weight: 2,
            radius: precisionRadio,
            dashArray: '5, 10'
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
        
        // Add marker for the incident location
        const marker = L.marker([lat, lng], { icon: createCustomIcon(colorMarcador) }).addTo(map);
        
        // Estado badge
        const estadoLabels = {
            'pendiente': 'Pendiente',
            'asignado': 'Asignado',
            'en_proceso': 'En Proceso',
            'atendido': 'Atendido',
            'cerrado': 'Cerrado'
        };
        
        const precisionInfo = {
            'alta': { text: 'Alta precisión', color: '#10B981' },
            'media': { text: 'Precisión media', color: '#F59E0B' },
            'baja': { text: 'Baja precisión', color: '#EF4444' }
        };
        const prec = precisionInfo[precision] || { text: precision, color: '#6B7280' };
        
        // Add popup with incident information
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
    });
</script>
@endsection