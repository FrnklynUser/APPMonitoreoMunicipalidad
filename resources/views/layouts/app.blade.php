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
            <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('img/logo_municipal.png?v=' . time()) }}" alt="Logo Municipal" class="h-11 w-auto drop-shadow-md">
                    <span class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
                        Serenazgo Distrital
                    </span>
                </div>
                <div class="flex items-center gap-4">
                    <a href="/login" class="text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors">Iniciar Sesión</a>
                </div>
            </nav>
        </header>

        <main class="flex-grow">
            @yield('content')
        </main>

        <footer class="bg-white border-t border-slate-200 py-8">
            <div class="max-w-7xl mx-auto px-4 text-center text-slate-500 text-sm">
                &copy; {{ date('Y') }} Serenazgo Distrital. Todos los derechos reservados.
            </div>
        </footer>
    </div>
</body>
</html>
