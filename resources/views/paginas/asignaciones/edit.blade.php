@extends('layouts.app_auth')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Editar Asignación</h1>
                <p class="mt-2 text-gray-600">Actualice los detalles de la asignación</p>
            </div>
            <a href="{{ route('control-municipal.asignaciones.show', ['asignacion' => $asignacion->id]) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Volver
            </a>
        </div>
    </div>

    <!-- Información del Ciudadano Reportante (Solo lectura) -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Información del Ciudadano Reportante</h3>
            <p class="mt-1 text-sm text-gray-500">Datos del ciudadano que registró el incidente</p>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nombres Completos</label>
                    <input type="text" readonly class="mt-1 block w-full border-gray-200 bg-gray-50 rounded-md shadow-sm text-base py-3 px-4 text-gray-500" value="{{ $asignacion->incidencia->usuario->nombres ?? $asignacion->incidencia->usuario->name ?? 'N/A' }}">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Apellidos Completos</label>
                    <input type="text" readonly class="mt-1 block w-full border-gray-200 bg-gray-50 rounded-md shadow-sm text-base py-3 px-4 text-gray-500" value="{{ $asignacion->incidencia->usuario->apellidos ?? 'N/A' }}">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">DNI</label>
                    <input type="text" readonly class="mt-1 block w-full border-gray-200 bg-gray-50 rounded-md shadow-sm text-base py-3 px-4 text-gray-500" value="{{ $asignacion->incidencia->usuario->dni ?? 'Pendiente de validación' }}">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Correo Electrónico</label>
                    <input type="text" readonly class="mt-1 block w-full border-gray-200 bg-gray-50 rounded-md shadow-sm text-base py-3 px-4 text-gray-500" value="{{ $asignacion->incidencia->usuario->email ?? 'N/A' }}">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Domicilio</label>
                    <input type="text" readonly class="mt-1 block w-full border-gray-200 bg-gray-50 rounded-md shadow-sm text-base py-3 px-4 text-gray-500" value="{{ $asignacion->incidencia->usuario->domicilio ?? 'No registrado' }}">
                </div>
            </div>
            <p class="mt-2 text-xs text-gray-500">Estos datos son de solo lectura y provienen del registro del ciudadano.</p>
        </div>
    </div>

    <!-- Detalles del Incidente (Solo lectura) -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Detalles del Incidente</h3>
            <p class="mt-1 text-sm text-gray-500">Información del incidente asignado</p>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Código de Incidencia</label>
                    <input type="text" readonly class="mt-1 block w-full border-gray-200 bg-gray-50 rounded-md shadow-sm text-base py-3 px-4 text-gray-500" value="{{ $asignacion->incidencia->codigo_incidencia }}">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Tipo de Incidencia</label>
                    <input type="text" readonly class="mt-1 block w-full border-gray-200 bg-gray-50 rounded-md shadow-sm text-base py-3 px-4 text-gray-500" value="{{ $asignacion->incidencia->tipoIncidencia->nombre ?? 'N/A' }}">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Fecha de Registro</label>
                    <input type="text" readonly class="mt-1 block w-full border-gray-200 bg-gray-50 rounded-md shadow-sm text-base py-3 px-4 text-gray-500" value="{{ $asignacion->incidencia->fecha_registro ? $asignacion->incidencia->fecha_registro->format('d/m/Y H:i') : 'N/A' }}">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Estado del Incidente</label>
                    <div class="mt-1">
                        @if($asignacion->incidencia->estado == 'pendiente')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pendiente</span>
                        @elseif($asignacion->incidencia->estado == 'asignado')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Asignado</span>
                        @elseif($asignacion->incidencia->estado == 'en_proceso')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">En Proceso</span>
                        @elseif($asignacion->incidencia->estado == 'atendido')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Atendido</span>
                        @elseif($asignacion->incidencia->estado == 'no_procede')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">No Procede</span>
                        @elseif($asignacion->incidencia->estado == 'cerrado')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Cerrado</span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">{{ ucfirst($asignacion->incidencia->estado) }}</span>
                        @endif
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Descripción del Incidente</label>
                    <div class="mt-1 bg-gray-50 rounded-lg p-4 border border-gray-200">
                        <p class="text-sm text-gray-500">{{ $asignacion->incidencia->descripcion ?? 'Sin descripción' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulario de Edición -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg p-6">
        <form action="{{ route('control-municipal.asignaciones.update', $asignacion->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Incident (Disabled) -->
                <div>
                    <label for="incidencia_id" class="block text-sm font-medium text-gray-700">Incidente</label>
                    <select name="incidencia_id" id="incidencia_id" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md" disabled>
                        <option value="{{ $asignacion->incidencia->id }}">
                            {{ $asignacion->incidencia->codigo_incidencia }} - {{ $asignacion->incidencia->tipoIncidencia->nombre ?? 'N/A' }}
                        </option>
                    </select>
                    <p class="mt-1 text-sm text-gray-500">El incidente no puede modificarse después de crear la asignación.</p>
                </div>

                <!-- Unit -->
                <div>
                    <label for="unidad_id" class="block text-sm font-medium text-gray-700">Unidad Asignada</label>
                    <select name="unidad_id" id="unidad_id" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                        <option value="">Seleccione una unidad...</option>
                        @foreach($unidades as $unidad)
                            <option value="{{ $unidad->id }}" {{ $asignacion->unidad_id == $unidad->id ? 'selected' : '' }}>
                                {{ $unidad->nombre }} ({{ $unidad->tipo_unidad }})
                            </option>
                        @endforeach
                    </select>
                    @error('unidad_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="estado_actual" class="block text-sm font-medium text-gray-700">Estado Actual</label>
                    <select name="estado_actual" id="estado_actual" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                        <option value="asignado" {{ $asignacion->estado_actual == 'asignado' ? 'selected' : '' }}>Asignado</option>
                        <option value="en_proceso" {{ $asignacion->estado_actual == 'en_proceso' ? 'selected' : '' }}>En Proceso</option>
                        <option value="atendido" {{ $asignacion->estado_actual == 'atendido' ? 'selected' : '' }}>Atendido</option>
                        <option value="no_procede" {{ $asignacion->estado_actual == 'no_procede' ? 'selected' : '' }}>No Procede</option>
                        <option value="cerrado" {{ $asignacion->estado_actual == 'cerrado' ? 'selected' : '' }}>Cerrado</option>
                    </select>
                    @error('estado_actual')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Message -->
                <div class="md:col-span-2">
                    <label for="mensaje" class="block text-sm font-medium text-gray-700">Mensaje para la Unidad</label>
                    <textarea name="mensaje" id="mensaje" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">{{ old('mensaje', $asignacion->mensaje) }}</textarea>
                    @error('mensaje')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end space-x-3">
                <a href="{{ route('control-municipal.asignaciones.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Cancelar
                </a>
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Actualizar Asignación
                </button>
            </div>
        </form>
    </div>
</div>
@endsection