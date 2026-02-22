@extends('layouts.app_auth')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Detalle de Evidencia</h1>
                <p class="mt-2 text-gray-600">Evidencia registrada para el incidente</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('serenazgo.evidencias.edit', $evidencia->id) }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Editar
                </a>
                <a href="{{ route('serenazgo.evidencias.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Volver
                </a>
            </div>
        </div>
    </div>

    <!-- Evidence Details -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Detalles de la Evidencia</h3>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Incidente</h4>
                    <p class="mt-1 text-sm text-gray-500">{{ $evidencia->incidencia->codigo_incidencia ?? 'N/A' }}</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Tipo</h4>
                    <p class="mt-1 text-sm text-gray-500 capitalize">{{ $evidencia->tipo }}</p>
                </div>
                <div class="md:col-span-2">
                    <h4 class="text-sm font-medium text-gray-500">Descripción</h4>
                    <p class="mt-1 text-sm text-gray-500">{{ $evidencia->descripcion ?: 'Sin descripción' }}</p>
                </div>
                <div class="md:col-span-2">
                    <h4 class="text-sm font-medium text-gray-500">Fecha de Registro</h4>
                    <p class="mt-1 text-sm text-gray-500">{{ $evidencia->fecha_registro ? $evidencia->fecha_registro->format('d/m/Y H:i') : '—' }}</p>
                </div>
                @if($evidencia->ruta_archivo)
                <div class="md:col-span-2">
                    <h4 class="text-sm font-medium text-gray-500 mb-3">Contenido Multimedia</h4>
                    <div class="mt-1 bg-gray-50 rounded-lg border border-gray-200 p-4 flex justify-center">
                        @if($evidencia->tipo === 'foto')
                            <img src="{{ asset('storage/' . $evidencia->ruta_archivo) }}" alt="Evidencia de foto" class="max-h-96 rounded-lg shadow-sm border border-gray-200 object-contain">
                        @elseif($evidencia->tipo === 'video')
                            <video src="{{ asset('storage/' . $evidencia->ruta_archivo) }}" controls class="max-h-96 w-full rounded-lg shadow-sm"></video>
                        @elseif($evidencia->tipo === 'audio')
                            <audio src="{{ asset('storage/' . $evidencia->ruta_archivo) }}" controls class="w-full"></audio>
                        @else
                            <div class="text-center py-4">
                                <svg class="h-12 w-12 text-gray-400 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <p class="text-gray-500 font-medium">Documento o archivo adjunto</p>
                            </div>
                        @endif
                    </div>
                    <div class="mt-3">
                        <a href="{{ asset('storage/' . $evidencia->ruta_archivo) }}" target="_blank" class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-900">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            Descargar / Ver archivo original
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection