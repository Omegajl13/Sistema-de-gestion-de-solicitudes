<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Postventa') · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
    <header class="border-b bg-white">
        <nav class="mx-auto flex max-w-4xl items-center justify-between px-4 py-4">
            <a href="{{ route('requests.create') }}" class="text-lg font-bold text-indigo-700">
                {{ config('app.name') }}
            </a>
            <div class="flex gap-4 text-sm font-medium">
                <a href="{{ route('requests.create') }}" class="hover:text-indigo-700">Registrar solicitud</a>
                <a href="{{ route('tracking.form') }}" class="hover:text-indigo-700">Consultar estado</a>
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