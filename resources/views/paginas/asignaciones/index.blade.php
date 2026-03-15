@extends('layouts.app_auth')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Gestión Estratégica de Asignaciones Operativas</h1>
                <p class="mt-2 text-gray-600">Administración y supervisión de la asignación de unidades de serenazgo a incidencias registradas en el sistema.</p>
            </div>
        </div>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Incidencias Pendientes de Asignación</h3>
            <p class="mt-1 text-sm text-gray-500">Incidencias reportadas por ciudadanos que requieren asignación de unidades operativas.</p>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Código de Incidencia</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo de Incidencia</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha de Registro</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Zona</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones de Gestión</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($incidenciasPendientes as $incidencia)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-bold">{{ $incidencia->codigo_incidencia }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $incidencia->tipoIncidencia->nombre ?? 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $incidencia->fecha_registro ? $incidencia->fecha_registro->setTimezone('America/Lima')->format('d/m/Y h:i A') : 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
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
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                @if(auth()->user()->rol === 'control_municipal')
                                <div class="flex flex-col sm:flex-row sm:space-x-2 space-y-1 sm:space-y-0">
                                    <a href="{{ route('control-municipal.asignaciones.create', ['incidencia_id' => $incidencia->id]) }}" class="inline-flex items-center px-3 py-1 text-xs font-medium text-green-600 bg-green-50 border border-green-200 rounded hover:bg-green-100 transition-colors">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                        </svg>
                                        Asignar Unidad
                                    </a>
                                    <a href="{{ route('control-municipal.incidencias.show', $incidencia->id) }}" class="inline-flex items-center px-3 py-1 text-xs font-medium text-blue-600 bg-blue-50 border border-blue-200 rounded hover:bg-blue-100 transition-colors">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.543 7-1.274 4.057-5.064 7-9.543 7-4.477 0-8.268-2.943-9.543-7z"></path>
                                        </svg>
                                        Ver Detalles
                                    </a>
                                </div>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                                No hay incidencias pendientes de asignación.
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
                        Mostrando <span class="font-medium">{{ $incidenciasPendientes->count() }}</span> de <span class="font-medium">{{ $incidenciasPendientes->total() }}</span> incidencias pendientes
                    </div>
                    {{ $incidenciasPendientes->links('vendor.pagination.tailwind_custom') }}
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
    let currentDeleteId = null;
    let currentActionCallback = null;

    function openAnularModal(id, codigoIncidencia) {
        currentDeleteId = id;
        showModal(
            'Anular Asignación',
            `¿Está seguro de que desea anular la asignación del incidente ${codigoIncidencia}?<br><br>Esta acción no se puede deshacer. La unidad quedará liberada para otras asignaciones.`,
            function() {
                if (currentDeleteId) {
                    document.getElementById('delete-form-' + currentDeleteId).submit();
                }
            },
            'danger'
        );
    }

    function showModal(title, message, callback, type = 'info') {
        const modal = document.getElementById('customConfirmModal');
        const modalTitle = document.getElementById('modal-title');
        const modalMessage = document.getElementById('modalMessage');
        const modalIcon = document.getElementById('modalIcon');
        const confirmBtn = document.getElementById('modalConfirmBtn');
        
        modalTitle.textContent = title;
        modalMessage.innerHTML = message;
        currentActionCallback = callback;
        confirmBtn.onclick = confirmAction;
        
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
                <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
            `;
            modalTitle.className = 'text-lg leading-6 font-bold text-gray-900';
            confirmBtn.className = 'w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm transition-colors';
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
</script>
@endsection