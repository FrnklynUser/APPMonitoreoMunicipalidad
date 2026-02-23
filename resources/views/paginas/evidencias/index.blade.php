@extends('layouts.app_auth')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Evidencias Registradas</h1>
                <p class="mt-2 text-gray-600">Visualice las evidencias adjuntadas a las intervenciones</p>
            </div>
            <a href="{{ route('serenazgo.evidencias.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Registrar Evidencia
            </a>
        </div>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Evidencias Registradas</h3>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Incidente</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Descripción</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha Registro</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($evidencias as $evidencia)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $evidencia->incidencia->codigo_incidencia ?? 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 capitalize">{{ $evidencia->tipo }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">{{ $evidencia->descripcion }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $evidencia->fecha_registro ? $evidencia->fecha_registro->format('d/m/Y H:i') : '—' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <a href="{{ route('serenazgo.evidencias.show', $evidencia->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Ver</a>
                                <a href="{{ route('serenazgo.evidencias.edit', $evidencia->id) }}" class="text-blue-600 hover:text-blue-900 mr-3">Editar</a>
                                <form action="{{ route('serenazgo.evidencias.destroy', $evidencia->id) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Está seguro de eliminar esta evidencia?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                                No hay evidencias registradas aún.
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
                        Mostrando <span class="inline-flex items-center justify-center px-2 py-0.5 min-w-[2rem] rounded-md text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200 shadow-sm mx-1">{{ $evidencias->total() }}</span> registros en total
                    </div>
                    {{ $evidencias->links('vendor.pagination.tailwind_custom') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection