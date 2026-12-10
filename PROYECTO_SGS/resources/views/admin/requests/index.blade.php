@extends('layouts.admin')

@section('title', 'Bandeja de solicitudes')

@section('content')
<h1 class="mb-6 text-2xl font-bold">Bandeja de solicitudes</h1>

<form method="GET" action="{{ route('admin.requests.index') }}"
      class="mb-6 grid gap-3 rounded-lg bg-white p-4 shadow sm:grid-cols-4">
    <input type="search" name="q" value="{{ request('q') }}" maxlength="100"
           placeholder="Código, nombre o identificación"
           class="rounded-md border border-gray-300 px-3 py-2 sm:col-span-2">

    <select name="status" class="rounded-md border border-gray-300 px-3 py-2">
        <option value="">Todos los estados</option>
        @foreach ($statuses as $status)
            <option value="{{ $status->value }}" @selected(request('status') === $status->value)>
                {{ $status->label() }}
            </option>
        @endforeach
    </select>

    <select name="category_id" class="rounded-md border border-gray-300 px-3 py-2">
        <option value="">Todas las categorías</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    <div class="flex gap-2 sm:col-span-4">
        <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
            Filtrar
        </button>
        <a href="{{ route('admin.requests.index') }}" class="rounded-md border px-4 py-2 text-sm hover:bg-gray-100">
            Limpiar
        </a>
    </div>
</form>

<div class="overflow-x-auto rounded-lg bg-white shadow">
    <table class="min-w-full divide-y divide-gray-200 text-sm">
        <thead class="bg-gray-50 text-left text-xs uppercase text-gray-500">
            <tr>
                <th class="px-4 py-3">Código</th>
                <th class="px-4 py-3">Solicitante</th>
                <th class="px-4 py-3">Categoría</th>
                <th class="px-4 py-3">Producto</th>
                <th class="px-4 py-3">Estado</th>
                <th class="px-4 py-3">Fecha</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($requests as $item)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-mono">
                        <a href="{{ route('admin.requests.show', $item) }}" class="text-indigo-700 hover:underline">
                            {{ $item->tracking_code }}
                        </a>
                    </td>
                    <td class="px-4 py-3">{{ $item->requester_name }}<br>
                        <span class="text-xs text-gray-500">{{ $item->identification }}</span>
                    </td>
                    <td class="px-4 py-3">{{ $item->category->name }}</td>
                    <td class="px-4 py-3">{{ $item->productType->name }}</td>
                    <td class="px-4 py-3">
                        <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $item->status->badgeClasses() }}">
                            {{ $item->status->label() }}
                        </span>
                    </td>
                    <td class="px-4 py-3">{{ $item->created_at->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-gray-500">No hay solicitudes con esos criterios.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $requests->links() }}
</div>
@endsection