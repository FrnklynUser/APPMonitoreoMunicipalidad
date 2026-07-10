<div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
    <div class="px-6 py-5 sm:px-8 border-b border-gray-200">
        <h3 class="text-xl leading-6 font-bold text-gray-900">
            SECCIÓN 2: INFORMACIÓN DE LA INCIDENCIA 
        </h3>
        <p class="mt-1 text-sm text-gray-500">Detalles del reporte de la incidencia</p>
    </div>
    <div class="px-6 py-6 sm:p-8">
        <!-- Description -->
        <div class="mb-6">
            <label for="descripcion" class="block text-sm font-medium text-gray-700"><strong>Descripción del incidente <span class="text-red-500">*</span></strong></label>
            <textarea name="descripcion" id="descripcion" rows="4" required placeholder="Redacte detalladamente lo sucedido, incluyendo información relevante como personas involucradas, ubicación exacta, circunstancias y cualquier dato adicional que facilite la atención." class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm py-2 px-3">{{ old('descripcion') }}</textarea>
            @error('descripcion')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Incident Type -->
            <div>
                <label for="tipo_incidencia_id" class="block text-sm font-medium text-gray-700"><strong>Tipo de Incidencia <span class="text-red-500">*</span></strong></label>
                <select name="tipo_incidencia_id" id="tipo_incidencia_id" required class="mt-1 block w-full pl-3 pr-10 py-2 text-sm border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                    <option value="">Seleccione...</option>
                    @foreach($tiposIncidencia as $tipo)
                        <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                    @endforeach
                </select>
                @error('tipo_incidencia_id')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>
</div>

<div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
    <div class="px-6 py-5 sm:px-8 border-b border-gray-200">
        <h3 class="text-xl leading-6 font-bold text-gray-900">
            SECCIÓN 3: UBICACIÓN DEL INCIDENTE
        </h3>
        <p class="mt-1 text-sm text-gray-500">Localización geográfica del incidente</p>
    </div>
    <div class="px-6 py-6 sm:p-8">        
        <!-- GPS Location (Hidden Inputs) -->
        <input type="hidden" name="latitud" id="latitud" required>
        <input type="hidden" name="longitud" id="longitud" required>
        <input type="hidden" name="precision_gps" id="precision_gps">

        <!-- Professional status display -->
        <div id="locationStatus" class="mt-2 text-sm hidden">
            <div class="flex items-center p-3 rounded-lg border">
                <div id="statusIcon" class="flex-shrink-0 mr-3"></div>
                <div id="statusText" class="flex-1"></div>
            </div>
        </div>

        <!-- Dirección aproximada (igual que tracking) -->
        <div class="mt-6">
            <h4 class="text-sm font-medium text-gray-500 mb-2 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <strong>Dirección Aproximada</strong>
            </h4>
            <div id="direccion-container" class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                <p id="direccion-texto" class="text-sm text-blue-900 font-medium">
                    <svg class="w-4 h-4 inline mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    Haga clic en "Obtener Ubicación" para mostrar la dirección aproximada
                </p>
            </div>
            <br>
        </div>
            <div class="flex items-center justify-between mb-4">
                <h4 class="text-sm font-medium text-gray-500 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <strong>Ubicación GPS</strong>
                </h4>
                <div class="flex space-x-2">
                    <button type="button" id="getLocationBtn" class="inline-flex items-center px-2 py-0.5 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 shadow-sm transition-all duration-300">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        Obtener Ubicación
                    </button>
                    <button type="button" id="updateLocationBtn" class="inline-flex items-center px-2 py-0.5 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 hidden shadow-sm transition-all duration-300">
                        <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Actualizar
                    </button>
                </div>
            </div>

        <!-- Coordenadas y precisión (igual que tracking) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
            <div>
                <h4 class="text-sm font-medium text-gray-700"><strong>Latitud <span class="text-red-500">*</span></strong></h4>
                <div class="mt-1 relative">
                    <input type="text" readonly id="latitud-display" value="Automático" class="block w-full border border-gray-300 rounded-md shadow-sm bg-gray-50 text-gray-900 text-sm py-2 px-3">
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                        <svg class="h-4 w-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-700"><strong>Longitud <span class="text-red-500">*</span></strong></h4>
                <div class="mt-1 relative">
                    <input type="text" readonly id="longitud-display" value="Automático" class="block w-full border border-gray-300 rounded-md shadow-sm bg-gray-50 text-gray-900 text-sm py-2 px-3">
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                        <svg class="h-4 w-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-700"><strong>Precisión GPS <span class="text-red-500">*</span></strong></h4>
                <div class="mt-1 relative">
                    <div id="precision-display" class="block w-full border border-gray-300 rounded-md shadow-sm bg-gray-50 text-gray-900 text-sm py-2 px-3">
                        Cálculo automático
                    </div>
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                        <div id="precision-icon">
                            <svg class="h-4 w-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Interactive Map -->
        <div class="mt-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-3 gap-2">
                <h4 class="text-sm font-medium text-gray-500">Visualización en Mapa</h4>
                <div id="map-search-container" class="hidden flex w-full md:w-2/3">
                    <input type="text" id="map-search-input" placeholder="Buscar calle, avenida o lugar de referencia..." class="block w-full border border-gray-300 rounded-l-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm py-2 px-3">
                    <button type="button" id="map-search-btn" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-r-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 shadow-sm transition-all duration-300">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        Buscar
                    </button>
                </div>
            </div>
            <div id="map-container" style="height: 400px; width: 100%; border-radius: 0.75rem; border: 1px solid #e5e7eb; z-index: 1;" class="bg-gray-200 flex items-center justify-center">
                <div class="text-center text-gray-500">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <p class="mt-2 text-sm">Haga clic en "Obtener Ubicación" para ver el mapa</p>
                </div>
            </div>
            <p class="mt-2 text-xs text-gray-500">El punto rojo indica la ubicación exacta de la incidencia reportada</p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const getLocationBtn = document.getElementById('getLocationBtn');
    const latInput = document.getElementById('latitud');
    const lngInput = document.getElementById('longitud');
    const statusDiv = document.getElementById('locationStatus');
    const precisionInput = document.getElementById('precision_gps');
    const submitBtn = document.getElementById('submitBtn');
    let locationObtained = false;

    // Get location button handler
    getLocationBtn.addEventListener('click', function() {
        if (!navigator.geolocation) {
            showLocationStatus('error', 'La geolocalización no está soportada por su navegador.');
            return;
        }
        
        showLocationStatus('loading', 'Obteniendo ubicación...');
        
        const successCallback = function(position) {
            // Set GPS coordinates
            latInput.value = position.coords.latitude.toFixed(8);
            lngInput.value = position.coords.longitude.toFixed(8);
            
            // Calculate GPS precision based on accuracy
            const accuracy = position.coords.accuracy;
            let precision = 'media';
            if (accuracy <= 20) {
                precision = 'alta';
            } else if (accuracy <= 60) {
                precision = 'media';
            } else {
                precision = 'baja';
            }
            
            precisionInput.value = precision;
            
            // Update display elements
            document.getElementById('latitud-display').textContent = position.coords.latitude.toFixed(6);
            document.getElementById('longitud-display').textContent = position.coords.longitude.toFixed(6);
            
            // Update precision status and icon
            const precisionDisplay = document.getElementById('precision-display');
            const precisionIcon = document.getElementById('precision-icon');
            
            if (precision === 'alta') {
                precisionDisplay.textContent = 'Alta (1-20 mts)';
                precisionIcon.innerHTML = `<svg class="h-4 w-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>`;
            } else if (precision === 'media') {
                precisionDisplay.textContent = 'Media (21-60 mts)';
                precisionIcon.innerHTML = `<svg class="h-4 w-4 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>`;
            } else {
                precisionDisplay.textContent = 'Baja (>60 mts)';
                precisionIcon.innerHTML = `<svg class="h-4 w-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>`;
            }
            
            showLocationStatus('success', `Ubicación obtenida: ${position.coords.latitude.toFixed(6)}, ${position.coords.longitude.toFixed(6)} | Precisión: ${Math.round(accuracy)}m`);
            
            locationObtained = true;
            window.checkFormValidity();
            
            // Show the map with the obtained location
            showMap(position.coords.latitude, position.coords.longitude, accuracy);
            
            // Show approximate address based on coordinates
            showApproximateAddress(position.coords.latitude, position.coords.longitude);
            
            // Show update button
            showUpdateButton();
        };

        const errorCallback = function(error) {
            let errorMessage = '';
            switch(error.code) {
                case error.PERMISSION_DENIED:
                    errorMessage = 'Permiso denegado para acceder a la ubicación. Por favor, seleccione su ubicación en el mapa de abajo.';
                    break;
                case error.POSITION_UNAVAILABLE:
                    errorMessage = 'La información de ubicación no está disponible. Por favor, seleccione su ubicación en el mapa de abajo.';
                    break;
                case error.TIMEOUT:
                    errorMessage = 'Tiempo de espera agotado. Por favor, seleccione su ubicación manualmente en el mapa de abajo.';
                    break;
                default:
                    errorMessage = 'Error al obtener la ubicación. Por favor, seleccione su ubicación en el mapa de abajo.';
                    break;
            }
            showLocationStatus('error', errorMessage);
            
            // Si falla, mostrar el mapa en una ubicación por defecto (Ej: Lima, Perú o centro de tu ciudad)
            // Esto permite al usuario seleccionar manualmente
            showMap(-12.046374, -77.042793, 100, true);
        };

        // Intentar primero con alta precisión
        navigator.geolocation.getCurrentPosition(
            successCallback,
            function(error) {
                // Si falla por timeout o no está disponible, intentamos con menor precisión
                if (error.code === error.TIMEOUT || error.code === error.POSITION_UNAVAILABLE) {
                    showLocationStatus('loading', 'Obteniendo ubicación con precisión estándar (puede demorar un poco más)...');
                    navigator.geolocation.getCurrentPosition(
                        successCallback,
                        errorCallback,
                        {
                            enableHighAccuracy: false,
                            timeout: 30000, // 30 segundos
                            maximumAge: 0
                        }
                    );
                } else {
                    errorCallback(error);
                }
            },
            {
                enableHighAccuracy: true,
                timeout: 15000, // Aumentado a 15 segundos para dar más tiempo al GPS o red
                maximumAge: 0
            }
        );
    });
    
    // Function to show professional location status
    function showLocationStatus(type, message) {
        const statusDiv = document.getElementById('locationStatus');
        const statusIcon = document.getElementById('statusIcon');
        const statusText = document.getElementById('statusText');
        const statusContainer = statusDiv.querySelector('div');
        
        statusDiv.classList.remove('hidden');
        
        if (type === 'loading') {
            statusContainer.className = 'flex items-center p-3 rounded-lg border bg-yellow-50 border-yellow-200';
            statusIcon.innerHTML = '<svg class="animate-spin h-5 w-5 text-yellow-600" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
            statusText.className = 'text-yellow-800 font-medium';
        } else if (type === 'success') {
            statusContainer.className = 'flex items-center p-3 rounded-lg border bg-green-50 border-green-200';
            statusIcon.innerHTML = '<svg class="h-5 w-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
            statusText.className = 'text-green-800 font-medium';
        } else if (type === 'error') {
            statusContainer.className = 'flex items-center p-3 rounded-lg border bg-red-50 border-red-200';
            statusIcon.innerHTML = '<svg class="h-5 w-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>';
            statusText.className = 'text-red-800 font-medium';
        }
        
        statusText.textContent = message;
    }
    
    // Update location button handler
    document.getElementById('updateLocationBtn').addEventListener('click', function() {
        getLocationBtn.click();
    });
    
    // Show update button after location is obtained
    function showUpdateButton() {
        const updateBtn = document.getElementById('updateLocationBtn');
        const getBtn = document.getElementById('getLocationBtn');
        
        updateBtn.classList.remove('hidden');
        getBtn.classList.add('hidden');
    }
    
    let leafletMap = null;
    let leafletMarker = null;
    let leafletCircle = null;

    // Function to show interactive map
    function showMap(lat, lng, accuracy, isManualSelection = false) {
        const mapContainer = document.getElementById('map-container');
        
        // Create a simple map visualization using Leaflet (if available) or fallback to static map
        if (typeof L !== 'undefined') {
            mapContainer.style.cssText = 'height: 400px; width: 100%; border-radius: 0.75rem; border: 1px solid #e5e7eb; z-index: 1;';
            
            // Small delay to ensure container has proper dimensions
            setTimeout(() => {
                try {
                    const colorMarcador = '#DC2626';
                    const createCustomIcon = (color) => {
                        return L.divIcon({
                            className: 'custom-marker',
                            html: `<div style="width: 36px; height: 36px; background: ${color}; border: 3px solid white; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); box-shadow: 0 4px 12px rgba(0,0,0,0.3); display: flex; align-items: center; justify-content: center;"><svg style="width: 18px; height: 18px; transform: rotate(45deg); fill: white;" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg></div>`,
                            iconSize: [36, 36],
                            iconAnchor: [18, 36],
                            popupAnchor: [0, -36]
                        });
                    };

                    // Si el mapa ya existe, solo actualizamos la vista y el marcador
                    if (leafletMap !== null) {
                        leafletMap.setView([lat, lng], isManualSelection ? 13 : 16);
                        if (leafletMarker) {
                            leafletMarker.setLatLng([lat, lng]);
                        } else {
                            leafletMarker = L.marker([lat, lng], { icon: createCustomIcon(colorMarcador) }).addTo(leafletMap);
                        }
                        if (leafletCircle) {
                            leafletCircle.setLatLng([lat, lng]);
                            leafletCircle.setRadius(accuracy);
                        }
                    } else {
                        // Initialize Leaflet map
                        mapContainer.innerHTML = '';
                        leafletMap = L.map('map-container').setView([lat, lng], isManualSelection ? 13 : 16);
                        
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '&copy; OpenStreetMap contributors',
                            maxZoom: 19,
                        }).addTo(leafletMap);
                        
                        // Círculo de precisión
                        leafletCircle = L.circle([lat, lng], {
                            color: colorMarcador,
                            fillColor: colorMarcador,
                            fillOpacity: 0.1,
                            weight: 2,
                            radius: accuracy,
                            dashArray: '5, 10'
                        }).addTo(leafletMap);
                        
                        // Marcador personalizado
                        leafletMarker = L.marker([lat, lng], { icon: createCustomIcon(colorMarcador) }).addTo(leafletMap);
                        
                        // Evento click en el mapa para selección manual
                        leafletMap.on('click', function(e) {
                            const newLat = e.latlng.lat;
                            const newLng = e.latlng.lng;
                            
                            // Mover marcador y círculo
                            leafletMarker.setLatLng([newLat, newLng]);
                            leafletCircle.setLatLng([newLat, newLng]);
                            leafletCircle.setRadius(50); // Precisión manual asumida
                            
                            // Actualizar inputs
                            document.getElementById('latitud').value = newLat.toFixed(8);
                            document.getElementById('longitud').value = newLng.toFixed(8);
                            document.getElementById('precision_gps').value = 'media';
                            
                            document.getElementById('latitud-display').value = newLat.toFixed(6);
                            document.getElementById('longitud-display').value = newLng.toFixed(6);
                            
                            const precisionDisplay = document.getElementById('precision-display');
                            precisionDisplay.textContent = 'Selección manual (precisión media)';
                            
                            showLocationStatus('success', `Ubicación seleccionada manualmente: ${newLat.toFixed(6)}, ${newLng.toFixed(6)}`);
                            
                            locationObtained = true;
                            window.checkFormValidity();
                            showApproximateAddress(newLat, newLng);
                            showUpdateButton();
                        });
                        
                        // Habilitar búsqueda
                        document.getElementById('map-search-btn').addEventListener('click', function() {
                            const query = document.getElementById('map-search-input').value;
                            if (!query.trim()) return;
                            
                            const btn = this;
                            const originalHtml = btn.innerHTML;
                            btn.innerHTML = '<svg class="animate-spin h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Buscando...';
                            btn.disabled = true;

                            // Buscar en Perú (puedes ajustar el país si es necesario)
                            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&limit=1&countrycodes=pe`, {
                                headers: { 'Accept-Language': 'es' }
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data && data.length > 0) {
                                    const lat = parseFloat(data[0].lat);
                                    const lon = parseFloat(data[0].lon);
                                    
                                    leafletMap.setView([lat, lon], 17);
                                    leafletMap.fire('click', { latlng: L.latLng(lat, lon) }); // Simular click para poner marcador
                                } else {
                                    alert('No se encontró la dirección. Intente ser más específico (ej: Nombre de calle, Distrito).');
                                }
                            })
                            .catch(error => {
                                console.error('Error buscando dirección:', error);
                                alert('Error al buscar la dirección.');
                            })
                            .finally(() => {
                                btn.innerHTML = originalHtml;
                                btn.disabled = false;
                            });
                        });
                        
                        // Permitir buscar al presionar Enter
                        document.getElementById('map-search-input').addEventListener('keypress', function(e) {
                            if (e.key === 'Enter') {
                                e.preventDefault();
                                document.getElementById('map-search-btn').click();
                            }
                        });
                    }

                    if (isManualSelection) {
                        document.getElementById('map-search-container').classList.remove('hidden');
                    }

                    if (!isManualSelection) {
                        const precisionInfo = {
                            'alta': { text: 'Alta precisión', color: '#10B981' },
                            'media': { text: 'Precisión media', color: '#F59E0B' },
                            'baja': { text: 'Baja precisión', color: '#EF4444' },
                            'manual': { text: 'Selección manual', color: '#3B82F6' }
                        };
                        const precValue = document.getElementById('precision_gps').value;
                        const prec = precisionInfo[precValue] || { text: precValue || 'Desconocida', color: '#6B7280' };
                        
                        leafletMarker.bindPopup(`
                            <div style="font-family: system-ui, sans-serif; min-width: 200px; padding: 4px;">
                                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid ${colorMarcador};">
                                    <div style="width: 10px; height: 10px; background: ${colorMarcador}; border-radius: 50%;"></div>
                                    <h3 style="margin: 0; font-size: 15px; font-weight: 700; color: #111827;">Incidencia</h3>
                                </div>
                                <div style="margin-bottom: 6px;">
                                    <span style="color: #6B7280; font-size: 11px; font-weight: 600;">UBICACIÓN</span>
                                    <p style="margin: 2px 0 0 0; font-size: 13px; color: #374151;">${lat.toFixed(6)}, ${lng.toFixed(6)}</p>
                                </div>
                                <div>
                                    <span style="color: #6B7280; font-size: 11px; font-weight: 600;">GPS</span>
                                    <p style="margin: 2px 0 0 0; font-size: 12px; color: ${prec.color}; font-weight: 600;">${prec.text} (~${Math.round(accuracy)}m)</p>
                                </div>
                            </div>
                        `).openPopup();
                    } else {
                        leafletMarker.bindPopup("<b>Haga clic en el mapa</b><br>para seleccionar la ubicación exacta.").openPopup();
                    }
                    
                    // Force map to redraw
                    setTimeout(() => {
                        leafletMap.invalidateSize();
                    }, 100);
                } catch (error) {
                    console.error('Error initializing map:', error);
                    // Fallback to static map
                    showStaticMap(lat, lng, accuracy);
                }
            }, 100);
        } else {
            // Fallback: Static map with coordinates
            showStaticMap(lat, lng, accuracy);
        }
    }
    
    // Fallback function for static map
    function showStaticMap(lat, lng, accuracy) {
        const mapContainer = document.getElementById('map-container');
        mapContainer.innerHTML = `
            <div class="w-full h-full bg-gray-200 rounded-lg flex items-center justify-center relative">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-100 to-green-100 rounded-lg"></div>
                <div class="relative z-10 text-center">
                    <div class="w-8 h-8 bg-red-500 rounded-full border-4 border-white shadow-lg mb-2 mx-auto animate-pulse"></div>
                    <p class="text-sm font-medium text-gray-700">Ubicación: ${lat.toFixed(6)}, ${lng.toFixed(6)}</p>
                    <p class="text-xs text-gray-500">Precisión: ${Math.round(accuracy)}m</p>
                    <p class="text-xs ${accuracy <= 50 ? 'text-green-600' : accuracy <= 100 ? 'text-yellow-600' : 'text-red-600'}">
                        Precisión ${accuracy <= 50 ? 'Excelente' : accuracy <= 100 ? 'Buena' : 'Regular'}
                    </p>
                </div>
            </div>
        `;
    }
    
    // Function to show approximate address based on coordinates
    function showApproximateAddress(lat, lng) {
        const direccionContainer = document.getElementById('direccion-container');
        const direccionTexto = document.getElementById('direccion-texto');
        
        direccionTexto.innerHTML = `
            <svg class="w-4 h-4 inline mr-2 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Obteniendo dirección...
        `;
        
        // Use OpenStreetMap Nominatim API for reverse geocoding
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
            console.error('Error obteniendo dirección:', error);
            direccionContainer.classList.remove('bg-blue-50', 'border-blue-200');
            direccionContainer.classList.add('bg-gray-50', 'border-gray-200');
            direccionTexto.innerHTML = `
                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
                Coordenadas: ${lat.toFixed(6)}, ${lng.toFixed(6)}
            `;
        });
    }

    window.checkFormValidity = function() {
        const tipoIncidencia = document.getElementById('tipo_incidencia_id').value;
        const descripcion = document.getElementById('descripcion').value;
        const fotosInput = document.getElementById('fotos');
        const videosInput = document.getElementById('videos');
        
        const hasFiles = (fotosInput && fotosInput.files.length > 0) || (videosInput && videosInput.files.length > 0);

        if (locationObtained && tipoIncidencia && descripcion.trim() && hasFiles) {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.className = 'inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500';
            }
        } else {
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.className = 'inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-gray-400 cursor-not-allowed';
            }
        }
    }
    
    // Check form validity on input changes
    if (document.getElementById('tipo_incidencia_id')) {
        document.getElementById('tipo_incidencia_id').addEventListener('change', window.checkFormValidity);
    }
    if (document.getElementById('descripcion')) {
        document.getElementById('descripcion').addEventListener('input', window.checkFormValidity);
    }
    
    // Notification Modal Functions
    let countdownInterval = null;
    
    function showModal(title, message, type = 'success') {
        const modal = document.getElementById('notificationModal');
        const modalContent = document.getElementById('modalContent');
        const modalIcon = document.getElementById('modalIcon');
        const modalTitle = document.getElementById('modalTitle');
        const modalMessage = document.getElementById('modalMessage');
        const countdownContainer = document.getElementById('countdownContainer');
        const countdown = document.getElementById('countdown');
        
        let buttonText = 'Entendido';
        let buttonOnClick = 'closeModal()';
        
        // Clear any existing countdown
        if (countdownInterval) {
            clearInterval(countdownInterval);
        }
        
        // Set icon based on type
        if (type === 'success') {
            modalIcon.innerHTML = `
                <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center">
                    <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            `;
            modalTitle.className = 'text-2xl font-bold mb-2 text-green-600';
            
            // Hide countdown for success
            countdownContainer.classList.add('hidden');
            buttonText = 'Ver Reporte';
            buttonOnClick = "window.location.href = window.location.href.replace('/create', '/show').replace(/\\d+/, (match) => parseInt(match) + 1)";
        } else if (type === 'error') {
            modalIcon.innerHTML = `
                <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center">
                    <svg class="w-10 h-10 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
            `;
            modalTitle.className = 'text-2xl font-bold mb-2 text-red-600';
            
            // Hide countdown for errors
            countdownContainer.classList.add('hidden');
        }
        
        modalTitle.textContent = title;
        modalMessage.textContent = message;
        
        const modalButton = document.getElementById('modalButton');
        modalButton.textContent = buttonText;
        if (type === 'success') {
            modalButton.onclick = () => {
                // For success, redirect to dashboard or stay on page
                window.location.href = '/ciudadano/incidencias';
            };
        } else {
            modalButton.onclick = closeModal;
        }
        
        // Show modal with animation
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            modalContent.classList.remove('scale-95', 'opacity-0');
            modalContent.classList.add('scale-100', 'opacity-100');
        }, 10);
    }
    
    function closeModal() {
        const modal = document.getElementById('notificationModal');
        const modalContent = document.getElementById('modalContent');
        
        // Clear countdown
        if (countdownInterval) {
            clearInterval(countdownInterval);
        }
        
        modalContent.classList.remove('scale-100', 'opacity-100');
        modalContent.classList.add('scale-95', 'opacity-0');
        
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 300);
    }
    
    // Check for flash messages on page load
    @if(session('success'))
        showModal('¡Reporte Enviado Exitosamente!', '{{ session('success') }}', 'success');
    @endif
    @if($errors->has('general'))
        showModal('Error al Registrar Incidente', '{{ $errors->first('general') }}', 'error');
    @endif
});
</script>

<!-- Notification Modal -->
<div id="notificationModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 max-w-lg w-full mx-4 transform transition-all duration-300 scale-95 opacity-0" id="modalContent">
        <div class="text-center">
            <div id="modalIcon" class="mx-auto mb-4 flex items-center justify-center"></div>
            <h3 id="modalTitle" class="text-2xl font-bold mb-2"></h3>
            <p id="modalMessage" class="text-gray-600 mb-4"></p>
            <div id="countdownContainer" class="mb-4 hidden">
                <p class="text-sm text-gray-500">Redirigiendo en <span id="countdown" class="font-bold text-indigo-600">5</span> segundos...</p>
            </div>
            <button id="modalButton" class="bg-gradient-to-r from-purple-600 via-indigo-600 to-blue-600 text-white font-bold py-3 px-6 rounded-xl hover:shadow-lg transition-all duration-300">
                Entendido
            </button>
        </div>
    </div>
</div>
