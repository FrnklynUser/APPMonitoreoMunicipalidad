@extends('layouts.app_auth')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Gestión de Incidentes</h1>
                <p class="mt-2 text-gray-600">Listado de todos los incidentes registrados</p>
            </div>
            @can('create', App\Models\Incidencia::class)
            <a href="{{ route('ciudadano.incidencias.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Registrar Incidente
            </a>
            @endcan
            @can('create', App\Models\Asignacion::class)
            <a href="{{ route('control-municipal.asignaciones.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Asignar Unidad
            </a>
            @endcan
            @can('create', App\Models\Evidencia::class)
            <a href="{{ route('serenazgo.evidencias.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Adjuntar Evidencia
            </a>
            @endcan
        </div>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Incidentes Registrados</h3>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Código</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Usuario</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($incidencias as $incidencia)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $incidencia->codigo_incidencia }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $incidencia->tipoIncidencia->nombre ?? 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $incidencia->usuario->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $incidencia->fecha_registro ? $incidencia->fecha_registro->setTimezone('America/Lima')->format('d/m/Y h:i A') : '—' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $isCiudadanoUser = auth()->user()->rol === 'ciudadano';
                                @endphp
                                @if($isCiudadanoUser)
                                    @if($incidencia->estado == 'pendiente' || $incidencia->estado == 'en_evaluacion')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 whitespace-nowrap">En Evaluación</span>
                                    @elseif($incidencia->estado == 'asignado')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800 whitespace-nowrap">Asignado</span>
                                    @elseif($incidencia->estado == 'en_proceso')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800 whitespace-nowrap">En Proceso</span>
                                    @elseif($incidencia->estado == 'atendido' || $incidencia->estado == 'cerrado')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 whitespace-nowrap">Resuelto</span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800 whitespace-nowrap">No Procede</span>
                                    @endif
                                @else
                                    @if($incidencia->estado == 'pendiente')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pendiente</span>
                                    @elseif($incidencia->estado == 'asignado')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Asignado</span>
                                    @elseif($incidencia->estado == 'en_proceso')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">En Proceso</span>
                                    @elseif($incidencia->estado == 'atendido')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Atendido</span>
                                    @elseif($incidencia->estado == 'no_procede')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">No Procede</span>
                                    @elseif($incidencia->estado == 'cerrado')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Cerrado</span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">{{ ucfirst($incidencia->estado) }}</span>
                                    @endif
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <a href="{{ auth()->user()->rol === 'control_municipal' ? route('control-municipal.incidencias.show', $incidencia->id) : (auth()->user()->rol === 'ciudadano' ? route('ciudadano.incidencias.show', $incidencia->id) : (auth()->user()->rol === 'serenazgo' ? route('serenazgo.incidencias.show', $incidencia->id) : '#')) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Ver</a>
                                @can('update', $incidencia)<a href="{{ auth()->user()->rol === 'control_municipal' ? route('control-municipal.incidencias.edit', $incidencia->id) : (auth()->user()->rol === 'ciudadano' ? route('ciudadano.incidencias.edit', $incidencia->id) : '#') }}" class="text-blue-600 hover:text-blue-900 mr-3">Editar</a>@endcan
                                @if(auth()->user()->rol === 'control_municipal')
                                <a href="{{ route('control-municipal.asignaciones.create', ['incidencia_id' => $incidencia->id]) }}" class="text-green-600 hover:text-green-900 mr-3">Asignar Unidad</a>
                                @endif
                                <button type="button" onclick="openDeleteModal({{ $incidencia->id }}, '{{ $incidencia->codigo_incidencia }}')" class="text-red-600 hover:text-red-900">Eliminar</button>
                                <form id="delete-form-{{ $incidencia->id }}" action="{{ auth()->user()->rol === 'control_municipal' ? route('control-municipal.incidencias.destroy', $incidencia->id) : (auth()->user()->rol === 'ciudadano' ? route('ciudadano.incidencias.destroy', $incidencia->id) : '#') }}" method="POST" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
                                No hay incidentes registrados aún.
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
                        Mostrando <span class="inline-flex items-center justify-center px-2 py-0.5 min-w-[2rem] rounded-md text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200 shadow-sm mx-1">{{ $incidencias->total() }}</span> registros en total
                    </div>
                        {{ $incidencias->links('vendor.pagination.tailwind_custom') }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity backdrop-blur-sm"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                            <h3 class="text-base font-semibold leading-6 text-gray-900" id="modal-title">Eliminar Incidencia</h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500">
                                    ¿Está seguro de que desea eliminar la incidencia <span id="delete-incident-code" class="font-mono font-medium text-gray-700"></span>?
                                </p>
                                <p class="mt-2 text-sm text-red-600">
                                    Esta acción no se puede deshacer. Todos los datos asociados serán eliminados permanentemente.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                    <button type="button" id="confirmDeleteBtn" onclick="confirmDelete()" class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto transition-colors">
                        Eliminar
                    </button>
                    <button type="button" onclick="closeDeleteModal()" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">
                        Cancelar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let currentDeleteId = null;

    function openDeleteModal(id, code) {
        currentDeleteId = id;
        document.getElementById('delete-incident-code').textContent = code;
        document.getElementById('deleteModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
        document.body.style.overflow = '';
        currentDeleteId = null;
    }

    function confirmDelete() {
        if (currentDeleteId) {
            document.getElementById('delete-form-' + currentDeleteId).submit();
        }
    }

    // Close modal on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !document.getElementById('deleteModal').classList.contains('hidden')) {
            closeDeleteModal();
        }
    });

    // Close modal on backdrop click
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this || e.target.classList.contains('fixed')) {
            closeDeleteModal();
        }
    });
</script>
@endsection