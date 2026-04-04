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
            <div class="mb-6 flex flex-wrap items-center gap-4 p-4 rounded-lg bg-blue-50 border border-blue-100">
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

                {{-- Card 3: Tiempo Cierre --}}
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


            {{-- Timeline visual (pasos) --}}
            <div class="relative">
                <div class="flex flex-col sm:flex-row gap-4 sm:gap-6">
                    @php
                        $paso1 = true;
                        $paso2 = $incidencia->asignaciones->isNotEmpty();
                        $paso3 = in_array($incidencia->estado, ['en_proceso', 'atendido', 'cerrado']);
                        $paso4 = in_array($incidencia->estado, ['atendido', 'cerrado']);
                    @endphp
                    <div class="flex-1 bg-white border border-gray-200 rounded-lg p-6 text-center shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
                        <div>
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full mb-4 {{ $paso1 ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-400' }}">
                            @if($paso1)
                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            @else
                                <span class="text-lg font-bold">1</span>
                            @endif
                        </div>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900 mb-2">Registro</p>
                            <p class="text-sm text-gray-600">{{ $incidencia->fecha_registro ? $incidencia->fecha_registro->format('d/m/Y h.i A') : '—' }}</p>
                        </div>
                    </div>
                    <div class="flex-1 bg-white border border-gray-200 rounded-lg p-6 text-center shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
                        <div>
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full mb-4 {{ $paso2 ? 'bg-green-100 text-green-700' : ($paso1 ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-400') }}">
                            @if($paso2)
                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            @else
                                <span class="text-lg font-bold">2</span>
                            @endif
                        </div>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900 mb-2">Asignación</p>
                            <p class="text-sm text-gray-600">
                                @if($incidencia->asignaciones->first())
                                    {{ $incidencia->asignaciones->first()->fecha_asignacion->format('d/m/Y h.i A') }}
                                @else
                                    Sin respuesta
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="flex-1 bg-white border border-gray-200 rounded-lg p-6 text-center shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
                        <div>
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full mb-4 {{ $paso3 ? 'bg-green-100 text-green-700' : ($paso2 ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-400') }}">
                            @if($paso3)
                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            @else
                                <span class="text-lg font-bold">3</span>
                            @endif
                        </div>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900 mb-2">En proceso</p>
                            <p class="text-sm text-gray-600">En atención</p>
                        </div>
                    </div>
                    <div class="flex-1 bg-white border border-gray-200 rounded-lg p-6 text-center shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
                        <div>
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full mb-4 {{ $paso4 ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-400' }}">
                            @if($paso4)
                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            @else
                                <span class="text-lg font-bold">4</span>
                            @endif
                        </div>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900 mb-2">Resolución</p>
                            <p class="text-sm text-gray-600">{{ $paso4 ? 'Completado' : 'Sin resolver' }}</p>
                        </div>
                    </div>
                </div>
            </div>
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
                            <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unidad Asignada</th>
                            <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Asignado Por</th>
                            <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha Asignación</th>
                            <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado Actual</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach($incidencia->asignaciones as $asignacion)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-3 py-3">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-8 w-8 flex items-center justify-center rounded-full bg-blue-50 border border-blue-200 text-blue-600 shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                                    </div>
                                    <div class="ml-3">
                                        <div class="text-sm font-medium text-gray-900">{{ $asignacion->unidad->nombre ?? 'No registrado' }} <span class="text-xs font-normal text-gray-500">({{ $asignacion->unidad->tipo_unidad_formatted ?? '' }})</span></div>
                                        <div class="text-xs text-gray-500 mt-0.5">Op: {{ $asignacion->unidad->usuario->name ?? 'Sin Asignacion' }} {{ $asignacion->unidad->usuario->apellidos ?? '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-3">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-7 w-7 rounded-full bg-gray-100 flex items-center justify-center text-gray-700 font-bold text-xs ring-1 ring-gray-200">
                                        {{ substr($asignacion->usuario->name ?? '?', 0, 1) }}
                                    </div>
                                    <div class="ml-3">
                                        <div class="text-sm font-medium text-gray-900">{{ $asignacion->usuario->name ?? $asignacion->usuario->nombres ?? 'No registrado' }}</div>
                                        <div class="text-xs text-gray-500">Control</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-3 whitespace-nowrap">
                                <div class="text-sm text-gray-900 font-medium">{{ $asignacion->fecha_asignacion->format('d/m/Y') }}</div>
                                <div class="text-xs text-gray-500">{{ $asignacion->fecha_asignacion->format('h:i A') }}</div>
                            </td>
                            <td class="px-3 py-3 whitespace-nowrap">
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

    <!-- SECCIÓN 6: EVIDENCIAS -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200 flex justify-between items-center">
            <div>
                <h3 class="text-xl leading-6 font-bold text-gray-900">
                    SECCIÓN 5: EVIDENCIA DIGITAL
                </h3>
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
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    @foreach($incidencia->evidencias as $evidencia)
                    <div class="border rounded-lg overflow-hidden hover:shadow-lg transition-shadow cursor-pointer" onclick="openMediaModal('{{ asset('storage/' . $evidencia->ruta_archivo) }}', '{{ $evidencia->tipo }}', '{{ $evidencia->descripcion }}')">
                        <div class="aspect-w-16 aspect-h-12 bg-gray-100">
                            @if(in_array($evidencia->tipo, ['foto']))
                                @if($evidencia->ruta_archivo)
                                    <div class="w-full h-96 flex justify-center bg-gray-100">
                                        <img src="{{ asset('storage/' . $evidencia->ruta_archivo) }}" alt="{{ $evidencia->descripcion }}" class="w-full h-96 object-cover group-hover:scale-105 transition-transform duration-500" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <div class="w-full h-96 flex items-center justify-center bg-gray-200 hidden">
                                            <div class="text-center">
                                                <svg class="h-12 w-12 text-gray-400 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                                </svg>
                                                <p class="text-xs text-gray-500 mt-1">Archivo no encontrado</p>
                                            </div>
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
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    @if($evidencia->tipo == 'foto')
                                        Registro Fotográfico
                                    @elseif($evidencia->tipo == 'video')
                                        Evidencia Videográfica
                                    @elseif($evidencia->tipo == 'audio')
                                        Grabación de Audio
                                    @else
                                        {{ ucfirst($evidencia->tipo) }}
                                    @endif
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