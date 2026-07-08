<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo_municipal.png?v=' . time()) }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-900">
    <div class="min-h-screen flex flex-col">
        <header class="bg-white shadow-sm border-b border-slate-200">
            <nav x-data="{ open: false }" class="bg-gray-800">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center justify-between h-16">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 flex items-center gap-3">
                                <img src="{{ asset('img/logo_municipal.png?v=' . time()) }}" alt="Logo Municipal" class="h-11 w-auto drop-shadow-md">
                                <span class="text-white font-bold text-sm lg:text-base xl:text-xl flex items-center gap-2 whitespace-nowrap">
                                    <span class="hidden lg:inline">Sistema de Atención de Incidencias</span>
                                </span>
                            </div>
                            <div class="hidden md:block">
                                <div class="ml-2 flex items-baseline space-x-0.5">
                                    <!-- Navigation Links -->
                                    <a href="{{ route('dashboard') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white px-2.5 py-1.5 rounded-md text-sm font-medium flex items-center gap-1.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                        Menú Principal
                                    </a>
                                    
                                    @if(auth()->user()->rol === 'ciudadano')
                                    <a href="{{ route('ciudadano.incidencias.create') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white px-2.5 py-1.5 rounded-md text-sm font-medium flex items-center gap-1.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        Registrar Incidencia
                                    </a>
                                    @endif
                                    
                                    @if(auth()->user()->rol === 'control_municipal')
                                    <a href="{{ route('control-municipal.incidencias.index') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white px-2.5 py-1.5 rounded-md text-sm font-medium flex items-center gap-1.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                                        Incidentes
                                    </a>
                                    @can('viewAny', App\Models\Asignacion::class)
                                    <a href="{{ route('control-municipal.asignaciones.index') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white px-2.5 py-1.5 rounded-md text-sm font-medium flex items-center gap-1.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        Asignaciones
                                    </a>
                                    @endcan
                                    @if(auth()->user()->email === 'pperedaj@uss.edu.pe')
                                    <a href="{{ route('control-municipal.usuarios.index') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white px-2.5 py-1.5 rounded-md text-sm font-medium flex items-center gap-1.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                        Gestión Usuarios
                                    </a>
                                    @endif
                                    @endif
                                    
                                    @if(auth()->user()->rol === 'serenazgo')
                                    @can('viewAny', App\Models\Evidencia::class)
                                    <a href="{{ route('serenazgo.evidencias.index') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white px-2.5 py-1.5 rounded-md text-sm font-medium flex items-center gap-1.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.069A1 1 0 0121 8.869v6.262a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                        Evidencias
                                    </a>
                                    @endcan
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="hidden md:block">
                            <div class="ml-2 flex items-center">
                                <span class="text-gray-300 text-sm font-medium mr-3 pr-3 border-r border-gray-600 flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    {{ Auth::user()->name }}
                                    <span class="text-gray-400 text-xs hidden xl:inline">({{ Str::title(str_replace('_', ' ', auth()->user()->rol)) }})</span>
                                </span>
                                <form method="POST" action="{{ route('logout') }}" class="m-0 p-0">
                                    @csrf
                                    <button type="submit" class="text-gray-300 hover:text-white px-2 py-2 rounded-md text-sm font-medium flex items-center transition-colors">
                                        <svg class="w-4 h-4 mr-1 hidden lg:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                        Salir
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div class="-mr-2 flex md:hidden">
                            <button @click="open = !open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-white hover:bg-gray-700 focus:outline-none">
                                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                    <path :class="{'hidden': open, 'inline-flex': !open}" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                    <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Mobile menu -->
                <div :class="{'block': open, 'hidden': !open}" class="hidden md:hidden">
                    <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                        <a href="{{ route('dashboard') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white flex items-center gap-2 px-3 py-2 rounded-md text-base font-medium">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            Panel
                        </a>
                        
                        @if(auth()->user()->rol === 'ciudadano')
                        <a href="{{ route('ciudadano.incidencias.create') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white flex items-center gap-2 px-3 py-2 rounded-md text-base font-medium">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Registrar Incidencia
                        </a>
                        @endif
                        
                        @if(auth()->user()->rol === 'control_municipal')
                        <a href="{{ route('control-municipal.incidencias.index') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white flex items-center gap-2 px-3 py-2 rounded-md text-base font-medium">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                            Ver Incidencias
                        </a>
                        @can('viewAny', App\Models\Asignacion::class)
                        <a href="{{ route('control-municipal.asignaciones.index') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white flex items-center gap-2 px-3 py-2 rounded-md text-base font-medium">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Asignaciones
                        </a>
                        @endcan
                        @if(auth()->user()->email === 'pperedaj@uss.edu.pe')
                        <a href="{{ route('control-municipal.usuarios.index') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white flex items-center gap-2 px-3 py-2 rounded-md text-base font-medium">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            Gestión de Usuarios
                        </a>
                        @endif
                        @endif
                        
                        @if(auth()->user()->rol === 'serenazgo')
                        <a href="{{ route('serenazgo.incidencias.index') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white flex items-center gap-2 px-3 py-2 rounded-md text-base font-medium">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            Mis Incidencias
                        </a>
                        @can('viewAny', App\Models\Evidencia::class)
                        <a href="{{ route('serenazgo.evidencias.index') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white flex items-center gap-2 px-3 py-2 rounded-md text-base font-medium">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.069A1 1 0 0121 8.869v6.262a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            Evidencias
                        </a>
                        @endcan
                        @endif
                        
                        <span class="text-gray-400 flex items-center gap-2 px-3 py-2 text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            {{ Auth::user()->name }} · {{ Str::title(str_replace('_', ' ', auth()->user()->rol)) }}
                        </span>
                        <form method="POST" action="{{ route('logout') }}" class="mt-1">
                            @csrf
                            <button type="submit" class="text-gray-300 hover:bg-gray-700 hover:text-white flex items-center gap-2 w-full text-left px-3 py-2 rounded-md text-base font-medium">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                Cerrar Sesión
                            </button>
                        </form>
                    </div>
                </div>
            </nav>
        </header>

        <main class="flex-grow bg-gray-50">
            @yield('content')
        </main>

        <footer class="bg-white border-t border-slate-200 py-8">
            <div class="max-w-7xl mx-auto px-4 text-center text-slate-500 text-sm">
                &copy; {{ date('Y') }} Serenazgo Distrital. Todos los derechos reservados.
            </div>
        </footer>
    </div>
    
    <!-- AlpineJS for mobile menu -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    
    <!-- Loading Overlay -->
    <div id="loading-overlay" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white p-6 rounded-lg shadow-xl">
            <div class="flex items-center space-x-3">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                <span class="text-gray-700">Procesando...</span>
            </div>
        </div>
    </div>
    
    <!-- Toast Notifications Container -->
    <div id="toast-container" class="fixed top-4 right-4 z-50 space-y-2"></div>
    
    <!-- Modal de Éxito Global -->
    <div id="globalSuccessModal" class="fixed inset-0 hidden overflow-y-auto" style="z-index: 9999;" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div id="successModalBackdrop" class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-100">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-16 w-16 rounded-full bg-green-100 sm:mx-0 sm:h-12 sm:w-12">
                            <svg class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-xl leading-6 font-bold text-gray-900" id="modal-title">¡Acción Exitosa!</h3>
                            <div class="mt-3 text-balance">
                                <p id="globalSuccessMessage" class="text-base text-gray-700 font-semibold"></p>
                                <p class="text-sm text-gray-500 mt-2">Los cambios se han procesado y guardado correctamente en el sistema. Puedes continuar con tu flujo de trabajo.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-gray-100">
                    <button type="button" id="successModalConfirmBtn" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                        Continuar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Error Global -->
    <div id="globalErrorModal" class="fixed inset-0 hidden overflow-y-auto" style="z-index: 9999;" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div id="errorModalBackdrop" class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-100">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-16 w-16 rounded-full bg-red-100 sm:mx-0 sm:h-12 sm:w-12">
                            <svg class="h-8 w-8 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-xl leading-6 font-bold text-gray-900" id="modal-title">Se presentó un error</h3>
                            <div class="mt-2 text-balance">
                                <p id="globalErrorMessage" class="text-sm text-gray-500 font-medium"></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-gray-100">
                    <button type="button" onclick="document.getElementById('globalErrorModal').classList.add('hidden')" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                        Entendido
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('success_modal'))
                const modal = document.getElementById('globalSuccessModal');
                const message = document.getElementById('globalSuccessMessage');
                const btn = document.getElementById('successModalConfirmBtn');
                
                message.textContent = "{{ session('success_modal') }}";
                modal.classList.remove('hidden');
                
                btn.onclick = function() {
                    @if(session('success_url'))
                        window.location.href = "{{ session('success_url') }}";
                    @else
                        modal.classList.add('hidden');
                    @endif
                };
            @endif

            @if(session('error_modal'))
                const errorModal = document.getElementById('globalErrorModal');
                const errorMessage = document.getElementById('globalErrorMessage');
                errorMessage.textContent = "{{ session('error_modal') }}";
                errorModal.classList.remove('hidden');
            @endif
        });
    </script>
    
    <style>
        @keyframes fade-in {
            from { opacity: 0; transform: scale(0.95) translateY(10px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        .animate-fade-in {
            animation: fade-in 0.3s ease-out forwards;
        }
    </style>

    <!-- Modal de Nueva Incidencia en Tiempo Real (Control Municipal) -->
    @if(auth()->user()->rol === 'control_municipal')
    <div id="realtimeIncidenciaModal" class="fixed inset-0 hidden overflow-y-auto" style="z-index: 10000;" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border-4 border-green-500 animate-pulse">
                <div class="bg-green-50 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-16 w-16 rounded-full bg-green-200 sm:mx-0 sm:h-12 sm:w-12 animate-bounce">
                            <svg class="h-8 w-8 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-xl leading-6 font-bold text-green-900" id="modal-title">¡NUEVA INCIDENCIA REGISTRADA!</h3>
                            <div class="mt-3">
                                <p class="text-base text-gray-800 font-semibold mb-1">Código: <span id="rt-inc-codigo" class="text-green-700"></span></p>
                                <p class="text-base text-gray-800 font-semibold mb-1">Tipo: <span id="rt-inc-tipo" class="text-gray-600 font-normal"></span></p>
                                <p class="text-base text-gray-800 font-semibold mb-1">Ubicación: <span id="rt-inc-ubicacion" class="text-gray-600 font-normal"></span></p>
                                <p class="text-base text-gray-800 font-semibold mb-1">Ciudadano: <span id="rt-inc-ciudadano" class="text-gray-600 font-normal"></span></p>
                                <p class="text-base text-gray-800 font-semibold mb-1">Fecha: <span id="rt-inc-fecha" class="text-gray-600 font-normal"></span></p>
                                <div class="mt-3 p-3 bg-white rounded border border-green-200">
                                    <p class="text-sm font-medium text-gray-700">Descripción:</p>
                                    <p id="rt-inc-descripcion" class="text-sm text-gray-600 italic"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-gray-200">
                    <button type="button" id="rt-inc-btn-visto" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-3 bg-green-600 text-lg font-bold text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto transition-colors">
                        VISTO (Ir a asignaciones)
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let currentIncidenciaId = null;
            let pollingInterval = null;

            // Páginas donde el control municipal está "ocupado": no mostrar alertas
            const paginasOcupado = ['/asignaciones', '/incidencias', '/usuarios'];

            function estaOcupado() {
                const url = window.location.pathname;
                return paginasOcupado.some(pagina => url.includes(pagina));
            }

            function checkIncidencias() {
                // Si el control municipal está en una página de asignaciones, no interrumpir
                if (estaOcupado()) return;

                fetch('{{ route("control-municipal.api.check-incidencias") }}')
                    .then(response => response.json())
                    .then(data => {
                        if (data.hasPending && data.incidencia) {
                            showRealtimeAlert(data.incidencia);
                        }
                    })
                    .catch(error => console.error('Error checking incidencias:', error));
            }

            function showRealtimeAlert(incidencia) {
                if (currentIncidenciaId === incidencia.id) return; // Ya está mostrando
                currentIncidenciaId = incidencia.id;

                // Llenar datos
                document.getElementById('rt-inc-codigo').textContent = incidencia.codigo_incidencia;
                document.getElementById('rt-inc-tipo').textContent = incidencia.tipo;
                document.getElementById('rt-inc-ubicacion').textContent = incidencia.ubicacion;
                document.getElementById('rt-inc-ciudadano').textContent = incidencia.ciudadano;
                document.getElementById('rt-inc-fecha').textContent = incidencia.fecha_registro;
                document.getElementById('rt-inc-descripcion').textContent = incidencia.descripcion;

                // Mostrar modal
                document.getElementById('realtimeIncidenciaModal').classList.remove('hidden');

                // Vibración (si el dispositivo lo soporta)
                if (navigator.vibrate) {
                    navigator.vibrate([500, 250, 500, 250, 1000]); // Patrón de alerta larga
                }
            }

            document.getElementById('rt-inc-btn-visto').addEventListener('click', function() {
                if (!currentIncidenciaId) return;

                // Enviar confirmación
                fetch(`/control-municipal/api/incidencias/${currentIncidenciaId}/notificar`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        document.getElementById('realtimeIncidenciaModal').classList.add('hidden');
                        currentIncidenciaId = null;
                        
                        // Redirigir al control municipal a ver las asignaciones
                        window.location.href = "{{ route('control-municipal.asignaciones.index') }}";
                    }
                })
                .catch(error => console.error('Error al confirmar notificación:', error));
            });

            // Iniciar Polling cada 10 segundos
            pollingInterval = setInterval(checkIncidencias, 10000);
            // Ejecutar una vez al inicio también (con pequeño retardo)
            setTimeout(checkIncidencias, 2000);
        });
    </script>
    @endif

    <!-- Modal de Asignación en Tiempo Real (Sereno) -->
    @if(auth()->user()->rol === 'serenazgo')
    <div id="realtimeAsignacionModal" class="fixed inset-0 hidden overflow-y-auto" style="z-index: 10000;" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border-4 border-blue-500 animate-pulse">
                <div class="bg-blue-50 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-16 w-16 rounded-full bg-blue-200 sm:mx-0 sm:h-12 sm:w-12 animate-bounce">
                            <svg class="h-8 w-8 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-xl leading-6 font-bold text-blue-900" id="modal-title">¡NUEVA ASIGNACIÓN DE INCIDENCIA!</h3>
                            <div class="mt-3">
                                <p class="text-base text-gray-800 font-semibold mb-1">Código: <span id="rt-codigo" class="text-blue-700"></span></p>
                                <p class="text-base text-gray-800 font-semibold mb-1">Tipo: <span id="rt-tipo" class="text-gray-600 font-normal"></span></p>
                                <p class="text-base text-gray-800 font-semibold mb-1">Ubicación: <span id="rt-ubicacion" class="text-gray-600 font-normal"></span></p>
                                <div class="mt-3 p-3 bg-white rounded border border-blue-200">
                                    <p class="text-sm font-medium text-gray-700">Mensaje de Control:</p>
                                    <p id="rt-mensaje" class="text-sm text-gray-600 italic"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-gray-200">
                    <button type="button" id="rt-btn-recibido" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-3 bg-blue-600 text-lg font-bold text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto transition-colors">
                        RECIBIDO (Confirmar)
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let currentAsignacionId = null;
            let pollingInterval = null;

            // Páginas donde el sereno está "ocupado": no mostrar alertas
            const paginasOcupado = [
                '/serenazgo/evidencias',
                '/serenazgo/evidencias/create',
                '/serenazgo/evidencias/edit',
                '/serenazgo/incidencias',
                '/serenazgo/incidencias/'
            ];

            function estaOcupado() {
                const url = window.location.pathname;
                return paginasOcupado.some(pagina => url.includes(pagina));
            }

            function checkAsignaciones() {
                // Si el sereno está en una página de registro, no interrumpir
                if (estaOcupado()) return;

                fetch('{{ route("serenazgo.api.check-asignaciones") }}')
                    .then(response => response.json())
                    .then(data => {
                        if (data.hasPending && data.asignacion) {
                            showRealtimeAlert(data.asignacion);
                        }
                    })
                    .catch(error => console.error('Error checking asignaciones:', error));
            }

            function showRealtimeAlert(asignacion) {
                if (currentAsignacionId === asignacion.id) return; // Ya está mostrando
                currentAsignacionId = asignacion.id;

                // Llenar datos
                document.getElementById('rt-codigo').textContent = asignacion.codigo_incidencia;
                document.getElementById('rt-tipo').textContent = asignacion.tipo;
                document.getElementById('rt-ubicacion').textContent = asignacion.ubicacion;
                document.getElementById('rt-mensaje').textContent = asignacion.mensaje;

                // Mostrar modal
                document.getElementById('realtimeAsignacionModal').classList.remove('hidden');

                // Vibración (si el dispositivo lo soporta)
                if (navigator.vibrate) {
                    navigator.vibrate([500, 250, 500, 250, 1000]); // Patrón de alerta larga
                }
            }

            document.getElementById('rt-btn-recibido').addEventListener('click', function() {
                if (!currentAsignacionId) return;

                // Enviar confirmación
                fetch(`/serenazgo/api/asignaciones/${currentAsignacionId}/recibir`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        document.getElementById('realtimeAsignacionModal').classList.add('hidden');
                        currentAsignacionId = null;
                        
                        // Redirigir al sereno a registrar evidencias de esa incidencia
                        if (data.incidencia_id) {
                            window.location.href = `/serenazgo/evidencias/create?incidencia_id=${data.incidencia_id}`;
                        } else {
                            window.location.reload();
                        }
                    }
                })
                .catch(error => console.error('Error al confirmar asignación:', error));
            });

            // Iniciar Polling cada 10 segundos
            pollingInterval = setInterval(checkAsignaciones, 10000);
            // Ejecutar una vez al inicio también (con pequeño retardo)
            setTimeout(checkAsignaciones, 2000);
        });
    </script>
    @endif

    @stack('scripts')
</body>
</html>
