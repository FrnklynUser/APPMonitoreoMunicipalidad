@extends('layouts.app_auth')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Reportar Incidente</h1>
        <p class="mt-2 text-gray-600">Describa lo ocurrido y confirme su ubicación para enviar el reporte.</p>
    </div>

    <!-- Citizen Information with DNI Validation -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
        <div class="px-6 py-5 sm:px-8 border-b border-gray-200">
            <h3 class="text-xl leading-6 font-bold text-gray-900">
                Información del Reportante
            </h3>
            <p class="mt-2 text-base text-gray-500">
                Ingrese su número de DNI para validar sus datos automáticamente
            </p>
        </div>
        <div class="px-6 py-6 sm:p-8">
            <br>
            <!-- Privacy Notice -->
            <div class="mb-3 bg-blue-50 border border-blue-100 rounded-md p-2">
                <div class="flex items-center">
                    <svg class="h-4 w-4 text-blue-500 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="text-xs text-blue-900 leading-snug">
                        <span class="font-bold">Aviso:</span> Los datos ingresados serán validados mediante fuentes oficiales (RENIEC) conforme a la normativa de protección de datos. Uso exclusivo para procesar su reporte.
                    </div>
                </div>
            </div>
            <!-- DNI Validation Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- DNI Input -->
                <div>
                    <label for="dni" class="block text-base font-medium text-gray-700">
                        Número de DNI <span class="text-red-500">*</span>
                    </label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <input 
                            type="text" 
                            name="dni" 
                            id="dni" 
                            maxlength="8" 
                            pattern="\d{8}"
                            required
                            autocomplete="off"
                            class="block w-full pr-12 border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 text-base py-3 px-4 {{ auth()->user() && auth()->user()->dni ? 'bg-gray-50' : '' }}" 
                            placeholder="Ingrese 8 dígitos"
                            value="{{ auth()->user() ? auth()->user()->dni : old('dni') }}"
                            {{ auth()->user() && auth()->user()->dni ? 'readonly' : '' }}
                        >
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center" id="dni-status">
                            @if(auth()->user() && auth()->user()->dni)
                                <svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                            @endif
                        </div>
                    </div>
                    <p id="dni-message" class="mt-2 text-base"></p>
                </div>

                <!-- Nombres -->
                <div>
                    <label for="nombres" class="block text-base font-medium text-gray-700">
                        Nombres <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="nombres" 
                        id="nombres" 
                        required
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base py-3 px-4"
                        placeholder="Nombres completos"
                        value="{{ auth()->user() ? auth()->user()->nombres : old('nombres') }}"
                        {{ auth()->user() && auth()->user()->nombres ? 'readonly' : '' }}
                    >
                </div>

                <!-- Apellidos -->
                <div>
                    <label for="apellidos" class="block text-base font-medium text-gray-700">
                        Apellidos <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="apellidos" 
                        id="apellidos" 
                        required
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base py-3 px-4"
                        placeholder="Apellido paterno y materno"
                        value="{{ auth()->user() ? auth()->user()->apellidos : old('apellidos') }}"
                        {{ auth()->user() && auth()->user()->apellidos ? 'readonly' : '' }}
                    >
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-base font-medium text-gray-700">
                        Correo Electrónico <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="email" 
                        name="email" 
                        id="email" 
                        required
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base py-3 px-4"
                        placeholder="correo@ejemplo.com"
                        value="{{ auth()->user() ? auth()->user()->email : old('email') }}"
                        {{ auth()->user() ? 'readonly' : '' }}
                    >
                </div>

                <!-- Fecha de Nacimiento -->
                <div>
                    <label for="fecha_nacimiento" class="block text-base font-medium text-gray-700">
                        Fecha de Nacimiento
                    </label>
                    <input 
                        type="date" 
                        name="fecha_nacimiento" 
                        id="fecha_nacimiento" 
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base py-3 px-4"
                        value="{{ auth()->user() && auth()->user()->fecha_nacimiento ? auth()->user()->fecha_nacimiento->format('Y-m-d') : old('fecha_nacimiento') }}"
                    >
                </div>

                <!-- Domicilio -->
                <div class="md:col-span-2">
                    <label for="domicilio" class="block text-base font-medium text-gray-700">
                        Domicilio
                    </label>
                    <input 
                        type="text" 
                        name="domicilio" 
                        id="domicilio" 
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base py-3 px-4"
                        placeholder="Dirección de residencia"
                        value="{{ auth()->user() ? auth()->user()->domicilio : old('domicilio') }}"
                    >
                </div>
            </div>
        </div>
        <br>
    </div>


    <div class="bg-white shadow overflow-hidden sm:rounded-lg p-6">
        <form action="{{ route('ciudadano.incidencias.store') }}" method="POST" enctype="multipart/form-data" id="incidentForm">
            @csrf
            
            <!-- Error Messages -->
            @if ($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 rounded-lg p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-8 0v3M8 5a2 2 0 100-2 0v14a2 2 0 100-2 0v3a2 2 0 100-2 0v6a1 1 0 100-2 0v-3a1 1 0 100-2 0-1.5z" clip-rule="evenodd"/>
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
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Incident Type -->
                <h3 class="text-lg font-medium text-gray-900 mb-4">Requisitos de Evidencia</h3>
                <div>
                    <label for="tipo_incidencia_id" class="block text-sm font-medium text-gray-700">Tipo de Incidencia</label>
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

                <!-- GPS Precision (Auto-calculated) -->
                <div>
                    <label for="precision_gps" class="block text-sm font-medium text-gray-700">Precisión GPS</label>
                    <input type="text" id="precision_gps_display" readonly class="mt-1 block w-full border-gray-200 bg-gray-50 rounded-md shadow-sm text-base py-3 px-4" value="Se calculará automáticamente">
                    <input type="hidden" name="precision_gps" id="precision_gps" value="">
                    @error('precision_gps')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- GPS Location (Auto-obtained) -->
                <div class="md:col-span-2">
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-sm font-medium text-gray-700">Ubicación GPS</label>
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
                            <input type="number" name="latitud" id="latitud" required step="any" readonly placeholder="Latitud (automática)" class="mt-1 block w-full border-gray-200 bg-gray-50 rounded-md shadow-sm text-base py-3 px-4">
                            @error('latitud')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <input type="number" name="longitud" id="longitud" required step="any" readonly placeholder="Longitud (automática)" class="mt-1 block w-full border-gray-200 bg-gray-50 rounded-md shadow-sm text-base py-3 px-4">
                            @error('longitud')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div id="locationStatus" class="mt-2 text-sm hidden"></div>
                </div>
                
                <!-- Interactive Map -->
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Ubicación en el Mapa</label>
                    <div id="map-container" class="h-64 bg-gray-200 rounded-lg border-2 border-gray-300 flex items-center justify-center">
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
                        <!-- Description -->
            <div class="mb-6">
                <label for="descripcion" class="block text-sm font-medium text-gray-700">Descripción del Incidente</label>
                <textarea name="descripcion" id="descripcion" rows="4" required placeholder="Describa detalladamente lo que está sucediendo, incluyendo información relevante como personas involucradas, objetos, circunstancias, etc." class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base py-3 px-4">{{ old('descripcion') }}</textarea>
                @error('descripcion')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>



            <!-- Evidence Files -->
            <div class="mb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Evidencia del Incidente</h3>
                
                <!-- Evidence Requirements Notice -->
                <div class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <div class="flex items-start">
                        <svg class="h-4 w-4 text-yellow-500 mt-0.5 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <div class="ml-2.5">
                        <h4 class="text-xs font-bold text-yellow-800 uppercase tracking-wide">Requisitos de Evidencia</h4>
                        <div class="mt-1 text-xs text-yellow-700 leading-tight">
                            <ul class="list-disc list-inside space-y-0.5">
                                <li><strong>Fotos:</strong> JPG/PNG, min 400px, máx 10MB</li>
                                <li><strong>Videos:</strong> MP4/MOV, máx 50MB, grabación real</li>
                                <li><strong>Calidad:</strong> Imágenes claras y enfocadas</li>
                                <li><strong>Relevancia:</strong> Relacionada al incidente</li>
                                <li><strong>Prohibido:</strong> Contenido borroso o manipulado</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
                
                <div class="flex flex-col gap-6">
                    <!-- Photos Column -->
                    <div>
                        <!-- Photos Preview -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Vista Previa de Fotos</label>
                            <div id="fotos-preview" class="grid grid-cols-2 md:grid-cols-4 gap-2 mb-2 min-h-[100px] bg-gray-50 rounded border border-gray-200 p-2">
                                <p class="text-xs text-gray-400 col-span-full text-center py-8">No hay fotos seleccionadas</p>
                            </div>
                        </div>

                        <!-- Photos Upload -->
                        <div>
                            <label for="fotos" class="block text-sm font-medium text-gray-700 mb-2">Fotografías</label>
                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md bg-white hover:bg-gray-50 transition-colors">
                                <div class="space-y-1 text-center">
                                    <svg class="mx-auto h-10 w-10 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div class="flex text-sm text-gray-600 justify-center">
                                        <label for="fotos" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                            <span>Seleccionar fotos</span>
                                            <input id="fotos" name="fotos[]" type="file" class="sr-only" multiple accept="image/*">
                                        </label>
                                    </div>
                                    <p class="text-xs text-gray-500">PNG, JPG hasta 10MB cada una. Mínimo 400×300 píxeles, bien enfocadas</p>
                                    <p id="fotos-count" class="text-xs text-blue-600 mt-1 hidden"></p>
                                </div>
                            </div>
                            @error('fotos')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Videos Column -->
                    <div>
                        <!-- Videos Preview -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Vista Previa de Videos</label>
                            <div id="videos-preview" class="grid grid-cols-1 md:grid-cols-2 gap-2 mb-2 min-h-[100px] bg-gray-50 rounded border border-gray-200 p-2">
                                <p class="text-xs text-gray-400 col-span-full text-center py-8">No hay videos seleccionados</p>
                            </div>
                        </div>

                        <!-- Videos Upload -->
                        <div>
                            <label for="videos" class="block text-sm font-medium text-gray-700 mb-2">Videos</label>
                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md bg-white hover:bg-gray-50 transition-colors">
                                <div class="space-y-1 text-center">
                                    <svg class="mx-auto h-10 w-10 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div class="flex text-sm text-gray-600 justify-center">
                                        <label for="videos" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                            <span>Seleccionar videos</span>
                                            <input id="videos" name="videos[]" type="file" class="sr-only" multiple accept="video/*">
                                        </label>
                                    </div>
                                    <p class="text-xs text-gray-500">MP4, AVI, MOV hasta 50MB cada uno. Grabación real del incidente</p>
                                    <p id="videos-count" class="text-xs text-blue-600 mt-1 hidden"></p>
                                </div>
                            </div>
                            @error('videos')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end space-x-3">
                <a href="{{ route('ciudadano.incidencias.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Cancelar
                </a>
                <button type="submit" id="submitBtn" disabled class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-gray-400 cursor-not-allowed">
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Reportar Incidente
                </button>
            </div>
        </form>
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
        const fotosInput = document.getElementById('fotos');
        const videosInput = document.getElementById('videos');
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
                mapContainer.className = 'h-64 rounded-lg border-2 border-gray-300';
                
                // Initialize Leaflet map
                const map = L.map('map-container').setView([lat, lng], 15);
                
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(map);
                
                // Add marker for incident location
                const marker = L.marker([lat, lng]).addTo(map);
                
                // Add circle to show GPS accuracy
                L.circle([lat, lng], {
                    radius: accuracy,
                    color: accuracy <= 50 ? 'green' : accuracy <= 100 ? 'yellow' : 'red',
                    fillOpacity: 0.1
                }).addTo(map);
                
                marker.bindPopup(`
                    <strong>Ubicación de la Incidencia</strong><br>
                    Lat: ${lat.toFixed(6)}<br>
                    Lng: ${lng.toFixed(6)}<br>
                    Precisión: ${Math.round(accuracy)}m
                `).openPopup();
            } else {
                // Fallback: Static map with coordinates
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

        // File selection handlers
        fotosInput.addEventListener('change', function() {
            const count = this.files.length;
            const fotosCount = document.getElementById('fotos-count');

            if (count > 0) {
                fotosCount.textContent = `${count} foto(s) seleccionada(s)`;
                fotosCount.classList.remove('hidden');
            } else {
                fotosCount.classList.add('hidden');
            }

            // Show file previews
            showFilePreviews(this.files, 'fotos');
            checkFormValidity();
        });

        videosInput.addEventListener('change', function() {
            const count = this.files.length;
            const videosCount = document.getElementById('videos-count');

            if (count > 0) {
                videosCount.textContent = `${count} video(s) seleccionado(s)`;
                videosCount.classList.remove('hidden');
            } else {
                videosCount.classList.add('hidden');
            }

            // Show file previews
            showFilePreviews(this.files, 'videos');
            checkFormValidity();
        });

        // Function to show file previews
        function showFilePreviews(files, type) {
            const previewContainer = document.getElementById(`${type}-preview`);
            previewContainer.innerHTML = '';

            Array.from(files).forEach((file, index) => {
                const fileSize = (file.size / 1024 / 1024).toFixed(2);

                // Check file size limits
                if (type === 'fotos' && fileSize > 10) {
                    Toast.error(`La foto "${file.name}" excede el límite de 10MB`);
                    return;
                }
                if (type === 'videos' && fileSize > 50) {
                    Toast.error(`El video "${file.name}" excede el límite de 50MB`);
                    return;
                }

                const previewItem = document.createElement('div');
                previewItem.className = 'relative group';

                if (type === 'fotos') {
                    // Image preview
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewItem.innerHTML = `
                            <div class="relative">
                                <img src="${e.target.result}" alt="Vista previa" class="w-full h-32 object-cover rounded-lg border-2 border-gray-200">
                                <button type="button" onclick="removeFile('${type}', ${index})" class="absolute top-2 right-2 bg-red-500 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                                <div class="absolute bottom-2 left-2 bg-black bg-opacity-50 text-white text-xs px-2 py-1 rounded">
                                    ${fileSize}MB
                                </div>
                            </div>
                        `;
                    };
                    reader.readAsDataURL(file);
                } else {
                    // Video preview
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewItem.innerHTML = `
                            <div class="relative">
                                <video src="${e.target.result}" class="w-full h-32 object-cover rounded-lg border-2 border-gray-200" muted></video>
                                <button type="button" onclick="removeFile('${type}', ${index})" class="absolute top-2 right-2 bg-red-500 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                                <div class="absolute bottom-2 left-2 bg-black bg-opacity-50 text-white text-xs px-2 py-1 rounded">
                                    ${fileSize}MB
                                </div>
                                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1.586a1 1 0 01.707.293l2.414 2.414a1 1 0 00.707.293H15M9 10V9a2 2 0 012-2h2a2 2 0 012 2v1"></path>
                                    </svg>
                                </div>
                            </div>
                        `;
                    };
                    reader.readAsDataURL(file);
                }

                previewContainer.appendChild(previewItem);
            });
        }

        // Function to remove file from preview
        window.removeFile = function(type, index) {
            const input = document.getElementById(type);
            const dt = new DataTransfer();

            Array.from(input.files).forEach((file, i) => {
                if (i !== index) {
                    dt.items.add(file);
                }
            });

            input.files = dt.files;

            // Trigger change event to update previews
            input.dispatchEvent(new Event('change'));
        };

        function checkFormValidity() {
            const tipoIncidencia = document.getElementById('tipo_incidencia_id').value;
            const descripcion = document.getElementById('descripcion').value;

            if (locationObtained && tipoIncidencia && descripcion.trim()) {
                submitBtn.disabled = false;
                submitBtn.className = 'inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500';
            } else {
                submitBtn.disabled = true;
                submitBtn.className = 'inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-gray-400 cursor-not-allowed';
            }
        }
        
        // Check form validity on input changes
        document.getElementById('tipo_incidencia_id').addEventListener('change', checkFormValidity);
        document.getElementById('descripcion').addEventListener('input', checkFormValidity);

        // DNI Validation - Auto lookup when 8 digits entered
        const dniInput = document.getElementById('dni');
        const nombresInput = document.getElementById('nombres');
        const apellidosInput = document.getElementById('apellidos');
        const dniStatus = document.getElementById('dni-status');
        const dniMessage = document.getElementById('dni-message');
        let dniValidated = false;
        let dniLookupTimeout = null;

        if (dniInput && !dniInput.readOnly) {
            dniInput.addEventListener('input', function() {
                const dni = this.value.trim();
                
                // Reset validation state when input changes
                if (dniValidated) {
                    dniValidated = false;
                    dniStatus.innerHTML = '';
                    dniMessage.textContent = '';
                    dniMessage.className = 'mt-1 text-sm';
                }
                
                // Auto-consult when 8 digits entered
                if (dni.length === 8 && /^\d{8}$/.test(dni)) {
                    // Debounce the request
                    clearTimeout(dniLookupTimeout);
                    dniLookupTimeout = setTimeout(() => {
                        consultarDni(dni);
                    }, 500);
                } else if (dni.length < 8) {
                    dniMessage.textContent = 'El DNI debe tener 8 dígitos';
                    dniMessage.className = 'mt-1 text-sm text-gray-500';
                }
            });

            // Also trigger on blur (when user leaves the field)
            dniInput.addEventListener('blur', function() {
                const dni = this.value.trim();
                if (dni.length === 8 && !dniValidated) {
                    clearTimeout(dniLookupTimeout);
                    consultarDni(dni);
                }
            });
        }

        function consultarDni(dni) {
            // Show loading state
            dniStatus.innerHTML = '<svg class="animate-spin h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
            dniMessage.textContent = 'Consultando datos en RENIEC...';
            dniMessage.className = 'mt-1 text-sm text-blue-600';

            // Get CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            fetch(`/api/reniec/${dni}`, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken || ''
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.data) {
                    // DNI found - autocomplete fields
                    nombresInput.value = data.data.nombres || '';
                    const apellidoCompleto = `${data.data.apellido_paterno || ''} ${data.data.apellido_materno || ''}`.trim();
                    apellidosInput.value = apellidoCompleto;

                    // Show success state
                    dniStatus.innerHTML = '<svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>';
                    dniMessage.innerHTML = '<span class="text-green-600">✓ DNI validado - Datos autocompletados desde RENIEC</span>';
                    dniMessage.className = 'mt-1 text-sm';
                    dniValidated = true;

                    // Optionally lock the fields
                    nombresInput.readOnly = true;
                    nombresInput.classList.add('bg-gray-50');
                    apellidosInput.readOnly = true;
                    apellidosInput.classList.add('bg-gray-50');
                } else {
                    // DNI not found
                    dniStatus.innerHTML = '<svg class="h-5 w-5 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" /></svg>';
                    dniMessage.innerHTML = '<span class="text-red-600">' + (data.message || 'No se encontraron datos para este DNI') + '</span>';
                    dniMessage.className = 'mt-1 text-sm';
                    dniValidated = false;
                }
            })
            .catch(error => {
                console.error('Error consultando DNI:', error);
                dniStatus.innerHTML = '<svg class="h-5 w-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>';
                dniMessage.innerHTML = '<span class="text-yellow-600">Servicio de validación temporalmente no disponible. Puede continuar sin validación.</span>';
                dniMessage.className = 'mt-1 text-sm';
            });
        }
    });
</script>

<!-- Leaflet CSS and JS for maps -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

@endsection