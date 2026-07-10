@extends('layouts.app_auth')

@section('content')
@php $tiempos = $tiempos ?? []; $timelineEvents = $timelineEvents ?? []; @endphp
<div class="max-w-4xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Detalle del Incidente</h1>
                <p class="mt-2 text-gray-600">Nro. Registro: {{ $incidencia->codigo_incidencia }}</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('control-municipal.asignaciones.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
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
                <p class="mt-1 text-sm text-gray-500">Información básica y estado del reporte</p>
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
                                    <p class="text-sm font-semibold text-gray-900">{{ $incidencia->usuario->dni ?? '—' }}</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-3">
                                <div class="flex-shrink-0 mt-0.5 w-8 h-8 flex items-center justify-center rounded-full bg-green-50 text-green-600 ring-1 ring-green-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500 mb-0.5">Nombre Completo</p>
                                    <p class="text-sm font-semibold text-gray-900">{{ $incidencia->usuario->nombres ?? $incidencia->usuario->name ?? '—' }} {{ $incidencia->usuario->apellidos ?? '' }}</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-3">
                                <div class="flex-shrink-0 mt-0.5 w-8 h-8 flex items-center justify-center rounded-full bg-orange-50 text-orange-600 ring-1 ring-orange-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-500 mb-0.5">Domicilio</p>
                                    <p class="text-sm font-semibold text-gray-900 leading-tight">{{ $incidencia->usuario->domicilio ?? '—' }}</p>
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
                                <p class="text-[15px] text-gray-700 leading-relaxed font-normal whitespace-pre-wrap">{{ $incidencia->descripcion }}</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- SECCIÓN 2: ESTADO DE SEGUIMIENTO -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-xl leading-6 font-bold text-gray-900">
                SECCIÓN 2: ESTADO DE SEGUIMIENTO
            </h3>
            <p class="mt-1 text-sm text-gray-500">Situación de la Intervención en Tiempo Real</p>
        </div>
        <div class="px-4 py-5 sm:p-6">
            {{-- Cronómetro: tiempo transcurrido desde el reporte --}}
            <div class="mb-6 flex flex-wrap items-center justify-center gap-4 p-4 rounded-lg bg-blue-50 border border-blue-100">
                <span class="text-sm font-medium text-gray-700">Tiempo transcurrido desde el reporte:</span>
                <span id="cronometro-incidencia" class="text-xl font-bold text-blue-800" data-fecha-registro-iso="{{ $tiempos['fecha_registro_iso'] ?? '' }}" data-fecha-cierre-iso="{{ $tiempos['fecha_cierre_iso'] ?? '' }}" data-cerrada="{{ $incidencia->fecha_cierre ? '1' : '0' }}">
                    {{ $tiempos['tiempo_transcurrido_formato'] ?? '—' }}
                </span>
            </div>

            {{-- Métricas de tiempo --}}
            <div class="mb-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
                
                {{-- Card 1: Estado Actual --}}
                <div class="flex items-start p-4 rounded-xl bg-white border border-gray-200 shadow-sm hover:shadow-md transition-all duration-200">
                    <div class="flex-shrink-0 mt-0.5">
                        <div class="w-10 h-10 flex items-center justify-center rounded-full bg-blue-50 text-blue-600 ring-1 ring-blue-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div class="ml-4 flex-1">
                        <p class="text-sm font-medium text-gray-500 mb-1">Estado Actual</p>
                        @php
                            $estadoColors = [
                                'pendiente' => 'bg-gray-100 text-gray-800 border-gray-200',
                                'asignado' => 'bg-blue-100 text-blue-800 border-blue-200',
                                'en_proceso' => 'bg-orange-100 text-orange-800 border-orange-200',
                                'atendido' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                'no_procede' => 'bg-red-100 text-red-800 border-red-200',
                                'cerrado' => 'bg-green-100 text-green-800 border-green-200',
                            ];
                            $colorClass = $estadoColors[$incidencia->estado] ?? 'bg-gray-100 text-gray-800 border-gray-200';
                        @endphp
                        <span class="px-2.5 py-1 inline-flex text-xs leading-4 font-bold rounded-full border shadow-sm {{ $colorClass }}">
                            @if($incidencia->estado == 'no_procede') No Procede
                            @elseif($incidencia->estado == 'en_proceso') En Proceso
                            @else {{ ucfirst($incidencia->estado) }}
                            @endif
                        </span>
                    </div>
                </div>

                {{-- Card 2: Tiempo Revisión --}}
                <div class="flex items-start p-4 rounded-xl bg-white border border-gray-200 shadow-sm hover:shadow-md transition-all duration-200">
                    <div class="flex-shrink-0 mt-0.5">
                        <div class="w-10 h-10 flex items-center justify-center rounded-full bg-purple-50 text-purple-600 ring-1 ring-purple-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div class="ml-4 flex-1">
                        <p class="text-sm font-medium text-gray-500 mb-1">Revisión / Derivación</p>
                        <p class="font-semibold text-gray-900 text-sm">
                            @php
                                $registro = $incidencia->fecha_registro;
                                $primeraAsignacion = $incidencia->asignaciones->sortBy('fecha_asignacion')->first();
                                $fechaAsignacion = $primeraAsignacion && $primeraAsignacion->fecha_asignacion ? \Carbon\Carbon::parse($primeraAsignacion->fecha_asignacion) : null;
                                $tiempo_revision = ($registro && $fechaAsignacion) ? $registro->diffInMinutes($fechaAsignacion) : null;
                                echo $tiempo_revision !== null ? \App\Models\Incidencia::formatDuracionLegible($tiempo_revision) : 'Sin asignar';
                            @endphp
                        </p>
                    </div>
                </div>

                {{-- Card 3: Tiempo Respuesta Sereno --}}
                <div class="flex items-start p-4 rounded-xl bg-white border border-gray-200 shadow-sm hover:shadow-md transition-all duration-200">
                    <div class="flex-shrink-0 mt-0.5">
                        <div class="w-10 h-10 flex items-center justify-center rounded-full bg-orange-50 text-orange-600 ring-1 ring-orange-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        </div>
                    </div>
                    <div class="ml-4 flex-1">
                        <p class="text-sm font-medium text-gray-500 mb-1">Respuesta Sereno</p>
                        <p class="font-semibold text-gray-900 text-sm">{{ $tiempos['tiempo_respuesta_sereno'] ?? 'Sin recibir' }}</p>
                    </div>
                </div>

                {{-- Card 4: Tiempo Cierre --}}
                <div class="flex items-start p-4 rounded-xl bg-white border border-gray-200 shadow-sm hover:shadow-md transition-all duration-200">
                    <div class="flex-shrink-0 mt-0.5">
                        <div class="w-10 h-10 flex items-center justify-center rounded-full bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        </div>
                    </div>
                    <div class="ml-4 flex-1">
                        <p class="text-sm font-medium text-gray-500 mb-1">Total hasta cierre</p>
                        <p class="font-semibold text-gray-900 text-sm">{{ $tiempos['tiempo_total_resolucion'] ?? 'Sin cerrar' }}</p>
                    </div>
                </div>

            </div>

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
                            <p class="font-medium text-gray-900 whitespace-nowrap">{{ $event['label'] }}</p>
                            <p class="text-sm text-gray-500 whitespace-nowrap">{{ $event['fecha'] }}</p>
                            @if(!empty($event['duracion_anterior']))
                                <p class="text-xs text-gray-400 mt-0.5 whitespace-nowrap">Duración desde paso anterior: {{ $event['duracion_anterior'] }}</p>
                            @endif
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif


            {{-- Timeline visual (pasos) con cronómetros de etapa --}}
            <div class="relative mt-6">
                @php
                    $paso1 = true;
                    $paso2 = $incidencia->asignaciones->isNotEmpty();
                    $paso3 = in_array($incidencia->estado, ['en_proceso', 'atendido', 'cerrado']);
                    $paso4 = in_array($incidencia->estado, ['atendido', 'cerrado']);

                    // Timestamps de cada etapa
                    $t_registro   = $incidencia->fecha_registro;
                    $t_asignacion = $incidencia->asignaciones->first()?->fecha_asignacion
                                    ? \Carbon\Carbon::parse($incidencia->asignaciones->first()->fecha_asignacion)
                                    : null;
                    $t_llegada    = $incidencia->fecha_llegada
                                    ? \Carbon\Carbon::parse($incidencia->fecha_llegada)
                                    : null;
                    $t_cierre     = $incidencia->fecha_cierre
                                    ? \Carbon\Carbon::parse($incidencia->fecha_cierre)
                                    : null;

                    // Duración de cada intervalo
                    $dur_e1 = ($t_registro && $t_asignacion) ? $t_registro->diffInMinutes($t_asignacion) : null;
                    $dur_e2 = ($t_asignacion && $t_llegada)  ? $t_asignacion->diffInMinutes($t_llegada)  : null;
                    $dur_e3 = ($t_llegada && $t_cierre)      ? $t_llegada->diffInMinutes($t_cierre)      : null;

                    // Estado de cada conector (línea entre etapas)
                    $conector12 = $paso2 ? 'bg-green-400' : 'bg-gray-200';
                    $conector23 = $paso3 ? 'bg-green-400' : 'bg-gray-200';
                    $conector34 = $paso4 ? 'bg-green-400' : 'bg-gray-200';
                @endphp

                {{-- Fila de pasos con conectores --}}
                <div class="flex items-start gap-0">

                    {{-- ETAPA 1: Registro --}}
                    <div class="flex-1 flex flex-col items-center">
                        <div class="w-full bg-white border-2 {{ $paso1 ? 'border-green-400' : 'border-gray-200' }} rounded-xl p-4 text-center shadow-sm">
                            <div class="inline-flex items-center justify-center w-12 h-12 rounded-full mb-2 {{ $paso1 ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-400' }}">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            </div>
                            <p class="text-xs font-bold text-gray-700 uppercase tracking-wide">1. Registro</p>
                            <p class="text-xs text-gray-500 mt-1">{{ $t_registro ? $t_registro->format('d/m/Y') : '—' }}</p>
                            <p class="text-xs font-semibold text-gray-800">{{ $t_registro ? $t_registro->format('h:i A') : '—' }}</p>
                            @if($dur_e1 !== null)
                                <div class="mt-2 bg-amber-50 border border-amber-200 rounded-lg px-2 py-1">
                                    <p class="text-[10px] text-amber-600 font-medium uppercase">Espera hasta asignación</p>
                                    <p class="text-sm font-bold text-amber-800">{{ \App\Models\Incidencia::formatDuracionLegible($dur_e1) }}</p>
                                </div>
                            @elseif(!$paso2)
                                <div class="mt-2 bg-red-50 border border-red-200 rounded-lg px-2 py-1">
                                    <p class="text-[10px] text-red-500 font-medium uppercase">Sin asignar aún</p>
                                    <p id="cronometro-etapa1" class="text-sm font-bold text-red-700"
                                       data-inicio="{{ $t_registro?->toISOString() }}">—</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Conector 1→2 --}}
                    <div class="flex items-center justify-center w-8 mt-8">
                        <div class="h-1 w-full {{ $conector12 }} rounded-full"></div>
                    </div>

                    {{-- ETAPA 2: Asignación --}}
                    <div class="flex-1 flex flex-col items-center">
                        <div class="w-full bg-white border-2 {{ $paso2 ? 'border-green-400' : 'border-gray-200' }} rounded-xl p-4 text-center shadow-sm">
                            <div class="inline-flex items-center justify-center w-12 h-12 rounded-full mb-2 {{ $paso2 ? 'bg-green-100 text-green-700' : ($paso1 ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-400') }}">
                                @if($paso2)
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                @else
                                    <span class="text-base font-bold">2</span>
                                @endif
                            </div>
                            <p class="text-xs font-bold text-gray-700 uppercase tracking-wide">2. Asignación</p>
                            @if($t_asignacion)
                                <p class="text-xs text-gray-500 mt-1">{{ $t_asignacion->format('d/m/Y') }}</p>
                                <p class="text-xs font-semibold text-gray-800">{{ $t_asignacion->format('h:i A') }}</p>
                            @else
                                <p class="text-xs text-gray-400 mt-1">Sin respuesta</p>
                            @endif
                            @if($dur_e2 !== null)
                                <div class="mt-2 bg-orange-50 border border-orange-200 rounded-lg px-2 py-1">
                                    <p class="text-[10px] text-orange-600 font-medium uppercase">Tiempo al llegar</p>
                                    <p class="text-sm font-bold text-orange-800">{{ \App\Models\Incidencia::formatDuracionLegible($dur_e2) }}</p>
                                </div>
                            @elseif($paso2 && !$paso3)
                                <div class="mt-2 bg-blue-50 border border-blue-200 rounded-lg px-2 py-1">
                                    <p class="text-[10px] text-blue-500 font-medium uppercase">Unidad en camino</p>
                                    <p id="cronometro-etapa2" class="text-sm font-bold text-blue-700"
                                       data-inicio="{{ $t_asignacion?->toISOString() }}">—</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Conector 2→3 --}}
                    <div class="flex items-center justify-center w-8 mt-8">
                        <div class="h-1 w-full {{ $conector23 }} rounded-full"></div>
                    </div>

                    {{-- ETAPA 3: En Proceso --}}
                    <div class="flex-1 flex flex-col items-center">
                        <div class="w-full bg-white border-2 {{ $paso3 ? 'border-green-400' : 'border-gray-200' }} rounded-xl p-4 text-center shadow-sm">
                            <div class="inline-flex items-center justify-center w-12 h-12 rounded-full mb-2 {{ $paso3 ? 'bg-green-100 text-green-700' : ($paso2 ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-400') }}">
                                @if($paso3)
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                @else
                                    <span class="text-base font-bold">3</span>
                                @endif
                            </div>
                            <p class="text-xs font-bold text-gray-700 uppercase tracking-wide">3. Intervención</p>
                            @if($t_llegada)
                                <p class="text-xs text-gray-500 mt-1">{{ $t_llegada->format('d/m/Y') }}</p>
                                <p class="text-xs font-semibold text-gray-800">{{ $t_llegada->format('h:i A') }}</p>
                            @else
                                <p class="text-xs text-gray-400 mt-1">En atención</p>
                            @endif
                            @if($dur_e3 !== null)
                                <div class="mt-2 bg-purple-50 border border-purple-200 rounded-lg px-2 py-1">
                                    <p class="text-[10px] text-purple-600 font-medium uppercase">Duración intervención</p>
                                    <p class="text-sm font-bold text-purple-800">{{ \App\Models\Incidencia::formatDuracionLegible($dur_e3) }}</p>
                                </div>
                            @elseif($paso3 && !$paso4)
                                <div class="mt-2 bg-orange-50 border border-orange-200 rounded-lg px-2 py-1">
                                    <p class="text-[10px] text-orange-500 font-medium uppercase">Interviniendo ahora</p>
                                    <p id="cronometro-etapa3" class="text-sm font-bold text-orange-700"
                                       data-inicio="{{ $t_llegada?->toISOString() }}">—</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Conector 3→4 --}}
                    <div class="flex items-center justify-center w-8 mt-8">
                        <div class="h-1 w-full {{ $conector34 }} rounded-full"></div>
                    </div>

                    {{-- ETAPA 4: Resolución --}}
                    <div class="flex-1 flex flex-col items-center">
                        <div class="w-full bg-white border-2 {{ $paso4 ? 'border-green-400' : 'border-gray-200' }} rounded-xl p-4 text-center shadow-sm">
                            <div class="inline-flex items-center justify-center w-12 h-12 rounded-full mb-2 {{ $paso4 ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-400' }}">
                                @if($paso4)
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                @else
                                    <span class="text-base font-bold">4</span>
                                @endif
                            </div>
                            <p class="text-xs font-bold text-gray-700 uppercase tracking-wide">4. Resolución</p>
                            @if($t_cierre)
                                <p class="text-xs text-gray-500 mt-1">{{ $t_cierre->format('d/m/Y') }}</p>
                                <p class="text-xs font-semibold text-gray-800">{{ $t_cierre->format('h:i A') }}</p>
                                <div class="mt-2 bg-green-50 border border-green-200 rounded-lg px-2 py-1">
                                    <p class="text-[10px] text-green-600 font-medium uppercase">Total del proceso</p>
                                    @php
                                        $totalMin = $t_registro && $t_cierre ? $t_registro->diffInMinutes($t_cierre) : null;
                                    @endphp
                                    <p class="text-sm font-bold text-green-800">{{ $totalMin !== null ? \App\Models\Incidencia::formatDuracionLegible($totalMin) : '—' }}</p>
                                </div>
                            @else
                                <p class="text-xs text-gray-400 mt-1">Sin resolver</p>
                            @endif
                        </div>
                    </div>

                </div>
            </div>

            {{-- Script de cronómetros en vivo (solo para etapas activas) --}}
            <script>
            (function() {
                function formatCrono(segundos) {
                    if (segundos < 60) return segundos + ' seg';
                    if (segundos < 3600) return Math.floor(segundos / 60) + ' min ' + (segundos % 60) + ' seg';
                    const h = Math.floor(segundos / 3600);
                    const m = Math.floor((segundos % 3600) / 60);
                    return h + ' h ' + m + ' min';
                }

                ['cronometro-etapa1', 'cronometro-etapa2', 'cronometro-etapa3'].forEach(function(id) {
                    const el = document.getElementById(id);
                    if (!el) return;
                    const inicio = new Date(el.dataset.inicio);
                    if (isNaN(inicio)) return;

                    function tick() {
                        const diff = Math.floor((Date.now() - inicio.getTime()) / 1000);
                        el.textContent = formatCrono(diff);
                    }
                    tick();
                    setInterval(tick, 1000);
                });
            })();
            </script>
        </div>
    </div>

    <!-- SECCIÓN 4: UBICACIÓN GPS -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-xl leading-6 font-bold text-gray-900">
                SECCIÓN 3: UBICACIÓN DEL INCIDENTE
            </h3>
            <p class="mt-1 text-sm text-gray-500">Localización geográfica del incidente</p>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <!-- Dirección Aproximada -->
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

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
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
            <div class="mt-6">
                <h4 class="text-sm font-medium text-gray-500 mb-3">Visualización en Mapa</h4>
                <div id="map" style="height: 300px; width: 100%; border-radius: 0.5rem; border: 1px solid #e5e7eb;" data-lat="{{ $incidencia->latitud }}" data-lng="{{ $incidencia->longitud }}" data-codigo="{{ $incidencia->codigo_incidencia }}" data-tipo="{{ $incidencia->tipoIncidencia->nombre ?? 'No registrado' }}" data-estado="{{ $incidencia->estado }}"></div>
            </div>
        </div>
    </div>

    @if(auth()->user()->rol !== 'ciudadano')
    <!-- SECCIÓN 4: ASIGNACIÓN -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-xl leading-6 font-bold text-gray-900">
                        SECCIÓN 4: ASIGNACIÓN DE LA UNIDAD
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">Gestión de unidades asignadas al incidente</p>
                </div>
                @if(auth()->user()->rol === 'control_municipal')
                @endif
            </div>
        </div>
        <div class="px-4 py-5 sm:p-6">
            @if($incidencia->asignaciones->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th scope="col" class="px-4 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Unidad Asignada</th>
                            <th scope="col" class="px-4 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Asignado Por</th>
                            <th scope="col" class="px-4 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Fecha Asignación</th>
                            <th scope="col" class="px-4 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Estado Actual</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach($incidencia->asignaciones as $asignacion)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-4 align-middle">
                                <div>
                                    <div class="text-sm text-gray-900">{{ $asignacion->unidad->nombre ?? 'No registrado' }} <span class="text-xs text-gray-500">({{ $asignacion->unidad->tipo_unidad_formatted ?? '' }})</span></div>
                                    <div class="text-xs text-gray-500 mt-1">Op: {{ $asignacion->unidad->usuario->name ?? 'Sin Asignacion' }} {{ $asignacion->unidad->usuario->apellidos ?? '' }}</div>
                                </div>
                            </td>
                            <td class="px-4 py-4 align-middle">
                                <div>
                                    <div class="text-sm text-gray-900">{{ $asignacion->usuario->name ?? $asignacion->usuario->nombres ?? 'No registrado' }}</div>
                                    <div class="text-xs text-gray-500">Control</div>
                                </div>
                            </td>
                            <td class="px-4 py-4 align-middle whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $asignacion->fecha_asignacion->format('d/m/Y') }}</div>
                                <div class="text-xs text-gray-500">{{ $asignacion->fecha_asignacion->format('h:i A') }}</div>
                            </td>
                            <td class="px-4 py-4 align-middle whitespace-nowrap">
                                @php
                                    $estadoAsig = $asignacion->estado_actual;
                                    $estadoColors = [
                                        'asignado' => 'bg-blue-100 text-blue-800 border-blue-200',
                                        'en_proceso' => 'bg-orange-100 text-orange-800 border-orange-200',
                                        'atendido' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                        'cerrado' => 'bg-green-100 text-green-800 border-green-200',
                                    ];
                                    $colorClass = $estadoColors[$estadoAsig] ?? 'bg-gray-100 text-gray-800 border-gray-200';
                                @endphp
                                <span class="px-2 py-0.5 inline-flex text-[11px] leading-5 font-bold rounded-full border shadow-sm {{ $colorClass }}">
                                    @if($estadoAsig == 'asignado') Asignado
                                    @elseif($estadoAsig == 'en_proceso') En Proceso
                                    @elseif($estadoAsig == 'atendido') Atendido
                                    @elseif($estadoAsig == 'cerrado') Cerrado
                                    @else {{ ucfirst(str_replace('_', ' ', $estadoAsig)) }}
                                    @endif
                                </span>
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

    @php
        $evidenciasCiudadano = $evidenciasCiudadano ?? collect();
        $evidenciasSereno = $evidenciasSereno ?? collect();
    @endphp

    <!-- SECCIÓN 5: EVIDENCIA DIGITAL DEL CIUDADANO -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200 flex justify-between items-center">
            <div>
                <h3 class="text-xl leading-6 font-bold text-gray-900">
                    SECCIÓN 5: EVIDENCIA DIGITAL DEL CIUDADANO
                </h3>
                <p class="mt-1 text-sm text-gray-500">Archivos multimedia adjuntos por el ciudadano al reporte</p>
            </div>
            <div class="flex items-center space-x-2">
                @if($evidenciasCiudadano->count() > 0)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Evidencia Verificada
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293-1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                        Sin Evidencia
                    </span>
                @endif
            </div>
        </div>
        <div class="px-4 py-5 sm:p-6">
            @if($evidenciasCiudadano->count() > 0)
                <div class="space-y-12">
                    @foreach($evidenciasCiudadano as $evidencia)
                    <div class="mb-8 last:mb-0 pb-8 last:pb-0 border-b border-gray-100 last:border-0">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Incidente</h4>
                                <p class="mt-1 text-sm font-semibold text-gray-900 bg-gray-50 p-2 rounded border border-gray-100">{{ $incidencia->codigo_incidencia ?? 'INC-' . str_pad($incidencia->id, 6, '0', STR_PAD_LEFT) }}</p>
                            </div>
                            
                            <div>
                                <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Formato del Sustento</h4>
                                <p class="mt-1 text-sm font-semibold text-gray-900 bg-gray-50 p-2 rounded border border-gray-100">
                                    {{ $evidencia->tipo == 'foto' ? 'Registro Fotográfico' : ($evidencia->tipo == 'video' ? 'Evidencia Videográfica' : ucfirst($evidencia->tipo)) }}
                                </p>
                            </div>
                            
                            <div>
                                <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Fecha de Registro</h4>
                                <p class="mt-1 text-sm font-semibold text-gray-900 bg-gray-50 p-2 rounded border border-gray-100">{{ $evidencia->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                            
                            <div class="md:col-span-3">
                                <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide mb-3 mt-2">Contenido Multimedia</h4>
                                <div class="bg-gray-50 rounded-lg border border-gray-200 p-4 flex justify-center">
                                    @if($evidencia->tipo == 'foto')
                                        <img src="{{ asset('storage/' . $evidencia->ruta_archivo) }}" alt="{{ $evidencia->descripcion }}" class="max-h-96 rounded-lg shadow-sm border border-gray-200 object-contain">
                                    @elseif($evidencia->tipo == 'video')
                                        <video src="{{ asset('storage/' . $evidencia->ruta_archivo) }}" class="max-h-96 w-full rounded-lg shadow-sm" preload="metadata"></video>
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
                                    <a href="{{ asset('storage/' . $evidencia->ruta_archivo) }}" download class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-900">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                        Descargar
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500">No hay evidencias registradas por el ciudadano para este incidente.</p>
            @endif
        </div>
    </div>

    <!-- SECCIÓN 6: EVIDENCIA DIGITAL DEL SERENO -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200 flex justify-between items-center">
            <div>
                <h3 class="text-xl leading-6 font-bold text-gray-900">
                    SECCIÓN 6: EVIDENCIA DIGITAL DEL SERENO
                </h3>
                <p class="mt-1 text-sm text-gray-500">Archivos multimedia registrados por Serenazgo durante la intervención</p>
            </div>
            <div class="flex items-center space-x-2">
                @if($evidenciasSereno->count() > 0)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Evidencia Verificada
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293-1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                        Sin Evidencia
                    </span>
                @endif
            </div>
        </div>
        <div class="px-4 py-5 sm:p-6">
            @if($evidenciasSereno->count() > 0)
                <div class="space-y-12">
                    @foreach($evidenciasSereno as $evidencia)
                    <div class="mb-8 last:mb-0 pb-8 last:pb-0 border-b border-gray-100 last:border-0">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Incidente</h4>
                                <p class="mt-1 text-sm font-semibold text-gray-900 bg-gray-50 p-2 rounded border border-gray-100">{{ $incidencia->codigo_incidencia ?? 'INC-' . str_pad($incidencia->id, 6, '0', STR_PAD_LEFT) }}</p>
                            </div>
                            
                            <div>
                                <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Formato del Sustento</h4>
                                <p class="mt-1 text-sm font-semibold text-gray-900 bg-gray-50 p-2 rounded border border-gray-100">
                                    {{ $evidencia->tipo == 'foto' ? 'Registro Fotográfico' : ($evidencia->tipo == 'video' ? 'Evidencia Videográfica' : ($evidencia->tipo == 'nota' ? 'Registro Operativo' : ucfirst($evidencia->tipo))) }}
                                </p>
                            </div>
                            
                            <div>
                                <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Fecha de Registro</h4>
                                <p class="mt-1 text-sm font-semibold text-gray-900 bg-gray-50 p-2 rounded border border-gray-100">{{ $evidencia->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                            
                            <div class="md:col-span-3">
                                <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide mb-1">Descripción</h4>
                                <div class="bg-blue-50/50 p-4 rounded-lg border border-blue-100">
                                    <p class="text-sm text-gray-700 leading-relaxed">"{{ $evidencia->descripcion ?: 'Sin descripción registrada' }}"</p>
                                </div>
                            </div>
                            
                            <div class="md:col-span-3">
                                <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide mb-3 mt-2">Contenido Multimedia</h4>
                                <div class="bg-gray-50 rounded-lg border border-gray-200 p-4 flex justify-center">
                                    @if($evidencia->tipo == 'foto')
                                        <img src="{{ asset('storage/' . $evidencia->ruta_archivo) }}" alt="{{ $evidencia->descripcion }}" class="max-h-96 rounded-lg shadow-sm border border-gray-200 object-contain">
                                    @elseif($evidencia->tipo == 'video')
                                        <video src="{{ asset('storage/' . $evidencia->ruta_archivo) }}" class="max-h-96 w-full rounded-lg shadow-sm" preload="metadata"></video>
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
                                    <a href="{{ asset('storage/' . $evidencia->ruta_archivo) }}" download class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-900">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                        Descargar
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500">No hay evidencias registradas por Serenazgo para este incidente.</p>
            @endif
        </div>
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
    function openMediaModal(src, type, description) {
        const modal = document.getElementById('mediaModal');
        const content = document.getElementById('modalContent');
        const desc = document.getElementById('modalDescription');
        const download = document.getElementById('modalDownload');
        
        download.href = src;
        desc.textContent = description || 'Sin descripción adicional';
        
        if (type === 'foto') {
            content.innerHTML = `<div class="relative w-full h-[60vh] flex justify-center items-center overflow-hidden bg-gray-100 group/zoom cursor-zoom-in" onclick="const img = this.querySelector('img'); img.classList.toggle('scale-[1.8]'); this.classList.toggle('cursor-zoom-in'); this.classList.toggle('cursor-zoom-out');">
                                    <div class="absolute top-4 right-4 bg-black/60 text-white text-xs px-3 py-1.5 rounded-full flex items-center gap-2 backdrop-blur-sm z-10 opacity-70 group-hover/zoom:opacity-100 transition-opacity pointer-events-none">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                                        Haz clic para ampliar
                                    </div>
                                    <img src="${src}" class="max-w-full max-h-full object-contain transition-transform duration-500 ease-in-out">
                                 </div>`;
        } else if (type === 'video') {
            content.innerHTML = `<video src="${src}" controls autoplay class="w-full h-auto max-h-[60vh] rounded-xl bg-black shadow-lg"></video>`;
        } else {
            content.innerHTML = `<div class="p-12 w-full flex flex-col items-center gap-6 bg-gradient-to-br from-blue-50 to-indigo-50"><div class="w-20 h-20 bg-white rounded-full flex items-center justify-center shadow-lg text-blue-500"><svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg></div><audio src="${src}" controls class="w-full max-w-md shadow-md rounded-full"></audio></div>`;
        }

        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeMediaModal() {
        const modal = document.getElementById('mediaModal');
        const content = document.getElementById('modalContent');
        
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
        setTimeout(() => {
            content.innerHTML = '';
        }, 300);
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
        
        // Formatear estado para vista (ej: 'en_proceso' a 'En Proceso')
        const estadoFormateado = estado ? estado.split('_').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ') : '';

        // Add popup with incident information
        marker.bindPopup(`<b>Incidencia:</b> ${codigo}<br>` + 
                      `<b>Tipo:</b> ${tipo}<br>` +
                      `<b>Estado:</b> ${estadoFormateado}`).openPopup();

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
                    
                    // Mostrar dirección formateada con diseño Premium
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
                    <svg class="w-6 h-6 mr-3 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <span>No se pudo obtener la dirección exacta, pero las coordenadas han sido registradas.</span>
                `;
                direccionContainer.className = 'bg-rose-50 rounded-xl p-4 border border-rose-100 shadow-sm transition-all flex items-center';
            });
        }
    });
</script>

@endsection