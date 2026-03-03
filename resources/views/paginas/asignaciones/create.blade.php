@extends('layouts.app_auth')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Asignar Unidad al Incidente</h1>
        <p class="mt-2 text-gray-600">Asigne una unidad disponible al incidente seleccionado</p>
    </div>
    <!-- Información del Ciudadano Reportante (Se muestra dinámicamente) -->
    <div id="info-ciudadano" class="bg-white shadow overflow-hidden sm:rounded-lg mb-6 hidden">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-xl leading-6 font-bold text-gray-900">SECCIÓN 1: DATOS DEL REPORTANTE</h3>
            <p class="mt-1 text-sm text-gray-500">Información del ciudadano reportante</p>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- DNI -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Número de DNI</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <input type="text" id="ciudadano-dni" readonly class="block w-full pr-12 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm py-2 px-3 bg-gray-50" value="-">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Nombres -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nombres</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <input type="text" id="ciudadano-nombres" readonly class="block w-full pr-12 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm py-2 px-3 bg-gray-50" value="-">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Apellidos -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Apellidos</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <input type="text" id="ciudadano-apellidos" readonly class="block w-full pr-12 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm py-2 px-3 bg-gray-50" value="-">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Correo Electrónico</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <input type="email" id="ciudadano-email" readonly class="block w-full pr-12 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm py-2 px-3 bg-gray-50" value="-">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Domicilio -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Domicilio</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <input type="text" id="ciudadano-domicilio" readonly class="block w-full pr-12 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm py-2 px-3 bg-gray-50" value="-">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Información del Incidente Seleccionado (Se muestra dinámicamente) -->
    <div id="info-incidente" class="bg-white shadow overflow-hidden sm:rounded-lg mb-6 hidden">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-xl leading-6 font-bold text-gray-900">SECCIÓN 2: DETALLES DEL INCIDENTE</h3>
            <p class="mt-1 text-sm text-gray-500">Información básica y estado del reporte</p>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <!-- Descripción -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700">Detalles del incidente reportado</label>
                <div class="mt-1 bg-gray-50 rounded-lg p-4 border border-gray-200">
                    <p id="descripcion-incidente" class="text-sm text-gray-500">Seleccione un incidente para ver la descripción</p>
                </div>
            </div>

            <!-- Dirección Aproximada -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    Dirección Aproximada
                </label>
                <div id="direccion-container" class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                    <p id="direccion-texto" class="text-sm text-blue-900 font-medium">
                        Seleccione un incidente para ver la dirección
                    </p>
                </div>
            </div>

            <!-- Coordenadas GPS -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Latitud</label>
                    <input type="text" id="latitud-display" readonly class="mt-1 block w-full border-gray-200 bg-gray-50 rounded-md shadow-sm text-base py-3 px-4 text-gray-500" value="-">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Longitud</label>
                    <input type="text" id="longitud-display" readonly class="mt-1 block w-full border-gray-200 bg-gray-50 rounded-md shadow-sm text-base py-3 px-4 text-gray-500" value="-">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Precisión GPS</label>
                    <p id="precision-display" class="mt-1 text-sm">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">-</span>
                    </p>
                </div>
            </div>

            <!-- Mini Mapa -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-3">Visualización en Mapa</label>
                <div id="mini-mapa" style="height: 250px; width: 100%; border-radius: 0.5rem; border: 1px solid #e5e7eb;" class="bg-gray-100 flex items-center justify-center">
                    <p class="text-sm text-gray-500">Seleccione un incidente para ver la ubicación</p>
                </div>
            </div>
        </div>
    </div>



    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-xl leading-6 font-bold text-gray-900">SECCIÓN 3: ASIGNACIÓN DE UNIDAD</h3>
            <p class="mt-1 text-sm text-gray-500">Configuración de la asignación de unidad al incidente</p>
        </div>
        <div class="p-6">
            <form action="{{ route('control-municipal.asignaciones.store') }}" method="POST">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Incident -->
                <div>
                    <label for="incidencia_id" class="block text-sm font-medium text-gray-700">Incidente</label>
                    <select name="incidencia_id" id="incidencia_id" required class="mt-1 block w-full pl-3 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 rounded-md">
                        <option value="">Seleccione un incidente...</option>
                        @foreach($incidencias as $incidencia)
                            <option value="{{ $incidencia->id }}" {{ request('incidencia_id') == $incidencia->id ? 'selected' : '' }}>
                                {{ $incidencia->codigo_incidencia }} - {{ $incidencia->tipoIncidencia->nombre ?? 'N/A' }}
                            </option>
                        @endforeach
                    </select>
                    @error('incidencia_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Unit -->
                <div>
                    <label for="unidad_id" class="block text-sm font-medium text-gray-700">Unidad Asignada</label>
                    <select name="unidad_id" id="unidad_id" required class="mt-1 block w-full pl-3 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 rounded-md">
                        <option value="">Seleccione una unidad...</option>
                        @foreach($unidades as $unidad)
                            <option value="{{ $unidad->id }}">
                                {{ $unidad->nombre }} ({{ $unidad->tipo_unidad }})
                            </option>
                        @endforeach
                    </select>
                    @error('unidad_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Message -->
                <div class="md:col-span-2">
                    <label for="mensaje" class="block text-sm font-medium text-gray-700">Mensaje para la Unidad</label>
                    <textarea name="mensaje" id="mensaje" rows="4" placeholder="Describa las instrucciones específicas para la unidad asignada, detalles del incidente, o cualquier información adicional necesaria para el manejo del caso" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base py-3 px-4">{{ old('mensaje') }}</textarea>
                    @error('mensaje')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end space-x-3">
                <a href="{{ route('control-municipal.incidencias.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Cancelar
                </a>
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Asignar Unidad
                </button>
            </div>
        </form>
        </div>
    </div>
</div>

<!-- Leaflet CSS and JS for maps -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const incidenciaSelect = document.getElementById('incidencia_id');
    const infoSection = document.getElementById('info-incidente');
    const descripcionEl = document.getElementById('descripcion-incidente');
    const latitudEl = document.getElementById('latitud-display');
    const longitudEl = document.getElementById('longitud-display');
    const precisionEl = document.getElementById('precision-display');
    const direccionTexto = document.getElementById('direccion-texto');
    const direccionContainer = document.getElementById('direccion-container');
    const miniMapaEl = document.getElementById('mini-mapa');
    
    const infoCiudadanoSection = document.getElementById('info-ciudadano');
    const ciudadanoNombres = document.getElementById('ciudadano-nombres');
    const ciudadanoApellidos = document.getElementById('ciudadano-apellidos');
    const ciudadanoDni = document.getElementById('ciudadano-dni');
    const ciudadanoEmail = document.getElementById('ciudadano-email');
    const ciudadanoDomicilio = document.getElementById('ciudadano-domicilio');
    
    let miniMap = null;
    let miniMarker = null;
    
    // Datos de incidencias disponibles en JavaScript
    const incidenciasData = {!! $incidencias->mapWithKeys(function($inc) {
        return [
            $inc->id => [
                'id' => $inc->id,
                'latitud' => $inc->latitud,
                'longitud' => $inc->longitud,
                'precision_gps' => $inc->precision_gps,
                'descripcion' => $inc->descripcion,
                'tipo' => $inc->tipoIncidencia->nombre ?? 'N/A',
                'codigo' => $inc->codigo_incidencia,
                'usuario' => [
                    'nombre' => $inc->usuario->nombres ?? $inc->usuario->name ?? 'N/A',
                    'apellidos' => $inc->usuario->apellidos ?? '',
                    'dni' => $inc->usuario->dni ?? 'Pendiente de validación',
                    'email' => $inc->usuario->email ?? 'N/A',
                    'telefono' => $inc->usuario->telefono ?? 'No registrado',
                    'domicilio' => $inc->usuario->domicilio ?? 'No registrado'
                ]
            ]
        ];
    })->toJson() !!};
    
    incidenciaSelect.addEventListener('change', function() {
        const incidenciaId = this.value;
        
        if (!incidenciaId || !incidenciasData[incidenciaId]) {
            infoSection.classList.add('hidden');
            infoCiudadanoSection.classList.add('hidden');
            return;
        }
        
        const incidencia = incidenciasData[incidenciaId];
        const usuario = incidencia.usuario || {};
        
        // Mostrar sección de incidente
        infoSection.classList.remove('hidden');
        
        // Mostrar sección de ciudadano
        infoCiudadanoSection.classList.remove('hidden');
        
        // Actualizar datos del ciudadano
        ciudadanoNombres.value = usuario.nombre || 'N/A';
        ciudadanoApellidos.value = usuario.apellidos || 'N/A';
        ciudadanoDni.value = usuario.dni || 'Pendiente de validación';
        ciudadanoEmail.value = usuario.email || 'N/A';
        ciudadanoDomicilio.value = usuario.domicilio || 'No registrado';
        
        // Actualizar descripción
        descripcionEl.textContent = incidencia.descripcion || 'Sin descripción';
        
        // Actualizar coordenadas
        latitudEl.value = incidencia.latitud || '-';
        longitudEl.value = incidencia.longitud || '-';
        
        // Actualizar precisión
        let precisionBadge = '';
        if (incidencia.precision_gps === 'alta') {
            precisionBadge = '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">✓ Alta (1-10 mts)</span>';
        } else if (incidencia.precision_gps === 'media') {
            precisionBadge = '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">~ Media (11-50 mts)</span>';
        } else {
            precisionBadge = '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">⚠ Baja (>50 mts)</span>';
        }
        precisionEl.innerHTML = precisionBadge;
        
        // Inicializar o actualizar mapa
        if (incidencia.latitud && incidencia.longitud) {
            initMiniMap(incidencia.latitud, incidencia.longitud, incidencia.tipo, incidencia.codigo);
            
            // Geocodificación inversa
            obtenerDireccion(incidencia.latitud, incidencia.longitud);
        } else {
            miniMapaEl.innerHTML = '<p class="text-sm text-gray-500">Ubicación GPS no disponible</p>';
            direccionTexto.innerHTML = 'Ubicación GPS no disponible';
            direccionContainer.classList.remove('bg-blue-50', 'border-blue-200');
            direccionContainer.classList.add('bg-gray-50', 'border-gray-200');
        }
    });
    
    function initMiniMap(lat, lng, tipo, codigo) {
        miniMapaEl.innerHTML = '';
        
        miniMap = L.map('mini-mapa').setView([lat, lng], 15);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(miniMap);
        
        // Colores según tipo
        const colorPorTipo = {
            'Robo': '#DC2626',
            'Accidente': '#F97316',
            'Vandalismo': '#7C3AED',
            'Disturbio': '#EAB308',
            'Incendio': '#EF4444',
            'Inundación': '#3B82F6',
            'Default': '#6B7280'
        };
        const color = colorPorTipo[tipo] || colorPorTipo['Default'];
        
        // Marcador personalizado
        const icono = L.divIcon({
            className: 'custom-marker',
            html: `<div style="width: 30px; height: 30px; background: ${color}; border: 2px solid white; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); box-shadow: 0 2px 8px rgba(0,0,0,0.3); display: flex; align-items: center; justify-content: center;"><svg style="width: 14px; height: 14px; transform: rotate(45deg); fill: white;" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg></div>`,
            iconSize: [30, 30],
            iconAnchor: [15, 30]
        });
        
        miniMarker = L.marker([lat, lng], { icon: icono }).addTo(miniMap);
        miniMarker.bindPopup(`<b>${codigo}</b><br>${tipo}`).openPopup();
        
        setTimeout(() => {
            miniMap.invalidateSize();
        }, 100);
    }
    
    function obtenerDireccion(lat, lng) {
        direccionTexto.innerHTML = `
            <svg class="w-4 h-4 inline mr-2 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Obteniendo dirección...
        `;
        direccionContainer.classList.remove('bg-gray-50', 'border-gray-200');
        direccionContainer.classList.add('bg-blue-50', 'border-blue-200');
        
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`, {
            headers: { 'Accept-Language': 'es' }
        })
        .then(response => response.json())
        .then(data => {
            if (data && data.display_name) {
                let direccion = data.display_name;
                direccion = direccion.replace(/,\s*\d{5,}\s*,/g, ',');
                direccion = direccion.replace(/,\s*Peru/g, '');
                
                direccionTexto.innerHTML = `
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
            direccionTexto.innerHTML = `
                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
                Coordenadas: ${lat}, ${lng}
            `;
            direccionContainer.classList.remove('bg-blue-50', 'border-blue-200');
            direccionContainer.classList.add('bg-gray-50', 'border-gray-200');
        });
    }
    
    // Si hay un incidente preseleccionado (por query param), mostrar su info
    const urlParams = new URLSearchParams(window.location.search);
    const incidenciaId = urlParams.get('incidencia_id');
    if (incidenciaId) {
        incidenciaSelect.value = incidenciaId;
        setTimeout(() => {
            incidenciaSelect.dispatchEvent(new Event('change'));
        }, 100);
    }
});
</script>
@endsection