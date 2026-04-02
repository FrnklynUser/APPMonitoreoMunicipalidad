@extends('layouts.app_auth')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center">
        <div class="mb-4 md:mb-0">
            <h1 class="text-3xl font-bold text-gray-900 text-pretty">Editar Usuario</h1>
            <p class="mt-2 text-gray-600">Actualiza los datos del usuario: {{ $usuario->name }}</p>
        </div>
        <a href="{{ route('control-municipal.usuarios.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
            <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Volver
        </a>
    </div>

    <div class="bg-white shadow sm:rounded-lg overflow-hidden">
        <form action="{{ route('control-municipal.usuarios.update', $usuario->id) }}" method="POST" class="px-4 py-5 sm:p-6 text-sm">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Rol -->
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tipo de Usuario (Rol) <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <label class="relative flex items-start p-4 cursor-pointer border rounded-xl hover:bg-gray-50 transition-all duration-200 group {{ old('rol', $usuario->rol) == 'serenazgo' ? 'border-blue-500 bg-blue-50 ring-2 ring-blue-500/20' : 'border-gray-200' }}">
                            <div class="flex items-center h-5">
                                <input type="radio" name="rol" value="serenazgo" class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300" {{ old('rol', $usuario->rol) == 'serenazgo' ? 'checked' : '' }} required>
                            </div>
                            <div class="ml-4 flex flex-col">
                                <span class="block text-sm font-bold text-gray-900 group-hover:text-blue-700 transition-colors">Serenazgo</span>
                                <span class="block text-xs text-gray-500 mt-1">Personal operativo de campo. Recibe incidencias asignadas.</span>
                            </div>
                        </label>

                        <label class="relative flex items-start p-4 cursor-pointer border rounded-xl hover:bg-gray-50 transition-all duration-200 group {{ old('rol', $usuario->rol) == 'control_municipal' ? 'border-blue-500 bg-blue-50 ring-2 ring-blue-500/20' : 'border-gray-200' }}">
                            <div class="flex items-center h-5">
                                <input type="radio" name="rol" value="control_municipal" class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300" {{ old('rol', $usuario->rol) == 'control_municipal' ? 'checked' : '' }} required>
                            </div>
                            <div class="ml-4 flex flex-col">
                                <span class="block text-sm font-bold text-gray-900 group-hover:text-blue-700 transition-colors">Control Municipal</span>
                                <span class="block text-xs text-gray-500 mt-1">Personal administrativo supervisor. Gestiona incidencias y usuarios.</span>
                            </div>
                        </label>
                    </div>
                    @error('rol') <p class="mt-2 text-xs text-red-600 font-medium flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"/></svg>{{ $message }}</p> @enderror
                </div>

                <!-- DNI con Consulta API -->
                <div class="col-span-1">
                    <label for="dni" class="block text-sm font-bold text-gray-700 mb-1">DNI <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none transition-colors group-focus-within:text-blue-600 text-gray-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 21h7a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                        </div>
                        <input type="text" name="dni" id="dni" value="{{ old('dni', $usuario->dni) }}" required minlength="8" maxlength="8" pattern="\d{8}" 
                               oninput="gestionarConsultaDni(this.value)"
                               class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2.5 transition-all outline-none" 
                               placeholder="Ingrese 8 dígitos">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center" id="dni-spinner" style="display: none;">
                            <svg class="animate-spin h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        </div>
                    </div>
                    <div id="dni-msg" class="mt-1.5 text-[11px] text-gray-500">Puedes cambiar el DNI si hubo un error</div>
                    @error('dni') <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Email -->
                <div class="col-span-1">
                    <label for="email" class="block text-sm font-bold text-gray-700 mb-1">Correo Electrónico <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10 text-gray-400 group-focus-within:text-blue-600 transition-colors">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206" /></svg>
                        </div>
                        <input type="email" name="email" id="email" value="{{ old('email', $usuario->email) }}" required 
                               onchange="verificarExistencia('email', this.value)"
                               class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2.5 transition-all outline-none" 
                               placeholder="correo@ejemplo.com">
                    </div>
                    <div id="email-msg" class="mt-1.5 text-[11px] text-gray-500">Asegúrate de que sea institucional</div>
                    @error('email') <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Nombre -->
                <div>
                    <label for="name" class="block text-sm font-bold text-gray-700 mb-1">Nombres <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $usuario->name) }}" required 
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 outline-none transition-all" readonly>
                    @error('name') <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Apellidos -->
                <div>
                    <label for="apellidos" class="block text-sm font-bold text-gray-700 mb-1">Apellidos</label>
                    <input type="text" name="apellidos" id="apellidos" value="{{ old('apellidos', $usuario->apellidos) }}" 
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 outline-none transition-all" readonly>
                    @error('apellidos') <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p> @enderror
                </div>

                <div class="col-span-1 md:col-span-2">
                    <hr class="my-4 border-gray-200">
                    <div class="flex items-center space-x-2 text-blue-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <p class="text-xs font-bold">Configuración de Seguridad y Asignación</p>
                    </div>
                    <p class="text-[11px] text-gray-500 mt-1">Deja los campos de contraseña en blanco si no deseas cambiarla.</p>
                </div>

                <!-- Password -->
                <div class="col-span-1">
                    <label for="password" class="block text-sm font-bold text-gray-700 mb-1">Nueva Contraseña</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400 group-focus-within:text-blue-600 transition-colors">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                        </div>
                        <input type="password" name="password" id="password" minlength="8" 
                               class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 pr-10 p-2.5 outline-none transition-all">
                        <button type="button" onclick="togglePassword('password', 'eye-1')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-blue-600 transition-colors">
                            <svg id="eye-1" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                        </button>
                    </div>
                    @error('password') <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Confirm Password -->
                <div class="col-span-1">
                    <label for="password_confirmation" class="block text-sm font-bold text-gray-700 mb-1">Confirmar Nueva Contraseña</label>
                    <div class="relative">
                         <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400 group-focus-within:text-blue-600 transition-colors">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <input type="password" name="password_confirmation" id="password_confirmation" minlength="8" 
                               class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 pr-10 p-2.5 outline-none transition-all">
                        <button type="button" onclick="togglePassword('password_confirmation', 'eye-2')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-blue-600 transition-colors">
                            <svg id="eye-2" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                        </button>
                    </div>
                </div>

                <!-- Unidad asignada (Solo Serenazgo) -->
                <div id="unidad_container" class="col-span-1 md:col-span-2 {{ old('rol', $usuario->rol) == 'control_municipal' ? 'hidden' : '' }}">
                    <label for="unidad_id" class="block text-sm font-bold text-gray-700 mb-1">Asignar Unidad / Zona (Solo para Serenazgo)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400 group-focus-within:text-blue-600 z-10">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                        </div>
                        <select name="unidad_id" id="unidad_id" class="mt-1 block w-full pl-10 pr-10 py-2.5 text-sm border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 rounded-lg shadow-sm border outline-none">
                            <option value=""> Seleccionar Unidad </option>
                            @foreach($unidades as $u)
                                <option value="{{ $u->id }}" {{ old('unidad_id', $unidad_actual ? $unidad_actual->id : '') == $u->id ? 'selected' : '' }}>
                                    {{ $u->nombre }} ({{ $u->tipo_unidad_formatted }}) - Sereno: {{ $u->usuario ? $u->usuario->name . ' ' . $u->usuario->apellidos : 'Sin Asignacion por el Momento' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <p class="mt-1.5 text-[11px] text-blue-600 font-medium flex items-center">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        Cambiar la unidad reasignará al oficial a un nuevo sector de monitoreo.
                    </p>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-gray-100 flex justify-end space-x-3">
                <a href="{{ route('control-municipal.usuarios.index') }}" class="inline-flex justify-center py-2.5 px-6 border border-gray-300 shadow-sm text-sm font-bold rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition-all active:scale-95">
                    Cancelar
                </a>
                <button type="submit" id="submitBtn" class="inline-flex justify-center py-2.5 px-6 border border-transparent shadow-lg text-sm font-bold rounded-lg text-white bg-blue-600 hover:bg-blue-700 focus:outline-none transition-all active:scale-95 transform">
                    Actualizar Usuario
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const USUARIO_ID = "{{ $usuario->id }}";
    let dniLookupTimeout = null;

    function gestionarConsultaDni(val) {
        const dni = val.trim();
        const nameInput = document.getElementById('name');
        const apellidosInput = document.getElementById('apellidos');
        const spinner = document.getElementById('dni-spinner');
        const msg = document.getElementById('dni-msg');
        const submitBtn = document.getElementById('submitBtn');

        if (dni.length < 8) {
            msg.textContent = 'Puedes cambiar el DNI si hubo un error';
            msg.className = 'mt-1.5 text-[11px] text-gray-500';
            spinner.style.display = 'none';
            return;
        }

        if (dni.length === 8 && /^\d{8}$/.test(dni)) {
            clearTimeout(dniLookupTimeout);
            dniLookupTimeout = setTimeout(async () => {
                // 1. Verificar existencia local primero (excluyendo este usuario)
                try {
                    const checkResp = await fetch(`/api/usuarios/verificar?dni=${dni}`);
                    const checkData = await checkResp.json();
                    
                    if (checkData.exists && dni != "{{ $usuario->dni }}") {
                        msg.innerHTML = '<span class="text-red-600 font-bold">⚠ Este DNI ya está registrado por otro usuario.</span>';
                        msg.className = 'mt-1.5 text-[11px]';
                        nameInput.classList.add('bg-red-50');
                        submitBtn.disabled = true;
                        submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                        return;
                    }
                } catch (e) { console.error('Error verificando existencia', e); }

                // 2. Consultar RENIEC si el DNI cambió
                if (dni != "{{ $usuario->dni }}") {
                    spinner.style.display = 'flex';
                    msg.textContent = 'Consultando RENIEC...';
                    msg.className = 'mt-1.5 text-[11px] text-blue-600 animate-pulse font-medium';

                    fetch(`/api/reniec/${dni}`)
                        .then(r => r.json())
                        .then(data => {
                            spinner.style.display = 'none';
                            if (data.success && data.data) {
                                nameInput.value = data.data.nombres;
                                apellidosInput.value = `${data.data.apellido_paterno} ${data.data.apellido_materno}`;
                                msg.innerHTML = '<span class="text-green-600 font-bold">✓ DNI Verificado y Disponible</span>';
                                msg.className = 'mt-1.5 text-[11px]';
                                nameInput.classList.remove('bg-gray-50', 'bg-red-50');
                                nameInput.classList.add('bg-green-50/50');
                                apellidosInput.classList.remove('bg-gray-50');
                                apellidosInput.classList.add('bg-green-50/50');
                                submitBtn.disabled = false;
                                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                            } else {
                                msg.innerHTML = '<span class="text-amber-600 font-medium">DNI no hallado en RENIEC.</span>';
                                nameInput.readOnly = false;
                                apellidosInput.readOnly = false;
                            }
                        })
                        .catch(() => {
                            spinner.style.display = 'none';
                            msg.textContent = 'Error de conexión con RENIEC.';
                        });
                } else {
                    msg.textContent = 'DNI actual del usuario.';
                    msg.className = 'mt-1.5 text-[11px] text-green-600';
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            }, 500);
        }
    }

    async function verificarExistencia(field, value) {
        const msg = document.getElementById(`${field}-msg`);
        const submitBtn = document.getElementById('submitBtn');
        const valorOriginal = field == 'email' ? "{{ $usuario->email }}" : "{{ $usuario->dni }}";
        
        if (!value || value == valorOriginal) {
            msg.innerHTML = field == 'email' ? 'Asegúrate de que sea institucional' : 'Puedes cambiar el DNI si hubo un error';
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            return;
        }

        try {
            const resp = await fetch(`/api/usuarios/verificar?${field}=${value}`);
            const data = await resp.json();
            if (data.exists) {
                msg.innerHTML = `<span class="text-red-600 font-bold">⚠ Este ${field == 'email' ? 'correo' : 'DNI'} ya está en uso.</span>`;
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
            } else {
                msg.innerHTML = '<span class="text-green-600 font-medium">✓ Disponible</span>';
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        } catch (e) { console.error(e); }
    }

    function togglePassword(id, iconId) {
        const input = document.getElementById(id);
        const icon = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />';
        } else {
            input.type = 'password';
            icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />';
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const radios = document.querySelectorAll('input[name="rol"]');
        const unidadContainer = document.getElementById('unidad_container');

        radios.forEach(radio => {
            radio.addEventListener('change', (e) => {
                document.querySelectorAll('label:has(input[name="rol"])').forEach(label => {
                    label.classList.remove('border-blue-500', 'bg-blue-50', 'ring-2', 'ring-blue-500/20');
                    label.classList.add('border-gray-200');
                });
                
                if(e.target.checked) {
                    const label = e.target.closest('label');
                    label.classList.add('border-blue-500', 'bg-blue-50', 'ring-2', 'ring-blue-500/20');
                    label.classList.remove('border-gray-200');
                }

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
