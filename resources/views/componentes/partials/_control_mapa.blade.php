<div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
    <div class="px-6 py-5 sm:px-8 border-b border-gray-200">
        <h3 class="text-xl leading-6 font-bold text-gray-900">
            SECCIÓN 1: MAPA DE CALOR DE INCIDENCIAS
        </h3>
        <p class="mt-1 text-sm text-gray-500">Concentración de incidencias por zona para análisis de patrones y despliegue táctico</p>
    </div>
    <div class="p-4">
        <div id="map" style="height: 400px; width: 100%; background-color: #e5e7eb; border-radius: 0.5rem; position: relative; z-index: 1;"></div>

        <!-- Heatmap Legend -->
        <div class="mt-4">
            <div class="flex items-center justify-between text-sm">
                <span class="text-gray-700">Baja concentración</span>
                <div class="flex-1 mx-4 h-4 rounded" style="background: linear-gradient(to right, blue, cyan, lime, yellow, red);"></div>
                <span class="text-gray-700">Alta concentración</span>
            </div>
            <p class="mt-2 text-xs text-gray-500">Las áreas más rojas indican mayor concentración de incidencias</p>
        </div>
    </div>
</div>

<!-- Leaflet Heatmap Library - cargado después de Leaflet -->
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.heat/0.2.0/leaflet-heat.js"></script>
@endpush
