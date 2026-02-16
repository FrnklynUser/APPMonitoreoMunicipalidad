@extends('layouts.app_auth')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Editar Incidente</h1>
                <p class="mt-2 text-gray-600">Actualice los detalles del incidente</p>
            </div>
            <a href="{{ auth()->user()->rol === 'control_municipal' ? route('control-municipal.incidencias.show', $incidencia->id) : (auth()->user()->rol === 'ciudadano' ? route('ciudadano.incidencias.show', $incidencia->id) : (auth()->user()->rol === 'serenazgo' ? route('serenazgo.incidencias.show', $incidencia->id) : route('dashboard'))) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Volver
            </a>
        </div>
    </div>

    <!-- User Information Display (Read-only) -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
        <h3 class="text-sm font-medium text-blue-900 mb-3">Información del Reportante</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 text-sm">
            <div>
                <span class="font-medium text-blue-700">Nombres Completos:</span>
                <p class="text-blue-900">{{ $incidencia->usuario->nombres ?? $incidencia->usuario->name ?? 'Ej. Juan Manuel' }}</p>
            </div>
            <div>
                <span class="font-medium text-blue-700">Apellidos Completos:</span>
                <p class="text-blue-900">{{ $incidencia->usuario->apellidos ?? 'Ej. Perez Medina' }}</p>
            </div>
            <div>
                <span class="font-medium text-blue-700">DNI:</span>
                <p class="text-blue-900">{{ $incidencia->usuario->dni ?? 'Ej. 20346678' }}</p>
            </div>
            <div>
                <span class="font-medium text-blue-700">Fecha de Nacimiento:</span>
                <p class="text-blue-900">{{ $incidencia->usuario->fecha_nacimiento ? $incidencia->usuario->fecha_nacimiento->format('d/m/Y') : 'Ej. 01/01/1990' }}</p>
            </div>
            <div class="md:col-span-2">
                <span class="font-medium text-blue-700">Domicilio:</span>
                <p class="text-blue-900">{{ $incidencia->usuario->domicilio ?? 'Ej. Av. Siempre Viva Nro. 123' }}</p>
            </div>
            <div>
                <span class="font-medium text-blue-700">Email:</span>
                <p class="text-blue-900">{{ $incidencia->usuario->email ?? 'Ej. juanmanuel.perezmedina@example.com' }}</p>
            </div>
        </div>
    </div>

    <form action="{{ auth()->user()->rol === 'control_municipal' ? route('control-municipal.incidencias.update', $incidencia->id) : (auth()->user()->rol === 'ciudadano' ? route('ciudadano.incidencias.update', $incidencia->id) : '#') }}" method="POST" id="editForm">
        @csrf
        @method('PUT')
        
        <!-- Error Messages -->
        @if ($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Hay errores en el formulario</h3>
                        <div class="mt-2 text-sm text-red-700">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endif



        <!-- Include Incidente Partial for Edit Form -->
        <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
            <div class="px-6 py-5 sm:px-8 border-b border-gray-200">
                <h3 class="text-xl leading-6 font-bold text-gray-900">
                    Información del Incidente
                </h3>
                <p class="mt-2 text-base text-gray-500">
                    Detalles del incidente reportado
                </p>
            </div>
            <div class="px-6 py-6 sm:p-8">
                <!-- Description -->
                <div class="mb-6">
                    <label for="descripcion" class="block text-sm font-medium text-gray-700">Descripción del Incidente</label>
                    <textarea name="descripcion" id="descripcion" rows="4" required placeholder="Describa detalladamente lo que está sucediendo..." class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base py-3 px-4 {{ auth()->user()->rol === 'control_municipal' ? 'bg-gray-50 text-gray-500' : '' }}" {{ auth()->user()->rol === 'control_municipal' ? 'readonly' : '' }}>{{ old('descripcion', $incidencia->descripcion) }}</textarea>
                    @error('descripcion')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Incident Code (Read-only) -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700">Código de Incidencia</label>
                    <input type="text" readonly class="mt-1 block w-full border-gray-200 bg-gray-50 rounded-md shadow-sm text-base py-3 px-4 text-gray-500" value="{{ $incidencia->codigo_incidencia }}">
                    <p class="mt-1 text-xs text-gray-500">El código de incidencia no puede ser modificado</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Incident Type -->
                    <div>
                        <label for="tipo_incidencia_id" class="block text-sm font-medium text-gray-700">Tipo de Incidencia</label>
                        @if(auth()->user()->rol === 'control_municipal')
                            <input type="text" readonly class="mt-1 block w-full border-gray-200 bg-gray-50 rounded-md shadow-sm text-base py-3 px-4 text-gray-500" value="{{ $incidencia->tipoIncidencia->nombre ?? '—' }}">
                            <input type="hidden" name="tipo_incidencia_id" value="{{ $incidencia->tipo_incidencia_id }}">
                        @else
                            <select name="tipo_incidencia_id" id="tipo_incidencia_id" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                                <option value="">Seleccione...</option>
                                @foreach($tiposIncidencia as $tipo)
                                    <option value="{{ $tipo->id }}" {{ $incidencia->tipo_incidencia_id == $tipo->id ? 'selected' : '' }}>
                                        {{ $tipo->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('tipo_incidencia_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="estado" class="block text-sm font-medium text-gray-700">Estado</label>
                        @if(auth()->user()->rol === 'control_municipal')
                            <select name="estado" id="estado" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                                @if($incidencia->estado === 'pendiente')
                                    <option value="pendiente" selected disabled>Pendiente</option>
                                    <option value="asignado">Asignado</option>
                                @else
                                    <option value="{{ $incidencia->estado }}" selected disabled>{{ ucfirst(str_replace('_', ' ', $incidencia->estado)) }}</option>
                                @endif
                            </select>
                        @else
                            <input type="text" readonly class="mt-1 block w-full border-gray-200 bg-gray-50 rounded-md shadow-sm text-base py-3 px-4 text-gray-500" value="{{ ucfirst(str_replace('_', ' ', $incidencia->estado)) }}">
                            <input type="hidden" name="estado" value="{{ $incidencia->estado }}">
                            <p class="mt-1 text-xs text-gray-500">El estado solo puede ser modificado por Control Municipal</p>
                        @endif
                        @error('estado')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- GPS Precision (Auto-calculated) -->
                    <div>
                        <label for="precision_gps" class="block text-sm font-medium text-gray-700">Precisión GPS</label>
                        <input type="text" id="precision_gps_display" readonly class="mt-1 block w-full border-gray-200 bg-gray-50 rounded-md shadow-sm text-base py-3 px-4 text-gray-500" value="{{ $incidencia->precision_gps ? ucfirst($incidencia->precision_gps) . ' (Calculada automáticamente)' : 'Se calculará al actualizar ubicación' }}">
                        <input type="hidden" name="precision_gps" id="precision_gps" value="{{ $incidencia->precision_gps }}">
                        @error('precision_gps')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- GPS Location - Botón solo para Control Municipal -->
                    <div class="md:col-span-2">
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-sm font-medium text-gray-700">Ubicación GPS</label>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <input type="number" name="latitud" id="latitud" required step="any" value="{{ old('latitud', $incidencia->latitud) }}" readonly class="block w-full border-gray-200 bg-gray-50 rounded-md shadow-sm text-base py-3 px-4 text-gray-500" placeholder="Latitud (automática)">
                                @error('latitud')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <input type="number" name="longitud" id="longitud" required step="any" value="{{ old('longitud', $incidencia->longitud) }}" readonly class="block w-full border-gray-200 bg-gray-50 rounded-md shadow-sm text-base py-3 px-4 text-gray-500" placeholder="Longitud (automática)">
                                @error('longitud')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div id="locationStatus" class="mt-2 text-sm hidden"></div>
                    </div>

                    <!-- Dirección Aproximada -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Dirección Aproximada
                        </label>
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

                    <!-- Interactive Map -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Ubicación en el Mapa</label>
                        <div id="map-container" class="h-64 bg-gray-200 rounded-lg border-2 border-gray-300 overflow-hidden">
                            <div id="map" style="height: 100%; width: 100%; border-radius: 0.5rem;"></div>
                        </div>
                        <p class="mt-2 text-xs text-gray-500">
                            @if(auth()->user()->rol === 'control_municipal')
                                El punto rojo indica la ubicación actual del incidente.
                            @else
                                La ubicación fue registrada al momento de crear el incidente y no puede ser modificada.
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Evidence Section for Edit Form (Read-only) -->
        <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
            <div class="px-6 py-5 sm:px-8 border-b border-gray-200">
                <h3 class="text-xl leading-6 font-bold text-gray-900">
                    Evidencia Registrada
                </h3>
                <p class="mt-2 text-base text-gray-500">
                    Evidencia ya registrada para este incidente (no se puede modificar en edición)
                </p>
            </div>
            <div class="px-6 py-6 sm:p-8">
                <!-- Evidence Notice -->
                <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <div class="flex items-start">
                        <svg class="h-4 w-4 text-blue-500 mt-0.5 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        <div class="ml-2.5">
                            <h4 class="text-xs font-bold text-blue-800 uppercase tracking-wide">Información Importante</h4>
                            <div class="mt-1 text-xs text-blue-700 leading-tight">
                                <p>La evidencia registrada no puede modificarse una vez que el incidente ha sido creado. Para agregar más evidencia, contacte al área correspondiente.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Existing Evidence Section -->
                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-3">Evidencia Existente</h4>
                    @if($incidencia->evidencias->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
                            @foreach($incidencia->evidencias as $evidencia)
                                <div class="border rounded-lg p-3 bg-gray-50">
                                    @if(pathinfo(storage_path('app/public/' . $evidencia->ruta_archivo), PATHINFO_EXTENSION) === 'mp4' || pathinfo(storage_path('app/public/' . $evidencia->ruta_archivo), PATHINFO_EXTENSION) === 'mov' || pathinfo(storage_path('app/public/' . $evidencia->ruta_archivo), PATHINFO_EXTENSION) === 'avi')
                                        <video controls class="w-full h-32 object-cover rounded border">
                                            <source src="{{ asset('storage/' . $evidencia->ruta_archivo) }}" type="video/mp4">
                                            Tu navegador no soporta videos.
                                        </video>
                                    @else
                                        <img src="{{ asset('storage/' . $evidencia->ruta_archivo) }}" alt="Evidencia" class="w-full h-32 object-cover rounded border">
                                    @endif
                                    <p class="text-xs text-gray-500 mt-1 truncate">{{ basename($evidencia->ruta_archivo) }}</p>
                                    <p class="text-xs text-gray-400">{{ $evidencia->tipo }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="bg-gray-50 rounded-lg p-6 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Sin evidencia registrada</h3>
                            <p class="mt-1 text-sm text-gray-500">No se han subido archivos de evidencia para este incidente.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end space-x-3">
            <a href="{{ auth()->user()->rol === 'control_municipal' ? route('control-municipal.incidencias.index') : (auth()->user()->rol === 'ciudadano' ? route('ciudadano.incidencias.index') : (auth()->user()->rol === 'serenazgo' ? route('serenazgo.incidencias.index') : route('dashboard'))) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Cancelar
            </a>
            <button type="submit" id="submitBtn" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Actualizar Incidente
            </button>
        </div>
    </form>
</div>

<!-- Leaflet CSS and JS for maps -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const updateLocationBtn = document.getElementById('updateLocationBtn');
        const latInput = document.getElementById('latitud');
        const lngInput = document.getElementById('longitud');
        const statusDiv = document.getElementById('locationStatus');
        const precisionInput = document.getElementById('precision_gps');
        const precisionDisplay = document.getElementById('precision_gps_display');
        const submitBtn = document.getElementById('submitBtn');
        
        // Get initial coordinates from the input fields
        let currentLat = parseFloat(latInput.value) || -12.0464;
        let currentLng = parseFloat(lngInput.value) || -77.0428;
        
        // Initialize map with current location
        const map = L.map('map').setView([currentLat, currentLng], 15);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(map);
        
        // Add marker for current location
        let marker = L.marker([currentLat, currentLng]).addTo(map);
        marker.bindPopup('<b>Ubicación actual del incidente</b><br> La ubicación no puede ser modificada').openPopup();

        // Geocodificación inversa - obtener dirección desde coordenadas
        const direccionElement = document.getElementById('direccion-texto');
        const direccionContainer = document.getElementById('direccion-container');

        if (direccionElement && !isNaN(currentLat) && !isNaN(currentLng)) {
            // Usar Nominatim (OpenStreetMap) para geocodificación inversa
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${currentLat}&lon=${currentLng}&zoom=18&addressdetails=1`, {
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
                    Coordenadas: ${currentLat.toFixed(6)}, ${currentLng.toFixed(6)}
                `;
                direccionContainer.classList.remove('bg-blue-50', 'border-blue-200');
                direccionContainer.classList.add('bg-gray-50', 'border-gray-200');
            });
        }

        setTimeout(function() {
            map.invalidateSize();
        }, 100);
        
        // Update location button handler (solo si existe el botón)
        if (updateLocationBtn) {
            updateLocationBtn.addEventListener('click', function() {
                if (!navigator.geolocation) {
                    statusDiv.textContent = '❌ La geolocalización no está soportada por su navegador.';
                    statusDiv.className = 'mt-2 text-sm text-red-600';
                    statusDiv.classList.remove('hidden');
                    return;
                }
             
            // Show loading state
            const originalText = updateLocationBtn.innerHTML;
            updateLocationBtn.innerHTML = '<svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Obteniendo...';
            updateLocationBtn.disabled = true;
            
            statusDiv.textContent = 'Obteniendo nueva ubicación...';
            statusDiv.className = 'mt-2 text-sm text-yellow-600';
            statusDiv.classList.remove('hidden');
            
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    // Set new GPS coordinates
                    const newLat = position.coords.latitude.toFixed(8);
                    const newLng = position.coords.longitude.toFixed(8);
                    
                    latInput.value = newLat;
                    lngInput.value = newLng;
                    
                    // Calculate GPS precision based on accuracy
                    const accuracy = position.coords.accuracy;
                    let precision = 'media';
                    if (accuracy <= 10) {
                        precision = 'alta';
                    } else if (accuracy <= 50) {
                        precision = 'media';
                    } else {
                        precision = 'baja';
                    }
                    
                    precisionInput.value = precision;
                    precisionDisplay.value = `${precision.toUpperCase()} (${Math.round(accuracy)}m de precisión)`;
                    
                    // Update map
                    const newLatNum = parseFloat(newLat);
                    const newLngNum = parseFloat(newLng);
                    map.setView([newLatNum, newLngNum], 15);
                    
                    // Remove old marker and add new one
                    map.removeLayer(marker);
                    marker = L.marker([newLatNum, newLngNum]).addTo(map);
                    marker.bindPopup(`<b>Nueva ubicación</b><br>Lat: ${newLat}<br>Lng: ${newLng}<br>Precisión: ${Math.round(accuracy)}m`).openPopup();
                    
                    statusDiv.innerHTML = `✅ Ubicación actualizada: ${newLat}, ${newLng} | Precisión: ${Math.round(accuracy)}m`;
                    statusDiv.className = 'mt-2 text-sm text-green-600';
                    
                    // Restore button
                    updateLocationBtn.innerHTML = originalText;
                    updateLocationBtn.disabled = false;
                },
                function(error) {
                    statusDiv.classList.remove('hidden');
                    
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            statusDiv.textContent = '❌ Permiso denegado para acceder a la ubicación.';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            statusDiv.textContent = '❌ La información de ubicación no está disponible.';
                            break;
                        case error.TIMEOUT:
                            statusDiv.textContent = '❌ Tiempo de espera agotado.';
                            break;
                        default:
                            statusDiv.textContent = '❌ Error desconocido al obtener la ubicación.';
                            break;
                    }
                    statusDiv.className = 'mt-2 text-sm text-red-600';
                    
                    // Restore button
                    updateLocationBtn.innerHTML = originalText;
                    updateLocationBtn.disabled = false;
                },
                {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 30000
                }
            );
        });
        } // Agregado llave de cierre
        


        // Form submit handler to show loading state
        document.getElementById('editForm').addEventListener('submit', function() {
            submitBtn.disabled = true;
            submitBtn.querySelector('svg').classList.remove('hidden');
            submitBtn.childNodes[2].textContent = ' Actualizando...';
        });
    });
</script>

@endsection