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

                <!-- File Upload -->
                <div class="md:col-span-2">
                    <label for="archivo" class="block text-sm font-medium text-gray-700">Archivo (opcional)</label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                        <div class="space-y-1 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="flex text-sm text-gray-600">
                                <label for="archivo" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                    <span>Subir archivo</span>
                                    <input id="archivo" name="archivo" type="file" class="sr-only">
                                </label>
                                <p class="pl-1">o arrastre y suelte aquí</p>
                            </div>
                            <p class="text-xs text-gray-500">PNG, JPG, GIF, MP4, MP3, PDF hasta 10MB</p>
                        </div>
                    </div>
                    @error('archivo')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end space-x-3">
                <a href="{{ route('serenazgo.evidencias.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Cancelar
                </a>
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Guardar Evidencia
                </button>
            </div>
        </form>
    </div>
</div>
@endsection