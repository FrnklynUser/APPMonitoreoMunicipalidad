<div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
    <div class="px-6 py-5 sm:px-8 border-b border-gray-200">
        <h3 class="text-xl leading-6 font-bold text-gray-900">
            SECCIÓN 1: MAPA DE GESTIÓN EN TIEMPO REAL
        </h3>
        <p class="mt-1 text-sm text-gray-500">Ubicación de incidencias y unidades de serenazgo para despliegue táctico</p>
    </div>
    <div class="p-4">
        <div id="map" style="height: 400px; width: 100%; background-color: #e5e7eb; border-radius: 0.5rem; position: relative; z-index: 1;"></div>

        <!-- Map Legend -->
        <div class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
            <div class="flex items-center">
                <div class="w-3 h-3 bg-red-500 rounded-full mr-2"></div>
                <span class="text-gray-700">Pendiente</span>
            </div>
            <div class="flex items-center">
                <div class="w-3 h-3 bg-blue-500 rounded-full mr-2"></div>
                <span class="text-gray-700">Asignada</span>
            </div>
            <div class="flex items-center">
                <div class="w-3 h-3 bg-purple-500 rounded-full mr-2"></div>
                <span class="text-gray-700">En Proceso</span>
            </div>
            <div class="flex items-center">
                <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                <span class="text-gray-700">Unidad Disponible</span>
            </div>
        </div>
    </div>
</div>
