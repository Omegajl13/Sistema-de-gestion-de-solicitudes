@extends('layouts.app')

@section('title', 'Solicitud registrada · Omega Corp')

@section('content')
<div class="max-w-2xl mx-auto p-6">
    @if (session('success'))
        <div class="mb-4 p-4 bg-green-50 border border-green-300 text-green-800 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="rounded-lg bg-white p-8 text-center shadow">
        <h1 class="mb-2 text-2xl font-bold text-green-700">¡Solicitud registrada!</h1>
        <p class="mb-6 text-gray-600">
            Guarde este código. Lo necesitará para consultar el estado de su caso.
        </p>

        <p class="mb-6 inline-block rounded-md border-2 border-dashed border-indigo-400 bg-indigo-50 px-6 py-4 font-mono text-3xl font-bold tracking-widest text-indigo-800">
            {{ $serviceRequest->tracking_code }}
        </p>

        <dl class="grid grid-cols-2 gap-4 mb-8 text-left">
            <div>
                <dt class="text-xs uppercase text-gray-500">Estado</dt>
                <dd class="font-semibold text-gray-800">{{ $serviceRequest->status->label() }}</dd>
            </div>
            <div>
                <dt class="text-xs uppercase text-gray-500">Categoría</dt>
                <dd class="font-semibold text-gray-800">{{ $serviceRequest->category->name ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-xs uppercase text-gray-500">Fecha</dt>
                <dd class="font-semibold text-gray-800">{{ $serviceRequest->created_at->format('d/m/Y H:i') }}</dd>
            </div>
            <div>
                <dt class="text-xs uppercase text-gray-500">Identificación</dt>
                <dd class="font-semibold text-gray-800">{{ $serviceRequest->identification }}</dd>
            </div>
        </dl>
    @if (session('info'))
    <div class="mb-4 p-4 bg-amber-50 border border-amber-300 text-amber-800 rounded-lg">
        {{ session('info') }}
    </div>
@endif
        <p class="mb-6 text-sm text-gray-600">
            Para consultar necesitará este código y su número de identificación.
        </p>

        {{-- Botón de consulta: SOLO si la ruta existe. Si no, déjalo comentado. --}}
        {{-- <a href="{{ route('tracking.form') }}"
           class="rounded-md bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">
            Consultar estado
        </a> --}}

        <a href="{{ route('requests.create') }}"
           class="rounded-md bg-slate-800 px-4 py-2 font-semibold text-white hover:bg-slate-700">
            Nueva solicitud
        </a>
    </div>
</div>
@endsection