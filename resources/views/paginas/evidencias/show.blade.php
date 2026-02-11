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
                    <h4 class="text-sm font-medium text-gray-500">Archivo</h4>
                    <div class="mt-1">
                        <a href="{{ asset('storage/' . $evidencia->ruta_archivo) }}" target="_blank" class="text-blue-600 hover:text-blue-900">
                            Ver archivo adjunto
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection