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
            <h1 class="text-3xl font-bold text-gray-900">Mis Reportes</h1>
            <p class="mt-2 text-gray-600">Gestiona y dale seguimiento a tus reportes de incidencias</p>
        @elseif($isSerenazgo)
            <h1 class="text-3xl font-bold text-gray-900">Operaciones de Campo</h1>
            <p class="mt-2 text-gray-600">Gestiona las incidencias asignadas a tu unidad</p>
        @else
            <h1 class="text-3xl font-bold text-gray-900">Centro de Monitoreo</h1>
            <p class="mt-2 text-gray-600">Panel de control y coordinación de incidencias municipales</p>
        @endif
    </div>

    <!-- Distance Filter Section -->
    <div class="bg-white shadow rounded-lg mb-8">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Filtros de Búsqueda</h3>
            <form id="filterForm" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Distance Filter -->
                <div>
                    <label for="distancia" class="block text-sm font-medium text-gray-700">Distancia (km)</label>
                    <select name="distancia" id="distancia" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                        <option value="">Todas las distancias</option>
                        <option value="1">Hasta 1 km</option>
                        <option value="2">Hasta 2 km</option>
                        <option value="5">Hasta 5 km</option>
                        <option value="10">Hasta 10 km</option>
                        <option value="20">Hasta 20 km</option>
                    </select>
                </div>

                <!-- Location Filter -->
                <div>
                    <label for="ubicacion" class="block text-sm font-medium text-gray-700">Ubicación de Referencia</label>
                    <input type="text" name="ubicacion" id="ubicacion" placeholder="Ej: Plaza de Armas" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base py-2 px-3">
                </div>

                <!-- Status Filter -->
                <div>
                    <label for="estado" class="block text-sm font-medium text-gray-700">Estado</label>
                    <select name="estado" id="estado" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                        <option value="">Todos los estados</option>
                        <option value="pendiente">Pendiente</option>
                        <option value="en_proceso">En Proceso</option>
                        <option value="cerrado">Cerrado</option>
                    </select>
                </div>

                <!-- Filter Actions -->
                <div class="flex items-end space-x-2">
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.207A1 1 0 013 6.5V4z"></path>
                        </svg>
                        Filtrar
                    </button>
                    <button type="button" id="clearFilters" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Limpiar
                    </button>
                </div>
            </form>
        </div>
    </div>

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
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Incidencias</dt>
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
                            <dt class="text-sm font-medium text-gray-500 truncate">Incidentes Activos</dt>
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
                            <dt class="text-sm font-medium text-gray-500 truncate">Asignados</dt>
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
                            <dt class="text-sm font-medium text-gray-500 truncate">Cerrados</dt>
                            <dd class="text-2xl font-semibold text-gray-900">{{ $incidenciasCerradas }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent {{ $isCiudadano ? 'Reportes' : ($isSerenazgo ? 'Incidencias Asignadas' : 'Incidencias') }} Table -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            @if($isCiudadano)
                <h3 class="text-lg leading-6 font-medium text-gray-900">Mis Incidencias Reportadas</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Lista de tus reportes de incidencias</p>
            @elseif($isSerenazgo)
                <h3 class="text-lg leading-6 font-medium text-gray-900">Incidencias Asignadas</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Incidencias pendientes de atención por tu unidad</p>
            @else
                <h3 class="text-lg leading-6 font-medium text-gray-900">Estado Operativo</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Resumen de todas las incidencias del sistema</p>
            @endif
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Código</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ $isCiudadano ? 'Seguimiento' : 'Acciones' }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($incidenciasRecientes as $incidencia)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $incidencia->codigo_incidencia }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $incidencia->tipoIncidencia ? $incidencia->tipoIncidencia->nombre : 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $incidencia->created_at->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($incidencia->estado == 'pendiente')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pendiente</span>
                                @elseif($incidencia->estado == 'en_proceso')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">En Proceso</span>
                                @elseif($incidencia->estado == 'cerrado')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Cerrado</span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">{{ ucfirst($incidencia->estado) }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($isCiudadano)
                                    <a href="{{ route('ciudadano.incidencias.show', $incidencia->id) }}" class="text-indigo-600 hover:text-indigo-900 font-medium inline-flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                        </svg>
                                        Seguimiento
                                    </a>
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
                                    <a href="{{ route('control-municipal.incidencias.show', $incidencia->id) }}" class="text-indigo-600 hover:text-indigo-900 font-medium inline-flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.543 7-1.274 4.057-5.064 7-9.543 7-4.477 0-8.268-2.943-9.543-7z"></path>
                                        </svg>
                                        Ver Detalles
                                    </a>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                                No hay incidentes registrados aún.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
@if($isSerenazgo)
// Funciones para Serenazgo - Operaciones de Campo
function iniciarAtencion(incidenciaId) {
    if (confirm('¿Iniciar atención de esta incidencia? El estado cambiará a "En Proceso".')) {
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
    }
}

function finalizarIntervencion(incidenciaId) {
    if (confirm('¿Finalizar intervención? La incidencia se marcará como atendida.')) {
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
    }
}
@endif

document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.getElementById('filterForm');
    const clearFiltersBtn = document.getElementById('clearFilters');
    
    // Filter form submission
    filterForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const params = new URLSearchParams();
        
        // Add filter parameters
        for (let [key, value] of formData.entries()) {
            if (value) {
                params.append(key, value);
            }
        }
        
        // Apply filters (you would implement this logic)
        applyFilters(params);
    });
    
    // Clear filters
    clearFiltersBtn.addEventListener('click', function() {
        filterForm.reset();
        applyFilters(new URLSearchParams());
    });
    
    // Function to apply filters
    function applyFilters(params) {
        // This would typically make an AJAX request to filter incidents
        console.log('Applying filters:', Object.fromEntries(params));
        
        // For now, show a toast notification
        if (params.toString()) {
            Toast.success('Filtros aplicados correctamente');
        } else {
            Toast.info('Filtros limpiados');
        }
        
        // TODO: Implement actual filtering logic with AJAX
        // This would involve:
        // 1. Making an AJAX request to the server
        // 2. Filtering incidents by distance using GPS coordinates
        // 3. Updating the table with filtered results
    }
});
</script>
@endsection