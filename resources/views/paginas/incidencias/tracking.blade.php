@extends('layouts.app_auth')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Seguimiento de Mi Reporte</h1>
                <p class="mt-2 text-gray-600">Código: {{ $incidencia->codigo_incidencia }}</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('ciudadano.incidencias.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Mis Reportes
                </a>
            </div>
        </div>
    </div>

    <!-- Tracking Status Card -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Estado de Seguimiento</h3>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    @if($incidencia->estado == 'pendiente')
                        <div class="w-16 h-16 rounded-full bg-yellow-100 flex items-center justify-center">
                            <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    @elseif($incidencia->estado == 'en_proceso')
                        <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                        </div>
                    @elseif($incidencia->estado == 'cerrado')
                        <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                    @else
                        <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center">
                            <svg class="w-8 h-8 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                    @endif
                </div>
                <div class="ml-4">
                    <h4 class="text-lg font-medium text-gray-900">Estado Actual</h4>
                    <p class="text-2xl font-bold mt-1">
                        @if($incidencia->estado == 'pendiente')
                            <span class="text-yellow-600">En Evaluación</span>
                        @elseif($incidencia->estado == 'en_proceso')
                            <span class="text-blue-600">En Proceso</span>
                        @elseif($incidencia->estado == 'cerrado')
                            <span class="text-green-600">Resuelto</span>
                        @else
                            <span class="text-gray-600">{{ ucfirst($incidencia->estado) }}</span>
                        @endif
                    </p>
                    <p class="mt-2 text-gray-600">
                        @if($incidencia->estado == 'pendiente')
                            Su reporte ha sido recibido y está en evaluación por la municipalidad.
                        @elseif($incidencia->estado == 'en_proceso')
                            Su reporte está siendo procesado. Pronto recibirá actualizaciones.
                        @elseif($incidencia->estado == 'cerrado')
                            Su reporte ha sido cerrado. Gracias por su colaboración.
                        @else
                            El reporte está en proceso de revisión.
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Basic Information -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Información General</h3>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Código de Seguimiento</h4>
                    <p class="mt-1 text-sm text-gray-900 font-mono bg-gray-50 px-2 py-1 rounded">{{ $incidencia->codigo_incidencia }}</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Fecha de Reporte</h4>
                    <p class="mt-1 text-sm text-gray-900">{{ $incidencia->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Tipo de Incidente</h4>
                    <p class="mt-1 text-sm text-gray-900">{{ $incidencia->tipoIncidencia->nombre ?? 'N/A' }}</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Última Actualización</h4>
                    <p class="mt-1 text-sm text-gray-900">{{ $incidencia->updated_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Assignment Status (if applicable) -->
    @if($incidencia->asignaciones->count() > 0)
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Asignación</h3>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="flow-root">
                <ul class="divide-y divide-gray-200">
                    @foreach($incidencia->asignaciones as $asignacion)
                    <li class="py-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4 min-w-0 flex-1">
                                <p class="text-sm font-medium text-gray-900">
                                    Asignado a unidad de respuesta
                                </p>
                                <p class="text-sm text-gray-500">
                                    Fecha de asignación: {{ $asignacion->created_at->format('d/m/Y H:i') }}
                                </p>
                                @if($asignacion->unidad)
                                <p class="text-sm text-gray-500">
                                    Unidad: {{ $asignacion->unidad->nombre ?? 'Unidad asignada' }}
                                </p>
                                @endif
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    <!-- Timeline -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Línea de Tiempo</h3>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="flow-root">
                <ul class="relative border-l border-gray-200 ml-3">
                    <!-- Registration -->
                    <li class="mb-10 ml-6">
                        <div class="absolute -left-1.5 mt-1.5 h-3 w-3 rounded-full border border-white bg-blue-500"></div>
                        <time class="mb-1 text-sm font-normal leading-none text-gray-400">{{ $incidencia->created_at->format('d/m/Y H:i') }}</time>
                        <h3 class="text-lg font-semibold text-gray-900">Reporte Registrado</h3>
                        <p class="mb-4 text-base font-normal text-gray-500">Su incidente ha sido registrado en el sistema con el código {{ $incidencia->codigo_incidencia }}</p>
                    </li>

                    <!-- Processing -->
                    @if($incidencia->estado !== 'pendiente')
                    <li class="mb-10 ml-6">
                        <div class="absolute -left-1.5 mt-1.5 h-3 w-3 rounded-full border border-white bg-yellow-500"></div>
                        <time class="mb-1 text-sm font-normal leading-none text-gray-400">
                            @if($incidencia->asignaciones->first())
                                {{ $incidencia->asignaciones->first()->created_at->format('d/m/Y H:i') }}
                            @else
                                En proceso...
                            @endif
                        </time>
                        <h3 class="text-lg font-semibold text-gray-900">En Evaluación</h3>
                        <p class="text-base font-normal text-gray-500">El reporte está siendo evaluado por el equipo municipal</p>
                    </li>
                    @endif

                    <!-- Assignment -->
                    @if($incidencia->asignaciones->count() > 0)
                    <li class="mb-10 ml-6">
                        <div class="absolute -left-1.5 mt-1.5 h-3 w-3 rounded-full border border-white bg-indigo-500"></div>
                        <time class="mb-1 text-sm font-normal leading-none text-gray-400">{{ $incidencia->asignaciones->first()->created_at->format('d/m/Y H:i') }}</time>
                        <h3 class="text-lg font-semibold text-gray-900">Unidad Asignada</h3>
                        <p class="text-base font-normal text-gray-500">Una unidad de respuesta ha sido asignada a su reporte</p>
                    </li>
                    @endif

                    <!-- Resolution -->
                    @if($incidencia->estado === 'cerrado')
                    <li class="ml-6">
                        <div class="absolute -left-1.5 mt-1.5 h-3 w-3 rounded-full border border-white bg-green-500"></div>
                        <time class="mb-1 text-sm font-normal leading-none text-gray-400">
                            @if($incidencia->updated_at)
                                {{ $incidencia->updated_at->format('d/m/Y H:i') }}
                            @endif
                        </time>
                        <h3 class="text-lg font-semibold text-gray-900">Resuelto</h3>
                        <p class="text-base font-normal text-gray-500">El incidente ha sido cerrado. Gracias por su colaboración ciudadana.</p>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>

    <!-- Contact Information -->
    <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-blue-800">¿Necesita ayuda adicional?</h3>
                <div class="mt-2 text-sm text-blue-700">
                    <p>Para consultas sobre su reporte, puede contactar al centro de atención ciudadana al teléfono <span class="font-medium">XXX-XXX-XXXX</span> indicando el código de seguimiento: <span class="font-mono font-medium">{{ $incidencia->codigo_incidencia }}</span></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection