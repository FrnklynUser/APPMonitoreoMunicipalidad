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
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Columna Izquierda: Datos del Reportante -->
                <div class="lg:col-span-1 border border-gray-200 rounded-xl overflow-hidden bg-white shadow-sm flex flex-col hover:shadow-md transition-shadow duration-200">
                    <div class="bg-gray-50 border-b border-gray-200 px-4 py-3 flex items-center gap-2">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        <h4 class="text-sm font-semibold text-gray-900">Datos del Reportante</h4>
                    </div>
                    <div class="p-4 flex-1">
                        <ul class="space-y-4">
                            <li class="flex items-start gap-3">
                                <div class="flex-shrink-0 mt-0.5 w-8 h-8 flex items-center justify-center rounded-full bg-blue-50 text-blue-600 ring-1 ring-blue-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500 mb-0.5">Documento de Identidad</p>
                                    <p class="text-sm font-semibold text-gray-900">{{ $evidencia->incidencia->usuario->dni ?? '—' }}</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-3">
                                <div class="flex-shrink-0 mt-0.5 w-8 h-8 flex items-center justify-center rounded-full bg-green-50 text-green-600 ring-1 ring-green-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500 mb-0.5">Nombre Completo</p>
                                    <p class="text-sm font-semibold text-gray-900">{{ $evidencia->incidencia->usuario->nombres ?? $evidencia->incidencia->usuario->name ?? '—' }} {{ $evidencia->incidencia->usuario->apellidos ?? '' }}</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-3">
                                <div class="flex-shrink-0 mt-0.5 w-8 h-8 flex items-center justify-center rounded-full bg-orange-50 text-orange-600 ring-1 ring-orange-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-500 mb-0.5">Domicilio</p>
                                    <p class="text-sm font-semibold text-gray-900 leading-tight">{{ $evidencia->incidencia->usuario->domicilio ?? '—' }}</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Columna Derecha: Descripción -->
                <div class="lg:col-span-2 border border-gray-200 rounded-xl overflow-hidden bg-white shadow-sm flex flex-col hover:shadow-md transition-shadow duration-200">
                    <div class="bg-gray-50 border-b border-gray-200 px-4 py-3 flex items-center gap-2 relative overflow-hidden">
                        <svg class="w-5 h-5 text-gray-500 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                        <h4 class="text-sm font-semibold text-gray-900 relative z-10">Descripción del incidente</h4>
                    </div>
                    <div class="p-5 flex-1 bg-gradient-to-b from-white to-gray-50/30">
                        <div class="relative h-full flex flex-col">
                            <svg class="absolute -top-1 -left-2 w-8 h-8 text-gray-200 transform -rotate-12" fill="currentColor" viewBox="0 0 32 32" aria-hidden="true">
                                <path d="M9.352 4C4.456 7.456 1 13.12 1 19.36c0 5.088 3.072 8.064 6.624 8.064 3.36 0 5.856-2.688 5.856-5.856 0-3.168-2.208-5.472-5.088-5.472-.576 0-1.344.096-1.536.192.48-3.264 3.552-7.104 6.624-9.024L9.352 4zm16.512 0c-4.8 3.456-8.256 9.12-8.256 15.36 0 5.088 3.072 8.064 6.624 8.064 3.264 0 5.856-2.688 5.856-5.856 0-3.168-2.304-5.472-5.184-5.472-.576 0-1.248.096-1.44.192.48-3.264 3.456-7.104 6.528-9.024L25.864 4z"></path>
                            </svg>
                            <div class="relative z-10 pl-8 border-l-2 border-blue-200 flex-1">
                                <p class="text-[15px] text-gray-700 leading-relaxed font-normal whitespace-pre-wrap">{{ $evidencia->incidencia->descripcion }}</p>
                            </div>
                        </div>
                    </div>
                </div>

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