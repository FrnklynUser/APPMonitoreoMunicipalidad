@extends('layouts.app_auth')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Detalle de Evidencia</h1>
                <p class="mt-2 text-gray-600">Evidencia registrada para el incidente</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('serenazgo.evidencias.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Volver
                </a>
            </div>
        </div>
    </div>

    <!-- SECCIÓN 1: DETALLES DEL INCIDENTE -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-4 py-4 sm:px-6 border-b border-gray-200 bg-gray-50/50 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h3 class="text-xl leading-6 font-bold text-gray-900">
                    SECCIÓN 1: DETALLES DEL INCIDENTE
                </h3>
                <p class="mt-1 text-sm text-gray-500">Información básica del reporte asociado</p>
            </div>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-1">

                <!-- Número de DNI -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-2 border border-blue-200 text-center">
                    <div class="flex items-center justify-center mb-1">
                        <svg class="w-3 h-3 text-blue-600 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <p class="text-sm font-normal text-blue-700 uppercase tracking-wide">Número de DNI</p>
                    </div>
                    <p class="text-sm font-normal text-blue-900">{{ $evidencia->incidencia->usuario->dni ?? '—' }}</p>
                </div>

                <!-- Nombres -->
                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-2 border border-green-200 text-center">
                    <div class="flex items-center justify-center mb-1">
                        <svg class="w-3 h-3 text-green-600 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <p class="text-sm font-normal text-green-700 uppercase tracking-wide">Nombres</p>
                    </div>
                    <p class="text-sm font-normal text-green-900">{{ $evidencia->incidencia->usuario->nombres ?? $evidencia->incidencia->usuario->name ?? '—' }}</p>
                </div>

                <!-- Apellidos -->
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-2 border border-purple-200 text-center">
                    <div class="flex items-center justify-center mb-1">
                        <svg class="w-3 h-3 text-purple-600 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <p class="text-sm font-normal text-purple-700 uppercase tracking-wide">Apellidos</p>
                    </div>
                    <p class="text-sm font-normal text-purple-900">{{ $evidencia->incidencia->usuario->apellidos ?? '—' }}</p>
                </div>

                <!-- Domicilio -->
                <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-lg p-2 border border-orange-200 text-center">
                    <div class="flex items-center justify-center mb-1">
                        <svg class="w-3 h-3 text-orange-600 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <p class="text-sm font-normal text-orange-700 uppercase tracking-wide">Domicilio</p>
                    </div>
                    <p class="text-sm font-normal text-orange-900">{{ $evidencia->incidencia->usuario->domicilio ?? '—' }}</p>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-gray-100">
                <p class="text-xs font-medium text-gray-900 uppercase tracking-wide mb-2">Descripción del incidente</p>
                <p class="text-gray-700 leading-relaxed">{{ $evidencia->incidencia->descripcion }}</p>
            </div>
        </div>
    </div>

    <!-- SECCIÓN 2: DETALLES DE LA EVIDENCIA -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-4 sm:px-6 border-b border-gray-200 bg-gray-50/50 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h3 class="text-xl leading-6 font-bold text-gray-900">
                    SECCIÓN 2: DETALLES DE LA EVIDENCIA
                </h3>
                <p class="mt-1 text-sm text-gray-500">Información de la evidencia registrada</p>
            </div>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Incidente</h4>
                    <p class="mt-1 text-sm font-semibold text-gray-900 bg-gray-50 p-2 rounded border border-gray-100">{{ $evidencia->incidencia->codigo_incidencia ?? 'N/A' }}</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Formato del Sustento</h4>
                    <p class="mt-1 text-sm font-semibold text-gray-900 bg-gray-50 p-2 rounded border border-gray-100">
                        @if($evidencia->tipo === 'foto')
                            Registro Fotográfico
                        @elseif($evidencia->tipo === 'video')
                            Evidencia Videográfica
                        @elseif($evidencia->tipo === 'audio')
                            Grabación de Audio
                        @else
                            {{ ucfirst($evidencia->tipo) }}
                        @endif
                    </p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Fecha de Registro</h4>
                    <p class="mt-1 text-sm font-semibold text-gray-900 bg-gray-50 p-2 rounded border border-gray-100">{{ $evidencia->fecha_registro ? $evidencia->fecha_registro->format('d/m/Y H:i') : '—' }}</p>
                </div>
                <div class="md:col-span-3">
                    <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide mb-1">Descripción</h4>
                    <div class="bg-blue-50/50 p-4 rounded-lg border border-blue-100">
                        <p class="text-sm text-gray-700 leading-relaxed italic">"{{ $evidencia->descripcion ?: 'Sin descripción registrada' }}"</p>
                    </div>
                </div>
                @if($evidencia->ruta_archivo)
                <div class="md:col-span-3">
                    <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide mb-3">Contenido Multimedia</h4>
                    <div class="mt-1 bg-gray-50 rounded-lg border border-gray-200 p-4 flex justify-center">
                        @if($evidencia->tipo === 'foto')
                            <img src="{{ asset('storage/' . $evidencia->ruta_archivo) }}" alt="Evidencia de foto" class="max-h-96 rounded-lg shadow-sm border border-gray-200 object-contain">
                        @elseif($evidencia->tipo === 'video')
                            <video src="{{ asset('storage/' . $evidencia->ruta_archivo) }}" controls class="max-h-96 w-full rounded-lg shadow-sm"></video>
                        @elseif($evidencia->tipo === 'audio')
                            <audio src="{{ asset('storage/' . $evidencia->ruta_archivo) }}" controls class="w-full"></audio>
                        @else
                            <div class="text-center py-4">
                                <svg class="h-12 w-12 text-gray-400 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <p class="text-gray-500 font-medium">Documento o archivo adjunto</p>
                            </div>
                        @endif
                    </div>
                    <div class="mt-3">
                        <a href="{{ asset('storage/' . $evidencia->ruta_archivo) }}" target="_blank" class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-900">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            Ver archivo original
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection