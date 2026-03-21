@extends('layouts.app_auth')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <a href="{{ route('control-municipal.usuarios.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium mb-4 inline-flex items-center">
            <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Volver a Gestión de Usuarios
        </a>
        <h1 class="text-3xl font-bold text-gray-900">Editar Usuario</h1>
        <p class="mt-2 text-gray-600">Actualiza los datos del usuario: {{ $usuario->name }}</p>
    </div>

    <div class="bg-white shadow sm:rounded-lg overflow-hidden">
        <form action="{{ route('control-municipal.usuarios.update', $usuario->id) }}" method="POST" class="px-4 py-5 sm:p-6 text-sm">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Rol -->
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Tipo de Usuario (Rol) <span class="text-red-500">*</span></label>
                    <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <label class="relative flex items-start p-4 cursor-pointer border rounded-lg hover:bg-gray-50 transition-colors {{ old('rol', $usuario->rol) == 'serenazgo' ? 'border-blue-500 bg-blue-50 ring-1 ring-blue-500' : 'border-gray-300' }}">
                            <div class="flex items-center h-5">
                                <input type="radio" name="rol" value="serenazgo" class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300" {{ old('rol', $usuario->rol) == 'serenazgo' ? 'checked' : '' }} required>
                            </div>
                            <div class="ml-3 flex flex-col">
                                <span class="block text-sm font-medium text-gray-900">Serenazgo</span>
                                <span class="block text-sm text-gray-500">Personal operativo de campo.</span>
                            </div>
                        </label>

                        <label class="relative flex items-start p-4 cursor-pointer border rounded-lg hover:bg-gray-50 transition-colors {{ old('rol', $usuario->rol) == 'control_municipal' ? 'border-blue-500 bg-blue-50 ring-1 ring-blue-500' : 'border-gray-300' }}">
                            <div class="flex items-center h-5">
                                <input type="radio" name="rol" value="control_municipal" class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300" {{ old('rol', $usuario->rol) == 'control_municipal' ? 'checked' : '' }} required>
                            </div>
                            <div class="ml-3 flex flex-col">
                                <span class="block text-sm font-medium text-gray-900">Control Municipal</span>
                                <span class="block text-sm text-gray-500">Personal administrativo supervisor.</span>
                            </div>
                        </label>
                    </div>
                    @error('rol') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <!-- Nombre -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nombres <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $usuario->name) }}" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    @error('name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <!-- Apellidos -->
                <div>
                    <label for="apellidos" class="block text-sm font-medium text-gray-700">Apellidos</label>
                    <input type="text" name="apellidos" id="apellidos" value="{{ old('apellidos', $usuario->apellidos) }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    @error('apellidos') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <!-- DNI -->
                <div>
                    <label for="dni" class="block text-sm font-medium text-gray-700">DNI <span class="text-red-500">*</span></label>
                    <input type="text" name="dni" id="dni" value="{{ old('dni', $usuario->dni) }}" required minlength="8" maxlength="8" pattern="\d{8}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="8 dígitos numéricos">
                    @error('dni') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Correo Electrónico <span class="text-red-500">*</span></label>
                    <input type="email" name="email" id="email" value="{{ old('email', $usuario->email) }}" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    @error('email') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="col-span-1 md:col-span-2">
                    <hr class="my-4 border-gray-200">
                    <p class="text-xs text-gray-500 mb-4">Deja los campos de contraseña en blanco si no deseas cambiarla.</p>
                </div>

                <!-- Unidad asignada (Solo Serenazgo) -->
                <div id="unidad_container" class="col-span-1 md:col-span-2 {{ old('rol', $usuario->rol) == 'control_municipal' ? 'hidden' : '' }}">
                    <label for="unidad_id" class="block text-sm font-medium text-gray-700">Asignar Unidad / Zona (Solo para Serenazgo)</label>
                    <select name="unidad_id" id="unidad_id" class="mt-1 block w-full pl-3 pr-10 py-2 border border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 rounded-md">
                        <option value="">-- Seleccionar Unidad (Opcional) --</option>
                        @foreach($unidades as $u)
                            <option value="{{ $u->id }}" {{ old('unidad_id', $unidad_actual ? $unidad_actual->id : '') == $u->id ? 'selected' : '' }}>
                                {{ $u->nombre }} ({{ ucfirst(str_replace('_', ' ', $u->tipo_unidad)) }})
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-blue-600">Las incidencias se despachan a un vehículo/unidad. El serenazgo debe estar asignado a una unidad para integrarse al mapa y dashboard.</p>
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Nueva Contraseña</label>
                    <input type="password" name="password" id="password" minlength="8" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    @error('password') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirmar Nueva Contraseña</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" minlength="8" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <div class="mt-8 pt-5 border-t border-gray-200 flex justify-end space-x-3">
                <a href="{{ route('control-municipal.usuarios.index') }}" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    Cancelar
                </a>
                <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    Actualizar Usuario
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const radios = document.querySelectorAll('input[name="rol"]');
        const unidadContainer = document.getElementById('unidad_container');

        radios.forEach(radio => {
            radio.addEventListener('change', (e) => {
                document.querySelectorAll('label:has(input[name="rol"])').forEach(label => {
                    label.classList.remove('border-blue-500', 'bg-blue-50', 'ring-1', 'ring-blue-500');
                    label.classList.add('border-gray-300');
                });
                
                if(e.target.checked) {
                    const label = e.target.closest('label');
                    label.classList.add('border-blue-500', 'bg-blue-50', 'ring-1', 'ring-blue-500');
                    label.classList.remove('border-gray-300');
                }

                // Toggle Unidad selector
                if (e.target.value === 'serenazgo') {
                    unidadContainer.classList.remove('hidden');
                } else {
                    unidadContainer.classList.add('hidden');
                }
            });
        });
    });
</script>
@endsection
