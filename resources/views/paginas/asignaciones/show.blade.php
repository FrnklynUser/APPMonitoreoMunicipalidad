@extends('layouts.app_auth')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Detalle de Asignación</h1>
                <p class="mt-2 text-gray-600">Asignación de unidad al incidente</p>
            </div>
            <div class="flex space-x-3">
                @if(isset($asignacion) && $asignacion->id)
                <a href="{{ route('control-municipal.asignaciones.edit', ['asignacione' => $asignacion->id]) }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Editar
                </a>
                @endif
                <a href="{{ route('control-municipal.asignaciones.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Volver
                </a>
            </div>
        </div>
    </div>

    <!-- Assignment Details -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Detalles de la Asignación</h3>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Incidente</h4>
                    <p class="mt-1 text-sm text-gray-900">{{ $asignacion->incidencia->codigo_incidencia ?? 'N/A' }}</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Unidad Asignada</h4>
                    <p class="mt-1 text-sm text-gray-900">{{ $asignacion->unidad->nombre ?? 'N/A' }} ({{ $asignacion->unidad->tipo_unidad ?? 'N/A' }})</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Registrado por</h4>
                    <p class="mt-1 text-sm text-gray-900">{{ $asignacion->usuarioRegistro->name ?? 'N/A' }}</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Fecha de Asignación</h4>
                    <p class="mt-1 text-sm text-gray-900">
                        {{ $asignacion->fecha_asignacion ? $asignacion->fecha_asignacion->format('d/m/Y H:i') : 'N/A' }}
                    </p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Estado Actual</h4>
                    <p class="mt-1 text-sm">
                        @if($asignacion && $asignacion->estado_actual == 'asignado')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Asignado</span>
                        @elseif($asignacion && $asignacion->estado_actual == 'en_proceso')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">En Proceso</span>
                        @elseif($asignacion && $asignacion->estado_actual == 'atendido')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Atendido</span>
                        @elseif($asignacion && $asignacion->estado_actual == 'no_procede')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">No Procede</span>
                        @elseif($asignacion && $asignacion->estado_actual == 'cerrado')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Cerrado</span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">{{ ucfirst($asignacion->estado_actual ?? 'N/A') }}</span>
                        @endif
                    </p>
                </div>
                <div class="md:col-span-2">
                    <h4 class="text-sm font-medium text-gray-500">Mensaje</h4>
                    <p class="mt-1 text-sm text-gray-900">{{ $asignacion->mensaje ?? 'Sin mensaje' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Incident Details -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Detalles del Incidente</h3>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Código de Incidencia</h4>
                    <p class="mt-1 text-sm text-gray-900">{{ $asignacion->incidencia->codigo_incidencia ?? 'N/A' }}</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Tipo de Incidencia</h4>
                    <p class="mt-1 text-sm text-gray-900">{{ $asignacion->incidencia->tipoIncidencia->nombre ?? 'N/A' }}</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Estado del Incidente</h4>
                    <p class="mt-1 text-sm">
                        @if($asignacion->incidencia && $asignacion->incidencia->estado == 'pendiente')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pendiente</span>
                        @elseif($asignacion->incidencia && $asignacion->incidencia->estado == 'asignado')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Asignado</span>
                        @elseif($asignacion->incidencia && $asignacion->incidencia->estado == 'en_proceso')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">En Proceso</span>
                        @elseif($asignacion->incidencia && $asignacion->incidencia->estado == 'atendido')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Atendido</span>
                        @elseif($asignacion->incidencia && $asignacion->incidencia->estado == 'no_procede')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">No Procede</span>
                        @elseif($asignacion->incidencia && $asignacion->incidencia->estado == 'cerrado')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Cerrado</span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">{{ ucfirst($asignacion->incidencia->estado ?? 'N/A') }}</span>
                        @endif
                    </p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Fecha de Registro</h4>
                    <p class="mt-1 text-sm text-gray-900">
                        @if($asignacion->incidencia && $asignacion->incidencia->fecha_registro)
                            {{ $asignacion->incidencia->fecha_registro->format('d/m/Y H:i') }}
                        @else
                            N/A
                        @endif
                    </p>
                </div>
                <div class="md:col-span-2">
                    <h4 class="text-sm font-medium text-gray-500">Descripción</h4>
                    <p class="mt-1 text-sm text-gray-900">{{ $asignacion->incidencia->descripcion ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection