<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Postventa') · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" type="image/png" href="{{ asset('images/OMEGACORPLOGO.png') }}">
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
    <header class="border-b bg-white">
        <nav class="mx-auto flex max-w-4xl items-center justify-between px-4 py-4">
            <a href="{{ route('requests.create') }}" class="flex items-center gap-3">
    <img src="{{ asset('images/OMEGACORPLOGO.png') }}"
         alt="Logo de {{ config('app.name') }}"
         class="h-9 w-auto">
</a>
            <div class="flex items-center gap-4 text-sm font-medium">
    <a href="{{ route('requests.create') }}" class="hover:text-indigo-700">Registrar solicitud</a>
    <a href="{{ route('tracking.form') }}" class="hover:text-indigo-700">Consultar estado</a>

    @auth
        <a href="{{ route('admin.requests.index') }}"
           class="rounded-md border border-indigo-600 px-3 py-1 text-indigo-700 hover:bg-indigo-50">
            Ir al panel
        </a>
    @else
        <a href="{{ route('login') }}"
           class="rounded-md border border-gray-300 px-3 py-1 text-gray-700 hover:bg-gray-100">
            Acceso personal
        </a>
    @endauth
</div>
        </nav>
    </header>

    <main class="mx-auto max-w-4xl px-4 py-8">
        @yield('content')
    </main>

    <footer class="py-6 text-center text-xs text-gray-500">
        {{ config('app.name') }} · {{ date('Y') }}
    </footer>
</body>
</html>