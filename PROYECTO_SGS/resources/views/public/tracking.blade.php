@extends('layouts.app')

@section('title', 'Consultar estado')

@section('content')
<h1 class="mb-6 text-2xl font-bold">Consultar estado de una solicitud</h1>

<form method="POST" action="{{ route('tracking.search') }}" class="mb-8 space-y-4 rounded-lg bg-white p-6 shadow">
    @csrf
    <x-input label="Código de seguimiento" name="tracking_code" required maxlength="20" placeholder="POS-2026-XXXXXXXX" />
    <x-input label="Número de identificación" name="identification" required maxlength="30" />

    <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">
        Consultar
    </button>
</form>

@isset($serviceRequest)
    <section class="rounded-lg bg-white p-6 shadow">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-mono text-xl font-bold">{{ $serviceRequest->tracking_code }}</h2>
            <span class="rounded-full px-3 py-1 text-sm font-semibold {{ $serviceRequest->status->badgeClasses() }}">
                {{ $serviceRequest->status->label() }}
            </span>
        </div>

        <dl class="mb-6 grid gap-2 text-sm sm:grid-cols-2">
            <div><dt class="font-medium text-gray-500">Categoría</dt><dd>{{ $serviceRequest->category->name }}</dd></div>
            <div><dt class="font-medium text-gray-500">Producto</dt><dd>{{ $serviceRequest->productType->name }}</dd></div>
            <div><dt class="font-medium text-gray-500">Fecha de registro</dt><dd>{{ $serviceRequest->created_at->format('d/m/Y H:i') }}</dd></div>
        </dl>

        <h3 class="mb-3 font-semibold">Historial de cambios</h3>
        <ol class="space-y-3 border-l-2 border-gray-200 pl-4">
            @foreach ($serviceRequest->histories as $history)
                <li>
                    <p class="text-sm font-medium">
                        @if ($history->from_status)
                            {{ $history->from_status->label() }} →
                        @endif
                        {{ $history->to_status->label() }}
                    </p>
                    <p class="text-xs text-gray-500">{{ $history->created_at->format('d/m/Y H:i') }}</p>
                </li>
            @endforeach
        </ol>
    </section>
@endisset
@endsection