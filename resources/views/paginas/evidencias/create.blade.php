@extends('layouts.app_auth')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Registrar Evidencia de Intervención</h1>
        <p class="mt-2 text-gray-600">Adjunte material que respalde la atención realizada en campo.</p>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-lg p-6">
        <form action="{{ route('serenazgo.evidencias.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Incident -->
                <div>
                    <label for="incidencia_id" class="block text-sm font-medium text-gray-700">Incidente</label>
                    <select name="incidencia_id" id="incidencia_id" required class="mt-1 block w-full pl-3 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 rounded-md">
                        <option value="">Seleccione un incidente...</option>
                        @forelse($incidencias as $incidencia)
                            <option value="{{ $incidencia->id }}" {{ (isset($incidenciaIdSeleccionada) && $incidenciaIdSeleccionada == $incidencia->id) ? 'selected' : '' }}>
                                {{ $incidencia->codigo_incidencia }} - {{ $incidencia->tipoIncidencia->nombre ?? 'N/A' }}
                            </option>
                        @empty
                            <option value="">No hay incidencias disponibles</option>
                        @endforelse
                    </select>
                    @error('incidencia_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Type -->
                <div>
                    <label for="tipo" class="block text-sm font-medium text-gray-700">Tipo de Evidencia</label>
                    <select name="tipo" id="tipo" required class="mt-1 block w-full pl-3 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 rounded-md">
                        <option value="">Seleccione...</option>
                        <option value="foto">Foto</option>
                        <option value="video">Video</option>
                        <option value="audio">Audio</option>
                        <option value="nota">Nota</option>
                    </select>
                    @error('tipo')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label for="descripcion" class="block text-sm font-medium text-gray-700">
                        Descripción 
                        <span class="text-xs text-gray-500 font-normal">(mínimo 10 caracteres)</span>
                    </label>
                    <textarea name="descripcion" id="descripcion" rows="4" required minlength="10" placeholder="Describa brevemente la evidencia, incluya detalles relevantes sobre lo que se observa o escucha en el contenido multimedia" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base py-3 px-4">{{ old('descripcion') }}</textarea>
                    <p class="mt-1 text-xs text-gray-500" id="descripcion-contador">0 caracteres (mínimo 10)</p>
                    @error('descripcion')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- File Upload Section -->
                <div class="md:col-span-2 space-y-6">
                    
                    <!-- File Preview Section -->
                    <div id="file-preview-container" class="hidden">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Vista Previa del Archivo</label>
                        <div id="file-preview" class="border-2 border-gray-200 rounded-lg p-4 bg-gray-50">
                            <!-- Preview content will be inserted here -->
                        </div>
                    </div>

                    <!-- File Upload (Required except for nota type) -->
                    <div id="archivo-section">
                        <label for="archivo" class="block text-sm font-medium text-gray-700">Archivo de Evidencia</label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                            <div class="space-y-1 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-gray-600">
                                    <label for="archivo" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                        <span id="archivo-label-text">Seleccionar archivo</span>
                                        <input id="archivo" name="archivo" type="file" class="sr-only" onchange="handleFileSelect(this)">
                                    </label>
                                    <p class="pl-1">o arrastre y suelte aquí</p>
                                </div>
                                <p class="text-xs text-gray-500" id="archivo-hint">Seleccione el tipo de evidencia primero</p>
                            </div>
                        </div>
                        @error('archivo')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end space-x-3 mb-6">
                    <a href="{{ route('serenazgo.evidencias.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Cancelar
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Guardar Evidencia
                    </button>
                </div>
            </div>
        </form>

        <!-- Citizen Data Section - Outside Form, Full Width -->
        <div id="datos-ciudadano" class="hidden mt-6">
            <!-- Información del Ciudadano Reportante -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Información del Ciudadano Reportante</h3>
                    <p class="mt-1 text-sm text-gray-500">Datos del ciudadano que registró el incidente</p>
                </div>
                <div class="px-4 py-5 sm:p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="text-sm font-medium text-gray-500">Código de Incidente</h4>
                            <p id="codigo-incidencia" class="mt-1 text-sm text-gray-900 font-medium">-</p>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-gray-500">Fecha de Registro</h4>
                            <p id="fecha-registro" class="mt-1 text-sm text-gray-900">-</p>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-gray-500">Nombre del Ciudadano</h4>
                            <p id="nombre-ciudadano" class="mt-1 text-sm text-gray-900">-</p>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-gray-500">Email del Ciudadano</h4>
                            <p id="email-ciudadano" class="mt-1 text-sm text-gray-900">-</p>
                        </div>
                        <div class="md:col-span-2">
                            <h4 class="text-sm font-medium text-gray-500">Detalles del incidente reportado</h4>
                            <p id="descripcion-incidencia" class="mt-1 text-sm text-gray-900">-</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ubicación GPS del Incidente -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Ubicación GPS del Incidente</h3>
                </div>
                <div class="px-4 py-5 sm:p-6">
                    <!-- GPS Coordinates -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <div>
                            <h4 class="text-sm font-medium text-gray-500">Latitud</h4>
                            <p id="latitud" class="mt-1 text-sm text-gray-900 font-mono">-</p>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-gray-500">Longitud</h4>
                            <p id="longitud" class="mt-1 text-sm text-gray-900 font-mono">-</p>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-gray-500">Precisión GPS</h4>
                            <p id="precision-gps" class="mt-1 text-sm text-gray-900">-</p>
                        </div>
                    </div>
                    <!-- Map -->
                    <div id="mapa-container" class="hidden">
                        <h4 class="text-sm font-medium text-gray-500 mb-3">Visualización en Mapa</h4>
                        <div id="mapa-incidente" style="height: 300px; width: 100%; border-radius: 0.5rem; border: 1px solid #e5e7eb;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const incidenciaSelect = document.getElementById('incidencia_id');
    const datosCiudadanoSection = document.getElementById('datos-ciudadano');
    const tipoSelect = document.getElementById('tipo');
    const archivoSection = document.getElementById('archivo-section');
    const archivoInput = document.getElementById('archivo');
    const descripcionTextarea = document.getElementById('descripcion');
    const descripcionContador = document.getElementById('descripcion-contador');
    
    // Handle tipo change to show/hide file upload
    tipoSelect.addEventListener('change', function() {
        const tipo = this.value;
        const archivoLabel = document.getElementById('archivo-label-text');
        const archivoHint = document.getElementById('archivo-hint');
        
        if (tipo === 'nota') {
            archivoSection.classList.add('hidden');
            archivoInput.removeAttribute('required');
        } else {
            archivoSection.classList.remove('hidden');
            archivoInput.setAttribute('required', 'required');
            
            // Update label and accept based on type
            switch(tipo) {
                case 'foto':
                    archivoLabel.textContent = 'Seleccionar foto';
                    archivoHint.textContent = 'PNG, JPG, GIF hasta 10MB';
                    archivoInput.accept = 'image/*';
                    break;
                case 'video':
                    archivoLabel.textContent = 'Seleccionar video';
                    archivoHint.textContent = 'MP4, AVI, MOV hasta 50MB';
                    archivoInput.accept = 'video/*';
                    break;
                case 'audio':
                    archivoLabel.textContent = 'Seleccionar audio';
                    archivoHint.textContent = 'MP3, WAV, M4A hasta 20MB';
                    archivoInput.accept = 'audio/*';
                    break;
                default:
                    archivoLabel.textContent = 'Seleccionar archivo';
                    archivoHint.textContent = 'Seleccione el tipo de evidencia primero';
                    archivoInput.accept = '';
            }
        }
    });
    
    // Handle description character counter
    descripcionTextarea.addEventListener('input', function() {
        const length = this.value.length;
        const minLength = 10;
        descripcionContador.textContent = `${length} caracteres (mínimo ${minLength})`;
        
        if (length >= minLength) {
            descripcionContador.classList.remove('text-red-500');
            descripcionContador.classList.add('text-green-600');
        } else {
            descripcionContador.classList.remove('text-green-600');
            descripcionContador.classList.add('text-red-500');
        }
    });
    
    // Handle incident selection to show citizen data
    incidenciaSelect.addEventListener('change', function() {
        const incidenciaId = this.value;
        
        if (incidenciaId) {
            datosCiudadanoSection.classList.remove('hidden');
            resetCitizenData();
            
            fetch(`/serenazgo/incidencias/${incidenciaId}/datos`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Error al obtener datos del incidente');
                    }
                    return response.json();
                })
                .then(data => {
                    displayCitizenData(data);
                })
                .catch(error => {
                    console.error('Error:', error);
                    datosCiudadanoSection.classList.add('hidden');
                });
        } else {
            datosCiudadanoSection.classList.add('hidden');
        }
    });
    
    function resetCitizenData() {
        document.getElementById('codigo-incidencia').textContent = 'Cargando...';
        document.getElementById('fecha-registro').textContent = 'Cargando...';
        document.getElementById('nombre-ciudadano').textContent = 'Cargando...';
        document.getElementById('email-ciudadano').textContent = 'Cargando...';
        document.getElementById('descripcion-incidencia').textContent = 'Cargando...';
        document.getElementById('latitud').textContent = 'Cargando...';
        document.getElementById('longitud').textContent = 'Cargando...';
        document.getElementById('precision-gps').textContent = 'Cargando...';
    }
    
    function displayCitizenData(data) {
        document.getElementById('codigo-incidencia').textContent = data.codigo_incidencia || '-';
        document.getElementById('fecha-registro').textContent = data.fecha_registro || '-';
        document.getElementById('nombre-ciudadano').textContent = data.ciudadano?.nombre || '-';
        document.getElementById('email-ciudadano').textContent = data.ciudadano?.email || '-';
        document.getElementById('descripcion-incidencia').textContent = data.descripcion || '-';
        
        // GPS Coordinates
        document.getElementById('latitud').textContent = data.latitud || '-';
        document.getElementById('longitud').textContent = data.longitud || '-';
        
        // Precision badge
        const precisionText = data.precision_gps || 'N/A';
        let precisionBadge = '';
        if (data.precision_gps === 'alta') {
            precisionBadge = '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">✓ Alta (1-10 mts)</span>';
        } else if (data.precision_gps === 'media') {
            precisionBadge = '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">○ Media (10-50 mts)</span>';
        } else if (data.precision_gps === 'baja') {
            precisionBadge = '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">✗ Baja (>50 mts)</span>';
        } else {
            precisionBadge = precisionText;
        }
        document.getElementById('precision-gps').innerHTML = precisionBadge;
        
        if (data.latitud && data.longitud) {
            // Add Google Maps link
            const mapContainer = document.getElementById('mapa-container');
            let googleMapsLink = mapContainer.querySelector('.google-maps-link');
            if (!googleMapsLink) {
                googleMapsLink = document.createElement('a');
                googleMapsLink.className = 'google-maps-link mt-2 inline-flex items-center px-3 py-1 border border-gray-300 shadow-sm text-xs font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50';
                googleMapsLink.target = '_blank';
                mapContainer.appendChild(googleMapsLink);
            }
            googleMapsLink.href = `https://www.google.com/maps?q=${data.latitud},${data.longitud}`;
            googleMapsLink.innerHTML = 'Ver en Google Maps';
            
            initIncidentMap(data.latitud, data.longitud, data.codigo_incidencia, data.tipo);
        }
    }
    
    // Handle file preview
    window.handleFileSelect = function(input) {
        const file = input.files[0];
        if (!file) return;
        
        const previewContainer = document.getElementById('file-preview-container');
        const preview = document.getElementById('file-preview');
        const tipo = tipoSelect.value;
        
        previewContainer.classList.remove('hidden');
        preview.innerHTML = '<div class="flex items-center justify-center p-4"><svg class="animate-spin h-8 w-8 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg><span class="ml-2 text-gray-600">Cargando vista previa...</span></div>';
        
        const objectUrl = URL.createObjectURL(file);
        
        if (tipo === 'foto' || file.type.startsWith('image/')) {
            const img = document.createElement('img');
            img.src = objectUrl;
            img.className = 'max-h-96 mx-auto rounded-lg shadow-md border border-gray-200';
            img.style.maxWidth = '100%';
            img.style.height = 'auto';
            img.onload = function() {
                preview.innerHTML = '';
                preview.appendChild(img);
                // Store URL for cleanup on page unload
                img.dataset.objectUrl = objectUrl;
            };
            img.onerror = function() {
                preview.innerHTML = `<div class="text-center py-4"><svg class="h-12 w-12 text-red-400 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg><p class="text-red-600">No se pudo cargar la imagen</p></div>`;
                URL.revokeObjectURL(objectUrl);
            };
        } else if (tipo === 'video' || file.type.startsWith('video/')) {
            const video = document.createElement('video');
            video.src = objectUrl;
            video.controls = true;
            video.className = 'max-h-96 mx-auto rounded-lg shadow-md';
            video.style.maxWidth = '100%';
            video.style.height = 'auto';
            video.preload = 'metadata';
            preview.innerHTML = '';
            preview.appendChild(video);
            video.dataset.objectUrl = objectUrl;
        } else if (tipo === 'audio' || file.type.startsWith('audio/')) {
            const audio = document.createElement('audio');
            audio.src = objectUrl;
            audio.controls = true;
            audio.className = 'w-full';
            preview.innerHTML = '<div class="flex items-center justify-center space-x-2">';
            preview.appendChild(audio);
            audio.dataset.objectUrl = objectUrl;
        } else {
            preview.innerHTML = `<div class="text-center py-4"><svg class="h-12 w-12 text-gray-400 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg><p class="text-gray-600 font-medium">Archivo seleccionado: ${file.name}</p><p class="text-sm text-gray-500 mt-1">${(file.size / 1024 / 1024).toFixed(2)} MB</p></div>`;
            URL.revokeObjectURL(objectUrl);
        }
    };
    
    // Cleanup object URLs on page unload
    window.addEventListener('beforeunload', function() {
        document.querySelectorAll('[data-object-url]').forEach(el => {
            if (el.dataset.objectUrl) {
                URL.revokeObjectURL(el.dataset.objectUrl);
            }
        });
    });
    
    // Load initial data if incident is pre-selected
    if (incidenciaSelect.value) {
        incidenciaSelect.dispatchEvent(new Event('change'));
    }
    
    // Initialize description counter
    descripcionTextarea.dispatchEvent(new Event('input'));
});

// Initialize map when incident data is loaded
let incidentMap = null;
let incidentMarker = null;

function initIncidentMap(lat, lng, codigo, tipo) {
    const mapContainer = document.getElementById('mapa-container');
    const mapDiv = document.getElementById('mapa-incidente');
    
    if (!mapDiv) return;
    
    // Show container
    mapContainer.classList.remove('hidden');
    
    // Destroy existing map if any
    if (incidentMap) {
        incidentMap.remove();
    }
    
    // Initialize map
    incidentMap = L.map('mapa-incidente').setView([lat, lng], 15);
    
    // Add OpenStreetMap tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19,
    }).addTo(incidentMap);
    
    // Add marker
    incidentMarker = L.marker([lat, lng]).addTo(incidentMap);
    
    // Add popup
    const popupContent = `<b>Código:</b> ${codigo || 'N/A'}<br><b>Tipo:</b> ${tipo || 'N/A'}`;
    incidentMarker.bindPopup(popupContent).openPopup();
    
    // Invalidate size after a short delay to ensure proper rendering
    setTimeout(() => {
        incidentMap.invalidateSize();
    }, 100);
}
</script>

<!-- Leaflet CSS and JS for maps -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

@endsection