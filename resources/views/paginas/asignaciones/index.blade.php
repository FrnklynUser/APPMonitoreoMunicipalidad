@extends('layouts.app_auth')

@section('content')
@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6" role="alert">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    </div>
@endif

@if($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6" role="alert">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span>{{ $errors->first() }}</span>
        </div>
    </div>
@endif

<div class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Gestión Estratégica de Asignaciones Operativas</h1>
                <p class="mt-2 text-gray-600">Administración y supervisión de la asignación de unidades de serenazgo a incidencias registradas en el sistema.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Volver
            </a>
        </div>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Registro Consolidado de Asignaciones</h3>
            <p class="mt-1 text-sm text-gray-500">Listado institucional de todas las incidencias con sus respectivas asignaciones operativas.</p>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nro. Registro</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Tipo de Incidencia</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Tiempo de Asignación</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unidad Asignada</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Estado Asignación</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Acciones de Gestión</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($incidencias as $incidencia)
                        <tr>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500 font-bold">{{ $incidencia->codigo_incidencia }}</td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">{{ $incidencia->tipoIncidencia->nombre ?? 'N/A' }}</td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($incidencia->asignaciones->count() > 0)
                                    @php
                                        $fechaRegistro = $incidencia->fecha_registro;
                                        $fechaAsignacion = $incidencia->asignaciones->first()->fecha_asignacion;
                                        $horaAsignacion = $incidencia->asignaciones->first()->hora_asignacion;

                                        if ($fechaAsignacion && $horaAsignacion) {
                                            $fechaAsignacionCompleta = \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $fechaAsignacion->format('Y-m-d') . ' ' . $horaAsignacion->format('H:i:s'));
                                            $minutos = $fechaRegistro->diffInMinutes($fechaAsignacionCompleta);
                                            $tiempoTranscurrido = \App\Models\Incidencia::formatDuracionLegible($minutos);
                                        } elseif ($fechaAsignacion) {
                                            $minutos = $fechaRegistro->diffInMinutes($fechaAsignacion);
                                            $tiempoTranscurrido = \App\Models\Incidencia::formatDuracionLegible($minutos);
                                        } else {
                                            $tiempoTranscurrido = 'N/A';
                                        }
                                    @endphp
                                    {{ $tiempoTranscurrido }}
                                @else
                                    @php
                                        $minutosPendiente = $incidencia->fecha_registro->diffInMinutes(now());
                                        $tiempoPendiente = \App\Models\Incidencia::formatDuracionLegible($minutosPendiente);
                                    @endphp
                                    <span class="text-orange-600">{{ $tiempoPendiente }} (pendiente)</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($incidencia->asignaciones->count() > 0)
                                    {{ $incidencia->asignaciones->first()->unidad->nombre_abreviado ?? 'N/A' }}
                                @else
                                    <span class="text-gray-400">Sin asignar</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                @if($incidencia->asignaciones->count() > 0)
                                    @php
                                        $asignacion = $incidencia->asignaciones->first();
                                        $estadoAsignacion = $asignacion->estado_actual;
                                        $estadoLabels = [
                                            'asignado' => 'Asignado',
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
                                    
                                    @if($asignacion->recibido)
                                        <div class="mt-1 flex items-center text-xs text-green-600 font-medium">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            Recibido {{ $asignacion->fecha_recepcion ? '('.$asignacion->fecha_recepcion->format('H:i').')' : '' }}
                                        </div>
                                    @elseif($estadoAsignacion === 'asignado')
                                        <div class="mt-1 flex items-center text-xs text-orange-500 animate-pulse font-medium">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            Esperando confirmación...
                                        </div>
                                    @endif
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Sin Asignar</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                @if(auth()->user()->rol === 'control_municipal')
                                <div class="flex flex-col sm:flex-row sm:space-x-2 space-y-1 sm:space-y-0">
                                    @if($incidencia->asignaciones->count() == 0)
                                        <button type="button" onclick="openAsignacionModal({{ $incidencia->id }}, '{{ $incidencia->codigo_incidencia }}', '{{ $incidencia->tipoIncidencia->nombre ?? 'N/A' }}')" class="inline-flex items-center px-3 py-1 text-xs font-medium text-green-600 bg-green-50 border border-green-200 rounded hover:bg-green-100 transition-colors">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                            </svg>
                                            Asignar Unidad
                                        </button>
                                    @elseif($incidencia->asignaciones->count() > 0)
                                        <div class="flex flex-col sm:flex-row sm:space-x-2 space-y-1 sm:space-y-0">
                                            <a href="{{ route('control-municipal.incidencias.show', $incidencia->id) }}" class="inline-flex items-center px-2 py-1 text-xs font-medium text-blue-600 bg-blue-50 border border-blue-200 rounded hover:bg-blue-100 transition-colors">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.543 7-1.274 4.057-5.064 7-9.543 7-4.477 0-8.268-2.943-9.543-7z"></path>
                                                </svg>
                                                Visualizar
                                            </a>
                                            <button type="button" onclick="openAnularModal('{{ $incidencia->asignaciones->first()->id }}', '{{ $incidencia->codigo_incidencia ?? 'N/A' }}')" class="inline-flex items-center px-2 py-1 text-xs font-medium text-red-600 bg-red-50 border border-red-200 rounded hover:bg-red-100 transition-colors">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                </svg>
                                                Anular
                                            </button>
                                        </div>
                                    @endif
                                </div>
                                @endif
                                @if($incidencia->asignaciones->count() > 0)
                                <form id="delete-form-{{ $incidencia->asignaciones->first()->id }}" action="{{ route('control-municipal.asignaciones.destroy', $incidencia->asignaciones->first()->id) }}" method="POST" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-4 py-4 text-center text-sm text-gray-500">
                                No hay incidencias registradas aún.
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
                        Mostrando <span class="font-medium">{{ $incidencias->count() }}</span> de <span class="font-medium">{{ $incidencias->total() }}</span> incidencias
                    </div>
                    {{ $incidencias->links('vendor.pagination.tailwind_custom') }}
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
                        <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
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

<!-- Asignacion Modal -->
<div id="asignacionModal" class="fixed inset-0 hidden overflow-y-auto" style="z-index: 1200;" aria-labelledby="asignacionModal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div id="asignacionModalBackdrop" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                        <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                        <h3 class="text-lg leading-6 font-bold text-gray-900" id="asignacionModal-title">Asignar Unidad</h3>
                        <div class="mt-2">
                            <p id="asignacionModalMessage" class="text-sm text-gray-500">Asignar unidad a la incidencia <span id="modal-codigo"></span> de tipo <span id="modal-tipo"></span>.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <form id="asignacionForm" action="{{ route('control-municipal.asignaciones.store') }}" method="POST" class="w-full">
                    @csrf
                    <input type="hidden" id="modal-incidencia-id" name="incidencia_id">
                    
                    <div class="space-y-4">
                        <!-- Unit Selection -->
                        <div>
                            <label for="modal-unidad-id" class="block text-sm font-medium text-gray-700 mb-2">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                                Unidad Operativa Disponible
                            </label>
                            <select name="unidad_id" id="modal-unidad-id" required class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 rounded-md">
                                <option value="">Seleccione una unidad...</option>
                                @foreach(App\Models\Unidad::with('usuario')->orderBy('disponible', 'desc')->get() as $unidad)
                                    <option value="{{ $unidad->id }}" {{ !$unidad->disponible ? 'disabled' : '' }} class="{{ !$unidad->disponible ? 'text-gray-400 bg-gray-50' : 'text-gray-900' }}">
                                        [{{ $unidad->disponibilidad_estado }}] {{ $unidad->nombre }} ({{ ucfirst(str_replace('_', ' ', $unidad->tipo_unidad)) }}) - Sereno: {{ $unidad->usuario ? $unidad->usuario->name . ' ' . $unidad->usuario->apellidos : 'Sin Asignación' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Message -->
                        <div>
                            <label for="modal-mensaje" class="block text-sm font-medium text-gray-700 mb-2">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                                Mensaje para la Unidad
                            </label>
                            <textarea name="mensaje" id="modal-mensaje" rows="3" placeholder="Describa las instrucciones específicas para la unidad asignada..." class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base py-2 px-3"></textarea>
                        </div>

                        <!-- Buttons -->
                        <div class="flex justify-end space-x-3 pt-4">
                            <button type="button" onclick="closeAsignacionModal()" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Cancelar
                            </button>
                            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                </svg>
                                Asignar Unidad
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    let currentDeleteId = null;
    let currentActionCallback = null;

    function openAsignacionModal(incidenciaId, codigo, tipo) {
        // Set modal data
        document.getElementById('modal-incidencia-id').value = incidenciaId;
        document.getElementById('modal-codigo').textContent = codigo;
        document.getElementById('modal-tipo').textContent = tipo;
        
        // Reset form
        document.getElementById('asignacionForm').reset();
        
        // Show modal
        document.getElementById('asignacionModal').classList.remove('hidden');
    }

    function closeAsignacionModal() {
        document.getElementById('asignacionModal').classList.add('hidden');
    }

    function openAnularModal(id, codigoIncidencia) {
        console.log('openAnularModal called with id:', id, 'codigo:', codigoIncidencia);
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

    // Close modals on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
            closeAsignacionModal();
        }
    });
</script>
@endsection