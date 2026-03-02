@extends('layouts.app_auth')

@section('content')
@php $tiempos = $tiempos ?? []; $timelineEvents = $timelineEvents ?? []; @endphp
<div class="max-w-4xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Detalle del Incidente</h1>
                <p class="mt-2 text-gray-600">Código: {{ $incidencia->codigo_incidencia }}</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ auth()->user()->rol === 'control_municipal' ? route('control-municipal.incidencias.index') : (auth()->user()->rol === 'ciudadano' ? route('ciudadano.incidencias.index') : (auth()->user()->rol === 'serenazgo' ? route('serenazgo.incidencias.index') : route('dashboard'))) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Volver
                </a>
            </div>
        </div>
    </div>

    <!-- SECCIÓN 1: DETALLES DEL INCIDENTE -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-4 py-4 sm:px-6 border-b border-gray-200 bg-gray-50/50 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">SECCIÓN 1: DETALLES DEL INCIDENTE</h3>
                <p class="mt-1 text-sm text-gray-500">Información básica y estado del reporte</p>
            </div>
            @if($incidencia->estado == 'pendiente')
                <span class="px-3 py-1.5 inline-flex text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">Pendiente</span>
            @elseif($incidencia->estado == 'asignado')
                <span class="px-3 py-1.5 inline-flex text-sm font-semibold rounded-full bg-blue-100 text-blue-800">Asignado</span>
            @elseif($incidencia->estado == 'en_proceso')
                <span class="px-3 py-1.5 inline-flex text-sm font-semibold rounded-full bg-purple-100 text-purple-800">En Proceso</span>
            @elseif($incidencia->estado == 'atendido')
                <span class="px-3 py-1.5 inline-flex text-sm font-semibold rounded-full bg-green-100 text-green-800">Atendido</span>
            @elseif($incidencia->estado == 'no_procede')
                <span class="px-3 py-1.5 inline-flex text-sm font-semibold rounded-full bg-red-100 text-red-800">No Procede</span>
            @elseif($incidencia->estado == 'cerrado')
                <span class="px-3 py-1.5 inline-flex text-sm font-semibold rounded-full bg-gray-100 text-gray-800">Cerrado</span>
            @else
                <span class="px-3 py-1.5 inline-flex text-sm font-semibold rounded-full bg-gray-100 text-gray-800">{{ ucfirst($incidencia->estado) }}</span>
            @endif
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
                <!-- Código -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-4 border border-blue-200">
                    <div class="flex items-center mb-2">
                        <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                        </svg>
                        <p class="text-xs font-semibold text-blue-700 uppercase tracking-wide">Código</p>
                    </div>
                    <p class="text-base font-medium text-blue-900">{{ $incidencia->codigo_incidencia }}</p>
                </div>

                <!-- Fecha y hora -->
                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-4 border border-green-200">
                    <div class="flex items-center mb-2">
                        <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-xs font-semibold text-green-700 uppercase tracking-wide">Fecha y hora</p>
                    </div>
                    <p class="text-base font-medium text-green-900">{{ $incidencia->fecha_registro ? $incidencia->fecha_registro->format('d/m/Y H:i') : '—' }}</p>
                </div>

                <!-- Tiempo empleado -->
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-4 border border-purple-200">
                    <div class="flex items-center mb-2">
                        <svg class="w-5 h-5 text-purple-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        <p class="text-xs font-semibold text-purple-700 uppercase tracking-wide">Tiempo empleado</p>
                    </div>
                    <p class="text-base font-medium text-purple-900">{{ $tiempos['tiempo_empleado'] ?? '—' }}</p>
                </div>

                <!-- Tipo -->
                <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-lg p-4 border border-orange-200">
                    <div class="flex items-center mb-2">
                        <svg class="w-5 h-5 text-orange-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-xs font-semibold text-orange-700 uppercase tracking-wide">Tipo</p>
                    </div>
                    <div class="mt-1">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-base font-medium bg-orange-100 text-orange-800">
                            {{ $incidencia->tipoIncidencia->nombre ?? 'No registrado' }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-gray-100">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-2">Descripción del incidente</p>
                <p class="text-gray-700 leading-relaxed">{{ $incidencia->descripcion }}</p>
            </div>
        </div>
    </div>

    <!-- SECCIÓN 2: INFORMACIÓN DEL INCIDENTE -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">SECCIÓN 2: INFORMACIÓN DEL INCIDENTE</h3>
            <p class="mt-1 text-sm text-gray-500">Datos del ciudadano reportante</p>
        </div>
        <div class="px-4 py-5 sm:p-6">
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

    <!-- SECCIÓN 3: ESTADO DE SEGUIMIENTO -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">SECCIÓN 3: ESTADO DE SEGUIMIENTO</h3>
            <p class="mt-1 text-sm text-gray-500">Avance y fechas clave del reporte</p>
        </div>
        <div class="px-4 py-5 sm:p-6">
            {{-- Cronómetro: tiempo transcurrido desde el reporte --}}
            <div class="mb-6 flex flex-wrap items-center gap-4 p-4 rounded-lg bg-blue-50 border border-blue-100">
                <span class="text-sm font-medium text-gray-700">Tiempo transcurrido desde el reporte:</span>
                <span id="cronometro-incidencia" class="text-xl font-bold text-blue-800" data-fecha-registro-iso="{{ $tiempos['fecha_registro_iso'] ?? '' }}" data-cerrada="{{ $incidencia->fecha_cierre ? '1' : '0' }}">
                    {{ $tiempos['tiempo_transcurrido_formato'] ?? '—' }}
                </span>
                <span class="text-xs text-gray-500">(zona horaria Perú)</span>
            </div>

            {{-- Métricas por rol --}}
            @if(auth()->user()->rol === 'control_municipal')
                <div class="mb-6 grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                    <div class="p-3 rounded-lg bg-gray-50 border border-gray-100">
                        <p class="text-gray-500">Tiempo de revisión / derivación</p>
                        <p class="font-semibold text-gray-900">{{ $tiempos['tiempo_revision_control'] ?? '—' }}</p>
                    </div>
                    <div class="p-3 rounded-lg bg-gray-50 border border-gray-100">
                        <p class="text-gray-500">Tiempo total hasta cierre</p>
                        <p class="font-semibold text-gray-900">{{ $tiempos['tiempo_total_resolucion'] ?? '—' }}</p>
                    </div>
                </div>
            @elseif(auth()->user()->rol === 'serenazgo')
                <div class="mb-6 grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                    <div class="p-3 rounded-lg bg-gray-50 border border-gray-100">
                        <p class="text-gray-500">Tiempo hasta inicio de intervención</p>
                        <p class="font-semibold text-gray-900">{{ $tiempos['tiempo_hasta_inicio_intervencion'] ?? '—' }}</p>
                    </div>
                    <div class="p-3 rounded-lg bg-gray-50 border border-gray-100">
                        <p class="text-gray-500">Tiempo total de resolución</p>
                        <p class="font-semibold text-gray-900">{{ $tiempos['tiempo_total_resolucion'] ?? '—' }}</p>
                    </div>
                </div>
            @endif

            {{-- Línea de tiempo detallada --}}
            @if(count($timelineEvents ?? []) > 0)
            <div class="mb-8">
                <h4 class="text-sm font-semibold text-gray-900 mb-3">Línea de tiempo del proceso</h4>
                <ul class="space-y-0">
                    @foreach($timelineEvents as $event)
                    <li class="flex gap-4 py-3 border-b border-gray-100 last:border-0">
                        <div class="flex-shrink-0 w-8 h-8 rounded-full bg-green-100 flex items-center justify-center">
                            <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-gray-900">{{ $event['label'] }}</p>
                            <p class="text-sm text-gray-500">{{ $event['fecha'] }}</p>
                            @if(!empty($event['duracion_anterior']))
                                <p class="text-xs text-gray-400 mt-0.5">Duración desde paso anterior: {{ $event['duracion_anterior'] }}</p>
                            @endif
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- Timeline visual (pasos) --}}
            <div class="relative">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
                    @php
                        $paso1 = true;
                        $paso2 = $incidencia->asignaciones->isNotEmpty();
                        $paso3 = in_array($incidencia->estado, ['en_proceso', 'atendido', 'cerrado']);
                        $paso4 = in_array($incidencia->estado, ['atendido', 'cerrado']);
                    @endphp
                    <div class="text-center">
                        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full {{ $paso1 ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-400' }}">
                            @if($paso1)
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            @else
                                <span class="text-sm font-bold">1</span>
                            @endif
                        </div>
                        <p class="mt-2 text-xs font-medium text-gray-500 uppercase">Registro</p>
                        <p class="text-sm font-medium text-gray-900">{{ $incidencia->fecha_registro ? $incidencia->fecha_registro->format('d/m/Y H:i') : '—' }}</p>
                    </div>
                    <div class="text-center">
                        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full {{ $paso2 ? 'bg-green-100 text-green-700' : ($paso1 ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-400') }}">
                            @if($paso2)
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            @else
                                <span class="text-sm font-bold">2</span>
                            @endif
                        </div>
                        <p class="mt-2 text-xs font-medium text-gray-500 uppercase">Asignación</p>
                        <p class="text-sm font-medium text-gray-900">
                            @if($incidencia->asignaciones->first())
                                {{ $incidencia->asignaciones->first()->fecha_asignacion->format('d/m/Y H:i') }}
                            @else
                                Pendiente
                            @endif
                        </p>
                    </div>
                    <div class="text-center">
                        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full {{ $paso3 ? 'bg-green-100 text-green-700' : ($paso2 ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-400') }}">
                            @if($paso3)
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            @else
                                <span class="text-sm font-bold">3</span>
                            @endif
                        </div>
                        <p class="mt-2 text-xs font-medium text-gray-500 uppercase">En proceso</p>
                        <p class="text-sm text-gray-600">En atención</p>
                    </div>
                    <div class="text-center">
                        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full {{ $paso4 ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-400' }}">
                            @if($paso4)
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            @else
                                <span class="text-sm font-bold">4</span>
                            @endif
                        </div>
                        <p class="mt-2 text-xs font-medium text-gray-500 uppercase">Resolución</p>
                        <p class="text-sm text-gray-600">{{ $paso4 ? 'Completado' : 'Pendiente' }}</p>
                    </div>
                </div>

                {{-- Resumen: tiempo de respuesta y estado actual --}}
                <div class="flex flex-wrap gap-6 py-4 px-4 rounded-lg bg-gray-50 border border-gray-100">
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase">Tiempo de respuesta</p>
                        <p class="mt-0.5 text-base font-semibold text-gray-900">
                            @if($incidencia->asignaciones->first())
                                @php
                                    $registro = $incidencia->fecha_registro;
                                    $asignacion = $incidencia->asignaciones->first()->fecha_asignacion;
                                    $diff = $registro->diff($asignacion);
                                    $hours = $diff->h + ($diff->days * 24);
                                @endphp
                                {{ $hours }}h {{ $diff->i }}m
                            @else
                                —
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase">Estado actual</p>
                        <p class="mt-0.5">
                            @if($incidencia->estado == 'pendiente')
                                <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">Pendiente</span>
                            @elseif($incidencia->estado == 'asignado')
                                <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full bg-blue-100 text-blue-800">Asignado</span>
                            @elseif($incidencia->estado == 'en_proceso')
                                <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full bg-purple-100 text-purple-800">En Proceso</span>
                            @elseif($incidencia->estado == 'atendido')
                                <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full bg-green-100 text-green-800">Atendido</span>
                            @elseif($incidencia->estado == 'no_procede')
                                <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full bg-red-100 text-red-800">No Procede</span>
                            @elseif($incidencia->estado == 'cerrado')
                                <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full bg-gray-100 text-gray-800">Cerrado</span>
                            @else
                                <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full bg-gray-100 text-gray-800">{{ ucfirst($incidencia->estado) }}</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            @if($incidencia->asignaciones->count() > 0)
            <div class="mt-8 pt-6 border-t border-gray-200">
                <h4 class="text-sm font-semibold text-gray-900 mb-4">Historial de asignaciones</h4>
                <ul class="space-y-0">
                    @foreach($incidencia->asignaciones->sortBy('fecha_asignacion') as $asignacion)
                    <li class="flex gap-4 pb-4 last:pb-0">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-gray-900">{{ $asignacion->unidad->nombre ?? 'Unidad no especificada' }}</p>
                            <p class="text-sm text-gray-500 mt-0.5">
                                {{ $asignacion->fecha_asignacion->format('d/m/Y H:i') }}
                                · Por {{ $asignacion->usuario->name ?? $asignacion->usuario->nombres ?? 'sistema' }}
                            </p>
                            <span class="inline-block mt-2 px-2.5 py-0.5 text-xs font-medium rounded-full bg-blue-100 text-blue-800">{{ $asignacion->estado_actual }}</span>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>
    </div>

    <!-- SECCIÓN 4: UBICACIÓN GPS -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">SECCIÓN 4: UBICACIÓN GPS</h3>
            <p class="mt-1 text-sm text-gray-500">Información de ubicación del incidente reportado</p>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Latitud</h4>
                    <div class="mt-1 relative">
                        <input type="text" readonly value="{{ $incidencia->latitud }}" style="background-color: #f9fafb !important; border: 2px solid #3b82f6 !important; border-radius: 0.375rem !important; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05) !important; color: #111827 !important; padding: 0.5rem 2.5rem 0.5rem 0.75rem !important; font-size: 0.875rem !important; width: 100% !important; display: block !important; visibility: visible !important; position: relative !important; z-index: 10 !important;" class="text-sm py-2 px-3">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Longitud</h4>
                    <div class="mt-1 relative">
                        <input type="text" readonly value="{{ $incidencia->longitud }}" style="background-color: #f9fafb !important; border: 2px solid #3b82f6 !important; border-radius: 0.375rem !important; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05) !important; color: #111827 !important; padding: 0.5rem 2.5rem 0.5rem 0.75rem !important; font-size: 0.875rem !important; width: 100% !important; display: block !important; visibility: visible !important; position: relative !important; z-index: 10 !important;" class="text-sm py-2 px-3">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500 flex items-center">
                        Precisión GPS
                        @if($incidencia->precision_gps == 'alta')
                            <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800" title="Precisión < 20m - Excelente">
                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                Excelente
                            </span>
                        @elseif($incidencia->precision_gps == 'media')
                            <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800" title="Precisión 20-50m - Aceptable">
                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                Aceptable
                            </span>
                        @else
                            <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800" title="Precisión > 50m - Baja">
                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                                Baja
                            </span>
                        @endif
                    </h4>
                    <p class="mt-1 text-sm text-gray-900">
                        @if($incidencia->precision_gps == 'alta')
                            Alta (1-10 mts)
                        @elseif($incidencia->precision_gps == 'media')
                            Media (11-50 mts)
                        @elseif($incidencia->precision_gps == 'baja')
                            Baja (>50 mts)
                        @else
                            {{ $incidencia->precision_gps }}
                        @endif
                    </p>
                </div>
            </div>

            <!-- Dirección Aproximada -->
            <div class="mb-6">
                <h4 class="text-sm font-medium text-gray-500 mb-2 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    Dirección Aproximada
                </h4>
                <div id="direccion-container" class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                    <p id="direccion-texto" class="text-sm text-blue-900 font-medium">
                        <svg class="w-4 h-4 inline mr-2 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Obteniendo dirección...
                    </p>
                </div>
            </div>

            <!-- Map Visualization -->
            <div class="mt-6">
                <h4 class="text-sm font-medium text-gray-500 mb-3">Visualización en Mapa</h4>
                <div id="map" style="height: 300px; width: 100%; border-radius: 0.5rem; border: 1px solid #e5e7eb;" data-lat="{{ $incidencia->latitud }}" data-lng="{{ $incidencia->longitud }}" data-codigo="{{ $incidencia->codigo_incidencia }}" data-tipo="{{ $incidencia->tipoIncidencia->nombre ?? 'No registrado' }}" data-estado="{{ $incidencia->estado }}"></div>
            </div>
        </div>
    </div>

    @if(auth()->user()->rol !== 'ciudadano')
    <!-- SECCIÓN 5: ASIGNACIÓN -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">SECCIÓN 5: ASIGNACIÓN</h3>
                    <p class="mt-1 text-sm text-gray-500">Gestión de unidades asignadas al incidente</p>
                </div>
                @if(auth()->user()->rol === 'control_municipal')
                <a href="{{ route('control-municipal.asignaciones.create') }}?incidencia_id={{ $incidencia->id }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Asignar Unidad
                </a>
                @endif
            </div>
        </div>
        <div class="px-4 py-5 sm:p-6">
            @if($incidencia->asignaciones->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unidad Asignada</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Asignado Por</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha Asignación</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado Actual</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($incidencia->asignaciones as $asignacion)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $asignacion->unidad->nombre ?? 'No registrado' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $asignacion->usuario->name ?? $asignacion->usuario->nombres ?? 'No registrado' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $asignacion->fecha_asignacion->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">{{ $asignacion->estado_actual }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="text-gray-500">No hay unidades asignadas a este incidente.</p>
            @endif
        </div>
    </div>
    @endif

    <!-- SECCIÓN 6: EVIDENCIAS -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200 flex justify-between items-center">
            <div>
                <h3 class="text-lg leading-6 font-medium text-gray-900">SECCIÓN 6: EVIDENCIAS</h3>
                <p class="mt-1 text-sm text-gray-500">Archivos multimedia adjuntos al reporte</p>
            </div>
            <div class="flex items-center space-x-2">
                @if($incidencia->evidencias->count() > 0)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Evidencia Verificada
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                        Sin Evidencia
                    </span>
                @endif
            </div>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <!-- Advertencia Legal -->
            <div class="mb-6 bg-amber-50 border-l-4 border-amber-500 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-amber-700">
                            <strong>Advertencia legal:</strong> El envío de información falsa constituye falta administrativa sancionada según las ordenanzas municipales vigentes.
                        </p>
                    </div>
                </div>
            </div>

            @if($incidencia->evidencias->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach($incidencia->evidencias as $evidencia)
                    <div class="border rounded-lg overflow-hidden hover:shadow-lg transition-shadow cursor-pointer" onclick="openMediaModal('{{ asset('storage/' . $evidencia->ruta_archivo) }}', '{{ $evidencia->tipo }}', '{{ $evidencia->descripcion }}')">
                        <div class="aspect-w-16 aspect-h-12 bg-gray-100">
                            @if(in_array($evidencia->tipo, ['foto']))
                                @if($evidencia->ruta_archivo)
                                    <img src="{{ asset('storage/' . $evidencia->ruta_archivo) }}" alt="{{ $evidencia->descripcion }}" class="w-full h-48 object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="w-full h-48 flex items-center justify-center bg-gray-200 hidden">
                                        <div class="text-center">
                                            <svg class="h-12 w-12 text-gray-400 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                            </svg>
                                            <p class="text-xs text-gray-500 mt-1">Archivo no encontrado</p>
                                        </div>
                                    </div>
                                @else
                                    <div class="w-full h-48 flex items-center justify-center bg-gray-200">
                                        <svg class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                @endif
                            @elseif($evidencia->tipo == 'video')
                                @if($evidencia->ruta_archivo)
                                    <div class="relative w-full h-48 bg-black">
                                        <video src="{{ asset('storage/' . $evidencia->ruta_archivo) }}" class="w-full h-48 object-cover" preload="metadata" muted onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"></video>
                                        <div class="absolute inset-0 flex items-center justify-center bg-gray-200 hidden">
                                            <div class="text-center">
                                                <svg class="h-12 w-12 text-gray-400 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                                </svg>
                                                <p class="text-xs text-gray-500 mt-1">Video no encontrado</p>
                                            </div>
                                        </div>
                                        <div class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-30">
                                            <div class="bg-white bg-opacity-90 rounded-full p-3">
                                                <svg class="h-8 w-8 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M8 5v14l11-7z"/>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="w-full h-48 flex items-center justify-center bg-gray-200">
                                        <svg class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                @endif
                            @elseif($evidencia->tipo == 'audio')
                                <div class="w-full h-48 flex items-center justify-center bg-gradient-to-br from-purple-100 to-blue-100">
                                    <div class="text-center">
                                        <svg class="h-16 w-16 text-purple-500 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" />
                                        </svg>
                                        <p class="text-sm text-gray-600">Audio</p>
                                    </div>
                                </div>
                            @else
                                <div class="w-full h-48 flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200">
                                    <div class="text-center">
                                        <svg class="h-16 w-16 text-gray-400 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <p class="text-sm text-gray-600 capitalize">{{ $evidencia->tipo }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="p-4">
                            <div class="flex items-center justify-between">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 capitalize">
                                    {{ $evidencia->tipo }}
                                </span>
                                <span class="text-xs text-gray-500">{{ $evidencia->created_at->format('d/m/Y') }}</span>
                            </div>
                            <p class="mt-2 text-sm text-gray-900 line-clamp-2">{{ $evidencia->descripcion ?: 'Sin descripción' }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500">No hay evidencias registradas para este incidente.</p>
            @endif
        </div>
    </div>
</div>

<!-- Media Modal -->
<div id="mediaModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeMediaModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modal-title">Vista previa</h3>
                        <div id="modalContent" class="w-full">
                            <!-- Content will be inserted here -->
                        </div>
                        <p id="modalDescription" class="mt-4 text-sm text-gray-500"></p>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <a id="modalDownload" href="#" target="_blank" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                    Descargar
                </a>
                <button type="button" onclick="closeMediaModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                    Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Leaflet CSS and JS for maps -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    function openMediaModal(src, type, description) {
        const modal = document.getElementById('mediaModal');
        const content = document.getElementById('modalContent');
        const title = document.getElementById('modal-title');
        const desc = document.getElementById('modalDescription');
        const download = document.getElementById('modalDownload');
        
        // Verify file exists before showing modal
        fetch(src, { method: 'HEAD' })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Archivo no encontrado');
                }
            })
            .catch(error => {
                console.error('Error loading file:', error);
            });
        
        download.href = src;
        desc.textContent = description || 'Sin descripción';
        
        if (type === 'foto') {
            title.textContent = 'Vista previa de imagen';
            content.innerHTML = `<img src="${src}" alt="Evidencia" class="w-full max-h-96 object-contain rounded-lg" onerror="this.parentElement.innerHTML='<div class=\\'text-center py-8\\'><svg class=\\'h-16 w-16 text-red-400 mx-auto mb-4\\' fill=\\'none\\' viewBox=\\'0 0 24 24\\' stroke=\\'currentColor\\'><path stroke-linecap=\\'round\\' stroke-linejoin=\\'round\\' stroke-width=\\'2\\' d=\\'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z\\' /></svg><p class=\\'text-red-600 font-medium\\'>No se pudo cargar la imagen</p><p class=\\'text-sm text-gray-500 mt-2\\'>El archivo puede haber sido eliminado o movido</p></div>'">`;
        } else if (type === 'video') {
            title.textContent = 'Reproducir video';
            content.innerHTML = `<video src="${src}" controls autoplay class="w-full max-h-96 rounded-lg" onerror="this.parentElement.innerHTML='<div class=\\'text-center py-8\\'><svg class=\\'h-16 w-16 text-red-400 mx-auto mb-4\\' fill=\\'none\\' viewBox=\\'0 0 24 24\\' stroke=\\'currentColor\\'><path stroke-linecap=\\'round\\' stroke-linejoin=\\'round\\' stroke-width=\\'2\\' d=\\'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z\\' /></svg><p class=\\'text-red-600 font-medium\\'>No se pudo cargar el video</p><p class=\\'text-sm text-gray-500 mt-2\\'>El archivo puede haber sido eliminado o movido</p></div>'"><p class="text-red-600">Tu navegador no soporta la reproducción de este video.</p></video>`;
        } else if (type === 'audio') {
            title.textContent = 'Reproducir audio';
            content.innerHTML = `<audio src="${src}" controls class="w-full" onerror="this.parentElement.innerHTML='<div class=\\'text-center py-8\\'><svg class=\\'h-16 w-16 text-red-400 mx-auto mb-4\\' fill=\\'none\\' viewBox=\\'0 0 24 24\\' stroke=\\'currentColor\\'><path stroke-linecap=\\'round\\' stroke-linejoin=\\'round\\' stroke-width=\\'2\\' d=\\'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z\\' /></svg><p class=\\'text-red-600 font-medium\\'>No se pudo cargar el audio</p><p class=\\'text-sm text-gray-500 mt-2\\'>El archivo puede haber sido eliminado o movido</p></div>'"><p class="text-red-600">Tu navegador no soporta la reproducción de este audio.</p></audio>`;
        } else {
            title.textContent = 'Archivo';
            content.innerHTML = `<div class="text-center py-8"><svg class="h-16 w-16 text-gray-400 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg><p class="text-gray-600">Este tipo de archivo no tiene vista previa disponible</p></div>`;
        }
        
        modal.classList.remove('hidden');
    }
    
    function closeMediaModal() {
        document.getElementById('mediaModal').classList.add('hidden');
        document.getElementById('modalContent').innerHTML = '';
    }
    
    // Close modal on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeMediaModal();
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        // Cronómetro dinámico (actualización cada 60 s si la incidencia no está cerrada)
        const cronoEl = document.getElementById('cronometro-incidencia');
        if (cronoEl) {
            const iso = cronoEl.getAttribute('data-fecha-registro-iso');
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
                var fin = cerrada ? inicio : new Date();
                var diffMs = fin - inicio;
                var minutos = Math.max(0, Math.floor(diffMs / 60000));
                cronoEl.textContent = formatDuracion(minutos);
            }
            if (!cerrada && iso) {
                actualizarCronometro();
                setInterval(actualizarCronometro, 60000);
            }
        }

        // Get the coordinates from data attributes
        const mapElement = document.getElementById('map');
        const lat = parseFloat(mapElement.getAttribute('data-lat'));
        const lng = parseFloat(mapElement.getAttribute('data-lng'));
        const codigo = mapElement.getAttribute('data-codigo');
        const tipo = mapElement.getAttribute('data-tipo');
        const estado = mapElement.getAttribute('data-estado');
        
        // Initialize the map
        const map = L.map('map').setView([lat, lng], 15);
        
        // Add OpenStreetMap tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 19,
        }).addTo(map);
        
        // Add marker for the incident location
        const marker = L.marker([lat, lng]).addTo(map);
        
        // Add popup with incident information
        marker.bindPopup(`<b>Incidencia:</b> ${codigo}<br>` + 
                      `<b>Tipo:</b> ${tipo}<br>` +
                      `<b>Estado:</b> ${estado}`).openPopup();

        // Geocodificación inversa - obtener dirección desde coordenadas
        const direccionElement = document.getElementById('direccion-texto');
        const direccionContainer = document.getElementById('direccion-container');
        
        if (direccionElement && !isNaN(lat) && !isNaN(lng)) {
            // Usar Nominatim (OpenStreetMap) para geocodificación inversa
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`, {
                headers: {
                    'Accept-Language': 'es'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data && data.display_name) {
                    // Formatear dirección - simplificar
                    let direccion = data.display_name;
                    // Limpiar dirección (remover códigos postales y partes redundantes)
                    direccion = direccion.replace(/,\s*\d{5,}\s*,/g, ','); // Remover códigos postales
                    direccion = direccion.replace(/,\s*Peru/g, ''); // Remover Perú al final
                    
                    // Mostrar dirección formateada
                    direccionElement.innerHTML = `
                        <svg class="w-4 h-4 inline mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        ${direccion}
                    `;
                } else {
                    throw new Error('No se encontró dirección');
                }
            })
            .catch(error => {
                console.error('Error obteniendo dirección:', error);
                direccionElement.innerHTML = `
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    Coordenadas: ${lat.toFixed(6)}, ${lng.toFixed(6)}
                `;
                direccionContainer.classList.remove('bg-blue-50', 'border-blue-200');
                direccionContainer.classList.add('bg-gray-50', 'border-gray-200');
            });
        }
    });
</script>

@endsection