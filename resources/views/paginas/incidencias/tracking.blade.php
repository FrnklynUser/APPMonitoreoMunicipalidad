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
    <div class="mb-8 flex flex-wrap items-center gap-4 p-5 rounded-2xl bg-blue-50 border border-blue-100 shadow-sm">
        <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-100">
            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <div>
            <p class="text-sm font-medium text-blue-600">Tiempo transcurrido desde el reporte</p>
            <span id="cronometro-incidencia" class="text-2xl font-bold text-blue-900" data-fecha-registro-iso="{{ $tiempos['fecha_registro_iso'] ?? '' }}" data-fecha-cierre-iso="{{ $tiempos['fecha_cierre_iso'] ?? '' }}" data-cerrada="{{ $incidencia->fecha_cierre ? '1' : '0' }}">
                {{ $tiempos['tiempo_transcurrido_formato'] ?? '—' }}
            </span>
        </div>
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
                    <h4 class="text-sm font-medium text-gray-500">Tipo de Incidencia</h4>
                    <p class="mt-1">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-blue-100 text-blue-800">
                            {{ $incidencia->tipoIncidencia->nombre ?? 'N/A' }}
                        </span>
                    </p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Fecha de Registro</h4>
                    <p class="mt-1 text-base text-gray-900">{{ $incidencia->fecha_registro ? $incidencia->fecha_registro->format('d/m/Y h:i:s A') : $incidencia->created_at->format('d/m/Y h:i:s A') }}</p>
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
            <p class="text-sm text-gray-500">Evidencias digitales de la incidencia</p>
        </div>
        <div class="px-6 py-6 sm:p-8">
            @if($incidencia->evidencias->count() > 0)
                <div class="space-y-10 max-w-4xl mx-auto">
                    @foreach($incidencia->evidencias as $evidencia)
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden hover:shadow-md transition-all duration-300 cursor-pointer group" onclick="openMediaModal('{{ asset('storage/' . $evidencia->ruta_archivo) }}', '{{ $evidencia->tipo }}', '{{ $evidencia->descripcion }}')">
                        
                        <!-- Contenido Multimedia (Arriba) -->
                        <div class="bg-gray-50 py-6 sm:py-8 flex justify-center relative border-b border-gray-100 min-h-[250px]">
                            @if($evidencia->tipo == 'foto')
                                <div class="absolute top-4 right-4 bg-white/90 px-3 py-1.5 rounded-full shadow-sm text-[10px] font-bold text-gray-600 flex items-center gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity z-10 border border-gray-200">
                                    <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                                    AMPLIAR IMAGEN
                                </div>
                                <img src="{{ asset('storage/' . $evidencia->ruta_archivo) }}" alt="{{ $evidencia->descripcion }}" class="max-w-full h-auto max-h-[450px] object-contain transition-transform duration-500 shadow-sm rounded-xl border border-gray-200/50 group-hover:brightness-95">
                            @elseif($evidencia->tipo == 'video')
                                <div class="relative w-full max-w-3xl aspect-video bg-black flex items-center justify-center rounded-xl shadow-md overflow-hidden mx-6 sm:mx-10 border border-gray-900/20">
                                    <video src="{{ asset('storage/' . $evidencia->ruta_archivo) }}" class="w-full h-full object-contain" preload="metadata"></video>
                                    <div class="absolute inset-0 flex items-center justify-center bg-black/20 group-hover:bg-black/40 transition-all">
                                        <div class="bg-white/95 rounded-full p-5 shadow-xl transform group-hover:scale-110 transition-transform">
                                            <svg class="h-10 w-10 text-blue-600 ml-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                        </div>
                                    </div>
                                </div>
                            @elseif($evidencia->tipo == 'audio')
                                <div class="w-full max-w-lg p-8 mx-6 sm:mx-10 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl flex flex-col items-center gap-4 border border-blue-100 shadow-sm">
                                    <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-md text-blue-500">
                                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" /></svg>
                                    </div>
                                    <audio src="{{ asset('storage/' . $evidencia->ruta_archivo) }}" controls class="w-full"></audio>
                                </div>
                            @endif
                        </div>

                        <!-- Metadatos y Descripción (Abajo) -->
                        <div class="px-6 py-6 bg-white mt-auto">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-4 pb-4 border-b border-gray-100 gap-3">
                                <span class="inline-flex w-fit items-center px-3 py-1.5 rounded-lg text-xs font-bold tracking-wide {{ $evidencia->tipo == 'foto' ? 'bg-blue-100 text-blue-800' : ($evidencia->tipo == 'video' ? 'bg-purple-100 text-purple-800' : 'bg-amber-100 text-amber-800') }}">
                                    @if($evidencia->tipo == 'foto')
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    @elseif($evidencia->tipo == 'video')
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                    @else
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"></path></svg>
                                    @endif
                                    {{ $evidencia->tipo == 'foto' ? 'Registro Fotográfico' : ($evidencia->tipo == 'video' ? 'Evidencia Videográfica' : 'Grabación de Audio') }}
                                </span>
                                <div class="flex w-fit items-center text-sm text-gray-500 font-medium">
                                    <svg class="w-4 h-4 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    {{ $evidencia->created_at->format('d/m/Y h:i A') }}
                                </div>
                            </div>
                            
                            <div class="flex-1 mt-2">
                                <h4 class="text-sm font-bold text-gray-900 mb-2">Descripción de la evidencia</h4>
                                <p class="text-[15px] font-normal text-gray-600 leading-relaxed">
                                    {{ $evidencia->descripcion ?: 'Sin descripción registrada' }}
                                </p>
                            </div>
                        </div>
                    </div>
                    @endforeach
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

    <!-- Leaflet CSS and JS for maps -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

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
            
            // Geocodificación inversa - obtener dirección desde coordenadas
            const direccionElement = document.getElementById('direccion-texto');
            const direccionContainer = document.getElementById('direccion-container');
            
            if (direccionElement && !isNaN(lat) && !isNaN(lng)) {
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
                    <span>No se pudo obtener la dirección exacta, pero las coordenadas han sido registradas.</span>
                `;
                direccionContainer.className = 'bg-rose-50 rounded-xl p-4 border border-rose-100 shadow-sm transition-all flex items-center';
                });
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
            const map = L.map('map').setView([lat, lng], 16);
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors',
                maxZoom: 19,
            }).addTo(map);
            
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
        });
    </script>

@endsection