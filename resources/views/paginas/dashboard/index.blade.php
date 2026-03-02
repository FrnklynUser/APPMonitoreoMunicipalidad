@extends('layouts.app_auth')

@section('content')
@php
    $rol = auth()->user()->rol;
    $isCiudadano = $rol === 'ciudadano';
    $isSerenazgo = $rol === 'serenazgo';
    $isControlMunicipal = $rol === 'control_municipal';
@endphp

<div class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        @if($isCiudadano)
            <h1 class="text-3xl font-bold text-gray-900">Seguimiento de Mis Incidencias</h1>
            <p class="mt-2 text-gray-600">Consulta el estado y avance de las incidencias que has registrado.</p>
        @elseif($isSerenazgo)
            <h1 class="text-3xl font-bold text-gray-900">Incidencias Asignadas para Intervención</h1>
            <p class="mt-2 text-gray-600">Visualice y atienda las incidencias asignadas a su unidad operativa.</p>
        @elseif($isControlMunicipal)
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Centro de Supervisión y Coordinación</h1>
                    <p class="mt-2 text-gray-600">Supervisión y derivación de incidencias registradas en el sistema.</p>
                </div>
                <div class="flex space-x-3">
                </div>
            </div>
        @else
            <h1 class="text-3xl font-bold text-gray-900">Operaciones de Campo</h1>
            <p class="mt-2 text-gray-600">Panel de control y coordinación</p>
        @endif
    </div>

    @if($isCiudadano)
    {{-- Bloque Refinar Mis Incidencias (solo ciudadano) --}}
    <div class="bg-white shadow rounded-lg mb-8">
        <div class="px-4 py-4 sm:px-6 border-b border-gray-200">
            <h3 class="text-base font-medium text-gray-900">Refinar Resultados</h3>
        </div>
        <div class="px-4 py-4 sm:p-6">
            <form method="GET" action="{{ route('dashboard') }}" id="filterForm" class="flex flex-col sm:flex-row sm:items-end gap-4">
                <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 min-w-0">
                    <div>
                        <label for="estado" class="block text-sm font-medium text-gray-700">Estado</label>
                        <select name="estado" id="estado" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                            <option value="">Todas</option>
                            <option value="en_evaluacion" {{ request('estado') === 'en_evaluacion' ? 'selected' : '' }}>En Evaluación</option>
                            <option value="en_proceso" {{ request('estado') === 'en_proceso' ? 'selected' : '' }}>En Proceso</option>
                            <option value="resuelto" {{ request('estado') === 'resuelto' ? 'selected' : '' }}>Resueltas</option>
                        </select>
                    </div>
                    <div>
                        <label for="fecha" class="block text-sm font-medium text-gray-700">Fecha de Registro</label>
                        <select name="fecha" id="fecha" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                            <option value="">Seleccionar rango</option>
                            <option value="hoy" {{ request('fecha') === 'hoy' ? 'selected' : '' }}>Hoy</option>
                            <option value="7" {{ request('fecha') === '7' ? 'selected' : '' }}>Últimos 7 días</option>
                            <option value="30" {{ request('fecha') === '30' ? 'selected' : '' }}>Últimos 30 días</option>
                            <option value="personalizado" {{ request('fecha') === 'personalizado' ? 'selected' : '' }}>Personalizado</option>
                        </select>
                    </div>
                    <div id="rangoPersonalizado" class="{{ request('fecha') === 'personalizado' ? '' : 'hidden' }} sm:col-span-2 lg:col-span-1 space-y-2">
                        <div>
                            <label for="fecha_desde" class="block text-xs font-medium text-gray-500">Desde</label>
                            <input type="date" name="fecha_desde" id="fecha_desde" value="{{ request('fecha_desde') }}" class="block w-full py-2 text-sm border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label for="fecha_hasta" class="block text-xs font-medium text-gray-500">Hasta</label>
                            <input type="date" name="fecha_hasta" id="fecha_hasta" value="{{ request('fecha_hasta') }}" class="block w-full py-2 text-sm border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                    <div>
                        <label for="tipo_incidencia_id" class="block text-sm font-medium text-gray-700">Tipo de Incidencia</label>
                        <select name="tipo_incidencia_id" id="tipo_incidencia_id" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                            <option value="">Todas</option>
                            @foreach($tiposIncidencia ?? [] as $tipo)
                                <option value="{{ $tipo->id }}" {{ request('tipo_incidencia_id') == $tipo->id ? 'selected' : '' }}>{{ $tipo->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="flex gap-3 flex-shrink-0 sm:ml-2">
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Aplicar Filtros
                    </button>
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Limpiar
                    </a>
                </div>
            </form>
        </div>
    </div>
    @elseif($isControlMunicipal)
    {{-- Panel de Gestión y Clasificación (Solo Control Municipal) --}}
    <div class="bg-white shadow sm:rounded-lg mb-8">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Panel de Supervisión</h3>
            <form action="{{ route('dashboard') }}" method="GET" id="filterForm">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                    <!-- Estado -->
                    <div>
                        <label for="estado" class="block text-sm font-medium text-gray-700">Estado de Gestión</label>
                        <select name="estado" id="estado" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm border">
                            <option value="">Todas</option>
                            <option value="pendiente" {{ request('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente de revisión</option>
                            <option value="en_evaluacion" {{ request('estado') == 'en_evaluacion' ? 'selected' : '' }}>En evaluación</option>
                            <option value="asignado" {{ request('estado') == 'asignado' ? 'selected' : '' }}>Derivada</option>
                            <option value="en_proceso" {{ request('estado') == 'en_proceso' ? 'selected' : '' }}>En proceso</option>
                            <option value="atendido" {{ request('estado') == 'atendido' ? 'selected' : '' }}>Cerrada</option>
                        </select>
                    </div>

                    <!-- Tipo -->
                    <div>
                        <label for="tipo_incidencia_id" class="block text-sm font-medium text-gray-700">Tipo de Incidencia</label>
                        <select name="tipo_incidencia_id" id="tipo_incidencia_id" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm border">
                            <option value="">Todos los tipos</option>
                            @foreach($tiposIncidencia as $tipo)
                                <option value="{{ $tipo->id }}" {{ request('tipo_incidencia_id') == $tipo->id ? 'selected' : '' }}>{{ $tipo->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Prioridad -->
                    <div>
                        <label for="prioridad" class="block text-sm font-medium text-gray-700">Prioridad</label>
                        <select name="prioridad" id="prioridad" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm border">
                            <option value="">Todas</option>
                            <option value="baja" {{ request('prioridad') == 'baja' ? 'selected' : '' }}>Baja</option>
                            <option value="media" {{ request('prioridad') == 'media' ? 'selected' : '' }}>Media</option>
                            <option value="alta" {{ request('prioridad') == 'alta' ? 'selected' : '' }}>Alta</option>
                            <option value="urgente" {{ request('prioridad') == 'urgente' ? 'selected' : '' }}>Urgente</option>
                        </select>
                    </div>

                    <!-- Fecha -->
                    <div>
                        <label for="fecha" class="block text-sm font-medium text-gray-700">Fecha de Registro</label>
                        <select name="fecha" id="fecha" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm border">
                            <option value="">Todas las fechas</option>
                            <option value="hoy" {{ request('fecha') == 'hoy' ? 'selected' : '' }}>Hoy</option>
                            <option value="semana" {{ request('fecha') == 'semana' ? 'selected' : '' }}>Últimos 7 días</option>
                            <option value="mes" {{ request('fecha') == 'mes' ? 'selected' : '' }}>Este mes</option>
                            <option value="personalizado" {{ request('fecha') == 'personalizado' ? 'selected' : '' }}>Rango personalizado</option>
                        </select>
                    </div>

                    <!-- Acciones -->
                    <div class="flex items-end space-x-2">
                        <button type="submit" class="flex-1 inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                            Aplicar Filtros
                        </button>
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                            Limpiar
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @else
    {{-- Panel Operativo de Atención (Solo Serenazgo) --}}
    <div class="bg-white shadow sm:rounded-lg mb-8">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Panel Operativo de Atención</h3>
            <form action="{{ route('dashboard') }}" method="GET" id="filterForm">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                    {{-- 1. Estado Operativo --}}
                    <div>
                        <label for="estado_op" class="block text-sm font-medium text-gray-700">Estado Operativo</label>
                        <select name="estado_op" id="estado_op" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm border">
                            <option value="">Todos</option>
                            <option value="pendiente_atencion" {{ request('estado_op') == 'pendiente_atencion' ? 'selected' : '' }}>Pendiente de atención</option>
                            <option value="en_desplazamiento" {{ request('estado_op') == 'en_desplazamiento' ? 'selected' : '' }}>En desplazamiento</option>
                            <option value="en_intervencion" {{ request('estado_op') == 'en_intervencion' ? 'selected' : '' }}>En intervención</option>
                            <option value="atendida" {{ request('estado_op') == 'atendida' ? 'selected' : '' }}>Atendida</option>
                            <option value="cerrada" {{ request('estado_op') == 'cerrada' ? 'selected' : '' }}>Cerrada</option>
                        </select>
                    </div>

                    {{-- 2. Nivel de Urgencia --}}
                    <div>
                        <label for="urgencia" class="block text-sm font-medium text-gray-700">Nivel de Urgencia</label>
                        <select name="urgencia" id="urgencia" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm border">
                            <option value="">Todos</option>
                            <option value="baja" {{ request('urgencia') == 'baja' ? 'selected' : '' }}>Baja</option>
                            <option value="media" {{ request('urgencia') == 'media' ? 'selected' : '' }}>Media</option>
                            <option value="alta" {{ request('urgencia') == 'alta' ? 'selected' : '' }}>Alta</option>
                            <option value="urgente" {{ request('urgencia') == 'urgente' ? 'selected' : '' }}>Crítica</option>
                        </select>
                    </div>

                    {{-- 3. Fecha de Asignación --}}
                    <div>
                        <label for="fecha_asignacion" class="block text-sm font-medium text-gray-700">Fecha de Asignación</label>
                        <select name="fecha_asignacion" id="fecha_asignacion" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm border" onchange="toggleRangoSerenazgo(this.value)">
                            <option value="">Todas las fechas</option>
                            <option value="hoy" {{ request('fecha_asignacion') == 'hoy' ? 'selected' : '' }}>Hoy</option>
                            <option value="3dias" {{ request('fecha_asignacion') == '3dias' ? 'selected' : '' }}>Últimos 3 días</option>
                            <option value="personalizado" {{ request('fecha_asignacion') == 'personalizado' ? 'selected' : '' }}>Rango personalizado</option>
                        </select>
                    </div>

                    {{-- 4. Tipo de Incidencia --}}
                    <div>
                        <label for="tipo_incidencia_id" class="block text-sm font-medium text-gray-700">Tipo de Incidencia</label>
                        <select name="tipo_incidencia_id" id="tipo_incidencia_id" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm border">
                            <option value="">Todos los tipos</option>
                            @foreach($tiposIncidencia as $tipo)
                                <option value="{{ $tipo->id }}" {{ request('tipo_incidencia_id') == $tipo->id ? 'selected' : '' }}>{{ $tipo->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Acciones --}}
                    <div class="flex items-end space-x-2">
                        <button type="submit" class="flex-1 inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-700 hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                            Actualizar Vista
                        </button>
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors" title="Limpiar filtros">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- Rango personalizado (hidden by default) --}}
                <div id="rangoPersonalizadoSerenazgo" class="{{ request('fecha_asignacion') === 'personalizado' ? '' : 'hidden' }} mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4 max-w-sm">
                    <div>
                        <label for="fecha_desde" class="block text-xs font-medium text-gray-500">Desde</label>
                        <input type="date" name="fecha_desde" id="fecha_desde" value="{{ request('fecha_desde') }}" class="block w-full py-2 text-sm border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="fecha_hasta" class="block text-xs font-medium text-gray-500">Hasta</label>
                        <input type="date" name="fecha_hasta" id="fecha_hasta" value="{{ request('fecha_hasta') }}" class="block w-full py-2 text-sm border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
            </form>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Incidents Card -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">{{ $isControlMunicipal ? 'Total Registradas' : 'Total Reportadas' }}</dt>
                            <dd class="text-2xl font-semibold text-gray-900">{{ $totalIncidencias }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Incidents Card -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">{{ $isControlMunicipal ? 'Pendientes de Revisión' : 'En Proceso' }}</dt>
                            <dd class="text-2xl font-semibold text-gray-900">{{ $incidenciasActivas }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Assigned Incidents Card -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">{{ $isControlMunicipal ? 'Derivadas a Serenazgo' : ($isCiudadano ? 'En Evaluación' : 'En Atención') }}</dt>
                            <dd class="text-2xl font-semibold text-gray-900">{{ $incidenciasAsignadas }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Closed Incidents Card -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-red-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">{{ $isCiudadano ? 'Resueltas' : 'Cerradas' }}</dt>
                            <dd class="text-2xl font-semibold text-gray-900">{{ $incidenciasCerradas }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent {{ $isCiudadano ? 'Reportes' : ($isSerenazgo ? 'Incidencias Asignadas' : 'Incidencias') }} Table -->

    {{-- ── Mensajes flash de sesión (success / error) ── --}}
    @if(session('success'))
    <div class="mb-4 flex items-center gap-3 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-800 shadow-sm" role="alert">
        <svg class="h-5 w-5 flex-shrink-0 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        <span class="text-sm font-medium">{{ session('success') }}</span>
    </div>
    @endif
    @if(session('error'))
    <div class="mb-4 flex items-center gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-800 shadow-sm" role="alert">
        <svg class="h-5 w-5 flex-shrink-0 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span class="text-sm font-medium">{{ session('error') }}</span>
    </div>
    @endif

    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            @if($isCiudadano)
                <h3 class="text-lg leading-6 font-medium text-gray-900">Mis Incidencias Registradas</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Historial completo de tus reportes</p>
            @elseif($isSerenazgo)
                <h3 class="text-lg leading-6 font-medium text-gray-900">Incidencias Asignadas</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Incidencias pendientes de atención por tu unidad</p>
            @else
                <h3 class="text-lg leading-6 font-medium text-gray-900">{{ $isControlMunicipal ? 'Listado General de Incidencias' : ($isCiudadano ? 'Mis Incidencias Registradas' : ($isSerenazgo ? 'Incidencias Asignadas' : 'Estado Operativo')) }}</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">{{ $isControlMunicipal ? 'Visualización y control de incidencias registradas en el sistema.' : ($isCiudadano ? 'Historial completo de tus reportes' : ($isSerenazgo ? 'Incidencias pendientes de atención por tu unidad' : 'Resumen de todas las incidencias del sistema')) }}</p>
            @endif
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Código</th>
                            @if($isControlMunicipal)
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha de Registro</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado de Gestión</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prioridad</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Zona</th>
                            @else
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha de Registro</th>
                            @endif
                            @if($isCiudadano)
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tiempo transcurrido</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Estado de Gestión</th>
                            @endif
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ $isCiudadano ? 'Acciones' : 'Acciones' }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($incidenciasRecientes as $incidencia)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-bold">{{ $incidencia->codigo_incidencia }}</td>
                            
                            @if($isControlMunicipal)
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $incidencia->tipoIncidencia->nombre ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $incidencia->fecha_registro ? $incidencia->fecha_registro->setTimezone('America/Lima')->format('d/m/Y h:i A') : $incidencia->created_at->setTimezone('America/Lima')->format('d/m/Y h:i A') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($incidencia->estado == 'pendiente')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pendiente de Revisión</span>
                                    @elseif($incidencia->estado == 'en_evaluacion')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">En Evaluación</span>
                                    @elseif($incidencia->estado == 'asignado')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">Derivada</span>
                                    @elseif($incidencia->estado == 'en_proceso')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800">En Intervención</span>
                                    @elseif($incidencia->estado == 'atendido' || $incidencia->estado == 'cerrado')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Cerrada</span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">{{ ucfirst($incidencia->estado) }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $prioridadColors = [
                                            'baja' => 'text-blue-600 bg-blue-50',
                                            'media' => 'text-yellow-600 bg-yellow-50',
                                            'alta' => 'text-orange-600 bg-orange-50',
                                            'urgente' => 'text-red-600 bg-red-50',
                                        ];
                                        $pColor = $prioridadColors[$incidencia->prioridad] ?? 'text-gray-600 bg-gray-50';
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $pColor }}">
                                        {{ ucfirst($incidencia->prioridad ?? 'No asignada') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900 font-medium">
                                        @if($incidencia->latitud && $incidencia->longitud)
                                            <a href="https://www.google.com/maps?q={{ $incidencia->latitud }},{{ $incidencia->longitud }}" 
                                               target="_blank" 
                                               class="text-blue-600 hover:text-blue-900 flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                </svg>
                                                {{ $incidencia->zona ?? 'Sector General' }}
                                            </a>
                                        @else
                                            {{ $incidencia->zona ?? 'N/A' }}
                                        @endif
                                    </div>
                                </td>
                            @else
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $incidencia->tipoIncidencia ? $incidencia->tipoIncidencia->nombre : 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $incidencia->fecha_registro ? $incidencia->fecha_registro->setTimezone('America/Lima')->format('d/m/Y h:i A') : $incidencia->created_at->setTimezone('America/Lima')->format('d/m/Y h:i A') }}</td>
                            @endif

                            @if($isCiudadano)
                                @php
                                    $inicio = $incidencia->fecha_registro ?? $incidencia->created_at;
                                    $fin = $incidencia->fecha_cierre ?? now();
                                    $minutos = $inicio ? $inicio->diffInMinutes($fin) : 0;
                                    $tiempoTranscurrido = \App\Models\Incidencia::formatDuracionLegible($minutos);
                                @endphp
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-medium">{{ $tiempoTranscurrido }}</td>
                            @endif
                            @if(!$isControlMunicipal)
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($isCiudadano)
                                    @if($incidencia->estado == 'pendiente' || $incidencia->estado == 'en_evaluacion')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">En Evaluación</span>
                                    @elseif($incidencia->estado == 'asignado')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Asignado</span>
                                    @elseif($incidencia->estado == 'en_proceso')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">En Proceso</span>
                                    @elseif($incidencia->estado == 'atendido' || $incidencia->estado == 'cerrado')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Resuelto</span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">{{ ucfirst($incidencia->estado) }}</span>
                                    @endif
                                @else
                                    @if($incidencia->estado == 'pendiente')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pendiente de Revisión</span>
                                    @elseif($incidencia->estado == 'en_evaluacion')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">En Evaluación</span>
                                    @elseif($incidencia->estado == 'asignado')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">Derivada</span>
                                    @elseif($incidencia->estado == 'en_proceso')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800">En Intervención</span>
                                    @elseif($incidencia->estado == 'atendido' || $incidencia->estado == 'cerrado')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Cerrada</span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">{{ ucfirst($incidencia->estado) }}</span>
                                    @endif
                                @endif
                            </td>
                            @endif
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                @if($isCiudadano)
                                    <div class="flex items-center space-x-4">
                                        <a href="{{ route('ciudadano.incidencias.show', $incidencia->id) }}" class="text-blue-600 hover:text-blue-900 inline-flex items-center transition-colors">
                                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.543 7-1.274 4.057-5.064 7-9.543 7-4.477 0-8.268-2.943-9.543-7z"></path>
                                            </svg>
                                            Seguimiento
                                        </a>

                                        @if(in_array($incidencia->estado, ['pendiente', 'en_evaluacion']))
                                            <button onclick="openEliminarModal({{ $incidencia->id }}, '{{ $incidencia->codigo_incidencia }}')" class="text-red-600 hover:text-red-900 inline-flex items-center transition-colors">
                                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                                Eliminar
                                            </button>
                                        @endif
                                    </div>
                                @elseif($isSerenazgo)
                                    <div class="flex items-center space-x-2">
                                        @if($incidencia->estado === 'asignado')
                                            <button onclick="iniciarAtencion({{ $incidencia->id }})" class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded text-white bg-green-600 hover:bg-green-700">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                Iniciar Atención
                                            </button>
                                        @elseif($incidencia->estado === 'en_proceso')
                                            <a href="{{ route('serenazgo.evidencias.create', ['incidencia_id' => $incidencia->id]) }}" class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded text-white bg-blue-600 hover:bg-blue-700">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                </svg>
                                                Registrar Evidencia
                                            </a>
                                            <button onclick="finalizarIntervencion({{ $incidencia->id }})" class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded text-white bg-purple-600 hover:bg-purple-700">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                                Finalizar
                                            </button>
                                        @else
                                            <span class="text-xs text-gray-500">Sin acciones disponibles</span>
                                        @endif
                                    </div>
                                @else
                                    <div class="flex items-center space-x-2">
                                        <a href="{{ route('control-municipal.incidencias.show', $incidencia->id) }}" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 border border-blue-200 rounded-md hover:bg-blue-100 transition-colors">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.543 7-1.274 4.057-5.064 7-9.543 7-4.477 0-8.268-2.943-9.543-7z"></path>
                                            </svg>
                                            Ver Detalles
                                        </a>
                                        @if($incidencia->estado === 'pendiente')
                                            <button onclick="mostrarModalAsignacionAvanzada({{ $incidencia->id }}, '{{ $incidencia->codigo_incidencia }}')" 
                                                    class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-green-600 bg-green-50 border border-green-200 rounded-md hover:bg-green-100 transition-colors">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                                </svg>
                                                Asignar Unidad
                                            </button>
                                        @endif
                                    </div>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ $isControlMunicipal ? 8 : ($isCiudadano ? 6 : 5) }}" class="px-6 py-12 text-center text-sm text-gray-500">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <p class="text-sm font-medium text-gray-500">No se encontraron incidencias con los criterios aplicados.</p>
                                    <a href="{{ route('dashboard') }}" class="mt-2 text-blue-600 hover:underline">Limpiar filtros</a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination and Summary -->
            <div class="mt-6 border-t border-gray-100 pt-5">
                <div class="flex flex-col sm:flex-row justify-between items-center text-sm text-gray-600">
                    <div class="mb-3 sm:mb-0">
                        Mostrando <span class="font-medium">{{ $incidenciasRecientes->count() }}</span> de <span class="font-medium">{{ $incidenciasRecientes->total() }}</span> incidencias
                    </div>
                    {{ $incidenciasRecientes->links('vendor.pagination.tailwind_custom') }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom Confirmation Modal -->
<div id="customConfirmModal" class="fixed inset-0 hidden overflow-y-auto" style="z-index: 1200;" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div id="modalBackdrop" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div id="modalIcon" class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                        <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                        <h3 class="text-lg leading-6 font-bold text-gray-900" id="modal-title">Confirmar acción</h3>
                        <div class="mt-2">
                            <p id="modalMessage" class="text-sm text-gray-500">¿Está seguro de realizar esta acción?</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button id="modalConfirmBtn" type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                    Aceptar
                </button>
                <button type="button" onclick="closeModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                    Cancelar
                </button>
            </div>
        </div>
    </div>
</div>

<script>
@if($isSerenazgo)
// Funciones para Serenazgo - Operaciones de Campo
function iniciarAtencion(incidenciaId) {
    showModal(
        'Iniciar atención',
        '¿Iniciar atención de esta incidencia? El estado cambiará a "En Proceso".',
        function() {
            // Crear formulario para iniciar atención
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/serenazgo/incidencias/${incidenciaId}/iniciar`;
            
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (csrfToken) {
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = csrfToken;
                form.appendChild(csrfInput);
            }
            
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'PATCH';
            form.appendChild(methodInput);
            
            document.body.appendChild(form);
            form.submit();
        },
        'warning'
    );
}

function finalizarIntervencion(incidenciaId) {
    showModal(
        'Finalizar intervención',
        '¿Finalizar intervención? La incidencia se marcará como atendida.',
        function() {
            // Crear formulario para finalizar
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/serenazgo/incidencias/${incidenciaId}/finalizar`;
        
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (csrfToken) {
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = csrfToken;
            form.appendChild(csrfInput);
        }
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'PATCH';
        form.appendChild(methodInput);
        
        document.body.appendChild(form);
        form.submit();
        },
        'danger'
    );
}
@endif

@if($isCiudadano)
function eliminarIncidencia(incidenciaId) {
    showModal(
        'Eliminar Reporte',
        '¿Está seguro de que desea eliminar este reporte? Esta acción no se puede deshacer.',
        function() {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/ciudadano/incidencias/${incidenciaId}`;
            
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (csrfToken) {
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = csrfToken;
                form.appendChild(csrfInput);
            }
            
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';
            form.appendChild(methodInput);
            
            document.body.appendChild(form);
            form.submit();
        },
        'danger'
    );
}
@endif
</script>

<!-- Custom Confirmation Modal -->
<div id="customConfirmModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <!-- Background overlay -->
        <div id="modalBackdrop" class="fixed inset-0 bg-black bg-opacity-50 transition-opacity" aria-hidden="true" onclick="closeModal()"></div>

        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <!-- Modal panel -->
        <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full mx-4">
            <div class="bg-white px-8 py-6">
                <div class="text-center">
                    <div id="modalIcon" class="mx-auto mb-4"></div>
                    <h3 id="modal-title" class="text-2xl font-bold mb-2 text-gray-900">
                        Confirmar acción
                    </h3>
                    <div class="mt-2">
                        <p id="modalMessage" class="text-gray-600 mb-6">
                            ¿Está seguro de realizar esta acción?
                        </p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3 sm:gap-0">
                        <button id="modalConfirmBtn" type="button" class="w-full bg-gradient-to-r from-red-600 to-red-700 text-white font-bold py-3 px-6 rounded-xl hover:shadow-lg transition-all duration-300 sm:mr-3" onclick="confirmAction()">
                            Aceptar
                        </button>
                        <button type="button" class="w-full bg-gray-100 text-gray-700 font-bold py-3 px-6 rounded-xl hover:bg-gray-200 transition-all duration-300" onclick="closeModal()">
                            Cancelar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Modal functionality
let currentActionCallback = null;

@if($isCiudadano)
// Funciones para Ciudadano
let currentDeleteId = null;

function openEliminarModal(id, codigoIncidencia) {
    currentDeleteId = id;
    showModal(
        'Eliminar Incidencia',
        `¿Está seguro de que desea eliminar la incidencia ${codigoIncidencia}?<br><br>Esta acción no se puede deshacer.`,
        function() {
            if (currentDeleteId) {
                document.getElementById('delete-form-' + currentDeleteId).submit();
            }
        },
        'danger'
    );
}
@endif

function showModal(title, message, callback, type = 'info') {
    const modal = document.getElementById('customConfirmModal');
    const modalTitle = document.getElementById('modal-title');
    const modalMessage = document.getElementById('modalMessage');
    const modalIcon = document.getElementById('modalIcon');
    const confirmBtn = document.getElementById('modalConfirmBtn');
    
    modalTitle.textContent = title;
    modalMessage.innerHTML = message;
    currentActionCallback = callback;
    
    // Change icon and button color based on type
    if (type === 'warning') {
        modalIcon.innerHTML = `
            <div class="w-20 h-20 bg-yellow-100 rounded-full flex items-center justify-center mx-auto">
                <svg class="w-10 h-10 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        `;
        modalTitle.className = 'text-2xl font-bold mb-2 text-yellow-600';
        confirmBtn.className = 'w-full bg-gradient-to-r from-yellow-600 to-yellow-700 text-white font-bold py-3 px-6 rounded-xl hover:shadow-lg transition-all duration-300 sm:mr-3';
    } else if (type === 'danger') {
        modalIcon.innerHTML = `
            <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto">
                <svg class="w-10 h-10 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
            </div>
        `;
        modalTitle.className = 'text-2xl font-bold mb-2 text-red-600';
        confirmBtn.className = 'w-full bg-gradient-to-r from-red-600 to-red-700 text-white font-bold py-3 px-6 rounded-xl hover:shadow-lg transition-all duration-300 sm:mr-3';
    } else {
        modalIcon.innerHTML = `
            <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto">
                <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        `;
        modalTitle.className = 'text-2xl font-bold mb-2 text-blue-600';
        confirmBtn.className = 'w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white font-bold py-3 px-6 rounded-xl hover:shadow-lg transition-all duration-300 sm:mr-3';
    }
    
    modal.classList.remove('hidden');
}

function closeModal() {
    const modal = document.getElementById('customConfirmModal');
    modal.classList.add('hidden');
    currentActionCallback = null;
}

function confirmAction() {
    if (currentActionCallback) {
        currentActionCallback();
    }
    closeModal();
}

// Close modal on ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeModal();
    }
});

@if($isControlMunicipal)
function mostrarModalAsignacionAvanzada(incidenciaId, codigoIncidencia) {
    showModal(
        'Asignar Unidad a Incidencia',
        `Para asignar una unidad a la incidencia ${codigoIncidencia}, será redirigido al panel de Control Municipal donde podrá completar la asignación.`,
        function() {
            // Usar el helper de ruta para asegurar la URL correcta
            window.location.href = "{{ route('control-municipal.asignaciones.create') }}";
        },
        'info'
    );
}
@endif

// Global toggle for Serenazgo custom date range
function toggleRangoSerenazgo(value) {
    const rango = document.getElementById('rangoPersonalizadoSerenazgo');
    if (rango) rango.classList.toggle('hidden', value !== 'personalizado');
}

document.addEventListener('DOMContentLoaded', function() {
    @if($isCiudadano)
    // Mostrar/ocultar rango de fechas personalizado (ciudadano)
    var fechaSelect = document.getElementById('fecha');
    var rangoPersonalizado = document.getElementById('rangoPersonalizado');
    if (fechaSelect && rangoPersonalizado) {
        function toggleRangoPersonalizado() {
            rangoPersonalizado.classList.toggle('hidden', fechaSelect.value !== 'personalizado');
        }
        fechaSelect.addEventListener('change', toggleRangoPersonalizado);
        toggleRangoPersonalizado();
    }
    @endif
});
</script>
@endsection
