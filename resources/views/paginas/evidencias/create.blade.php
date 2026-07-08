@extends('layouts.app_auth')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Registrar Evidencia de Intervención - Sereno: {{ auth()->user()->name }} {{ auth()->user()->apellidos }}</h1>
        <p class="mt-2 text-gray-600">Adjunte material que respalde la atención realizada en campo.</p>
    </div>

    <form action="{{ route('serenazgo.evidencias.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Section 1: Incident Location -->
        <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
            <div class="px-6 py-5 sm:px-8 border-b border-gray-200">
                <h3 class="text-xl leading-6 font-bold text-gray-900">
                    SECCIÓN 1: UBICACIÓN DE LA INCIDENCIA
                </h3>
                <p class="mt-1 text-sm text-gray-500">Revise el mapa y los datos de la incidencia antes de registrar la evidencia.</p>
            </div>
            <div class="px-6 py-6 sm:p-8">
                <div class="space-y-6">
                    <div>
                        <label for="incidencia_id" class="block text-sm font-medium text-gray-700"><strong>Incidente <span class="text-red-500">*</span></strong></label>
                        <select name="incidencia_id" id="incidencia_id" required {{ isset($incidenciaIdSeleccionada) ? 'disabled' : '' }} class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 rounded-md {{ isset($incidenciaIdSeleccionada) ? 'bg-gray-50 text-gray-900 cursor-not-allowed' : '' }}">
                            <option value="">Seleccione un incidente...</option>
                            @forelse($incidencias as $incidencia)
                                <option value="{{ $incidencia->id }}" {{ (isset($incidenciaIdSeleccionada) && $incidenciaIdSeleccionada == $incidencia->id) ? 'selected' : '' }}>
                                    {{ $incidencia->codigo_incidencia }} - {{ $incidencia->tipoIncidencia->nombre ?? 'N/A' }}
                                </option>
                            @empty
                                <option value="">No hay incidencias disponibles</option>
                            @endforelse
                        </select>
                        @if(isset($incidenciaIdSeleccionada))
                            <input type="hidden" name="incidencia_id" value="{{ $incidenciaIdSeleccionada }}">
                        @endif
                        @error('incidencia_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-6">
                        <div class="rounded-3xl bg-white shadow-sm p-6">
                            <div class="flex items-center gap-3 mb-5">
                                <div class="flex-none rounded-full bg-slate-100 p-2 text-slate-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <h4 class="text-sm font-semibold text-slate-900">Dirección Aproximada</h4>
                            </div>
                            <div class="bg-blue-50 rounded-xl p-4 border border-blue-100 shadow-sm">
                                <p id="direccion-texto" class="text-sm text-blue-900 font-semibold flex items-center gap-2">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span>Cargando ubicación registrada...</span>
                                </p>
                            </div>

                            <div class="mt-6">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="flex-none rounded-full bg-slate-100 p-2 text-slate-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </div>
                                    <h4 class="text-sm font-semibold text-slate-900">Ubicación GPS</h4>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-700"><strong>Latitud</strong></h4>
                                        <div class="mt-1 relative">
                                            <div class="block w-full border border-gray-300 rounded-md shadow-sm bg-gray-50 text-gray-900 text-sm py-2 px-3">
                                                <span id="latitud">-</span>
                                            </div>
                                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                                <svg class="h-4 w-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-700"><strong>Longitud</strong></h4>
                                        <div class="mt-1 relative">
                                            <div class="block w-full border border-gray-300 rounded-md shadow-sm bg-gray-50 text-gray-900 text-sm py-2 px-3">
                                                <span id="longitud">-</span>
                                            </div>
                                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                                <svg class="h-4 w-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-700"><strong>Precisión GPS</strong></h4>
                                        <div class="mt-1 relative">
                                            <div class="block w-full border border-gray-300 rounded-md shadow-sm bg-gray-50 text-gray-900 text-sm py-2 px-3">
                                                <span id="precision-gps">-</span>
                                            </div>
                                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                                <svg class="h-4 w-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6">
                                <h4 class="text-sm font-semibold text-slate-900 mb-4">Visualización en Mapa</h4>
                                <div id="mapa-container" class="h-96 rounded-xl border border-slate-200 bg-slate-100 shadow-sm">
                                    <div id="mapa-incidente" class="h-full w-full"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Evidence Registration -->
        <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
            <div class="px-6 py-5 sm:px-8 border-b border-gray-200">
                <h3 class="text-xl leading-6 font-bold text-gray-900">
                    SECCIÓN 2: REGISTRO DE EVIDENCIA
                </h3>
                <p class="mt-1 text-sm text-gray-500">Adjunte el material probatorio correspondiente a la atención realizada.</p>
            </div>
            <div class="px-6 py-6 sm:p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Type -->
                    <div>
                        <label for="tipo" class="block text-sm font-medium text-gray-700"><strong>Formato del Sustento <span class="text-red-500">*</span></strong></label>
                        <select name="tipo" id="tipo" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 rounded-md">
                            <option value="">Seleccione...</option>
                            <option value="foto">Registro Fotográfico</option>
                            <option value="video">Evidencia Videográfica</option>
                            <option value="audio">Grabación de Audio</option>
                        </select>
                        @error('tipo')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="md:col-span-2">
                        <label for="descripcion" class="block text-sm font-medium text-gray-700">
                            <strong>Descripción <span class="text-red-500">*</span></strong>
                            <span class="text-xs text-gray-500 font-normal">(mínimo 10 caracteres)</span>
                        </label>
                        <textarea name="descripcion" id="descripcion" rows="4" required minlength="10" placeholder="Describa brevemente la evidencia, incluya detalles relevantes sobre lo que se observa o escucha en el contenido multimedia" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base py-2 px-3">{{ old('descripcion') }}</textarea>
                        <p class="mt-1 text-xs text-gray-500" id="descripcion-contador">0 caracteres (mínimo 10)</p>
                        @error('descripcion')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- File Upload Section -->
                    <div class="md:col-span-2 space-y-6">
                        <div id="file-preview-container" class="hidden">
                            <label class="block text-sm font-medium text-gray-700 mb-2"><strong>Vista Previa del Archivo</strong></label>
                            <div id="file-preview" class="border-2 border-gray-200 rounded-lg p-4 bg-gray-50">
                                <!-- Preview content will be inserted here -->
                            </div>
                        </div>

                        <div id="archivo-section">
                            <label for="archivo" class="block text-sm font-medium text-gray-700 mb-2"><strong>Archivo de Evidencia</strong></label>
                            <label for="archivo" class="block cursor-pointer">
                                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl bg-white hover:bg-blue-50/50 hover:border-blue-400 transition-all duration-300 group">
                                    <div class="space-y-1 text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400 group-hover:text-blue-500 transition-colors" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <div class="flex text-sm text-gray-600 justify-center">
                                            <span class="relative font-bold text-blue-600 group-hover:text-blue-700 transition-colors">
                                                <span id="archivo-label-text">Haga clic aquí para seleccionar</span>
                                                <input id="archivo" name="archivo" type="file" class="sr-only" onchange="handleFileSelect(this)">
                                            </span>
                                            <p class="pl-1">o arrastre y suelte su evidencia</p>
                                        </div>
                                        <p class="text-xs text-gray-500" id="archivo-hint">Seleccione el tipo de evidencia primero</p>
                                    </div>
                                </div>
                            </label>
                            @error('archivo')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="flex justify-end space-x-3 mb-6">
                    <a href="{{ route('serenazgo.evidencias.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Cancelar
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Guardar Evidencia
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const incidenciaSelect = document.getElementById('incidencia_id');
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
    
    // Handle incident selection to load location data
    incidenciaSelect.addEventListener('change', function() {
        const incidenciaId = this.value;
        
        if (incidenciaId) {
            resetLocationData();
            
            fetch(`/serenazgo/incidencias/${incidenciaId}/datos`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Error al obtener datos del incidente');
                    }
                    return response.json();
                })
                .then(data => {
                    displayLocationData(data);
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }
    });
    
    function resetLocationData() {
        const direccionTexto = document.getElementById('direccion-texto');
        if (direccionTexto) {
            direccionTexto.innerHTML = `<svg class="w-4 h-4 mr-2 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg><span>Cargando ubicación registrada...</span>`;
        }
        document.getElementById('latitud').textContent = 'Cargando...';
        document.getElementById('longitud').textContent = 'Cargando...';
        document.getElementById('precision-gps').textContent = 'Cargando...';
    }
    
    function displayLocationData(data) {
        const direccionTexto = document.getElementById('direccion-texto');
        if (direccionTexto) {
            direccionTexto.innerHTML = `<svg class="w-4 h-4 mr-2 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg><span>Obteniendo ubicación registrada...</span>`;
        }
        document.getElementById('latitud').textContent = data.latitud || '-';
        document.getElementById('longitud').textContent = data.longitud || '-';
        
        const precisionElement = document.getElementById('precision-gps');
        if (precisionElement) {
            if (data.precision_gps === 'alta') {
                precisionElement.innerHTML = 'Alta (1-20 mts)';
            } else if (data.precision_gps === 'media') {
                precisionElement.innerHTML = 'Media (21-60 mts)';
            } else if (data.precision_gps === 'baja') {
                precisionElement.innerHTML = 'Baja (>60 mts)';
            } else {
                precisionElement.textContent = data.precision_gps || 'N/A';
            }
        }
        
        if (data.latitud && data.longitud) {
            initIncidentMap(data.latitud, data.longitud, data.codigo_incidencia, data.tipo_incidencia, data.estado);
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${data.latitud}&lon=${data.longitud}&zoom=18&addressdetails=1`, {
                headers: {
                    'Accept-Language': 'es'
                }
            })
            .then(response => response.json())
            .then(addressData => {
                const direccion = addressData.display_name || 'Ubicación registrada';
                if (direccionTexto) {
                    direccionTexto.innerHTML = `<svg class="w-4 h-4 mr-2 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg><span>${direccion}</span>`;
                }
            })
            .catch(error => {
                console.error('Error geocodificando la dirección:', error);
                if (direccionTexto) {
                    direccionTexto.innerHTML = `<svg class="w-6 h-6 mr-3 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg><span>No se pudo obtener la dirección exacta, pero las coordenadas han sido registradas.</span>`;
                }
            });
        } else {
            if (direccionTexto) {
                direccionTexto.innerHTML = `<svg class="w-6 h-6 mr-3 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg><span>Coordenadas no disponibles</span>`;
            }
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

function initIncidentMap(lat, lng, codigo, tipo, estado) {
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
    const popupContent = `<b>Incidencia:</b> ${codigo || 'N/A'}<br><b>Tipo:</b> ${tipo || 'N/A'}<br><b>Estado:</b> ${estado || 'N/A'}`;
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


