<div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
    <div class="px-6 py-5 sm:px-8 border-b border-gray-200">
        <h3 class="text-xl leading-6 font-bold text-gray-900">
            SECCIÓN 1: DATOS DEL REPORTANTE
        </h3>
    </div>
    <div class="px-6 py-6 sm:p-8">
                <!-- Privacy Notice -->
        <div class="mb-4 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <div class="flex items-start">
                <svg class="h-5 w-5 text-blue-600 mr-3 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div class="text-sm text-blue-800 leading-relaxed">
                    <span class="font-semibold">Aviso:</span> Los datos ingresados serán verificados mediante fuentes oficiales (RENIEC) conforme a la normativa de protección de datos personales. La información será utilizada únicamente para la gestión del presente reporte.
                </div>
            </div>
        </div>
        <h4 class="text-lg font-semibold text-gray-800 mb-4">Información del Ciudadano</h4>

        
        <!-- DNI Validation Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- DNI Input -->
            <div>
                <label for="dni" class="block text-base font-medium text-gray-700">
                    Número de DNI <span class="text-red-500">*</span>
                </label>
                <div class="mt-1 relative rounded-md shadow-sm">
                    <input 
                        type="text" 
                        name="dni" 
                        id="dni" 
                        maxlength="8" 
                        pattern="\d{8}"
                        required
                        autocomplete="off"
                        class="block w-full pr-12 border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 text-base py-3 px-4 {{ auth()->user() && auth()->user()->dni ? 'bg-gray-50' : '' }}" 
                        placeholder="Ingrese 8 dígitos"
                        value="{{ auth()->user() ? auth()->user()->dni : old('dni') }}"
                        {{ auth()->user() && auth()->user()->dni ? 'readonly' : '' }}
                    >
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center" id="dni-status">
                        @if(auth()->user() && auth()->user()->dni)
                            <svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        @endif
                    </div>
                </div>
                <p id="dni-message" class="mt-2 text-base"></p>
            </div>

            <!-- Nombres -->
            <div>
                <label for="nombres" class="block text-base font-medium text-gray-700">
                    Nombres <span class="text-red-500">*</span>
                </label>
                <div class="mt-1 relative rounded-md shadow-sm">
                    <input 
                        type="text" 
                        name="nombres" 
                        id="nombres" 
                        required
                        class="block w-full pr-12 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base py-3 px-4 {{ auth()->user() && auth()->user()->name ? 'bg-gray-50' : '' }}"
                        placeholder="Nombres completos"
                        value="{{ auth()->user() ? auth()->user()->name : old('nombres') }}"
                        {{ auth()->user() && auth()->user()->name ? 'readonly' : '' }}
                    >
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center" id="nombres-status">
                        @if(auth()->user() && auth()->user()->name)
                            <svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Apellidos -->
            <div>
                <label for="apellidos" class="block text-base font-medium text-gray-700">
                    Apellidos <span class="text-red-500">*</span>
                </label>
                <div class="mt-1 relative rounded-md shadow-sm">
                    <input 
                        type="text" 
                        name="apellidos" 
                        id="apellidos" 
                        required
                        class="block w-full pr-12 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base py-3 px-4 {{ auth()->user() && auth()->user()->apellidos ? 'bg-gray-50' : '' }}"
                        placeholder="Apellido paterno y materno"
                        value="{{ auth()->user() ? auth()->user()->apellidos : old('apellidos') }}"
                        {{ auth()->user() && auth()->user()->apellidos ? 'readonly' : '' }}
                    >
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center" id="apellidos-status">
                        @if(auth()->user() && auth()->user()->apellidos)
                            <svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-base font-medium text-gray-700">
                    Correo Electrónico <span class="text-red-500">*</span>
                </label>
                <div class="mt-1 relative rounded-md shadow-sm">
                    <input 
                        type="email" 
                        name="email" 
                        id="email" 
                        required
                        class="block w-full pr-12 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base py-3 px-4 {{ auth()->user() ? 'bg-gray-50' : '' }}"
                        placeholder="correo@ejemplo.com"
                        value="{{ auth()->user() ? auth()->user()->email : old('email') }}"
                        {{ auth()->user() ? 'readonly' : '' }}
                    >
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center" id="email-status">
                        @if(auth()->user() && auth()->user()->email)
                            <svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Domicilio -->
            <div class="md:col-span-2">
                <label for="domicilio" class="block text-base font-medium text-gray-700">
                    Domicilio <span class="text-red-500">*</span>
                </label>
                <div class="mt-1 relative rounded-md shadow-sm">
                    <input 
                        type="text" 
                        name="domicilio" 
                        id="domicilio" 
                        {{ auth()->user() && auth()->user()->domicilio ? 'required' : 'required' }}
                        class="block w-full pr-12 border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 text-base py-3 px-4 {{ auth()->user() && auth()->user()->domicilio ? 'bg-gray-50' : '' }}"
                        placeholder="Dirección de residencia"
                        value="{{ auth()->user() ? auth()->user()->domicilio : old('domicilio') }}"
                        {{ auth()->user() && auth()->user()->domicilio ? 'readonly' : '' }}
                    >
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center" id="domicilio-status">
                        @if(auth()->user() && auth()->user()->domicilio)
                            <svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // DNI Validation - Auto lookup when 8 digits entered
    const dniInput = document.getElementById('dni');
    const nombresInput = document.getElementById('nombres');
    const apellidosInput = document.getElementById('apellidos');
    const dniStatus = document.getElementById('dni-status');
    const dniMessage = document.getElementById('dni-message');
    let dniValidated = false;
    let dniLookupTimeout = null;

    if (dniInput && !dniInput.readOnly) {
        dniInput.addEventListener('input', function() {
            const dni = this.value.trim();
            
            // Reset validation state when input changes
            if (dniValidated) {
                dniValidated = false;
                dniStatus.innerHTML = '';
                dniMessage.textContent = '';
                dniMessage.className = 'mt-1 text-sm';
            }
            
            // Auto-consult when 8 digits entered
            if (dni.length === 8 && /^\d{8}$/.test(dni)) {
                // Debounce the request
                clearTimeout(dniLookupTimeout);
                dniLookupTimeout = setTimeout(() => {
                    consultarDni(dni);
                }, 500);
            } else if (dni.length < 8) {
                dniMessage.textContent = 'El DNI debe tener 8 dígitos';
                dniMessage.className = 'mt-1 text-sm text-gray-500';
            }
        });

        // Also trigger on blur (when user leaves the field)
        dniInput.addEventListener('blur', function() {
            const dni = this.value.trim();
            if (dni.length === 8 && !dniValidated) {
                clearTimeout(dniLookupTimeout);
                consultarDni(dni);
            }
        });
    }

    function consultarDni(dni) {
        // Show loading state
        dniStatus.innerHTML = '<svg class="animate-spin h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
        dniMessage.textContent = 'Consultando datos en RENIEC...';
        dniMessage.className = 'mt-1 text-sm text-blue-600';

        // Get CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        fetch(`/api/reniec/${dni}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken || ''
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data) {
                // DNI found - autocomplete fields
                nombresInput.value = data.data.nombres || '';
                const apellidoCompleto = `${data.data.apellido_paterno || ''} ${data.data.apellido_materno || ''}`.trim();
                apellidosInput.value = apellidoCompleto;

                // Show success state
                dniStatus.innerHTML = '<svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>';
                dniMessage.innerHTML = '<span class="text-green-600">✓ DNI validado - Datos autocompletados desde RENIEC</span>';
                dniMessage.className = 'mt-1 text-sm';
                dniValidated = true;

                // Optionally lock the fields
                nombresInput.readOnly = true;
                nombresInput.classList.add('bg-gray-50');
                apellidosInput.readOnly = true;
                apellidosInput.classList.add('bg-gray-50');
            } else {
                // DNI not found
                dniStatus.innerHTML = '<svg class="h-5 w-5 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" /></svg>';
                dniMessage.innerHTML = '<span class="text-red-600">' + (data.message || 'No se encontraron datos para este DNI') + '</span>';
                dniMessage.className = 'mt-1 text-sm';
                dniValidated = false;
            }
        })
        .catch(error => {
            console.error('Error consultando DNI:', error);
            dniStatus.innerHTML = '<svg class="h-5 w-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>';
            dniMessage.innerHTML = '<span class="text-yellow-600">Servicio de validación temporalmente no disponible. Puede continuar sin validación.</span>';
            dniMessage.className = 'mt-1 text-sm';
        });
    }
});
</script>