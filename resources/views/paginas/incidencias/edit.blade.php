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

    <div class="bg-white shadow overflow-hidden sm:rounded-lg p-6">
        <form action="{{ auth()->user()->rol === 'control_municipal' ? route('control-municipal.incidencias.update', $incidencia->id) : (auth()->user()->rol === 'ciudadano' ? route('ciudadano.incidencias.update', $incidencia->id) : '#') }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Incident Type -->
                <div>
                    <label for="tipo_incidencia_id" class="block text-sm font-medium text-gray-700">Tipo de Incidencia</label>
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
                </div>

                <!-- Status -->
                <div>
                    <label for="estado" class="block text-sm font-medium text-gray-700">Estado</label>
                    <select name="estado" id="estado" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                        <option value="pendiente" {{ $incidencia->estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="asignado" {{ $incidencia->estado == 'asignado' ? 'selected' : '' }}>Asignado</option>
                        <option value="en_proceso" {{ $incidencia->estado == 'en_proceso' ? 'selected' : '' }}>En Proceso</option>
                        <option value="atendido" {{ $incidencia->estado == 'atendido' ? 'selected' : '' }}>Atendido</option>
                        <option value="no_procede" {{ $incidencia->estado == 'no_procede' ? 'selected' : '' }}>No Procede</option>
                        <option value="cerrado" {{ $incidencia->estado == 'cerrado' ? 'selected' : '' }}>Cerrado</option>
                    </select>
                    @error('estado')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Latitude -->
                <div>
                    <label for="latitud" class="block text-sm font-medium text-gray-700">Latitud</label>
                    <input type="number" name="latitud" id="latitud" required step="any" value="{{ old('latitud', $incidencia->latitud) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    @error('latitud')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Longitude -->
                <div>
                    <label for="longitud" class="block text-sm font-medium text-gray-700">Longitud</label>
                    <input type="number" name="longitud" id="longitud" required step="any" value="{{ old('longitud', $incidencia->longitud) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    @error('longitud')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- GPS Precision -->
                <div>
                    <label for="precision_gps" class="block text-sm font-medium text-gray-700">Precisión GPS</label>
                    <select name="precision_gps" id="precision_gps" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                        <option value="alta" {{ $incidencia->precision_gps == 'alta' ? 'selected' : '' }}>Alta (1-10 mts)</option>
                        <option value="media" {{ $incidencia->precision_gps == 'media' ? 'selected' : '' }}>Media (11-50 mts)</option>
                        <option value="baja" {{ $incidencia->precision_gps == 'baja' ? 'selected' : '' }}>Baja (>50 mts)</option>
                    </select>
                    @error('precision_gps')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Description -->
            <div class="mb-6">
                <label for="descripcion" class="block text-sm font-medium text-gray-700">Descripción del Incidente</label>
                <textarea name="descripcion" id="descripcion" rows="4" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">{{ old('descripcion', $incidencia->descripcion) }}</textarea>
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
                    Actualizar Incidente
                </button>
            </div>
        </form>
    </div>
</div>
@endsection