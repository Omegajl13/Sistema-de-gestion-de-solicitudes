@extends('layouts.app')

@section('title', 'Ingreso')

@section('content')
<div class="mx-auto max-w-md">
    <h1 class="mb-6 text-2xl font-bold">Ingreso del personal</h1>

    <form method="POST" action="{{ route('login.store') }}" class="space-y-4 rounded-lg bg-white p-6 shadow">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Correo electrónico</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                   autocomplete="username"
                   class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">
            @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Contraseña</label>
            <input id="password" name="password" type="password" required
                   autocomplete="current-password"
                   class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">
            @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <button type="submit"
                class="w-full rounded-md bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">
            Ingresar
        </button>
    </form>
</div>
@endsection