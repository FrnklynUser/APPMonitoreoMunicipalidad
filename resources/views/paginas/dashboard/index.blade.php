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
            <h1 class="text-3xl font-bold text-gray-900">Bienvenido a tu portal ciudadano</h1>
            <p class="mt-2 text-gray-600">Aquí puedes seguir tus reportes en tiempo real.</p>
        @elseif($isSerenazgo)
            <h1 class="text-3xl font-bold text-gray-900">Incidencias Asignadas para Intervención</h1>
            <p class="mt-2 text-gray-600">Atienda y registre las acciones realizadas en las incidencias asignadas a su unidad.</p>
        @elseif($isControlMunicipal)
            <h1 class="text-3xl font-bold text-gray-900">Centro de Supervisión y Coordinación</h1>
            <p class="mt-2 text-gray-600">Supervisión y derivación de incidencias registradas en el sistema.</p>
        @else
            <h1 class="text-3xl font-bold text-gray-900">Operaciones de Campo</h1>
            <p class="mt-2 text-gray-600">Panel de control y coordinación</p>
        @endif
    </div>

    @if($isCiudadano)
    {{-- Bloque Refinar Mis Incidencias (solo ciudadano) --}}
    <div class="bg-white shadow sm:rounded-lg mb-8">
        <div class="px-4 py-4 sm:px-6 border-b border-gray-200">
            <h3 class="text-base font-medium text-gray-900">Búsqueda avanzada</h3>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <form action="{{ route('dashboard') }}" method="GET" id="filterForm">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                    <div>
                        <label for="estado" class="block text-sm font-medium text-gray-700">Estado de Gestión</label>
                        <select name="estado" id="estado" class="custom-select mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm border">
                            <option value="">Todas</option>
                            <option value="en_evaluacion" {{ request('estado') === 'en_evaluacion' ? 'selected' : '' }}>Pendiente</option>
                            <option value="en_proceso" {{ request('estado') === 'en_proceso' ? 'selected' : '' }}>En Intervención</option>
                            <option value="resuelto" {{ request('estado') === 'resuelto' ? 'selected' : '' }}>Resuelta</option>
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
                        </select>

                        {{-- Removed: Rango personalizado for Ciudadano --}}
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
                            <option value="pendiente" {{ request('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                            <option value="en_proceso" {{ request('estado') == 'en_proceso' ? 'selected' : '' }}>En Intervención</option>
                            <option value="atendido" {{ request('estado') == 'atendido' ? 'selected' : '' }}>Resuelta</option>
                            <option value="no_procede" {{ request('estado') == 'no_procede' ? 'selected' : '' }}>No Procede</option>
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
                        <label for="estado" class="block text-sm font-medium text-gray-700">Estado de Gestión</label>
                        <select name="estado" id="estado" class="custom-select mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm border">
                            <option value="">Todos</option>
                            <option value="asignado" {{ request('estado') == 'asignado' ? 'selected' : '' }}>Pendiente</option>
                            <option value="en_proceso" {{ request('estado') == 'en_proceso' ? 'selected' : '' }}>En Intervención</option>
                            <option value="atendido" {{ request('estado') == 'atendido' ? 'selected' : '' }}>Resuelta</option>
                        </select>
                    </div>

                    {{-- 2. Unidad de Intervención (Dinamizado) --}}
                    <div>
                        <label for="unidad_id" class="block text-sm font-medium text-gray-700">Unidad de Intervención</label>
                        <select name="unidad_id" id="unidad_id" class="custom-select mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm border">
                            <option value="">Todas mis unidades</option>
                            @if(isset($userUnidadesFiltro))
                                @foreach($userUnidadesFiltro as $u)
                                    <option value="{{ $u->id }}" {{ request('unidad_id') == $u->id ? 'selected' : '' }}>
                                        {{ $u->nombre }}
                                    </option>
                                @endforeach
                            @endif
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

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <!-- Total Incidents Card -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-md transition-all duration-300">
            <!-- Decorative Blob -->
            <div class="absolute -top-10 -right-10 w-40 h-40 bg-indigo-50 rounded-full group-hover:scale-110 transition-transform duration-500"></div>
            
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-4">
                        <div class="w-14 h-14 bg-indigo-600 rounded-2xl flex-shrink-0 flex items-center justify-center shadow-lg shadow-indigo-100 group-hover:rotate-3 transition-transform">
                            <svg class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <p class="text-sm font-medium text-slate-500 leading-tight">
                            {{ $isControlMunicipal ? 'Total registradas' : ($isSerenazgo ? 'Total asignadas' : 'Total reportadas') }}
                        </p>
                    </div>
                    <h3 class="text-4xl font-bold text-slate-900 leading-none">
                        {{ $totalIncidencias }}
                    </h3>
                </div>
                <div class="pt-2 flex items-center">
                    <span class="text-sm font-semibold text-indigo-600">
                        {{ $isControlMunicipal ? 'Estadística global' : ($isSerenazgo ? 'Mis asignaciones' : 'Resumen de reportes') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Active Incidents Card -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-md transition-all duration-300">
            <!-- Decorative Blob -->
            <div class="absolute -top-10 -right-10 w-40 h-40 bg-amber-50 rounded-full group-hover:scale-110 transition-transform duration-500"></div>
            
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-4">
                        <div class="w-14 h-14 bg-amber-500 rounded-2xl flex-shrink-0 flex items-center justify-center shadow-lg shadow-amber-100 group-hover:rotate-3 transition-transform">
                            <svg class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <p class="text-sm font-medium text-slate-500 leading-tight">Pendientes</p>
                    </div>
                    <h3 class="text-4xl font-bold text-slate-900 leading-none">
                        {{ $incidenciasActivas }}
                    </h3>
                </div>
                <div class="pt-2 flex items-center">
                    <span class="text-sm font-semibold text-amber-600">
                        {{ $isControlMunicipal ? 'Por derivar' : ($isSerenazgo ? 'Por atender' : 'Requiere atención') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Assigned Incidents Card -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-md transition-all duration-300">
            <!-- Decorative Blob -->
            <div class="absolute -top-10 -right-10 w-40 h-40 bg-violet-50 rounded-full group-hover:scale-110 transition-transform duration-500"></div>
            
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-4">
                        <div class="w-14 h-14 bg-violet-500 rounded-2xl flex-shrink-0 flex items-center justify-center shadow-lg shadow-violet-100 group-hover:rotate-3 transition-transform">
                            <svg class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <p class="text-sm font-medium text-slate-500 leading-tight">En intervención</p>
                    </div>
                    <h3 class="text-4xl font-bold text-slate-900 leading-none">
                        {{ $incidenciasAsignadas }}
                    </h3>
                </div>
                <div class="pt-2 flex items-center">
                    <span class="text-sm font-semibold text-violet-600">
                        {{ $isControlMunicipal ? 'Supervisión activa' : ($isSerenazgo ? 'En curso' : 'Personal desplazado') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Closed Incidents Card -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-md transition-all duration-300">
            <!-- Decorative Blob -->
            <div class="absolute -top-10 -right-10 w-40 h-40 bg-emerald-50 rounded-full group-hover:scale-110 transition-transform duration-500"></div>
            
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-4">
                        <div class="w-14 h-14 bg-emerald-500 rounded-2xl flex-shrink-0 flex items-center justify-center shadow-lg shadow-emerald-100 group-hover:rotate-3 transition-transform">
                            <svg class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <p class="text-sm font-medium text-slate-500 leading-tight">Resueltas</p>
                    </div>
                    <h3 class="text-4xl font-bold text-slate-900 leading-none">
                        {{ $incidenciasCerradas }}
                    </h3>
                </div>
                <div class="pt-2 flex items-center">
                    <span class="text-sm font-semibold text-emerald-600">
                        {{ $isControlMunicipal ? 'Incidencias resueltas' : ($isSerenazgo ? 'Atenciones cerradas' : 'Casos finalizados') }}
                    </span>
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
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Historial completo de tus reportes.</p>
            @elseif($isSerenazgo)
                <h3 class="text-lg leading-6 font-medium text-gray-900">Incidencias Asignadas a Mi Unidad</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Listado de incidencias pendientes y en atención operativa.</p>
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
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tiempo transcurrido</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Estado de Gestión</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Tiempo de Respuesta</th>
                            @endif
                            @if($isControlMunicipal)
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo de Incidencia</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha de registro</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Estado de Gestión</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prioridad</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Área de Intervención</th>
                            @elseif($isSerenazgo)
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Tipo de Incidencia</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Fecha de Asignación</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Área de Intervención</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Estado de Gestión</th>
                            @endif
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">{{ $isCiudadano ? 'Monitoreo' : ($isSerenazgo ? 'Monitoreo' : 'Monitoreo') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($incidenciasRecientes as $incidencia)
                        @php
                            if($incidencia->estado == 'pendiente' || $incidencia->estado == 'en_evaluacion') {
                                $unifiedEstadoLabel = 'Pendiente';
                                $unifiedEstadoColor = 'bg-yellow-100 text-yellow-800';
                            } elseif($incidencia->estado == 'asignado') {
                                $unifiedEstadoLabel = 'Asignada';
                                $unifiedEstadoColor = 'bg-blue-100 text-blue-800';
                            } elseif($incidencia->estado == 'en_proceso') {
                                $unifiedEstadoLabel = 'En Intervención';
                                $unifiedEstadoColor = 'bg-purple-100 text-purple-800';
                            } elseif(in_array($incidencia->estado, ['atendido', 'cerrado', 'finalizado'])) {
                                $unifiedEstadoLabel = 'Resuelta';
                                $unifiedEstadoColor = 'bg-green-100 text-green-800';
                            } elseif($incidencia->estado == 'no_procede') {
                                $unifiedEstadoLabel = 'No Procede';
                                $unifiedEstadoColor = 'bg-red-100 text-red-800';
                            } else {
                                $unifiedEstadoLabel = ucfirst($incidencia->estado);
                                $unifiedEstadoColor = 'bg-gray-100 text-gray-800';
                            }
                        @endphp
                        <tr>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500 font-bold">{{ $incidencia->codigo_incidencia }}</td>
                            
                            @if($isCiudadano)
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">{{ $incidencia->tipoIncidencia->nombre ?? 'N/A' }}</td>
                                @php
                                    $inicio = $incidencia->fecha_registro ?? $incidencia->created_at;
                                    $fin = $incidencia->fecha_cierre ?? now();
                                    $minutos = $inicio ? $inicio->diffInMinutes($fin) : 0;
                                    $tiempoTranscurrido = \App\Models\Incidencia::formatDuracionLegible($minutos);
                                @endphp
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">{{ $tiempoTranscurrido }}</td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $unifiedEstadoColor }}">{{ $unifiedEstadoLabel }}</span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @if($incidencia->asignaciones->count() > 0)
                                        @php
                                            $fechaRegistro = $incidencia->fecha_registro ?? $incidencia->created_at;
                                            $fechaAsignacion = $incidencia->asignaciones->first()->fecha_asignacion;
                                            $horaAsignacion = $incidencia->asignaciones->first()->hora_asignacion;

                                            if ($fechaAsignacion && $horaAsignacion) {
                                                $fechaAsignacionCompleta = \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $fechaAsignacion->format('Y-m-d') . ' ' . $horaAsignacion->format('H:i:s'));
                                                $minutosRespuesta = $fechaRegistro->diffInMinutes($fechaAsignacionCompleta);
                                                $tiempoRespuesta = \App\Models\Incidencia::formatDuracionLegible($minutosRespuesta);
                                            } elseif ($fechaAsignacion) {
                                                $minutosRespuesta = $fechaRegistro->diffInMinutes($fechaAsignacion);
                                                $tiempoRespuesta = \App\Models\Incidencia::formatDuracionLegible($minutosRespuesta);
                                            } else {
                                                $tiempoRespuesta = 'N/A';
                                            }
                                        @endphp
                                        {{ $tiempoRespuesta }}
                                    @else
                                        <span class="text-gray-400">Pendiente</span>
                                    @endif
                                </td>
                            @endif
                            
                            @if($isControlMunicipal)
                                <td class="px-2 py-4 whitespace-nowrap text-sm text-gray-500">{{ $incidencia->tipoIncidencia->nombre ?? 'N/A' }}</td>
                                <td class="px-2 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $incidencia->fecha_registro ? $incidencia->fecha_registro->format('d/m/Y H:i') : ($incidencia->created_at ? $incidencia->created_at->format('d/m/Y H:i') : 'N/A') }}
                                </td>
                                <td class="px-2 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $unifiedEstadoColor }}">{{ $unifiedEstadoLabel }}</span>
                                </td>
                                <td class="px-2 py-4 whitespace-nowrap">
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
                                <td class="px-2 py-4 whitespace-nowrap">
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
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $unifiedEstadoColor }}">{{ $unifiedEstadoLabel }}</span>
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
                                            Visualizar
                                        </a>

                                        @if(in_array($incidencia->estado, ['pendiente', 'en_evaluacion']))
                                        @endif
                                    </div>
                                @elseif($isSerenazgo)
                                    <div class="flex items-center space-x-2">
                                        @php
                                            $assignmentEstado = $incidencia->asignaciones->count() > 0 ? $incidencia->asignaciones->first()->estado_actual : null;
                                            // Solo considerar evidencias registradas por la unidad (unidad_id no nulo)
                                            $hasEvidence = $incidencia->evidencias->whereNotNull('unidad_id')->count() > 0;
                                            $evidenciaAtendida = $incidencia->evidencias->whereNotNull('unidad_id')->first();
                                        @endphp
                                        @if($hasEvidence)
                                            {{-- Ya hay evidencia operativa: mostrar botón Atendido --}}
                                            <a href="{{ route('serenazgo.evidencias.index') }}"
                                               class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-md hover:bg-red-100 transition-colors">
                                                <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                Atendido
                                            </a>
                                        @elseif($assignmentEstado === 'asignado')
                                            {{-- Estado Asignado: Debe iniciar atención primero --}}
                                            <button type="button" onclick="iniciarAtencion({{ $incidencia->id }})"
                                               class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 border border-blue-200 rounded-md hover:bg-blue-100 transition-colors">
                                                <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                Iniciar Atención
                                            </button>
                                        @elseif($assignmentEstado === 'en_proceso')
                                            {{-- Estado En Proceso: Ya puede registrar evidencia --}}
                                            <a href="{{ route('serenazgo.evidencias.create', ['incidencia_id' => $incidencia->id]) }}"
                                               class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-indigo-600 bg-indigo-50 border border-indigo-200 rounded-md hover:bg-indigo-100 transition-colors">
                                                <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                </svg>
                                                Registrar Evidencia
                                            </a>
                                        @else
                                            {{-- Cualquier otro estado, botón genérico --}}
                                            <a href="{{ route('serenazgo.evidencias.index') }}"
                                               class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 border border-blue-200 rounded-md hover:bg-blue-100 transition-colors">
                                                <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                Atender
                                            </a>
                                        @endif

                                    </div>
                                @endif
                                @if($isControlMunicipal)
                                    <div class="flex items-center space-x-2">
                                        @if(in_array($incidencia->estado, ['pendiente', 'en_evaluacion']))
                                            <a href="{{ route('control-municipal.asignaciones.index') }}" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-green-700 bg-green-50 border border-green-200 rounded-md hover:bg-green-100 transition-colors">
                                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                                Atender
                                            </a>
                                        @else
                                            <a href="{{ route('control-municipal.incidencias.show', $incidencia->id) }}" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-blue-700 bg-blue-50 border border-blue-200 rounded-md hover:bg-blue-100 transition-colors">
                                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.543 7-1.274 4.057-5.064 7-9.543 7-4.477 0-8.268-2.943-9.543-7z"></path></svg>
                                                Visualizar
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ $isControlMunicipal ? 6 : ($isCiudadano ? 6 : 6) }}" class="px-6 py-12 text-center text-sm text-gray-500">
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


<!-- Modal de Confirmación para Serenazgo -->
<div id="serenazgoConfirmModal" class="fixed inset-0 hidden overflow-y-auto" style="z-index: 9999;" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeSerenazgoModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-100">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div id="serenazgoModalIcon" class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full sm:mx-0 sm:h-10 sm:w-10">
                        <!-- Icon will be inserted by JS -->
                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                        <h3 class="text-lg leading-6 font-bold text-gray-900" id="serenazgoModalTitle">Confirmar Acción</h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-500" id="serenazgoModalMessage"></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-gray-100">
                <button type="button" id="serenazgoModalConfirmBtn" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 text-base font-medium text-white sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                    Confirmar
                </button>
                <button type="button" onclick="closeSerenazgoModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                    Cancelar
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let serenazgoCallback = null;

function showModal(title, message, callback, type = 'info') {
    const modal = document.getElementById('serenazgoConfirmModal');
    const titleEl = document.getElementById('serenazgoModalTitle');
    const messageEl = document.getElementById('serenazgoModalMessage');
    const iconEl = document.getElementById('serenazgoModalIcon');
    const confirmBtn = document.getElementById('serenazgoModalConfirmBtn');
    
    titleEl.textContent = title;
    messageEl.textContent = message;
    serenazgoCallback = callback;
    
    // Set colors based on type
    if (type === 'warning' || type === 'danger') {
        iconEl.className = 'mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10';
        iconEl.innerHTML = '<svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path></svg>';
        confirmBtn.className = 'w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 sm:ml-3 sm:w-auto sm:text-sm transitions-colors';
    } else {
        iconEl.className = 'mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10';
        iconEl.innerHTML = '<svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
        confirmBtn.className = 'w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 sm:ml-3 sm:w-auto sm:text-sm transitions-colors';
    }
    
    confirmBtn.onclick = function() {
        if (serenazgoCallback) serenazgoCallback();
        closeSerenazgoModal();
    };
    
    modal.classList.remove('hidden');
}

function closeSerenazgoModal() {
    document.getElementById('serenazgoConfirmModal').classList.add('hidden');
}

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

@endsection
