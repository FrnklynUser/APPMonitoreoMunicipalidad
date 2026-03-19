@extends('layouts.app_auth')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Registro de Evidencias de Intervención</h1>
                <p class="mt-2 text-gray-600">Documente y gestione las evidencias generadas durante la atención de incidencias asignadas a su unidad.</p>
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
            <h3 class="text-lg leading-6 font-medium text-gray-900">Evidencias de Intervenciones en Campo</h3>
            <p class="mt-1 text-sm text-gray-500">Registro operativo de evidencias generadas durante la atención de incidencias asignadas.</p>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Nro. Registro</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Tipo de Incidencia</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Hora de Intervención</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Tiempo en Atención</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Estado de Evidencia</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Acciones de Gestión</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($incidencias as $incidencia)
                        <tr>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500 font-bold">{{ $incidencia->codigo_incidencia }}</td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">{{ $incidencia->tipoIncidencia->nombre ?? 'N/A' }}</td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                @php
                                    $horaIntervencion = $incidencia->fecha_llegada 
                                        ? $incidencia->fecha_llegada->setTimezone('America/Lima') 
                                        : ($incidencia->fecha_asignacion 
                                            ? $incidencia->fecha_asignacion->setTimezone('America/Lima') 
                                            : null);
                                    
                                    if ($horaIntervencion) {
                                        $hora = $horaIntervencion->format('g.i');
                                        $periodo = $horaIntervencion->format('A') === 'AM' ? 'de la Mañana' : 'de la Noche';
                                        $horaFormateada = $hora . ' ' . $periodo;
                                    } else {
                                        $horaFormateada = 'Pendiente';
                                    }
                                @endphp
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12,6 12,12 16,14"></polyline>
                                    </svg>
                                    {{ $horaFormateada }}
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                @php
                                    $tiempos = $incidencia->getTiemposResumen();
                                    $tiempoAtencion = $tiempos['tiempo_empleado'] ?? 'N/A';
                                @endphp
                                {{ $tiempoAtencion }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                @if($incidencia->evidencias->count() > 0)
                                    @php
                                        $tipoEvidencia = $incidencia->evidencias->first()->tipo;
                                        $evidenciaIcon = '';
                                        $evidenciaLabel = '';
                                        $evidenciaColor = '';
                                        if (str_contains($tipoEvidencia, 'foto')) {
                                            $evidenciaIcon = '<svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>';
                                            $evidenciaLabel = 'Registro Fotográfico';
                                            $evidenciaColor = 'bg-blue-100 text-blue-800';
                                        } elseif (str_contains($tipoEvidencia, 'video')) {
                                            $evidenciaIcon = '<svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>';
                                            $evidenciaLabel = 'Evidencia Videográfica';
                                            $evidenciaColor = 'bg-purple-100 text-purple-800';
                                        } else {
                                            $evidenciaIcon = '<svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>';
                                            $evidenciaLabel = 'Grabación de Audio';
                                            $evidenciaColor = 'bg-green-100 text-green-800';
                                        }
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $evidenciaColor }}">
                                        {!! $evidenciaIcon !!} {{ $evidenciaLabel }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2M4 13h2m8-5v2m0 0v2m0-2h2m-2 0h-2"></path>
                                        </svg>
                                        Sin evidencia
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                @php
                                    $hasEvidence = $incidencia->evidencias->count() > 0;
                                    $evidencia = $hasEvidence ? $incidencia->evidencias->first() : null;
                                @endphp
                                <div class="flex flex-col sm:flex-row sm:space-x-2 space-y-1 sm:space-y-0">
                                    @if($hasEvidence)
                                        <div class="flex flex-col sm:flex-row sm:space-x-2 space-y-1 sm:space-y-0">
                                            <a href="{{ route('serenazgo.evidencias.show', $evidencia->id) }}" class="inline-flex items-center px-2 py-1 text-xs font-medium text-blue-600 bg-blue-50 border border-blue-200 rounded hover:bg-blue-100 transition-colors">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.543 7-1.274 4.057-5.064 7-9.543 7-4.477 0-8.268-2.943-9.543-7z"></path>
                                                </svg>
                                                Visualizar
                                            </a>
                                            <button type="button" onclick="anularEvidencia({{ $evidencia->id }})" class="inline-flex items-center px-2 py-1 text-xs font-medium text-red-600 bg-red-50 border border-red-200 rounded hover:bg-red-100 transition-colors">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                </svg>
                                                Anular
                                            </button>
                                        </div>
                                    @else
                                        <a href="{{ route('serenazgo.evidencias.create', ['incidencia_id' => $incidencia->id]) }}" class="inline-flex items-center px-3 py-1 text-xs font-medium text-green-600 bg-green-50 border border-green-200 rounded hover:bg-green-100 transition-colors">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                            Registrar Evidencia
                                        </a>
                                    @endif
                                </div>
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

<!-- Modal for Anular Evidencia -->
<div id="anularModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-center">
                <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                    <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                </div>
            </div>
            <h3 class="text-lg leading-6 font-medium text-gray-900 text-center mt-4" id="modalTitle">Anular Evidencia</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500 text-center" id="modalMessage">
                    ¿Está seguro que desea anular esta evidencia? Esta acción no se puede deshacer.
                </p>
            </div>
            <div class="flex items-center justify-center px-4 py-3 space-x-3">
                <button onclick="closeAnularModal()" class="px-4 py-2 bg-gray-300 text-gray-900 text-base font-medium rounded-md shadow-sm hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-300">
                    Cancelar
                </button>
                <button onclick="confirmAnular()" class="px-4 py-2 bg-red-600 text-white text-base font-medium rounded-md shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500" id="confirmAnularBtn">
                    Anular Evidencia
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function anularEvidencia(evidenciaId) {
    document.getElementById('anularModal').classList.remove('hidden');
    document.getElementById('confirmAnularBtn').setAttribute('data-evidencia-id', evidenciaId);
}

function closeAnularModal() {
    document.getElementById('anularModal').classList.add('hidden');
    document.getElementById('confirmAnularBtn').removeAttribute('data-evidencia-id');
}

function confirmAnular() {
    const evidenciaId = document.getElementById('confirmAnularBtn').getAttribute('data-evidencia-id');
    if (evidenciaId) {
        // Create form to submit delete request
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/serenazgo/evidencias/${evidenciaId}`;

        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        form.appendChild(methodInput);

        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (csrfToken) {
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = csrfToken.getAttribute('content');
            form.appendChild(csrfInput);
        }

        document.body.appendChild(form);
        form.submit();
    }
}

// Close modal when clicking outside
document.getElementById('anularModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeAnularModal();
    }
});
</script>
@endsection