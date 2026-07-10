@extends('layouts.app_auth')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Panel de Control Municipal</h1>
                <p class="mt-2 text-gray-600">Aquí puedes gestionar las incidencias y unidades de serenazgo.</p>
            </div>
        </div>
    </div>

    <!-- Include Section Partials -->
    @include('componentes.partials._control_mapa')
    @include('componentes.partials._control_estadisticas')
    @include('componentes.partials._control_unidades')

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
                                                <option value="{{ $unidad->id }}" {{ !$unidad->disponible ? 'disabled' : '' }} class="{{ !$unidad->disponible ? 'text-gray-400 bg-gray-50' : 'text-gray-900' }}">
                                                    [{{ $unidad->disponibilidad_estado }}] {{ $unidad->nombre }} ({{ $unidad->tipo_unidad_formatted }}) - Sereno: {{ $unidad->usuario ? $unidad->usuario->name . ' ' . $unidad->usuario->apellidos : 'Sin Asignación' }}
                                                </option>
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

// Función simple para inicializar el mapa de calor
function initSimpleMap() {
    console.log('Iniciando mapa de calor con incidencias...');
    
    // Esperar más tiempo para asegurar que todas las librerías se carguen
    setTimeout(function() {
        console.log('Verificando Leaflet después de timeout...');
        console.log('Leaflet disponible:', typeof L !== 'undefined');
        console.log('Heatmap disponible:', typeof L.heatLayer !== 'undefined');
        
        if (typeof L !== 'undefined') {
            try {
                var map = L.map('map').setView([-6.7714, -79.8409], 13); // Centro en Chiclayo, Perú
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(map);
                
                // Recopilar datos para el heatmap
                var heatData = [];
                
                // Añadir incidencias reales al heatmap
                @foreach($incidenciasMapa as $incidencia)
                    @if($incidencia->latitud && $incidencia->longitud)
                        console.log('Añadiendo incidencia al heatmap: {{ $incidencia->codigo_incidencia }}');
                        
                        // Añadir coordenadas al heatmap (lat, lng, intensidad)
                        // La intensidad puede ser mayor para incidencias pendientes o urgentes
                        var intensity = 0.5;
                        @if($incidencia->estado === 'pendiente')
                            intensity = 1.0; // Mayor intensidad para pendientes
                        @elseif($incidencia->estado === 'asignado')
                            intensity = 0.8;
                        @elseif($incidencia->estado === 'en_proceso')
                            intensity = 0.6;
                        @elseif($incidencia->estado === 'atendido')
                            intensity = 0.3;
                        @endif
                        
                        heatData.push([{{ $incidencia->latitud }}, {{ $incidencia->longitud }}, intensity]);
                    @endif
                @endforeach
                
                console.log('Total puntos para heatmap:', heatData.length);
                
                // Verificar si la librería de heatmap está disponible
                if (typeof L.heatLayer !== 'undefined' && heatData.length > 0) {
                    var heat = L.heatLayer(heatData, {
                        radius: 50,        // Aumentado significativamente para visibilidad a distancia
                        blur: 25,          // Mayor blur para mejor difusión a zoom alejado
                        maxZoom: 18,       // Permitir zoom más alto
                        minOpacity: 0.3,   // Opacidad mínima para visibilidad a distancia
                        max: 2.0,          // Intensidad máxima aumentada
                        gradient: {
                            0.0: 'blue',
                            0.2: 'cyan',
                            0.4: 'lime',
                            0.6: 'yellow',
                            0.8: 'orange',
                            1.0: 'red'
                        }
                    }).addTo(map);
                    
                    console.log('Heatmap creado con ' + heatData.length + ' puntos');
                } else if (heatData.length > 0) {
                    console.log('Librería heatmap no disponible, usando marcadores individuales');
                    // Fallback a marcadores individuales si heatmap no está disponible
                    @foreach($incidenciasMapa as $incidencia)
                        @if($incidencia->latitud && $incidencia->longitud)
                            L.marker([{{ $incidencia->latitud }}, {{ $incidencia->longitud }}])
                                .addTo(map)
                                .bindPopup('{{ $incidencia->codigo_incidencia }} - {{ $incidencia->tipoIncidencia->nombre ?? "N/A" }}');
                        @endif
                    @endforeach
                } else {
                    console.log('No hay datos para el mapa');
                    L.marker([-6.7714, -79.8409]).addTo(map)
                        .bindPopup('Centro de Chiclayo - No hay incidencias registradas')
                        .openPopup();
                }
                    
                console.log('Mapa creado exitosamente');
            } catch (error) {
                console.error('Error creando mapa:', error);
                document.getElementById('map').innerHTML = '<div class="p-4 bg-red-100 text-red-600">Error: ' + error.message + '</div>';
            }
        } else {
            console.error('Leaflet no está disponible después de timeout');
            document.getElementById('map').innerHTML = '<div class="p-4 bg-yellow-100 text-yellow-600">Leaflet no se pudo cargar. Verifica la conexión a internet.</div>';
        }
    }, 2000); // Aumentado a 2 segundos para dar más tiempo de carga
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
