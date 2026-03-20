<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-900">
    <div class="min-h-screen flex flex-col">
        <header class="bg-white shadow-sm border-b border-slate-200">
            <nav x-data="{ open: false }" class="bg-gray-800">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center justify-between h-16">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <span class="text-white font-bold text-xl">Sistema de Gestión de Incidencias</span>
                            </div>
                            <div class="hidden md:block">
                                <div class="ml-4 flex items-baseline space-x-1 lg:space-x-2">
                                    <!-- Navigation Links -->
                                    <a href="{{ route('dashboard') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Menú Principal</a>
                                    
                                    @if(auth()->user()->rol === 'ciudadano')
                                    <a href="{{ route('ciudadano.incidencias.create') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Registrar Incidencia</a>
                                    @endif
                                    
                                    @if(auth()->user()->rol === 'control_municipal')
                                    <a href="{{ route('control-municipal.incidencias.index') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Incidentes</a>
                                    @can('viewAny', App\Models\Asignacion::class)
                                    <a href="{{ route('control-municipal.asignaciones.index') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Asignaciones</a>
                                    @endcan
                                    <a href="{{ route('control-municipal.usuarios.index') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Gestión Usuarios</a>
                                    @endif
                                    
                                    @if(auth()->user()->rol === 'serenazgo')
                                    @can('viewAny', App\Models\Evidencia::class)
                                    <a href="{{ route('serenazgo.evidencias.index') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Evidencias</a>
                                    @endcan
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="hidden md:block">
                            <div class="ml-2 flex items-center">
                                <span class="text-gray-300 text-sm font-medium mr-3 pr-3 border-r border-gray-600">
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
                        <a href="{{ route('dashboard') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Panel</a>
                        
                        @if(auth()->user()->rol === 'ciudadano')
                        <a href="{{ route('ciudadano.incidencias.create') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Registrar Incidencia</a>
                        @endif
                        
                        @if(auth()->user()->rol === 'control_municipal')
                        <a href="{{ route('control-municipal.incidencias.index') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Ver Incidencias</a>
                        @can('viewAny', App\Models\Asignacion::class)
                        <a href="{{ route('control-municipal.asignaciones.index') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Asignaciones</a>
                        @endcan
                        <a href="{{ route('control-municipal.usuarios.index') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Gestión de Usuarios</a>
                        @endif
                        
                        @if(auth()->user()->rol === 'serenazgo')
                        <a href="{{ route('serenazgo.incidencias.index') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Mis Incidencias</a>
                        @can('viewAny', App\Models\Evidencia::class)
                        <a href="{{ route('serenazgo.evidencias.index') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Evidencias</a>
                        @endcan
                        @endif
                        
                        <span class="text-gray-300 block px-3 py-2 rounded-md text-base font-medium">Rol: {{ Str::title(str_replace('_', ' ', auth()->user()->rol)) }}</span>
                        <span class="text-gray-300 block px-3 py-2 rounded-md text-base font-medium">Usuario: {{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="mt-1">
                            @csrf
                            <button type="submit" class="text-gray-300 hover:bg-gray-700 hover:text-white block w-full text-left px-3 py-2 rounded-md text-base font-medium">Cerrar Sesión</button>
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
    
    @stack('scripts')
</body>
</html>