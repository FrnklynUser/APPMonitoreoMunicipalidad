@extends('layouts.app_auth')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Agregar Nueva Evidencia</h1>
        <p class="mt-2 text-gray-600">Registre evidencia para un incidente</p>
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
                            <option value="{{ $incidencia->id }}" {{ request('incidencia_id') == $incidencia->id ? 'selected' : '' }}>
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
                    <label for="descripcion" class="block text-sm font-medium text-gray-700">Descripción</label>
                    <textarea name="descripcion" id="descripcion" rows="4" placeholder="Describa brevemente la evidencia, incluya detalles relevantes sobre lo que se observa o escucha en el contenido multimedia" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base py-3 px-4">{{ old('descripcion') }}</textarea>
                    @error('descripcion')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- File Upload Section -->
                <div class="md:col-span-2 space-y-6">
                    <!-- Photo Upload (Required) -->
                    <div>
                        <label for="foto" class="block text-sm font-medium text-gray-700">Foto <span class="text-red-500">*</span></label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                            <div class="space-y-1 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-gray-600">
                                    <label for="foto" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                        <span>Subir foto</span>
                                        <input id="foto" name="foto" type="file" accept="image/*" class="sr-only" required>
                                    </label>
                                    <p class="pl-1">o arrastre y suelte aquí</p>
                                </div>
                                <p class="text-xs text-gray-500">PNG, JPG, GIF hasta 10MB (obligatorio)</p>
                            </div>
                        </div>
                        @error('foto')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Video Upload (Optional) -->
                    <div>
                        <label for="video" class="block text-sm font-medium text-gray-700">Video (opcional)</label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                            <div class="space-y-1 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-gray-600">
                                    <label for="video" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                        <span>Subir video</span>
                                        <input id="video" name="video" type="file" accept="video/*" class="sr-only">
                                    </label>
                                    <p class="pl-1">o arrastre y suelte aquí</p>
                                </div>
                                <p class="text-xs text-gray-500">MP4, AVI, MOV hasta 50MB (opcional)</p>
                            </div>
                        </div>
                        @error('video')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Audio Upload (Optional) -->
                    <div>
                        <label for="audio" class="block text-sm font-medium text-gray-700">Audio (opcional)</label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                            <div class="space-y-1 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-gray-600">
                                    <label for="audio" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                        <span>Subir audio</span>
                                        <input id="audio" name="audio" type="file" accept="audio/*" class="sr-only">
                                    </label>
                                    <p class="pl-1">o arrastre y suelte aquí</p>
                                </div>
                                <p class="text-xs text-gray-500">MP3, WAV, M4A hasta 20MB (opcional)</p>
                            </div>
                        </div>
                        @error('audio')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Note (Optional) -->
                    <div>
                        <label for="nota" class="block text-sm font-medium text-gray-700">Nota (opcional)</label>
                        <textarea name="nota" id="nota" rows="3" placeholder="Agregue notas adicionales sobre la evidencia recolectada" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base py-3 px-4">{{ old('nota') }}</textarea>
                        @error('nota')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Citizen Data Section -->
                <div id="datos-ciudadano" class="hidden mb-6 p-4 bg-gray-50 rounded-lg">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Datos del Ciudadano</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <span class="block text-sm font-medium text-gray-700">Código de Incidente:</span>
                            <p id="codigo-incidencia" class="mt-1 text-sm text-gray-900">-</p>
                        </div>
                        <div>
                            <span class="block text-sm font-medium text-gray-700">Fecha de Registro:</span>
                            <p id="fecha-registro" class="mt-1 text-sm text-gray-900">-</p>
                        </div>
                        <div>
                            <span class="block text-sm font-medium text-gray-700">Nombre del Ciudadano:</span>
                            <p id="nombre-ciudadano" class="mt-1 text-sm text-gray-900">-</p>
                        </div>
                        <div>
                            <span class="block text-sm font-medium text-gray-700">Email del Ciudadano:</span>
                            <p id="email-ciudadano" class="mt-1 text-sm text-gray-900">-</p>
                        </div>
                        <div class="md:col-span-2">
                            <span class="block text-sm font-medium text-gray-700">Descripción del Incidente:</span>
                            <p id="descripcion-incidencia" class="mt-1 text-sm text-gray-900">-</p>
                        </div>
                        <div class="md:col-span-2">
                            <span class="block text-sm font-medium text-gray-700">Ubicación GPS:</span>
                            <p id="ubicacion-gps" class="mt-1 text-sm text-gray-900">-</p>
                            <div id="mapa-container" class="mt-2 h-48 bg-gray-200 rounded-lg hidden"></div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Submit Button -->
            <div class="flex justify-end space-x-3 mt-6">
                    <a href="{{ route('serenazgo.evidencias.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Cancelar
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Guardar Evidencia
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const incidenciaSelect = document.getElementById('incidencia_id');
    const datosCiudadanoSection = document.getElementById('datos-ciudadano');
    
    incidenciaSelect.addEventListener('change', function() {
        const incidenciaId = this.value;
        
        if (incidenciaId) {
            // Show loading state
            datosCiudadanoSection.classList.remove('hidden');
            resetCitizenData();
            
            // Fetch incident data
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
        document.getElementById('ubicacion-gps').textContent = 'Cargando...';
    }
    
    function displayCitizenData(data) {
        document.getElementById('codigo-incidencia').textContent = data.codigo_incidencia || '-';
        document.getElementById('fecha-registro').textContent = data.fecha_registro || '-';
        document.getElementById('nombre-ciudadano').textContent = data.ciudadano?.nombre || '-';
        document.getElementById('email-ciudadano').textContent = data.ciudadano?.email || '-';
        document.getElementById('descripcion-incidencia').textContent = data.descripcion || '-';
        
        // Display GPS location
        if (data.latitud && data.longitud) {
            const ubicacionText = `Lat: ${data.latitud}, Lng: ${data.longitud} (Precisión: ${data.precision_gps || 'N/A'})`;
            document.getElementById('ubicacion-gps').textContent = ubicacionText;
            
            // Create a simple map link
            const mapLink = document.createElement('a');
            mapLink.href = `https://www.google.com/maps?q=${data.latitud},${data.longitud}`;
            mapLink.target = '_blank';
            mapLink.className = 'mt-2 inline-flex items-center px-3 py-1 border border-gray-300 shadow-sm text-xs font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50';
            mapLink.innerHTML = 'Ver en Google Maps';
            
            const gpsContainer = document.getElementById('ubicacion-gps').parentElement;
            // Remove existing map link if any
            const existingLink = gpsContainer.querySelector('a');
            if (existingLink) {
                existingLink.remove();
            }
            gpsContainer.appendChild(mapLink);
        } else {
            document.getElementById('ubicacion-gps').textContent = 'No disponible';
        }
    }
    
    // If there's a selected incident on page load, load its data
    if (incidenciaSelect.value) {
        incidenciaSelect.dispatchEvent(new Event('change'));
    }
});
</script>
@endsection