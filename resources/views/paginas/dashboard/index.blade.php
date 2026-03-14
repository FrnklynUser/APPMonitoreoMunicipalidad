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
            <p class="mt-2 text-gray-600">Atienda y registre las acciones realizadas en las incidencias asignadas a su unidad.</p>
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
    <div class="bg-white shadow sm:rounded-lg mb-8">
        <div class="px-4 py-4 sm:px-6 border-b border-gray-200">
            <h3 class="text-base font-medium text-gray-900">Refinar Resultados</h3>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <form action="{{ route('dashboard') }}" method="GET" id="filterForm">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                    <div>
                        <label for="estado" class="block text-sm font-medium text-gray-700">Estado</label>
                        <select name="estado" id="estado" class="custom-select mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm border">
                            <option value="">Todas</option>
                            <option value="en_evaluacion" {{ request('estado') === 'en_evaluacion' ? 'selected' : '' }}>En Evaluación</option>
                            <option value="en_proceso" {{ request('estado') === 'en_proceso' ? 'selected' : '' }}>En Proceso</option>
                            <option value="resuelto" {{ request('estado') === 'resuelto' ? 'selected' : '' }}>Resueltas</option>
                        </select>
                    </div>

                    <div>
                        <label for="tipo_incidencia_id" class="block text-sm font-medium text-gray-700">Tipo de Incidencia</label>
                        <select name="tipo_incidencia_id" id="tipo_incidencia_id" class="custom-select mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm border">
                            <option value="">Todas</option>
                            @foreach($tiposIncidencia ?? [] as $tipo)
                                <option value="{{ $tipo->id }}" {{ request('tipo_incidencia_id') == $tipo->id ? 'selected' : '' }}>{{ $tipo->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="fecha" class="block text-sm font-medium text-gray-700">Fecha de Registro</label>
                        <select name="fecha" id="fecha" class="custom-select mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm border">
                            <option value="">Todas las fechas</option>
                            <option value="hoy" {{ request('fecha') === 'hoy' ? 'selected' : '' }}>Hoy</option>
                            <option value="7" {{ request('fecha') === '7' ? 'selected' : '' }}>Últimos 7 días</option>
                            <option value="30" {{ request('fecha') === '30' ? 'selected' : '' }}>Últimos 30 días</option>
                            <option value="personalizado" {{ request('fecha') === 'personalizado' ? 'selected' : '' }}>Rango personalizado</option>
                        </select>

                        {{-- Rango personalizado para Ciudadano --}}
                        <div id="rangoPersonalizado" class="hidden mt-2 p-3 bg-gray-50 rounded-md border">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label for="fecha_desde" class="block text-xs font-medium text-gray-700">Desde</label>
                                    <input type="date" name="fecha_desde" id="fecha_desde" value="{{ request('fecha_desde') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                                <div>
                                    <label for="fecha_hasta" class="block text-xs font-medium text-gray-700">Hasta</label>
                                    <input type="date" name="fecha_hasta" id="fecha_hasta" value="{{ request('fecha_hasta') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="{{ $isCiudadano ? 'lg:col-start-4 lg:col-span-2 justify-end' : '' }} flex items-end space-x-3">
                        <button type="submit" class="inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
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
    @elseif($isControlMunicipal)
    {{-- Panel de Gestión y Clasificación (Solo Control Municipal) --}}
    <div class="bg-white shadow sm:rounded-lg mb-8">
        <div class="px-4 py-4 sm:px-6 border-b border-gray-200">
            <h3 class="text-base font-medium text-gray-900">Panel de Supervisión</h3>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <form action="{{ route('dashboard') }}" method="GET" id="filterForm">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                    <!-- Estado -->
                    <div>
                        <label for="estado" class="block text-sm font-medium text-gray-700">Estado de Gestión</label>
                        <select name="estado" id="estado" class="custom-select mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm border">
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
                        <select name="tipo_incidencia_id" id="tipo_incidencia_id" class="custom-select mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm border">
                            <option value="">Todos los tipos</option>
                            @foreach($tiposIncidencia as $tipo)
                                <option value="{{ $tipo->id }}" {{ request('tipo_incidencia_id') == $tipo->id ? 'selected' : '' }}>{{ $tipo->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Prioridad -->
                    <div>
                        <label for="prioridad" class="block text-sm font-medium text-gray-700">Prioridad</label>
                        <select name="prioridad" id="prioridad" class="custom-select mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm border">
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
                        <select name="fecha" id="fecha" class="custom-select mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm border">
                            <option value="">Todas las fechas</option>
                            <option value="hoy" {{ request('fecha') == 'hoy' ? 'selected' : '' }}>Hoy</option>
                            <option value="semana" {{ request('fecha') == 'semana' ? 'selected' : '' }}>Últimos 7 días</option>
                            <option value="mes" {{ request('fecha') == 'mes' ? 'selected' : '' }}>Este mes</option>
                            <option value="personalizado" {{ request('fecha') == 'personalizado' ? 'selected' : '' }}>Rango personalizado</option>
                        </select>

                        {{-- Rango personalizado para Control Municipal --}}
                        <div id="rangoPersonalizado" class="hidden mt-2 p-3 bg-gray-50 rounded-md border">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label for="fecha_desde" class="block text-xs font-medium text-gray-700">Desde</label>
                                    <input type="date" name="fecha_desde" id="fecha_desde" value="{{ request('fecha_desde') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                                <div>
                                    <label for="fecha_hasta" class="block text-xs font-medium text-gray-700">Hasta</label>
                                    <input type="date" name="fecha_hasta" id="fecha_hasta" value="{{ request('fecha_hasta') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                            </div>
                        </div>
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
        <div class="px-4 py-4 sm:px-6 border-b border-gray-200">
            <h3 class="text-base font-medium text-gray-900">Panel Operativo de Incidencias Asignadas</h3>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <form action="{{ route('dashboard') }}" method="GET" id="filterForm">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                    {{-- 1. Estado Operativo --}}
                    <div>
                        <label for="estado_op" class="block text-sm font-medium text-gray-700">Estado Operativo</label>
                        <select name="estado_op" id="estado_op" class="custom-select mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm border">
                            <option value="">Todos</option>
                            <option value="pendiente_atencion" {{ request('estado_op') == 'pendiente_atencion' ? 'selected' : '' }}>Pendiente</option>
                            <option value="en_desplazamiento" {{ request('estado_op') == 'en_desplazamiento' ? 'selected' : '' }}>En desplazamiento</option>
                            <option value="en_intervencion" {{ request('estado_op') == 'en_intervencion' ? 'selected' : '' }}>En intervención</option>
                            <option value="atendida" {{ request('estado_op') == 'atendida' ? 'selected' : '' }}>Atendida</option>
                            <option value="cerrada" {{ request('estado_op') == 'cerrada' ? 'selected' : '' }}>Cerrada</option>
                        </select>
                    </div>

                    {{-- 2. Nivel de Urgencia --}}
                    <div>
                        <label for="urgencia" class="block text-sm font-medium text-gray-700">Nivel de Urgencia</label>
                        <select name="urgencia" id="urgencia" class="custom-select mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm border">
                            <option value="">Todos</option>
                            <option value="baja" {{ request('urgencia') == 'baja' ? 'selected' : '' }}>Baja</option>
                            <option value="media" {{ request('urgencia') == 'media' ? 'selected' : '' }}>Media</option>
                            <option value="alta" {{ request('urgencia') == 'alta' ? 'selected' : '' }}>Alta</option>
                            <option value="urgente" {{ request('urgencia') == 'urgente' ? 'selected' : '' }}>Crítica</option>
                        </select>
                    </div>

                    {{-- 3. Tipo de Incidencia --}}
                    <div>
                        <label for="tipo_incidencia_id" class="block text-sm font-medium text-gray-700">Tipo de Incidencia</label>
                        <select name="tipo_incidencia_id" id="tipo_incidencia_id" class="custom-select mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm border">
                            <option value="">Todos los tipos</option>
                            @foreach($tiposIncidencia as $tipo)
                                <option value="{{ $tipo->id }}" {{ request('tipo_incidencia_id') == $tipo->id ? 'selected' : '' }}>{{ $tipo->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    {{-- 4. Fecha de Asignación --}}
                    <div>
                        <label for="fecha_asignacion" class="block text-sm font-medium text-gray-700">Fecha de Asignación</label>
                        <select name="fecha_asignacion" id="fecha_asignacion" class="custom-select mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm border" onchange="toggleRangoSerenazgo(this.value)">
                            <option value="">Todas las fechas</option>
                            <option value="hoy" {{ request('fecha_asignacion') == 'hoy' ? 'selected' : '' }}>Hoy</option>
                            <option value="3dias" {{ request('fecha_asignacion') == '3dias' ? 'selected' : '' }}>Últimos 3 días</option>
                            <option value="personalizado" {{ request('fecha_asignacion') == 'personalizado' ? 'selected' : '' }}>Rango personalizado</option>
                        </select>

                        {{-- Rango personalizado para Serenazgo --}}
                        <div id="rangoPersonalizadoSerenazgo" class="hidden mt-2 p-3 bg-gray-50 rounded-md border">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label for="fecha_desde_serenazgo" class="block text-xs font-medium text-gray-700">Desde</label>
                                    <input type="date" name="fecha_desde" id="fecha_desde_serenazgo" value="{{ request('fecha_desde') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                                <div>
                                    <label for="fecha_hasta_serenazgo" class="block text-xs font-medium text-gray-700">Hasta</label>
                                    <input type="date" name="fecha_hasta" id="fecha_hasta_serenazgo" value="{{ request('fecha_hasta') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                            </div>
                        </div>
                    </div>



                    {{-- Acciones --}}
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
                            <dt class="text-sm font-medium text-gray-500 truncate">{{ $isControlMunicipal ? 'Total Registradas' : ($isSerenazgo ? 'Asignadas' : 'Total Reportadas') }}</dt>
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
                            <dt class="text-sm font-medium text-gray-500 truncate">{{ $isControlMunicipal ? 'Pendientes de Revisión' : ($isSerenazgo ? 'Pendientes' : 'En Proceso') }}</dt>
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
                            <dt class="text-sm font-medium text-gray-500 truncate">{{ $isControlMunicipal ? 'Derivadas a Serenazgo' : ($isSerenazgo ? 'En Intervención' : ($isCiudadano ? 'En Evaluación' : 'En Atención')) }}</dt>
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
                            <dt class="text-sm font-medium text-gray-500 truncate">{{ $isSerenazgo ? 'Atendidas Hoy' : ($isCiudadano ? 'Resueltas' : 'Cerradas') }}</dt>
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
                <h3 class="text-lg leading-6 font-medium text-gray-900">Incidencias Asignadas a Mi Unidad</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Listado de incidencias pendientes y en atención operativa</p>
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
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nro. Registro</th>
                            @if($isCiudadano)
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo de Incidencia</th>
                            @endif
                            @if($isControlMunicipal)
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo de Incidencia</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha de Registro</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Estado de Gestión</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prioridad</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Área de Intervención</th>
                            @elseif($isSerenazgo)
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo de Incidencia</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Fecha de Asignación</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tiempo transcurrido</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Área de Intervención</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Estado Operativo</th>
                            @endif
                            @if($isCiudadano)
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tiempo transcurrido</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Estado de Gestión</th>
                            @endif
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ $isCiudadano ? 'Monitoreo' : ($isSerenazgo ? 'Acciones de Gestión' : 'Monitoreo') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($incidenciasRecientes as $incidencia)
                        <tr>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500 font-bold">{{ $incidencia->codigo_incidencia }}</td>
                            
                            @if($isCiudadano)
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">{{ $incidencia->tipoIncidencia->nombre ?? 'N/A' }}</td>
                            @endif
                            
                            @if($isControlMunicipal)
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">{{ $incidencia->tipoIncidencia->nombre ?? 'N/A' }}</td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $incidencia->fecha_registro ? $incidencia->fecha_registro->setTimezone('America/Lima')->format('d/m/Y h:i A') : $incidencia->created_at->setTimezone('America/Lima')->format('d/m/Y h:i A') }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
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
                                    @elseif($incidencia->estado == 'no_procede')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">No Procede</span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">{{ ucfirst($incidencia->estado) }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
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
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900 font-medium">
                                        @if($incidencia->latitud && $incidencia->longitud)
                                            <a href="https://www.google.com/maps?q={{ $incidencia->latitud }},{{ $incidencia->longitud }}" 
                                               target="_blank" 
                                               class="text-blue-600 hover:text-blue-900 flex items-center">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                            @elseif($isSerenazgo)
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">{{ $incidencia->tipoIncidencia ? $incidencia->tipoIncidencia->nombre : 'N/A' }}</td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">{{ $incidencia->fecha_asignacion ? $incidencia->fecha_asignacion->setTimezone('America/Lima')->format('d/m/Y h:i A') : 'Pendiente' }}</td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @php
                                        $inicio = $incidencia->fecha_asignacion ?? $incidencia->fecha_registro ?? $incidencia->created_at;
                                        $fin = now();
                                        $minutos = $inicio ? $inicio->diffInMinutes($fin) : 0;
                                        $tiempoEnCola = \App\Models\Incidencia::formatDuracionLegible($minutos);
                                    @endphp
                                    {{ $tiempoEnCola }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900 font-medium">
                                        @if($incidencia->latitud && $incidencia->longitud)
                                            <a href="https://www.google.com/maps?q={{ $incidencia->latitud }},{{ $incidencia->longitud }}" 
                                               target="_blank" 
                                               class="text-blue-600 hover:text-blue-900 flex items-center">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                                <td class="px-4 py-4 whitespace-nowrap">
                                    @if($incidencia->asignaciones->count() > 0)
                                        @php
                                            $estadoAsignacion = $incidencia->asignaciones->first()->estado_actual;
                                            $estadoLabels = [
                                                'asignado' => 'Asignada',
                                                'en_proceso' => 'En Intervención',
                                                'finalizado' => 'Finalizada',
                                                'reasignado' => 'Reasignada',
                                                'cancelado' => 'Cancelada',
                                            ];
                                            $estadoColors = [
                                                'asignado' => 'bg-blue-100 text-blue-800',
                                                'en_proceso' => 'bg-orange-100 text-orange-800',
                                                'finalizado' => 'bg-green-100 text-green-800',
                                                'reasignado' => 'bg-purple-100 text-purple-800',
                                                'cancelado' => 'bg-red-100 text-red-800',
                                            ];
                                            $estadoLabel = $estadoLabels[$estadoAsignacion] ?? ucfirst($estadoAsignacion);
                                            $estadoColor = $estadoColors[$estadoAsignacion] ?? 'bg-gray-100 text-gray-800';
                                        @endphp
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $estadoColor }}">{{ $estadoLabel }}</span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Sin Asignar</span>
                                    @endif
                                </td>
                            @endif

                            @if($isCiudadano)
                                @php
                                    $inicio = $incidencia->fecha_registro ?? $incidencia->created_at;
                                    $fin = $incidencia->fecha_cierre ?? now();
                                    $minutos = $inicio ? $inicio->diffInMinutes($fin) : 0;
                                    $tiempoTranscurrido = \App\Models\Incidencia::formatDuracionLegible($minutos);
                                @endphp
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">{{ $tiempoTranscurrido }}</td>
                            @endif
                            @if(!$isControlMunicipal && !$isSerenazgo)
                            <td class="px-4 py-4 whitespace-nowrap">
                                @if($isCiudadano)
                                    @if($incidencia->estado == 'pendiente' || $incidencia->estado == 'en_evaluacion')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">En Evaluación</span>
                                    @elseif($incidencia->estado == 'asignado')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Asignado</span>
                                    @elseif($incidencia->estado == 'en_proceso')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">En Proceso</span>
                                    @elseif($incidencia->estado == 'atendido' || $incidencia->estado == 'cerrado')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Resuelto</span>
                                    @elseif($incidencia->estado == 'no_procede')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">No Procede</span>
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
                                    @elseif($incidencia->estado == 'no_procede')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">No Procede</span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">{{ ucfirst($incidencia->estado) }}</span>
                                    @endif
                                @endif
                            </td>
                            @endif
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                @if($isCiudadano)
                                    <div class="flex items-center space-x-4">
                                        <a href="{{ route('ciudadano.incidencias.show', $incidencia->id) }}" class="inline-flex items-center px-2 py-1 text-xs font-medium text-blue-600 bg-blue-50 border border-blue-200 rounded hover:bg-blue-100 transition-colors">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.543 7-1.274 4.057-5.064 7-9.543 7-4.477 0-8.268-2.943-9.543-7z"></path>
                                            </svg>
                                            Seguimiento
                                        </a>

                                        @if(in_array($incidencia->estado, ['pendiente', 'en_evaluacion']))
                                        @endif
                                    </div>
                                @elseif($isSerenazgo)
                                    <div class="flex items-center space-x-2">
                                        @if($incidencia->estado === 'asignado')
                                            <button onclick="iniciarAtencion({{ $incidencia->id }})" class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded text-white bg-green-600 hover:bg-green-700">
                                                <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                Iniciar Atención
                                            </button>
                                        @elseif($incidencia->estado === 'en_proceso')
                                            <a href="{{ route('serenazgo.evidencias.create', ['incidencia_id' => $incidencia->id]) }}" class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded text-white bg-blue-600 hover:bg-blue-700">
                                                <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                </svg>
                                                Registrar Evidencia
                                            </a>
                                            <button onclick="finalizarIntervencion({{ $incidencia->id }})" class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded text-white bg-purple-600 hover:bg-purple-700">
                                                <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                                            <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.543 7-1.274 4.057-5.064 7-9.543 7-4.477 0-8.268-2.943-9.543-7z"></path>
                                            </svg>
                                            Seguimiento
                                        </a>
                                        @if($incidencia->estado === 'pendiente')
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

</script>



<script>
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

    @if($isControlMunicipal)
    // Mostrar/ocultar rango de fechas personalizado (control municipal)
    var fechaSelectCM = document.getElementById('fecha');
    var rangoPersonalizadoCM = document.getElementById('rangoPersonalizado');
    if (fechaSelectCM && rangoPersonalizadoCM) {
        function toggleRangoPersonalizadoCM() {
            rangoPersonalizadoCM.classList.toggle('hidden', fechaSelectCM.value !== 'personalizado');
        }
        fechaSelectCM.addEventListener('change', toggleRangoPersonalizadoCM);
        toggleRangoPersonalizadoCM();
    }
    @endif
});
</script>
@endsection
