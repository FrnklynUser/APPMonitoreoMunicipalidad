@extends('layouts.app_auth')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Centro de Monitoreo Municipal</h1>
                <p class="mt-2 text-gray-600">Monitoreo en tiempo real de incidencias y unidades de serenazgo</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('control-municipal.asignaciones.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Asignar Unidad
                </a>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-yellow-500 rounded-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Pendientes</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $incidencias->where('estado', 'pendiente')->count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-blue-500 rounded-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                                <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 1 1 0 000 2H6a2 2 0 100 4h2a2 2 0 100-4h2a1 1 0 100-2 2 2 0 00-2 2v11a2 2 0 002 2h6a2 2 0 002-2V5a2 2 0 00-2-2H6z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Asignados</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $incidencias->where('estado', 'asignado')->count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-purple-500 rounded-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.293l-3-3a1 1 0 00-1.414 1.414L10.586 9.5H7a1 1 0 100 2h3.586l-1.293 1.293a1 1 0 101.414 1.414l3-3a1 1 0 000-1.414z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">En Proceso</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $incidencias->where('estado', 'en_proceso')->count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-green-500 rounded-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Atendidos</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $incidencias->where('estado', 'atendido')->count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Pending Incidents Section with Filters -->
    <div class="mt-8">
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center">
                    <div>
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Incidencias Pendientes de Asignación</h3>
                        <p class="mt-1 text-sm text-gray-500">Incidencias que requieren asignación de unidad</p>
                    </div>
                    <div class="mt-4 sm:mt-0 flex flex-wrap gap-3">
                        <!-- Filter by Type -->
                        <select id="filterTipo" class="block w-full sm:w-auto pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                            <option value="">Todos los tipos</option>
                            @foreach($tiposIncidencia ?? [] as $tipo)
                                <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                            @endforeach
                        </select>
                        
                        <!-- Filter by Date -->
                        <select id="filterFecha" class="block w-full sm:w-auto pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                            <option value="">Todas las fechas</option>
                            <option value="hoy">Hoy</option>
                            <option value="semana">Esta semana</option>
                            <option value="mes">Este mes</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <!-- Pending Incidents Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Código</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ciudadano</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ubicación</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Evidencia</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="tablaIncidencias">
                        @forelse($incidencias->where('estado', 'pendiente') as $incidencia)
                        <tr class="hover:bg-gray-50" data-tipo="{{ $incidencia->tipo_incidencia_id }}">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $incidencia->codigo_incidencia }}</div>
                                <div class="text-xs text-gray-500">Precisión: {{ $incidencia->precision_gps }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    {{ $incidencia->tipoIncidencia->nombre ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-8 w-8 bg-gray-200 rounded-full flex items-center justify-center">
                                        <span class="text-xs font-medium text-gray-600">{{ substr($incidencia->usuario->name ?? 'N', 0, 1) }}</span>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $incidencia->usuario->name ?? 'N/A' }}</div>
                                        <div class="text-xs text-gray-500">{{ $incidencia->usuario->email ?? 'N/A' }}</div>
                                        <div class="text-xs text-gray-400">DNI: {{ $incidencia->usuario->dni ?? 'Pendiente' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    <a href="https://www.google.com/maps?q={{ $incidencia->latitud }},{{ $incidencia->longitud }}" 
                                       target="_blank" 
                                       class="text-blue-600 hover:text-blue-900 flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        Ver en Mapa
                                    </a>
                                    <div class="text-xs text-gray-500 mt-1">
                                        {{ number_format($incidencia->latitud, 6) }}, {{ number_format($incidencia->longitud, 6) }}
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $fotosCount = $incidencia->evidencias->where('tipo', 'foto')->count();
                                    $videosCount = $incidencia->evidencias->where('tipo', 'video')->count();
                                @endphp
                                <div class="flex items-center space-x-2">
                                    @if($fotosCount > 0)
                                        <span class="inline-flex items-center px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                            </svg>
                                            {{ $fotosCount }} fotos
                                        </span>
                                    @endif
                                    
                                    @if($videosCount > 0)
                                        <span class="inline-flex items-center px-2 py-1 text-xs font-medium bg-purple-100 text-purple-800 rounded">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            {{ $videosCount }} videos
                                        </span>
                                    @endif
                                    @if($fotosCount == 0 && $videosCount == 0)
                                        <span class="text-xs text-gray-400">Sin archivos</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $incidencia->fecha_registro ? $incidencia->fecha_registro->format('d/m/Y H:i') : '—' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-2 sm:space-y-0 sm:space-x-2">
                                    <!-- Asignación Rápida - Botones para unidades comunes -->
                                    <div class="flex flex-wrap gap-1 mb-2 sm:mb-0">
                                        @foreach($unidades->take(3) as $unidad)
                                            @if($unidad->disponible)
                                                <button onclick="asignarRapida({{ $incidencia->id }}, {{ $unidad->id }}, '{{ $incidencia->codigo_incidencia }}', '{{ $unidad->nombre }}')" 
                                                        class="inline-flex items-center px-2 py-1 text-xs font-medium rounded text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-green-500 transition-colors">
                                                    {{ $unidad->nombre }}
                                                </button>
                                            @endif
                                        @endforeach
                                    </div>
                                    
                                    <!-- Opciones adicionales -->
                                    <div class="flex items-center space-x-2">
                                        <button onclick="mostrarModalAsignacionAvanzada({{ $incidencia->id }}, '{{ $incidencia->codigo_incidencia }}')" 
                                                class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                            Avanzado
                                        </button>
                                        <a href="{{ route('control-municipal.incidencias.show', $incidencia->id) }}" 
                                           class="text-blue-600 hover:text-blue-900 text-xs">
                                            Ver
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                No hay incidencias pendientes de asignación.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Main Content - Layout Vertical: Mapa arriba, Incidencias debajo -->
    <div class="space-y-8">
        <!-- Real-time Map - Ancho Completo -->
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Mapa en Tiempo Real</h3>
                <p class="mt-1 text-sm text-gray-500">Ubicación de incidencias y unidades de serenazgo</p>
            </div>
            <div class="p-4">
                <div id="map" style="height: 400px; width: 100%; background-color: #e5e7eb; border-radius: 0.5rem; position: relative; z-index: 1;"></div>
                
                <!-- Map Legend -->
                <div class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-red-500 rounded-full mr-2"></div>
                        <span class="text-gray-700">Incidencia Pendiente</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-blue-500 rounded-full mr-2"></div>
                        <span class="text-gray-700">Incidencia Asignada</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-purple-500 rounded-full mr-2"></div>
                        <span class="text-gray-700">Incidencia en Proceso</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                        <span class="text-gray-700">Unidad Disponible</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-orange-500 rounded-full mr-2"></div>
                        <span class="text-gray-700">Unidad Ocupada</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-red-700 rounded-full mr-2"></div>
                        <span class="text-gray-700">Unidad Fuera Servicio</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Incidents Grid - Column Layout -->
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Incidencias Recientes</h3>
                <p class="mt-1 text-sm text-gray-500">Últimas incidencias reportadas</p>
            </div>
            <div class="p-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                    @forelse($incidencias->take(10) as $incidencia)
                    <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors">
                        <div class="flex flex-col h-full">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-bold text-gray-900">{{ $incidencia->codigo_incidencia }}</span>
                                @if($incidencia->estado == 'pendiente')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Pendiente</span>
                                @elseif($incidencia->estado == 'asignado')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Asignado</span>
                                @elseif($incidencia->estado == 'en_proceso')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">En Proceso</span>
                                @endif
                            </div>
                            <p class="text-sm text-gray-600 mb-2">{{ $incidencia->tipoIncidencia->nombre ?? 'N/A' }}</p>
                            <div class="flex items-center text-xs text-gray-500 mb-1">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-14 0z"/>
                                </svg>
                                {{ $incidencia->usuario->name ?? 'N/A' }}
                            </div>
                            <div class="flex items-center text-xs text-gray-500 mb-3">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ $incidencia->fecha_registro ? $incidencia->fecha_registro->format('d/m H:i') : '—' }}
                            </div>
                            <div class="mt-auto">
                                <a href="{{ route('control-municipal.incidencias.show', $incidencia->id) }}" class="block w-full text-center px-3 py-1.5 border border-gray-300 shadow-sm text-xs font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                    Ver
                                </a>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full p-4 text-center text-sm text-gray-500">
                        No hay incidencias recientes.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Units Status -->
    <div class="mt-8">
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Estado de Unidades de Serenazgo</h3>
                <p class="mt-1 text-sm text-gray-500">Estado actual de las unidades disponibles</p>
            </div>
            <div class="px-4 py-5 sm:p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Available Units -->
                    <div class="text-center">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <h4 class="text-lg font-medium text-gray-900">Disponibles</h4>
                        <p class="text-3xl font-bold text-green-600 mt-2">{{ $unidadesDisponibles ?? 0 }}</p>
                    </div>

                    <!-- Busy Units -->
                    <div class="text-center">
                        <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-8 h-8 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <h4 class="text-lg font-medium text-gray-900">Ocupadas</h4>
                        <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $unidadesOcupadas ?? 0 }}</p>
                    </div>

                    <!-- Out of Service Units -->
                    <div class="text-center">
                        <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <h4 class="text-lg font-medium text-gray-900">Fuera de Servicio</h4>
                        <p class="text-3xl font-bold text-red-600 mt-2">{{ $unidadesFueraServicio ?? 0 }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- Modal de Asignación (z-index alto para quedar por encima del mapa Leaflet) -->
    <div id="modalAsignacion" class="fixed inset-0 overflow-y-auto hidden" style="z-index: 1100;" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="cerrarModal()"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="relative z-10 inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                Asignar Unidad
                            </h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500">
                                    ¿Está seguro de asignar una unidad a la incidencia <span id="codigoIncidenciaModal" class="font-medium"></span>?
                                </p>
                                <form id="formAsignacion" action="" method="POST" class="mt-4">
                                    @csrf
                                    <div class="mb-4">
                                        <label for="unidad_id" class="block text-sm font-medium text-gray-700">Seleccionar Unidad Disponible</label>
                                        <select name="unidad_id" id="unidad_id" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                                            <option value="">Seleccione una unidad...</option>
                                            @foreach($unidades ?? [] as $unidad)
                                                @if($unidad->disponible)
                                                    <option value="{{ $unidad->id }}">{{ $unidad->nombre }} ({{ $unidad->tipo_unidad }})</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-4">
                                        <label for="mensaje" class="block text-sm font-medium text-gray-700">Mensaje para la unidad (opcional)</label>
                                        <textarea name="mensaje" id="mensaje" rows="2" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="Instrucciones o detalles adicionales..."></textarea>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" onclick="confirmarAsignacion()" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Confirmar Asignación
                    </button>
                    <button type="button" onclick="cerrarModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Cancelar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let incidenciaIdActual = null;

// Función simple para inicializar el mapa
function initSimpleMap() {
    console.log('Iniciando mapa con incidencias...');
    
    // Esperar un poco a que Leaflet se cargue completamente
    setTimeout(function() {
        console.log('Verificando Leaflet después de timeout...');
        console.log('Leaflet disponible:', typeof L !== 'undefined');
        
        if (typeof L !== 'undefined') {
            try {
                var map = L.map('map').setView([-6.7714, -79.8409], 13); // Centro en Chiclayo, Perú
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(map);
                
                // Añadir marcador de prueba
                L.marker([-6.7714, -79.8409]).addTo(map)
                    .bindPopup('Centro de Chiclayo - Mapa funcionando')
                    .openPopup();
                
                // Añadir incidencias reales
                @foreach($incidencias as $incidencia)
                    @if($incidencia->latitud && $incidencia->longitud)
                        console.log('Añadiendo incidencia: {{ $incidencia->codigo_incidencia }}');
                        
                        // Crear marcador con datos de PHP
                        var markerData = {
                            lat: {{ $incidencia->latitud }},
                            lng: {{ $incidencia->longitud }},
                            codigo: '{{ $incidencia->codigo_incidencia }}',
                            tipo: '{{ $incidencia->tipoIncidencia->nombre ?? 'N/A' }}',
                            estado: '{{ $incidencia->estado }}',
                            fecha: '{{ $incidencia->fecha_registro ? $incidencia->fecha_registro->format('d/m/Y H:i') : 'N/A' }}'
                        };
                        
                        // Definir color según estado
                        var markerColor = 'red'; // Default para pendiente
                        @if($incidencia->estado === 'asignado')
                            markerColor = 'blue';
                        @elseif($incidencia->estado === 'en_proceso')
                            markerColor = 'purple';
                        @elseif($incidencia->estado === 'atendido')
                            markerColor = 'green';
                        @endif
                        
                        // Crear icono personalizado
                        var incidentIcon = L.divIcon({
                            className: 'custom-icon',
                            html: '<div style="background-color: ' + markerColor + '; width: 24px; height: 24px; border-radius: 50%; border: 2px solid white; display: flex; align-items: center; justify-content: center; color: white; font-size: 12px; font-weight: bold;">!</div>',
                            iconSize: [24, 24],
                            iconAnchor: [12, 12]
                        });
                        
                        // Añadir marcador al mapa
                        L.marker([markerData.lat, markerData.lng], {icon: incidentIcon})
                            .addTo(map)
                            .bindPopup('<b>' + markerData.codigo + '</b><br>' + markerData.tipo + '<br>Estado: ' + markerData.estado.replace(/_/g, ' ').charAt(0).toUpperCase() + markerData.estado.replace(/_/g, ' ').slice(1) + '<br>Fecha: ' + markerData.fecha);
                    @endif
                @endforeach
                    
                console.log('Mapa con incidencias creado exitosamente');
            } catch (error) {
                console.error('Error creando mapa:', error);
                document.getElementById('map').innerHTML = '<div class="p-4 bg-red-100 text-red-600">Error: ' + error.message + '</div>';
            }
        } else {
            console.error('Leaflet no está disponible después de timeout');
            document.getElementById('map').innerHTML = '<div class="p-4 bg-yellow-100 text-yellow-600">Leaflet no se pudo cargar. Verifica la conexión a internet.</div>';
        }
    }, 1000);
}

// Iniciar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM cargado - iniciando mapa...');
    initSimpleMap();
});

// También intentar con window.onload por si acaso
window.onload = function() {
    console.log('Window loaded - verificando mapa...');
    if (typeof L === 'undefined') {
        console.log('Intentando inicializar mapa con window.onload...');
        initSimpleMap();
    }
};

// Modal functions
function mostrarModalAsignacionAvanzada(incidenciaId, codigoIncidencia) {
    incidenciaIdActual = incidenciaId;
    document.getElementById('codigoIncidenciaModal').textContent = codigoIncidencia;
    document.getElementById('formAsignacion').action = `/control-municipal/asignaciones`;
    
    // Add hidden input for incidencia_id
    let inputIncidencia = document.getElementById('incidencia_id_modal');
    if (!inputIncidencia) {
        inputIncidencia = document.createElement('input');
        inputIncidencia.type = 'hidden';
        inputIncidencia.id = 'incidencia_id_modal';
        inputIncidencia.name = 'incidencia_id';
        document.getElementById('formAsignacion').appendChild(inputIncidencia);
    }
    inputIncidencia.value = incidenciaId;
    
    document.getElementById('modalAsignacion').classList.remove('hidden');
}

function cerrarModal() {
    document.getElementById('modalAsignacion').classList.add('hidden');
    incidenciaIdActual = null;
    document.getElementById('formAsignacion').reset();
}

// Close modal on Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        cerrarModal();
        closeCustomModal();
    }
});
</script>
@endpush

<!-- Custom Confirmation Modal (z-index alto para quedar por encima del mapa Leaflet) -->
<div id="customConfirmModal" class="fixed inset-0 hidden overflow-y-auto" style="z-index: 1200;" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div id="modalBackdrop" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeCustomModal()"></div>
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
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Confirmar acción</h3>
                        <div class="mt-2">
                            <p id="modalMessage" class="text-sm text-gray-500">¿Está seguro de realizar esta acción?</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button id="modalConfirmBtn" type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm" onclick="confirmCustomAction()">Aceptar</button>
                <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" onclick="closeCustomModal()">Cancelar</button>
            </div>
        </div>
    </div>
</div>

<script>
// Custom Modal functionality for Control Municipal
let customModalCallback = null;

function showCustomModal(title, message, callback, type = 'info') {
    const modal = document.getElementById('customConfirmModal');
    const modalTitle = document.getElementById('modal-title');
    const modalMessage = document.getElementById('modalMessage');
    const modalIcon = document.getElementById('modalIcon');
    const confirmBtn = document.getElementById('modalConfirmBtn');
    
    modalTitle.textContent = title;
    modalMessage.textContent = message;
    customModalCallback = callback;
    
    if (type === 'warning') {
        modalIcon.className = 'mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-yellow-100 sm:mx-0 sm:h-10 sm:w-10';
        modalIcon.innerHTML = '<svg class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>';
        confirmBtn.className = 'w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-yellow-600 text-base font-medium text-white hover:bg-yellow-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm';
    } else {
        modalIcon.className = 'mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10';
        modalIcon.innerHTML = '<svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>';
        confirmBtn.className = 'w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm';
    }
    
    modal.classList.remove('hidden');
}

function closeCustomModal() {
    const modal = document.getElementById('customConfirmModal');
    modal.classList.add('hidden');
    customModalCallback = null;
}

function confirmCustomAction() {
    if (customModalCallback) {
        customModalCallback();
    }
    closeCustomModal();
}

// Updated asignarRapida function
function asignarRapida(incidenciaId, unidadId, codigoIncidencia, nombreUnidad) {
    showCustomModal(
        'Asignar Unidad',
        `¿Asignar ${nombreUnidad} a la incidencia ${codigoIncidencia}?\n\nLa incidencia cambiará al estado 'Asignado'.`,
        function() {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/control-municipal/asignaciones';
            
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                             document.querySelector('input[name="_token"]')?.value;
            if (csrfToken) {
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = csrfToken;
                form.appendChild(csrfInput);
            }
            
            const incidenciaInput = document.createElement('input');
            incidenciaInput.type = 'hidden';
            incidenciaInput.name = 'incidencia_id';
            incidenciaInput.value = incidenciaId;
            form.appendChild(incidenciaInput);
            
            const unidadInput = document.createElement('input');
            unidadInput.type = 'hidden';
            unidadInput.name = 'unidad_id';
            unidadInput.value = unidadId;
            form.appendChild(unidadInput);
            
            const mensajeInput = document.createElement('input');
            mensajeInput.type = 'hidden';
            mensajeInput.name = 'mensaje';
            mensajeInput.value = `Asignación rápida de ${nombreUnidad}`;
            form.appendChild(mensajeInput);
            
            document.body.appendChild(form);
            form.submit();
        },
        'warning'
    );
}

function confirmarAsignacion() {
    const unidadId = document.getElementById('unidad_id').value;
    
    if (!unidadId) {
        alert('Por favor seleccione una unidad disponible');
        return;
    }
    
    showCustomModal(
        'Confirmar Asignación',
        '¿Está seguro de asignar esta unidad? La incidencia cambiará a estado "Asignado".',
        function() {
            document.getElementById('formAsignacion').submit();
        },
        'warning'
    );
}
</script>
@endsection
