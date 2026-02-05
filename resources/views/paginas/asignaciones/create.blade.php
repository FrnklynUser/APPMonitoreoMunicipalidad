@extends('layouts.app_auth')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Asignar Unidad al Incidente</h1>
        <p class="mt-2 text-gray-600">Asigne una unidad disponible al incidente seleccionado</p>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-lg p-6">
        <form action="{{ route('control-municipal.asignaciones.store') }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Incident -->
                <div>
                    <label for="incidencia_id" class="block text-sm font-medium text-gray-700">Incidente</label>
                    <select name="incidencia_id" id="incidencia_id" required class="mt-1 block w-full pl-3 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 rounded-md">
                        <option value="">Seleccione un incidente...</option>
                        @foreach($incidencias as $incidencia)
                            <option value="{{ $incidencia->id }}" {{ request('incidencia_id') == $incidencia->id ? 'selected' : '' }}>
                                {{ $incidencia->codigo_incidencia }} - {{ $incidencia->tipoIncidencia->nombre ?? 'N/A' }}
                            </option>
                        @endforeach
                    </select>
                    @error('incidencia_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Unit -->
                <div>
                    <label for="unidad_id" class="block text-sm font-medium text-gray-700">Unidad Asignada</label>
                    <select name="unidad_id" id="unidad_id" required class="mt-1 block w-full pl-3 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 rounded-md">
                        <option value="">Seleccione una unidad...</option>
                        @foreach($unidades as $unidad)
                            <option value="{{ $unidad->id }}">
                                {{ $unidad->nombre }} ({{ $unidad->tipo_unidad }})
                            </option>
                        @endforeach
                    </select>
                    @error('unidad_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Message -->
                <div class="md:col-span-2">
                    <label for="mensaje" class="block text-sm font-medium text-gray-700">Mensaje para la Unidad</label>
                    <textarea name="mensaje" id="mensaje" rows="4" placeholder="Describa las instrucciones específicas para la unidad asignada, detalles del incidente, o cualquier información adicional necesaria para el manejo del caso" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base py-3 px-4">{{ old('mensaje') }}</textarea>
                    @error('mensaje')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end space-x-3">
                <a href="{{ route('control-municipal.incidencias.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Cancelar
                </a>
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Asignar Unidad
                </button>
            </div>
        </form>
    </div>
</div>
@endsection