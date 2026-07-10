<div class="bg-white shadow overflow-hidden sm:rounded-lg">
    <div class="px-6 py-5 sm:px-8 border-b border-gray-200">
        <h3 class="text-xl leading-6 font-bold text-gray-900">
            SECCIÓN 4: ESTADO DE UNIDADES DE SERENAZGO
        </h3>
        <p class="mt-1 text-sm text-gray-500">Estado actual de las unidades disponibles.</p>
    </div>
    <div class="p-6">
        <div class="mx-auto w-full max-w-5xl">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Available Units -->
                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 001.414 0l4-4z" />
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
