@extends('layouts.app_auth')

@section('content')
@php $tiempos = $tiempos ?? []; $timelineEvents = $timelineEvents ?? []; @endphp
<div class="max-w-4xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Seguimiento de Mi Incidencia</h1>
                <p class="mt-2 text-gray-600">Código: {{ $incidencia->codigo_incidencia }}</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Seguimiento de Mis Incidencias
                </a>
            </div>
        </div>
    </div>
    <!-- Basic Information -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Información General</h3>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Código de Seguimiento</h4>
                    <p class="mt-1 text-sm text-gray-500 font-mono bg-gray-50 px-2 py-1 rounded">{{ $incidencia->codigo_incidencia }}</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Fecha de Reporte</h4>
                    <p class="mt-1 text-sm text-gray-500">{{ $incidencia->created_at->format('d/m/Y h:i:s A') }}</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Tipo de Incidente</h4>
                    <p class="mt-1 text-sm text-gray-500">{{ $incidencia->tipoIncidencia->nombre ?? 'N/A' }}</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Última Actualización</h4>
                    <p class="mt-1 text-sm text-gray-500">{{ $incidencia->updated_at->format('d/m/Y h:i:s A') }}</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Cronómetro y Estado de Seguimiento (Ciudadano) -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-4 py-4 sm:px-6 border-b border-gray-200 bg-gray-50/50">
            <h3 class="text-lg font-semibold text-gray-900">Estado de Seguimiento</h3>
            <p class="mt-1 text-sm text-gray-500">Avance y fechas clave de tu reporte</p>
        </div>
        <div class="p-6">
            {{-- Cronómetro: tiempo transcurrido desde el reporte --}}
            <div class="mb-6 flex flex-wrap items-center gap-4 p-4 rounded-lg bg-blue-50 border border-blue-100">
                <span class="text-sm font-medium text-gray-700">Tiempo transcurrido desde el reporte:</span>
                <span id="cronometro-incidencia" class="text-xl font-bold text-blue-800" data-fecha-registro-iso="{{ $tiempos['fecha_registro_iso'] ?? '' }}" data-cerrada="{{ $incidencia->fecha_cierre ? '1' : '0' }}">
                    {{ $tiempos['tiempo_transcurrido_formato'] ?? '—' }}
                </span>
                <span class="text-xs text-gray-500">(zona horaria Perú)</span>
            </div>

            @if($incidencia->fecha_cierre && !empty($tiempos['tiempo_total_resolucion']))
            <div class="mb-6 p-3 rounded-lg bg-green-50 border border-green-100">
                <p class="text-sm text-gray-700">Tiempo total de resolución</p>
                <p class="text-lg font-semibold text-green-800">{{ $tiempos['tiempo_total_resolucion'] }}</p>
            </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Estado actual y asignación -->
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Estado Actual</h4>
                    <p class="text-base font-bold mt-0.5">
                        @if($incidencia->estado == 'pendiente')
                            <span class="text-yellow-600">En Evaluación</span>
                        @elseif($incidencia->estado == 'asignado')
                            <span class="text-blue-600">Asignado</span>
                        @elseif($incidencia->estado == 'en_proceso')
                            <span class="text-purple-600">En Proceso</span>
                        @elseif($incidencia->estado == 'atendido' || $incidencia->estado == 'cerrado')
                            <span class="text-green-600">Resuelto</span>
                        @else
                            <span class="text-gray-600">{{ ucfirst($incidencia->estado) }}</span>
                        @endif
                    </p>
                    <p class="mt-1 text-xs text-gray-500">
                        @if($incidencia->estado == 'pendiente')
                            Su reporte ha sido recibido y está en evaluación.
                        @elseif($incidencia->estado == 'en_proceso')
                            Su reporte está siendo atendido en campo.
                        @elseif($incidencia->estado == 'atendido' || $incidencia->estado == 'cerrado')
                            Su reporte ha sido atendido. Gracias por su colaboración.
                        @else
                            El reporte está en proceso de revisión.
                        @endif
                    </p>

                    @if($incidencia->asignaciones->count() > 0)
                    @php $asignacion = $incidencia->asignaciones->first(); @endphp
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <h4 class="text-sm font-medium text-gray-500">Unidad asignada</h4>
                        <div class="mt-2 space-y-1 text-sm text-gray-700">
                            <p><span class="text-gray-500">Unidad:</span> {{ $asignacion->unidad->nombre ?? 'Unidad asignada' }}</p>
                            <p><span class="text-gray-500">Fecha asignación:</span> {{ $asignacion->fecha_asignacion->format('d/m/Y h:i:s A') }}</p>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Línea de tiempo simplificada -->
                <div class="border-l border-gray-200 pl-6">
                    <h4 class="text-sm font-semibold text-gray-900 mb-3">Línea de tiempo</h4>
                    @if(count($timelineEvents ?? []) > 0)
                    <ul class="space-y-0">
                        @foreach($timelineEvents as $event)
                        <li class="flex gap-3 py-2 border-b border-gray-100 last:border-0">
                            <div class="flex-shrink-0 w-6 h-6 rounded-full bg-green-100 flex items-center justify-center mt-0.5">
                                <svg class="w-3.5 h-3.5 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $event['label'] }}</p>
                                <p class="text-xs text-gray-500">{{ $event['fecha'] }}</p>
                                @if(!empty($event['duracion_anterior']))
                                    <p class="text-xs text-gray-400">+ {{ $event['duracion_anterior'] }}</p>
                                @endif
                            </div>
                        </li>
                        @endforeach
                    </ul>
                    @else
                    <ul class="relative border-l border-gray-200 ml-2 space-y-2">
                        <li class="ml-5">
                            <div class="absolute -left-1.5 mt-1 h-2.5 w-2.5 rounded-full border border-white bg-blue-500"></div>
                            <time class="text-xs text-gray-400">{{ $incidencia->fecha_registro ? $incidencia->fecha_registro->format('d/m/Y h:i:s A') : $incidencia->created_at->format('d/m/Y h:i:s A') }}</time>
                            <h5 class="text-sm font-semibold text-gray-900">Reporte registrado</h5>
                        </li>
                        @if($incidencia->asignaciones->count() > 0)
                        <li class="ml-5">
                            <div class="absolute -left-1.5 mt-1 h-2.5 w-2.5 rounded-full border border-white bg-indigo-500"></div>
                            <time class="text-xs text-gray-400">{{ $incidencia->asignaciones->first()->fecha_asignacion->format('d/m/Y h:i:s A') }}</time>
                            <h5 class="text-sm font-semibold text-gray-900">Unidad asignada</h5>
                        </li>
                        @endif
                        @if($incidencia->fecha_cierre)
                        <li class="ml-5">
                            <div class="absolute -left-1.5 mt-1 h-2.5 w-2.5 rounded-full border border-white bg-green-500"></div>
                            <time class="text-xs text-gray-400">{{ $incidencia->fecha_cierre->format('d/m/Y h:i:s A') }}</time>
                            <h5 class="text-sm font-semibold text-gray-900">Resuelto</h5>
                        </li>
                        @endif
                    </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Ubicación del Reporte</h3>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <!-- Descripción del Incidente -->
            <div class="mb-6">
                <h4 class="text-sm font-medium text-gray-500 mb-2">Detalles del incidente reportado</h4>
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

    <!-- Leaflet CSS and JS for maps -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Cronómetro dinámico (ciudadano)
            const cronoEl = document.getElementById('cronometro-incidencia');
            if (cronoEl) {
                const iso = cronoEl.getAttribute('data-fecha-registro-iso');
                const cerrada = cronoEl.getAttribute('data-cerrada') === '1';
                function formatDuracion(minutos) {
                    var d = Math.floor(minutos / 1440), h = Math.floor((minutos % 1440) / 60), m = minutos % 60;
                    var partes = [];
                    if (d > 0) partes.push(d + ' ' + (d === 1 ? 'día' : 'días'));
                    if (h > 0) partes.push(h + ' ' + (h === 1 ? 'hora' : 'horas'));
                    partes.push(m + ' ' + (m === 1 ? 'minuto' : 'minutos'));
                    if (partes.length === 1) return partes[0];
                    if (partes.length === 2) return partes[0] + ' y ' + partes[1];
                    return partes[0] + ', ' + partes[1] + ' y ' + partes[2];
                }
                function actualizarCronometro() {
                    if (!iso) return;
                    var inicio = new Date(iso);
                    var fin = cerrada ? inicio : new Date();
                    var diffMs = fin - inicio;
                    var minutos = Math.max(0, Math.floor(diffMs / 60000));
                    cronoEl.textContent = formatDuracion(minutos);
                }
                if (!cerrada && iso) {
                    actualizarCronometro();
                    setInterval(actualizarCronometro, 60000);
                }
            }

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
                fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`, {
                    headers: {
                        'Accept-Language': 'es'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data && data.display_name) {
                        let direccion = data.display_name;
                        direccion = direccion.replace(/,\s*\d{5,}\s*,/g, ',');
                        direccion = direccion.replace(/,\s*Peru/g, '');
                        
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