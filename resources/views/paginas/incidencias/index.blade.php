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
                Agregar Evidencia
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
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($incidencias as $incidencia)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $incidencia->codigo_incidencia }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $incidencia->tipoIncidencia->nombre ?? 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $incidencia->usuario->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $incidencia->fecha_registro ? $incidencia->fecha_registro->format('d/m/Y H:i') : '—' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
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
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <a href="{{ auth()->user()->rol === 'control_municipal' ? route('control-municipal.incidencias.show', $incidencia->id) : (auth()->user()->rol === 'ciudadano' ? route('ciudadano.incidencias.show', $incidencia->id) : (auth()->user()->rol === 'serenazgo' ? route('serenazgo.incidencias.show', $incidencia->id) : '#')) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Ver</a>
                                @can('update', $incidencia)<a href="{{ auth()->user()->rol === 'control_municipal' ? route('control-municipal.incidencias.edit', $incidencia->id) : (auth()->user()->rol === 'ciudadano' ? route('ciudadano.incidencias.edit', $incidencia->id) : '#') }}" class="text-blue-600 hover:text-blue-900 mr-3">Editar</a>@endcan
                                <form action="{{ auth()->user()->rol === 'control_municipal' ? route('control-municipal.incidencias.destroy', $incidencia->id) : (auth()->user()->rol === 'ciudadano' ? route('ciudadano.incidencias.destroy', $incidencia->id) : '#') }}" method="POST" class="inline-block" onsubmit="return confirm('¿Está seguro de eliminar este incidente?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">Eliminar</button>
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

            <!-- Pagination -->
            <div class="mt-6">
                {{ $incidencias->links() }}
            </div>
        </div>
    </div>
</div>
@endsection