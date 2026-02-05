@extends('layouts.app_auth')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Registrar Nuevo Incidente</h1>
        <p class="mt-2 text-gray-600">Complete los detalles del incidente reportado</p>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-lg p-6">
        <form action="{{ route('ciudadano.incidencias.store') }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Incident Type -->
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

                <!-- User Type -->
                <div>
                    <label for="tipo_usuario" class="block text-sm font-medium text-gray-700">Tipo de Usuario</label>
                    <select name="tipo_usuario" id="tipo_usuario" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                        <option value="">Seleccione...</option>
                        <option value="miembro_serenazgo">Miembro del Serenazgo</option>
                        <option value="operador_centro">Operador del Centro de Monitoreo</option>
                    </select>
                    @error('tipo_usuario')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- User ID -->
                <div>
                    <label for="codigo_usuario" class="block text-sm font-medium text-gray-700">Código/ID del Usuario</label>
                    <input type="text" name="codigo_usuario" id="codigo_usuario" required value="{{ old('codigo_usuario') }}" placeholder="Ingrese su código de identificación, ej: SER001" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base py-3 px-4">
                    @error('codigo_usuario')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- GPS Precision -->
                <div>
                    <label for="precision_gps" class="block text-sm font-medium text-gray-700">Precisión GPS</label>
                    <select name="precision_gps" id="precision_gps" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                        <option value="">Seleccione...</option>
                        <option value="alta">Alta (1-10 mts)</option>
                        <option value="media">Media (11-50 mts)</option>
                        <option value="baja">Baja (>50 mts)</option>
                    </select>
                    @error('precision_gps')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Latitude -->
                <div>
                    <div class="flex items-center justify-between">
                        <label for="latitud" class="block text-sm font-medium text-gray-700">Latitud</label>
                        <button type="button" id="getLocationBtn" class="text-sm font-medium text-blue-600 hover:text-blue-500">
                            Usar mi ubicación actual
                        </button>
                    </div>
                    <input type="number" name="latitud" id="latitud" required step="any" value="{{ old('latitud') }}" placeholder="Ej: -6.7702, use el botón para auto-obtener" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base py-3 px-4">
                    <div id="locationStatus" class="mt-1 text-sm text-gray-500 hidden"></div>
                    @error('latitud')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Longitude -->
                <div>
                    <label for="longitud" class="block text-sm font-medium text-gray-700">Longitud</label>
                    <input type="number" name="longitud" id="longitud" required step="any" value="{{ old('longitud') }}" placeholder="Ej: -79.8457, use el botón para auto-obtener" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base py-3 px-4">
                    @error('longitud')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Description -->
            <div class="mb-6">
                <label for="descripcion" class="block text-sm font-medium text-gray-700">Descripción del Incidente</label>
                <textarea name="descripcion" id="descripcion" rows="6" required placeholder="Describa detalladamente el incidente ocurrido, incluyendo información relevante como personas involucradas, objetos, circunstancias, etc." class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base py-3 px-4">{{ old('descripcion') }}</textarea>
                @error('descripcion')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end space-x-3">
                <a href="{{ auth()->user()->rol === 'control_municipal' ? route('control-municipal.incidencias.index') : (auth()->user()->rol === 'ciudadano' ? route('ciudadano.incidencias.index') : (auth()->user()->rol === 'serenazgo' ? route('serenazgo.incidencias.index') : route('dashboard'))) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Cancelar
                </a>
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Registrar Incidente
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
        
        getLocationBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            if (!navigator.geolocation) {
                statusDiv.textContent = 'La geolocalización no es compatible con su navegador.';
                statusDiv.classList.remove('hidden');
                return;
            }
            
            statusDiv.textContent = 'Obteniendo ubicación...';
            statusDiv.classList.remove('hidden');
            
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    // Set the latitude and longitude values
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
                    
                    // Set the precision dropdown
                    document.getElementById('precision_gps').value = precision;
                    
                    statusDiv.innerHTML = `Ubicación obtenida: ${position.coords.latitude.toFixed(6)}, ${position.coords.longitude.toFixed(6)} | Precisión: ${Math.round(accuracy)}m`;
                    statusDiv.className = 'mt-1 text-sm text-green-600';
                },
                function(error) {
                    statusDiv.classList.remove('hidden');
                    
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            statusDiv.textContent = 'Permiso denegado para acceder a la ubicación.';
                            statusDiv.className = 'mt-1 text-sm text-red-600';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            statusDiv.textContent = 'La información de ubicación no está disponible.';
                            statusDiv.className = 'mt-1 text-sm text-red-600';
                            break;
                        case error.TIMEOUT:
                            statusDiv.textContent = 'Tiempo de espera agotado para obtener la ubicación.';
                            statusDiv.className = 'mt-1 text-sm text-red-600';
                            break;
                        default:
                            statusDiv.textContent = 'Error desconocido al obtener la ubicación.';
                            statusDiv.className = 'mt-1 text-sm text-red-600';
                            break;
                    }
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 60000
                }
            );
        });
    });
</script>

@endsection