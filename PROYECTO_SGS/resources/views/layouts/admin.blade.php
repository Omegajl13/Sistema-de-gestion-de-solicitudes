<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel') · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
    <header class="border-b bg-white">
        <nav class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3">
            <div class="flex items-center gap-6">
                <span class="font-bold text-indigo-700">{{ config('app.name') }} · Admin</span>
                <a href="{{ route('admin.requests.index') }}" class="text-sm font-medium hover:text-indigo-700">Solicitudes</a>
                @can('view-dashboard')
    <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium hover:text-indigo-700">Indicadores</a>
@endcan
            </div>
            <div class="flex items-center gap-3 text-sm">
                <span class="text-gray-600">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="rounded-md border px-3 py-1 hover:bg-gray-100">Cerrar sesión</button>
                </form>
            </div>
        </nav>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8">
        @if (session('status_message'))
            <div class="mb-6 rounded-md border border-green-300 bg-green-50 p-4 text-sm text-green-800">
                {{ session('status_message') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>