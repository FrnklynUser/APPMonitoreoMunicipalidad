<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Gestor de Reportes</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-indigo-50 via-purple-50 to-blue-100 p-4 relative overflow-auto">
    <!-- Background decorative elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-gradient-to-br from-purple-400/20 to-indigo-600/20 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-gradient-to-br from-blue-400/20 to-purple-600/20 rounded-full blur-3xl"></div>
    </div>
    
    <div class="min-h-screen flex flex-col items-center justify-center">
        <div class="w-full max-w-md relative z-10 mb-8">
            <div class="bg-white/80 backdrop-blur-xl rounded-2xl shadow-2xl p-8 border border-white/20 animate-fade-in">
                
                <div class="flex flex-col items-center mb-8 animate-slide-up">
                    <div class="relative mb-5">
                        <div class="w-20 h-20 bg-gradient-to-br from-purple-600 via-indigo-600 to-blue-600 rounded-3xl flex items-center justify-center shadow-xl transform -rotate-3 hover:rotate-0 transition-transform duration-500">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                            </svg>
                        </div>
                        <div class="absolute -top-1 -right-1 w-5 h-5 bg-green-400 rounded-full animate-ping"></div>
                    </div>
                    <h1 class="text-3xl font-bold bg-gradient-to-r from-purple-600 via-indigo-600 to-blue-600 bg-clip-text text-transparent mb-2">Crear Nueva Cuenta</h1>
                    <p class="text-gray-600 text-sm font-medium">Regístrate para reportar incidencias</p>
                    <div class="mt-3 w-20 h-1 bg-gradient-to-r from-purple-500 to-indigo-500 rounded-full"></div>
                </div>

            <form method="POST" action="{{ route('register.submit') }}" class="space-y-5 animate-fade-in-delay">
                @csrf

                <div>
                    <label for="dni" class="block text-sm font-semibold text-gray-700 mb-2">DNI (Documento Nacional de Identidad)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none z-10">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 21h7a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <input 
                            type="text" 
                            id="dni" 
                            name="dni" 
                            required
                            maxlength="8"
                            pattern="[0-9]{8}"
                            placeholder="12345678"
                            class="block w-full pl-12 pr-4 py-4 border border-gray-200 rounded-xl focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all duration-300 bg-white/50 backdrop-blur-sm hover:bg-white hover:shadow-md relative z-0"
                            oninput="consultarDni(this.value)"
                        >
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none" id="dni-loading" style="display: none;">
                            <svg class="animate-spin h-5 w-5 text-indigo-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                    </div>
                    <p class="mt-1 text-xs text-gray-500" id="dni-message">Ingrese su número de DNI de 8 dígitos para autocompletar</p>
                </div>

                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nombres</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none z-10">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            required
                            placeholder="Juan Pérez"
                            class="block w-full pl-12 pr-4 py-4 border border-gray-200 rounded-xl focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all duration-300 bg-white/50 backdrop-blur-sm hover:bg-white hover:shadow-md relative z-0"
                            readonly
                        >
                    </div>
                </div>

                <div>
                    <label for="apellidos" class="block text-sm font-semibold text-gray-700 mb-2">Apellidos</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none z-10">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <input 
                            type="text" 
                            id="apellidos" 
                            name="apellidos" 
                            required
                            placeholder="Gómez López"
                            class="block w-full pl-12 pr-4 py-4 border border-gray-200 rounded-xl focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all duration-300 bg-white/50 backdrop-blur-sm hover:bg-white hover:shadow-md relative z-0"
                            readonly
                        >
                    </div>
                </div>

                <div>
                    <label for="domicilio" class="block text-sm font-semibold text-gray-700 mb-2">Domicilio</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none z-10">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                        </div>
                        <input 
                            type="text" 
                            id="domicilio" 
                            name="domicilio" 
                            required
                            placeholder="Av. Principal 123"
                            class="block w-full pl-12 pr-4 py-4 border border-gray-200 rounded-xl focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all duration-300 bg-white/50 backdrop-blur-sm hover:bg-white hover:shadow-md relative z-0"
                        >
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Correo Electrónico</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none z-10">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            required
                            placeholder="usuario@ejemplo.com"
                            class="block w-full pl-12 pr-4 py-4 border border-gray-200 rounded-xl focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all duration-300 bg-white/50 backdrop-blur-sm hover:bg-white hover:shadow-md relative z-0"
                        >
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Contraseña</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none z-10">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            required
                            placeholder="••••••••"
                            class="block w-full pl-12 pr-4 py-4 border border-gray-200 rounded-xl focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all duration-300 bg-white/50 backdrop-blur-sm hover:bg-white hover:shadow-md relative z-0"
                        >
                        <button 
                            type="button"
                            onclick="togglePasswordVisibility('password', 'eyeIcon', 'eyeOffIcon')"
                            class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-indigo-600 transition-colors z-10"
                            id="togglePasswordBtn"
                        >
                            <svg class="h-5 w-5 hidden" id="eyeIcon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg class="h-5 w-5" id="eyeOffIcon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">Confirmar Contraseña</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none z-10">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <input 
                            type="password" 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            required
                            placeholder="••••••••"
                            class="block w-full pl-12 pr-4 py-4 border border-gray-200 rounded-xl focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all duration-300 bg-white/50 backdrop-blur-sm hover:bg-white hover:shadow-md relative z-0"
                        >
                    </div>
                </div>

                <button 
                    type="submit"
                    class="w-full bg-gradient-to-r from-purple-600 via-indigo-600 to-blue-600 text-white font-bold py-4 px-4 rounded-xl hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300 hover:from-purple-700 hover:via-indigo-700 hover:to-blue-700 focus:ring-4 focus:ring-indigo-200 active:scale-95 mt-6 flex items-center justify-center gap-2"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                    Crear Cuenta
                </button>

                <div class="text-center mt-6 pt-4 border-t border-gray-100">
                    <a href="{{ route('login') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-semibold hover:underline transition-all duration-200 flex items-center justify-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Volver al inicio de sesión
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Notification Modal -->
    <div id="notificationModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4 transform transition-all duration-300 scale-95 opacity-0" id="modalContent">
            <div class="text-center">
                <div id="modalIcon" class="mx-auto mb-4"></div>
                <h3 id="modalTitle" class="text-2xl font-bold mb-2"></h3>
                <p id="modalMessage" class="text-gray-600 mb-4"></p>
                <div id="countdownContainer" class="mb-4 hidden">
                    <p class="text-sm text-gray-500">Redirigiendo en <span id="countdown" class="font-bold text-indigo-600">5</span> segundos...</p>
                </div>
                <button onclick="closeModal()" class="bg-gradient-to-r from-purple-600 via-indigo-600 to-blue-600 text-white font-bold py-3 px-6 rounded-xl hover:shadow-lg transition-all duration-300">
                    Entendido
                </button>
            </div>
        </div>
    </div>
        
        <!-- Footer con información -->
        <div class="mt-auto pt-8 pb-4 text-center text-sm text-gray-600 animate-fade-in-delay">
            <p>© {{ date('Y') }} Serenazgo Distrital. Todos los derechos reservados.</p>
        </div>
    </div>
    
    <style>
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes slide-up {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate-fade-in {
            animation: fade-in 0.6s ease-out forwards;
        }
        
        .animate-slide-up {
            animation: slide-up 0.5s ease-out 0.2s forwards;
            opacity: 0;
        }
        
        .animate-fade-in-delay {
            animation: fade-in 0.6s ease-out 0.4s forwards;
            opacity: 0;
        }
        
        /* Ensure proper scrolling on all devices */
        body {
            -webkit-overflow-scrolling: touch;
        }
    </style>
    
    <script>
        function togglePasswordVisibility(inputId, eyeIconId, eyeOffIconId) {
            const passwordInput = document.getElementById(inputId);
            const eyeIcon = document.getElementById(eyeIconId);
            const eyeOffIcon = document.getElementById(eyeOffIconId);
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('hidden');
                eyeOffIcon.classList.add('hidden');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.add('hidden');
                eyeOffIcon.classList.remove('hidden');
            }
        }

        let dniLookupTimeout = null;

        function consultarDni(val) {
            const dni = val.trim();
            const nameInput = document.getElementById('name');
            const apellidosInput = document.getElementById('apellidos');
            const dniLoading = document.getElementById('dni-loading');
            const dniMessage = document.getElementById('dni-message');

            console.log('ConsultarDni triggered with:', dni); // Debug log

            // Reset validation state if DNI changes
            if (dni.length < 8) {
                dniMessage.textContent = 'Ingrese su número de DNI de 8 dígitos para autocompletar';
                dniMessage.className = 'mt-1 text-xs text-gray-500';
                dniLoading.style.display = 'none';
                return;
            }

            if (dni.length === 8 && /^\d{8}$/.test(dni)) {
                console.log('Valid DNI detected:', dni);
                clearTimeout(dniLookupTimeout);
                dniLookupTimeout = setTimeout(() => {
                    // Show loading state
                    dniLoading.style.display = 'flex';
                    dniMessage.textContent = 'Consultando datos en RENIEC...';
                    dniMessage.className = 'mt-1 text-xs text-indigo-600 animate-pulse';

                    console.log('Fetching from API:', `/api/reniec/${dni}`);

                    fetch(`/api/reniec/${dni}`, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => {
                        console.log('HTTP Status:', response.status);
                        if (!response.ok) {
                            throw new Error('Network response was not ok: ' + response.status);
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log('API Data received:', data);
                        dniLoading.style.display = 'none';
                        if (data.success && data.data) {
                            nameInput.value = data.data.nombres || '';
                            apellidosInput.value = `${data.data.apellido_paterno || ''} ${data.data.apellido_materno || ''}`.trim();
                            
                            console.log('Fields updated with:', nameInput.value, apellidosInput.value);
                            
                            dniMessage.innerHTML = '<span class="text-green-600 font-medium">✓ DNI verificado correctamente</span>';
                            dniMessage.className = 'mt-1 text-xs';
                            
                            nameInput.classList.add('bg-green-50/50');
                            apellidosInput.classList.add('bg-green-50/50');
                        } else {
                            console.warn('API returned success:false or missing data', data);
                            dniMessage.innerHTML = '<span class="text-red-500 font-medium">' + (data.message || 'No se encontraron datos') + '</span>';
                            dniMessage.className = 'mt-1 text-xs';
                        }
                    })
                    .catch(error => {
                        console.error('Fetch Error:', error);
                        dniLoading.style.display = 'none';
                        dniMessage.innerHTML = '<span class="text-amber-600 font-medium">Error de conexión. Ingrese los datos manualmente.</span>';
                        dniMessage.className = 'mt-1 text-xs';
                        // Fallback: allow manual entry if API fails
                        nameInput.readOnly = false;
                        apellidosInput.readOnly = false;
                    });
                }, 500);
            } else {
                console.log('DNI not valid (regex failed):', dni);
            }
        }
        
        let countdownInterval = null;
        
        // Notification Modal Functions
        function showModal(title, message, type = 'success') {
            const modal = document.getElementById('notificationModal');
            const modalContent = document.getElementById('modalContent');
            const modalIcon = document.getElementById('modalIcon');
            const modalTitle = document.getElementById('modalTitle');
            const modalMessage = document.getElementById('modalMessage');
            const countdownContainer = document.getElementById('countdownContainer');
            const countdown = document.getElementById('countdown');
            
            // Clear any existing countdown
            if (countdownInterval) {
                clearInterval(countdownInterval);
            }
            
            // Set icon based on type
            if (type === 'success') {
                modalIcon.innerHTML = `
                    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center">
                        <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                `;
                modalTitle.className = 'text-2xl font-bold mb-2 text-green-600';
                
                // Show countdown and start auto-close for success
                countdownContainer.classList.remove('hidden');
                let seconds = 5;
                countdown.textContent = seconds;
                
                countdownInterval = setInterval(() => {
                    seconds--;
                    countdown.textContent = seconds;
                    
                    if (seconds <= 0) {
                        clearInterval(countdownInterval);
                        closeModal();
                    }
                }, 1000);
            } else if (type === 'error') {
                modalIcon.innerHTML = `
                    <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center">
                        <svg class="w-10 h-10 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                `;
                modalTitle.className = 'text-2xl font-bold mb-2 text-red-600';
                
                // Hide countdown for errors
                countdownContainer.classList.add('hidden');
            }
            
            modalTitle.textContent = title;
            modalMessage.textContent = message;
            
            // Show modal with animation
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => {
                modalContent.classList.remove('scale-95', 'opacity-0');
                modalContent.classList.add('scale-100', 'opacity-100');
            }, 10);
        }
        
        function closeModal() {
            const modal = document.getElementById('notificationModal');
            const modalContent = document.getElementById('modalContent');
            const modalTitle = document.getElementById('modalTitle');
            
            // Clear countdown
            if (countdownInterval) {
                clearInterval(countdownInterval);
            }
            
            modalContent.classList.remove('scale-100', 'opacity-100');
            modalContent.classList.add('scale-95', 'opacity-0');
            
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                
                // Redirect to login on success
                if (modalTitle.classList.contains('text-green-600')) {
                    window.location.href = '/login';
                }
            }, 300);
        }
        
        // Check URL parameters for notifications
        function checkUrlParams() {
            const urlParams = new URLSearchParams(window.location.search);
            const status = urlParams.get('status');
            const message = urlParams.get('message');
            
            console.log('URL Parameters:', { status, message }); // Debug log
            
            if (status && message) {
                console.log('Showing modal with:', status, message); // Debug log
                if (status === 'success') {
                    showModal('¡Cuenta Creada Exitosamente!', decodeURIComponent(message), 'success');
                } else if (status === 'error') {
                    showModal('Error en el Registro', decodeURIComponent(message), 'error');
                }
            }
        }
        
        // Check for notifications when page loads
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded, checking URL params'); // Debug log
            checkUrlParams();
        });
    </script>

</body>
</html>
