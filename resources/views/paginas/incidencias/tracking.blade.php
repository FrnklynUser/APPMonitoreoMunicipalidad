@extends('layouts.app_auth')

@section('content')
@php $tiempos = $tiempos ?? []; $timelineEvents = $timelineEvents ?? []; @endphp
<div class="max-w-4xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Seguimiento de Mi Incidencia</h1>
                <p class="mt-2 text-gray-600">Nro. Registro: {{ $incidencia->codigo_incidencia }}</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Volver
                </a>
            </div>
        </div>
    </div>
    
    {{-- Cronómetro: tiempo transcurrido desde el reporte --}}
    <div class="mb-8 flex flex-wrap items-center justify-center gap-4 p-4 rounded-lg bg-blue-50 border border-blue-100 shadow-sm">
        <span class="text-sm font-medium text-gray-700">Tiempo transcurrido desde el reporte:</span>
        <span id="cronometro-incidencia" class="text-xl font-bold text-blue-800" data-fecha-registro-iso="{{ $tiempos['fecha_registro_iso'] ?? '' }}" data-fecha-cierre-iso="{{ $tiempos['fecha_cierre_iso'] ?? '' }}" data-cerrada="{{ $incidencia->fecha_cierre ? '1' : '0' }}">
            {{ $tiempos['tiempo_transcurrido_formato'] ?? '—' }}
        </span>
    </div>
    <!-- SECCIÓN 1: DATOS DEL REPORTANTE -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-6 py-5 sm:px-8 border-b border-gray-200">
            <h3 class="text-xl leading-6 font-bold text-gray-900">
                SECCIÓN 1: DATOS DEL REPORTANTE
            </h3>
            <p class="mt-2 text-sm text-gray-600">En esta sección se muestran los datos personales del ciudadano que reportó la incidencia.</p>
        </div>
        <div class="px-6 py-6 sm:p-8">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">Información del Ciudadano</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- DNI -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Número de DNI</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <input type="text" readonly value="{{ $incidencia->usuario->dni ?? '—' }}" class="block w-full pr-12 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base py-3 px-4 bg-gray-50">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Nombres -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nombres</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <input type="text" readonly value="{{ $incidencia->usuario->nombres ?? $incidencia->usuario->name ?? '—' }}" class="block w-full pr-12 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base py-3 px-4 bg-gray-50">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Apellidos -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Apellidos</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <input type="text" readonly value="{{ $incidencia->usuario->apellidos ?? '—' }}" class="block w-full pr-12 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base py-3 px-4 bg-gray-50">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Correo Electrónico</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <input type="text" readonly value="{{ $incidencia->usuario->email ?? '—' }}" class="block w-full pr-12 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base py-3 px-4 bg-gray-50">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Domicilio -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Domicilio</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <input type="text" readonly value="{{ $incidencia->usuario->domicilio ?? '—' }}" class="block w-full pr-12 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base py-3 px-4 bg-gray-50">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            @if($incidencia->usuario->domicilio)
                                <svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SECCIÓN 2: INFORMACIÓN DE LA INCIDENCIA -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-6 py-5 sm:px-8 border-b border-gray-200">
            <h3 class="text-xl leading-6 font-bold text-gray-900">
                SECCIÓN 2: INFORMACIÓN DE LA INCIDENCIA
            </h3>
            <p class="mt-2 text-sm text-gray-600">En esta sección se detalla la información específica de la incidencia reportada.</p>
        </div>
        <div class="px-6 py-6 sm:p-8">
            <div class="mb-6">
                <h4 class="text-sm font-medium text-gray-500 mb-2">Descripción del incidente</h4>
                <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                    <p class="text-base text-gray-800 leading-relaxed">{{ $incidencia->descripcion }}</p>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="text-sm font-medium text-gray-500 mb-2">Tipo de Incidencia</h4>
                    <div class="rounded-xl bg-gray-50 border border-gray-200 p-2">
                        <span class="inline-flex items-center gap-2 px-2 py-1 rounded-full text-sm font-semibold bg-blue-100 text-blue-800">
                            {{ $incidencia->tipoIncidencia->nombre ?? 'N/A' }}
                        </span>
                    </div>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500 mb-2">Fecha de Registro</h4>
                    <div class="rounded-xl bg-gray-50 border border-gray-200 p-3 grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <div class="flex items-center justify-start gap-2">
                            <p class="text-sm text-gray-500 whitespace-nowrap">Fecha:</p>
                            <p class="text-sm font-semibold text-gray-900">{{ $incidencia->fecha_registro ? $incidencia->fecha_registro->format('d/m/Y') : $incidencia->created_at->format('d/m/Y') }}</p>
                        </div>
                        <div class="flex items-center justify-start gap-2">
                            <p class="text-sm text-gray-500 whitespace-nowrap">Hora:</p>
                            <p class="text-sm font-semibold text-gray-900">{{ $incidencia->fecha_registro ? $incidencia->fecha_registro->format('h:i:s A') : $incidencia->created_at->format('h:i:s A') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SECCIÓN 3: UBICACIÓN DEL INCIDENTE -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-6 py-5 sm:px-8 border-b border-gray-200">
            <h3 class="text-xl leading-6 font-bold text-gray-900">
                SECCIÓN 3: UBICACIÓN DEL INCIDENTE
            </h3>
            <p class="mt-2 text-sm text-gray-600">Localización geográfica del incidente</p>
        </div>
        <div class="px-6 py-6 sm:p-8">
            <!-- Dirección aproximada -->
            <div class="mb-6">
                <h4 class="text-sm font-medium text-gray-500 mb-2 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <strong>Dirección Aproximada</strong>
                </h4>
                <div id="direccion-container" class="bg-blue-50 rounded-xl p-4 border border-blue-100 shadow-sm transition-all duration-300 flex items-center min-h-[60px]">
                    <p id="direccion-texto" class="text-sm text-blue-900 font-semibold flex items-center w-full">
                        <svg class="w-4 h-4 mr-2 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span>Cargando ubicación registrada...</span>
                    </p>
                </div>
            </div>

            <div class="flex items-center justify-between mb-4">
                <h4 class="text-sm font-medium text-gray-500 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <strong>Ubicación GPS</strong>
                </h4>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div>
                    <h4 class="text-sm font-medium text-gray-700"><strong>Latitud</strong></h4>
                    <div class="mt-1 relative">
                        <div class="block w-full border border-gray-300 rounded-md shadow-sm bg-gray-50 text-gray-900 text-sm py-2 px-3">
                            {{ $incidencia->latitud }}
                        </div>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-700"><strong>Longitud</strong></h4>
                    <div class="mt-1 relative">
                        <div class="block w-full border border-gray-300 rounded-md shadow-sm bg-gray-50 text-gray-900 text-sm py-2 px-3">
                            {{ $incidencia->longitud }}
                        </div>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-700"><strong>Precisión GPS</strong></h4>
                    <div class="mt-1 relative">
                        <div class="block w-full border border-gray-300 rounded-md shadow-sm bg-gray-50 text-gray-900 text-sm py-2 px-3">
                            @if($incidencia->precision_gps == 'alta')
                                Alta (1-20 mts)
                            @elseif($incidencia->precision_gps == 'media')
                                Media (21-60 mts)
                            @elseif($incidencia->precision_gps == 'baja')
                                Baja (>60 mts)
                            @else
                                {{ ucfirst($incidencia->precision_gps) }}
                            @endif
                        </div>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            @if($incidencia->precision_gps == 'alta')
                                <svg class="h-4 w-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                            @elseif($incidencia->precision_gps == 'media')
                                <svg class="h-4 w-4 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                            @else
                                <svg class="h-4 w-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Map Visualization -->
            <div>
                <h4 class="text-sm font-medium text-gray-500 mb-3">Visualización en Mapa</h4>
                <div id="map" style="height: 400px; width: 100%; border-radius: 0.75rem; border: 1px solid #e5e7eb; z-index: 1;" data-lat="{{ $incidencia->latitud }}" data-lng="{{ $incidencia->longitud }}" data-codigo="{{ $incidencia->codigo_incidencia }}" data-tipo="{{ $incidencia->tipoIncidencia->nombre ?? 'N/A' }}" data-estado="{{ $incidencia->estado }}" data-precision="{{ $incidencia->precision_gps }}"></div>
            </div>
        </div>
    </div>

    <!-- SECCIÓN 4: EVIDENCIA DIGITAL -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-6 py-5 sm:px-8 border-b border-gray-200">
            <h3 class="text-xl leading-6 font-bold text-gray-900">
                SECCIÓN 4: EVIDENCIA DIGITAL
            </h3>
            <p class="mt-2 text-sm text-gray-600">Evidencias digitales de la incidencia</p>
        </div>
        <div class="px-6 py-6 sm:p-8">
            @if($incidencia->evidencias->count() > 0)
                <div class="space-y-12">
                    @foreach($incidencia->evidencias as $evidencia)
                    <div class="mb-8 last:mb-0 pb-8 last:pb-0 border-b border-gray-100 last:border-0">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- INCIDENTE -->
                            <div>
                                <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Incidente</h4>
                                <p class="mt-1 text-sm font-semibold text-gray-900 bg-gray-50 p-2 rounded border border-gray-100">{{ $incidencia->codigo_incidencia ?? 'INC-' . str_pad($incidencia->id, 6, '0', STR_PAD_LEFT) }}</p>
                            </div>
                            
                            <!-- FORMATO DEL SUSTENTO -->
                            <div>
                                <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Formato del Sustento</h4>
                                <p class="mt-1 text-sm font-semibold text-gray-900 bg-gray-50 p-2 rounded border border-gray-100">
                                    {{ $evidencia->tipo == 'foto' ? 'Registro Fotográfico' : ($evidencia->tipo == 'video' ? 'Evidencia Videográfica' : ucfirst($evidencia->tipo)) }}
                                </p>
                            </div>
                            
                            @php
                                $descripcionEvidencia = trim($evidencia->descripcion ?? '');
                                $esDescripcionGenerica = preg_match('/^(Foto|Video) de evidencia #\d+$/i', $descripcionEvidencia);
                            @endphp
                            @if($descripcionEvidencia && ! $esDescripcionGenerica)
                                <div class="md:col-span-2">
                                    <div class="bg-blue-50/50 p-4 rounded-lg border border-blue-100">
                                        <p class="text-sm text-gray-700 leading-relaxed">{{ $descripcionEvidencia }}</p>
                                    </div>
                                </div>
                            @endif
                            
                            <!-- CONTENIDO MULTIMEDIA -->
                            <div class="md:col-span-3">
                                <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide mb-3 mt-2">Contenido Multimedia</h4>
                                <div class="bg-gray-50 rounded-lg border border-gray-200 p-4 flex justify-center">
                                    @if($evidencia->ruta_archivo)
                                        @if($evidencia->tipo == 'foto')
                                            <img src="{{ asset('storage/' . $evidencia->ruta_archivo) }}" alt="{{ $evidencia->descripcion }}" class="max-h-96 rounded-lg shadow-sm border border-gray-200 object-contain">
                                        @elseif($evidencia->tipo == 'video')
                                            <video src="{{ asset('storage/' . $evidencia->ruta_archivo) }}" class="max-h-96 w-full rounded-lg shadow-sm" preload="metadata" controls></video>
                                        @else
                                            <div class="text-center py-4">
                                                <svg class="h-12 w-12 text-gray-400 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                                <p class="text-gray-500 font-medium">Documento o archivo adjunto</p>
                                            </div>
                                        @endif
                                    @else
                                        <div class="text-center py-12">
                                            <svg class="h-12 w-12 text-gray-400 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                            <p class="text-gray-500 font-medium">No se registró archivo de evidencia.</p>
                                        </div>
                                    @endif
                                </div>

                                @if($evidencia->ruta_archivo)
                                    <div class="mt-3">
                                        <a href="{{ asset('storage/' . $evidencia->ruta_archivo) }}" download class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-900">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                            </svg>
                                            Descargar
                                        </a>
                                    </div>
                                @endif

                                @php
                                    $user = auth()->user();
                                    $puedeSubirComoCiudadano = $user && $user->rol === 'ciudadano' && $incidencia->usuario_id === $user->id && !$evidencia->ruta_archivo;
                                @endphp

                                @if($puedeSubirComoCiudadano || auth()->user()->can('update', $evidencia))
                                    @if(!$evidencia->ruta_archivo)
                                        <div class="mt-4 rounded-xl border border-dashed border-gray-200 bg-white p-4">
                                            <p class="text-sm font-semibold text-gray-700 mb-3">Subir evidencia faltante</p>
                                            <form action="{{ route('serenazgo.evidencias.update', $evidencia->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="incidencia_id" value="{{ $evidencia->incidencia_id }}">
                                                <input type="hidden" name="tipo" value="{{ $evidencia->tipo }}">
                                                <input type="hidden" name="descripcion" value="{{ $evidencia->descripcion }}">

                                                <div>
                                                    <label for="archivo_{{ $evidencia->id }}" class="block text-sm font-medium text-gray-700">Archivo de evidencia</label>
                                                    <input type="file" id="archivo_{{ $evidencia->id }}" name="archivo" accept="image/*,video/*,application/pdf" class="mt-2 block w-full text-sm text-gray-700 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" required>
                                                    @error('archivo')
                                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                                    @enderror
                                                </div>

                                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                    Subir archivo faltante
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                @if(auth()->check() && auth()->user()->rol === 'ciudadano' && auth()->id() === $incidencia->usuario_id)
                    <div class="rounded-2xl border border-dashed border-gray-200 bg-white p-6 space-y-6">
                        <div class="text-center">
                            <div class="bg-gray-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="h-10 w-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                            </div>
                            <h4 class="text-lg font-medium text-gray-900">Completa tu evidencia</h4>
                            <p class="mt-1 text-sm text-gray-500">Esta incidencia no tiene evidencia registrada. Puedes subir una foto o video para completar el reporte.</p>
                        </div>

                        <form action="{{ route('ciudadano.incidencias.evidencias.store', $incidencia->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                            @csrf
                            <div>
                                <label for="tipo_ciudadano" class="block text-sm font-medium text-gray-700">Tipo de evidencia</label>
                                <select id="tipo_ciudadano" name="tipo" class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                    <option value="foto">Foto</option>
                                    <option value="video">Video</option>
                                </select>
                                @error('tipo')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="archivo_ciudadano" class="block text-sm font-medium text-gray-700">Archivo de evidencia</label>
                                <input id="archivo_ciudadano" name="archivo" type="file" accept="image/*,video/*" class="mt-2 block w-full text-sm text-gray-700 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" required>
                                @error('archivo')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit" class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                Subir evidencia
                            </button>
                        </form>
                    </div>
                @else
                    <div class="text-center py-16 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200">
                        <div class="bg-gray-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="h-10 w-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h4 class="text-lg font-medium text-gray-900">Sin evidencias registradas</h4>
                        <p class="mt-1 text-sm text-gray-500">No se adjuntaron archivos multimedia en el reporte original.</p>
                    </div>
                @endif
            @endif
        </div>
    </div>

    <!-- Media Modal -->
    <div id="mediaModal" class="fixed inset-0 z-[100] hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-900/90 backdrop-blur-sm transition-opacity" aria-hidden="true" onclick="closeMediaModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-5xl sm:w-full border border-gray-200">
                <div class="bg-white">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2" id="modal-title">
                            <svg class="w-5 h-5 text-blue-600 inline-block mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            Vista previa de evidencia
                        </h3>
                        <button onclick="closeMediaModal()" class="text-gray-400 hover:text-gray-600 hover:bg-gray-200 p-1.5 rounded-full transition-colors focus:outline-none">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <div class="p-6">
                        <div class="mb-4 bg-blue-50/50 rounded-xl border border-blue-100 p-4">
                            <h4 class="text-[14px] font-bold text-blue-900 mb-1">Descripción de la evidencia</h4>
                            <p id="modalDescription" class="text-[15px] text-blue-900 leading-relaxed"></p>
                        </div>

                        <div id="modalContent" class="w-full flex justify-center bg-gray-50 rounded-xl overflow-hidden min-h-[300px] items-center border border-gray-200 shadow-inner group transition-all">
                            <!-- Content will be inserted here -->
                        </div>
                    </div>
                </div>
                <!-- Acción Inferior -->
                <div class="bg-gray-50 px-6 py-4 flex flex-col sm:flex-row-reverse gap-3 border-t border-gray-100">
                    <a id="modalDownload" href="#" target="_blank" class="inline-flex justify-center items-center px-6 py-2.5 border border-transparent text-sm font-bold rounded-xl shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        Descargar Archivo Original
                    </a>
                    <button type="button" onclick="closeMediaModal()" class="inline-flex justify-center items-center px-6 py-2.5 border border-gray-300 text-sm font-bold rounded-xl text-gray-700 bg-white hover:bg-gray-50 focus:outline-none hover:text-gray-900 transition-all">
                        Cerrar Vista Previa
                    </button>
                </div>
            </div>
        </div>
    </div>

     <script>
        // Media Modal functions
        function openMediaModal(src, type, description) {
            const modal = document.getElementById('mediaModal');
            const content = document.getElementById('modalContent');
            const title = document.getElementById('modal-title');
            const desc = document.getElementById('modalDescription');
            const download = document.getElementById('modalDownload');
            
            download.href = src;
            desc.textContent = description || 'Sin descripción adicional';
            
            if (type === 'foto') {
                title.textContent = 'Vista previa de imagen';
                content.innerHTML = `<img src="${src}" alt="Evidencia" class="max-w-full max-h-[60vh] object-contain shadow-sm">`;
            } else if (type === 'video') {
                title.textContent = 'Reproducción de video';
                content.innerHTML = `<video src="${src}" controls autoplay class="max-w-full max-h-[60vh] rounded-lg shadow-sm"><p class="text-red-600">Tu navegador no soporta la reproducción de este video.</p></video>`;
            } else {
                title.textContent = 'Archivo adjunto';
                content.innerHTML = `<div class="text-center py-12"><svg class="h-20 w-20 text-gray-400 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg><p class="text-gray-600">Este tipo de archivo no tiene vista previa disponible</p></div>`;
            }
            
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden'; // Prevent scrolling
        }
        
        function closeMediaModal() {
            document.getElementById('mediaModal').classList.add('hidden');
            document.getElementById('modalContent').innerHTML = '';
            document.body.style.overflow = ''; // Restore scrolling
        }
        
        // Close modal on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeMediaModal();
        });

        document.addEventListener('DOMContentLoaded', function() {
            // Cronómetro dinámico (ciudadano)
            const cronoEl = document.getElementById('cronometro-incidencia');
            if (cronoEl) {
                const iso = cronoEl.getAttribute('data-fecha-registro-iso');
                const dataCierre = cronoEl.getAttribute('data-fecha-cierre-iso');
                const cerrada = cronoEl.getAttribute('data-cerrada') === '1';
                function formatDuracion(minutos) {
                    var d = Math.floor(minutos / 1440), h = Math.floor((minutos % 1440) / 60), m = minutos % 60;
                    var partes = [];
                    if (d > 0) partes.push(d + ' ' + (d === 1 ? 'día' : 'días'));
                    if (h > 0) partes.push(h + ' ' + (h === 1 ? 'hora' : 'horas'));
                    partes.push(m + ' ' + (m === 1 ? 'minuto' : 'minutos'));
                    if (partes.length === 1) return partes[0];
                    if (partes.length === 2) return partes[0] + ' y ' + partes[1];
                    return partes[0] + ', ' + partes[1] + ' y ' + partes[2];
                }
                function actualizarCronometro() {
                    if (!iso) return;
                    var inicio = new Date(iso);
                    var fin = cerrada && dataCierre ? new Date(dataCierre) : new Date();
                    var diffMs = fin - inicio;
                    var minutos = Math.max(0, Math.floor(diffMs / 60000));
                    cronoEl.textContent = formatDuracion(minutos);
                }
                if (iso) {
                    actualizarCronometro();
                    if (!cerrada) {
                        setInterval(actualizarCronometro, 60000);
                    }
                }
            }

            const mapElement = document.getElementById('map');
            if (!mapElement) return;
            
            const lat = parseFloat(mapElement.getAttribute('data-lat'));
            const lng = parseFloat(mapElement.getAttribute('data-lng'));
            const codigo = mapElement.getAttribute('data-codigo');
            const tipo = mapElement.getAttribute('data-tipo');
            const estado = mapElement.getAttribute('data-estado');
            const precision = mapElement.getAttribute('data-precision');
            
            // Verificar que las coordenadas sean válidas
            if (isNaN(lat) || isNaN(lng)) {
                console.error('Coordenadas inválidas:', lat, lng);
                mapElement.innerHTML = '<div class="flex items-center justify-center h-full bg-gray-100 text-gray-500 p-4 text-center">No hay coordenadas GPS válidas para mostrar en el mapa</div>';
                return;
            }
            
            console.log('Inicializando mapa con coordenadas:', lat, lng);
            
            // Verificar que Leaflet esté disponible
            if (typeof L === 'undefined') {
                console.error('Leaflet no está disponible');
                mapElement.innerHTML = '<div class="flex items-center justify-center h-full bg-red-100 text-red-600 p-4 text-center">Error: Leaflet no se pudo cargar. Verifica la conexión a internet.</div>';
                return;
            }
            
            // Geocodificación inversa - obtener dirección desde coordenadas
            const direccionElement = document.getElementById('direccion-texto');
            const direccionContainer = document.getElementById('direccion-container');
            
            if (direccionElement) {
                if (isNaN(lat) || isNaN(lng)) {
                    direccionElement.innerHTML = `
                        <svg class="w-4 h-4 mr-2 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        <span>Coordenadas no disponibles para esta incidencia.</span>
                    `;
                    direccionContainer.className = 'bg-rose-50 rounded-xl p-4 border border-rose-100 shadow-sm transition-all flex items-center';
                } else {
                    const coordenadasTexto = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
                    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`, {
                        headers: {
                            'Accept-Language': 'es'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data && data.display_name) {
                            let direccion = data.display_name;
                            direccion = direccion.replace(/,\s*\d{5,}\s*,/g, ',');
                            direccion = direccion.replace(/,\s*Peru/g, '');
                            
                            direccionElement.innerHTML = `
                                <svg class="w-4 h-4 mr-2 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span>${direccion}</span>
                            `;
                        } else {
                            throw new Error('No se encontró dirección');
                        }
                    })
                    .catch(error => {
                        console.error('Error obteniendo dirección:', error);
                        direccionElement.innerHTML = `
                        <svg class="w-4 h-4 mr-2 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        <span>Dirección no disponible. Coordenadas: ${coordenadasTexto}</span>
                    `;
                        direccionContainer.className = 'bg-rose-50 rounded-xl p-4 border border-rose-100 shadow-sm transition-all flex items-center';
                    });
                }
            }
            
            // Colores según tipo de incidencia
            const colorPorTipo = {
                'Robo': '#DC2626',
                'Accidente': '#F97316',
                'Vandalismo': '#7C3AED',
                'Disturbio': '#EAB308',
                'Incendio': '#EF4444',
                'Inundación': '#3B82F6',
                'Default': '#6B7280'
            };
            
            const colorMarcador = colorPorTipo[tipo] || colorPorTipo['Default'];
            
            // Radio según precisión GPS
            const radioPrecision = { 'alta': 20, 'media': 50, 'baja': 100 };
            
            // Initialize map
            try {
                const map = L.map('map').setView([lat, lng], 16);
                
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors',
                    maxZoom: 19,
                }).addTo(map);
                
                console.log('Mapa inicializado correctamente');
            
            // Icono personalizado
            const createCustomIcon = (color) => {
                return L.divIcon({
                    className: 'custom-marker',
                    html: `<div style="width: 36px; height: 36px; background: ${color}; border: 3px solid white; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); box-shadow: 0 4px 12px rgba(0,0,0,0.3); display: flex; align-items: center; justify-content: center;"><svg style="width: 18px; height: 18px; transform: rotate(45deg); fill: white;" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg></div>`,
                    iconSize: [36, 36],
                    iconAnchor: [18, 36],
                    popupAnchor: [0, -36]
                });
            };
            
            // Círculo de precisión
            const precisionRadio = radioPrecision[precision] || 50;
            L.circle([lat, lng], {
                color: colorMarcador,
                fillColor: colorMarcador,
                fillOpacity: 0.1,
                weight: 2,
                radius: precisionRadio,
                dashArray: '5, 10'
            }).addTo(map);
            
            // Marcador
            const marker = L.marker([lat, lng], { icon: createCustomIcon(colorMarcador) }).addTo(map);
            
            // Estado badge
            const estadoLabels = {
                'pendiente': 'En Evaluación',
                'asignado': 'Asignado',
                'en_proceso': 'En Proceso',
                'atendido': 'Atendido',
                'cerrado': 'Resuelto'
            };
            
            const precisionInfo = {
                'alta': { text: 'Alta precisión', color: '#10B981' },
                'media': { text: 'Precisión media', color: '#F59E0B' },
                'baja': { text: 'Baja precisión', color: '#EF4444' }
            };
            const prec = precisionInfo[precision] || { text: precision, color: '#6B7280' };
            
            // Popup
            marker.bindPopup(`
                <div style="font-family: system-ui, sans-serif; min-width: 200px; padding: 4px;">
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 2px solid ${colorMarcador};">
                        <div style="width: 10px; height: 10px; background: ${colorMarcador}; border-radius: 50%;"></div>
                        <h3 style="margin: 0; font-size: 15px; font-weight: 700; color: #111827;">${tipo}</h3>
                    </div>
                    <div style="margin-bottom: 6px;">
                        <span style="color: #6B7280; font-size: 11px; font-weight: 600;">CÓDIGO</span>
                        <p style="margin: 2px 0 0 0; font-size: 13px; font-weight: 600; color: #374151;">${codigo}</p>
                    </div>
                    <div style="margin-bottom: 6px;">
                        <span style="color: #6B7280; font-size: 11px; font-weight: 600;">ESTADO</span>
                        <p style="margin: 2px 0 0 0; font-size: 13px; color: #374151;">${estadoLabels[estado] || estado}</p>
                    </div>
                    <div>
                        <span style="color: #6B7280; font-size: 11px; font-weight: 600;">GPS</span>
                        <p style="margin: 2px 0 0 0; font-size: 12px; color: ${prec.color}; font-weight: 600;">${prec.text} (~${precisionRadio}m)</p>
                    </div>
                </div>
            `).openPopup();
        } catch (error) {
            console.error('Error al inicializar el mapa:', error);
            mapElement.innerHTML = '<div class="flex items-center justify-center h-full bg-red-100 text-red-600 p-4 text-center">Error al cargar el mapa. Por favor, recargue la página.</div>';
        }
    });
    </script>

    @endsection