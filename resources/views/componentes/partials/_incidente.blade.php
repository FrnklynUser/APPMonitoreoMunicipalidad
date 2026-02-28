<div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
    <div class="px-6 py-5 sm:px-8 border-b border-gray-200">
        <h3 class="text-xl leading-6 font-bold text-gray-900">
            SECCIÓN 2: INFORMACIÓN DE LA INCIDENCIA <span class="text-sm font-normal text-gray-500 ml-4">Los campos marcados con <span class="text-red-500">*</span> son obligatorios.</span>
        </h3>
    </div>
    <div class="px-6 py-6 sm:p-8">
        <h4 class="text-lg font-semibold text-gray-800 mb-4">Detalles del Reporte</h4>
<!-- Description -->
<div class="mb-6">
    <label for="descripcion" class="block text-sm font-medium text-gray-700"><strong>Descripción del incidente <span class="text-red-500">*</span></strong></label>
    <textarea name="descripcion" id="descripcion" rows="4" required placeholder="Redacte detalladamente lo sucedido, incluyendo información relevante como personas involucradas, ubicación exacta, circunstancias y cualquier dato adicional que facilite la atención." class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base py-3 px-4">{{ old('descripcion') }}</textarea>
    @error('descripcion')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Incident Type -->
            <div>
                <label for="tipo_incidencia_id" class="block text-sm font-medium text-gray-700"><strong>Tipo de Incidencia <span class="text-red-500">*</span></strong></label>
                <select name="tipo_incidencia_id" id="tipo_incidencia_id" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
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
    </div>
    <div class="px-6 py-6 sm:p-8">
        <h4 class="text-lg font-semibold text-gray-800 mb-4">Localización Geográfica</h4>
        <!-- GPS Location (Auto-obtained) -->
        <div>
            <div class="flex items-center justify-between mb-2">
                <label class="block text-sm font-medium text-gray-700"><strong>Ubicación GPS <span class="text-red-500">*</span></strong></label>
                <div class="flex space-x-2">
                    <button type="button" id="getLocationBtn" class="inline-flex items-center px-3 py-1 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        Obtener Ubicación
                    </button>
                    <button type="button" id="updateLocationBtn" class="inline-flex items-center px-3 py-1 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 hidden">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Actualizar
                    </button>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="latitud" class="block text-xs font-medium text-gray-500 mb-1">Latitud</label>
                    <input type="number" name="latitud" id="latitud" required step="any" readonly placeholder="Latitud (automática)" class="mt-1 block w-full border-gray-200 bg-gray-50 rounded-md shadow-sm text-base py-3 px-4">
                    @error('latitud')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="longitud" class="block text-xs font-medium text-gray-500 mb-1">Longitud</label>
                    <input type="number" name="longitud" id="longitud" required step="any" readonly placeholder="Longitud (automática)" class="mt-1 block w-full border-gray-200 bg-gray-50 rounded-md shadow-sm text-base py-3 px-4">
                    @error('longitud')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div id="locationStatus" class="mt-2 text-sm hidden"></div>
        </div>

        <!-- GPS Precision (Auto-calculated) -->
        <div class="mt-4">
            <label for="precision_gps" class="block text-sm font-medium text-gray-700">Precisión GPS <span class="text-red-500">*</span></label>
            <input type="text" id="precision_gps_display" readonly class="mt-1 block w-full border-gray-200 bg-gray-50 rounded-md shadow-sm text-base py-3 px-4" value="Se calculará automáticamente">
            <input type="hidden" name="precision_gps" id="precision_gps" value="">
            @error('precision_gps')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Interactive Map -->
        <div class="mt-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Ubicación en el Mapa</label>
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
    const precisionDisplay = document.getElementById('precision_gps_display');
    const submitBtn = document.getElementById('submitBtn');
    let locationObtained = false;

    // Get location button handler
    getLocationBtn.addEventListener('click', function() {
        if (!navigator.geolocation) {
            statusDiv.textContent = '❌ La geolocalización no está soportada por su navegador.';
            statusDiv.className = 'mt-2 text-sm text-red-600';
            statusDiv.classList.remove('hidden');
            return;
        }
        
        statusDiv.textContent = 'Obteniendo ubicación...';
        statusDiv.className = 'mt-2 text-sm text-yellow-600';
        statusDiv.classList.remove('hidden');
        
        navigator.geolocation.getCurrentPosition(
            function(position) {
                // Set GPS coordinates
                latInput.value = position.coords.latitude.toFixed(8);
                lngInput.value = position.coords.longitude.toFixed(8);
                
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
                
                statusDiv.innerHTML = `✅ Ubicación obtenida: ${position.coords.latitude.toFixed(6)}, ${position.coords.longitude.toFixed(6)} | Precisión: ${Math.round(accuracy)}m`;
                statusDiv.className = 'mt-2 text-sm text-green-600';
                
                locationObtained = true;
                checkFormValidity();
                
                // Show the map with the obtained location
                showMap(position.coords.latitude, position.coords.longitude, accuracy);
                
                // Show approximate address based on coordinates
                showApproximateAddress(position.coords.latitude, position.coords.longitude);
                
                // Show update button
                showUpdateButton();
            },
            function(error) {
                statusDiv.classList.remove('hidden');
                
                switch(error.code) {
                    case error.PERMISSION_DENIED:
                        statusDiv.textContent = '❌ Permiso denegado para acceder a la ubicación. Por favor, habilite la geolocalización en su navegador.';
                        statusDiv.className = 'mt-2 text-sm text-red-600';
                        break;
                    case error.POSITION_UNAVAILABLE:
                        statusDiv.textContent = '❌ La información de ubicación no está disponible.';
                        statusDiv.className = 'mt-2 text-sm text-red-600';
                        break;
                    case error.TIMEOUT:
                        statusDiv.textContent = '❌ Tiempo de espera agotado para obtener la ubicación.';
                        statusDiv.className = 'mt-2 text-sm text-red-600';
                        break;
                    default:
                        statusDiv.textContent = '❌ Error desconocido al obtener la ubicación.';
                        statusDiv.className = 'mt-2 text-sm text-red-600';
                        break;
                }
            },
            {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 30000
            }
        );
    });
    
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
    
    // Function to show interactive map
    function showMap(lat, lng, accuracy) {
        const mapContainer = document.getElementById('map-container');
        
        // Create a simple map visualization using Leaflet (if available) or fallback to static map
        if (typeof L !== 'undefined') {
            // Clear previous map if exists
            mapContainer.innerHTML = '';
            mapContainer.style.cssText = 'height: 400px; width: 100%; border-radius: 0.75rem; border: 1px solid #e5e7eb; z-index: 1;';
            
            // Small delay to ensure container has proper dimensions
            setTimeout(() => {
                try {
                    // Initialize Leaflet map
                    const map = L.map('map-container').setView([lat, lng], 16);
                    
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap contributors',
                        maxZoom: 19,
                    }).addTo(map);
                    
                    // Icono personalizado (igual que tracking)
                    const createCustomIcon = (color) => {
                        return L.divIcon({
                            className: 'custom-marker',
                            html: `<div style="width: 36px; height: 36px; background: ${color}; border: 3px solid white; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); box-shadow: 0 4px 12px rgba(0,0,0,0.3); display: flex; align-items: center; justify-content: center;"><svg style="width: 18px; height: 18px; transform: rotate(45deg); fill: white;" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg></div>`,
                            iconSize: [36, 36],
                            iconAnchor: [18, 36],
                            popupAnchor: [0, -36]
                        });
                    };
                    
                    // Color rojo para nuevas incidencias (igual que tracking)
                    const colorMarcador = '#DC2626';
                    
                    // Radio según precisión GPS (igual que tracking)
                    const radioPrecision = { 'alta': 20, 'media': 50, 'baja': 100 };
                    const precisionRadio = radioPrecision[precisionInput.value] || 50;
                    
                    // Círculo de precisión (igual que tracking)
                    L.circle([lat, lng], {
                        color: colorMarcador,
                        fillColor: colorMarcador,
                        fillOpacity: 0.1,
                        weight: 2,
                        radius: precisionRadio,
                        dashArray: '5, 10'
                    }).addTo(map);
                    
                    // Marcador personalizado (igual que tracking)
                    const marker = L.marker([lat, lng], { icon: createCustomIcon(colorMarcador) }).addTo(map);
                    
                    // Información de precisión (igual que tracking)
                    const precisionInfo = {
                        'alta': { text: 'Alta precisión', color: '#10B981' },
                        'media': { text: 'Precisión media', color: '#F59E0B' },
                        'baja': { text: 'Baja precisión', color: '#EF4444' }
                    };
                    const prec = precisionInfo[precisionInput.value] || { text: precisionInput.value, color: '#6B7280' };
                    
                    // Popup con información detallada (igual que tracking)
                    marker.bindPopup(`
                        <div style="font-family: system-ui, sans-serif; min-width: 200px; padding: 4px;">
                            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid ${colorMarcador};">
                                <div style="width: 10px; height: 10px; background: ${colorMarcador}; border-radius: 50%;"></div>
                                <h3 style="margin: 0; font-size: 15px; font-weight: 700; color: #111827;">Nueva Incidencia</h3>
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
                    
                    // Force map to redraw
                    setTimeout(() => {
                        map.invalidateSize();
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
        // Create a div to display the address if it doesn't exist
        let addressDiv = document.getElementById('approximate-address');
        if (!addressDiv) {
            // Insert after the location status div
            const locationStatus = document.getElementById('locationStatus');
            addressDiv = document.createElement('div');
            addressDiv.id = 'approximate-address';
            addressDiv.className = 'mt-2 text-sm text-gray-600';
            locationStatus.parentNode.insertBefore(addressDiv, locationStatus.nextSibling);
        }
        
        addressDiv.innerHTML = '📍 Obteniendo ubicación aproximada...';
        addressDiv.className = 'mt-2 text-sm text-blue-600';
        
        // Use OpenStreetMap Nominatim API for reverse geocoding
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&accept-language=es`)
            .then(response => response.json())
            .then(data => {
                if (data.display_name) {
                    // Extract the most relevant parts of the address
                    const address = data.display_name;
                    
                    // Limit the length of the address to avoid overflow
                    let shortAddress = address;
                    if (address.length > 100) {
                        shortAddress = address.substring(0, 100) + '...';
                    }
                    
                    addressDiv.innerHTML = `<strong>📍 Ubicación aproximada:</strong> ${shortAddress}`;
                    addressDiv.className = 'mt-2 text-sm text-gray-700';
                } else {
                    addressDiv.innerHTML = '📍 No se pudo obtener la ubicación aproximada';
                    addressDiv.className = 'mt-2 text-sm text-gray-500';
                }
            })
            .catch(error => {
                console.warn('Error getting address:', error);
                addressDiv.innerHTML = '📍 Servicio de ubicación no disponible';
                addressDiv.className = 'mt-2 text-sm text-gray-500';
            });
    }

    function checkFormValidity() {
        const tipoIncidencia = document.getElementById('tipo_incidencia_id').value;
        const descripcion = document.getElementById('descripcion').value;

        if (locationObtained && tipoIncidencia && descripcion.trim()) {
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
        document.getElementById('tipo_incidencia_id').addEventListener('change', checkFormValidity);
    }
    if (document.getElementById('descripcion')) {
        document.getElementById('descripcion').addEventListener('input', checkFormValidity);
    }
});
</script>