@extends('layouts.admin')

@section('title', $serviceRequest->tracking_code)

@section('content')
<a href="{{ route('admin.requests.index') }}" class="text-sm text-indigo-700 hover:underline">← Volver a la bandeja</a>

<div class="mb-6 mt-3 flex flex-wrap items-center justify-between gap-2">
    <h1 class="font-mono text-2xl font-bold">{{ $serviceRequest->tracking_code }}</h1>
    <span class="rounded-full px-3 py-1 text-sm font-semibold {{ $serviceRequest->status->badgeClasses() }}">
        {{ $serviceRequest->status->label() }}
    </span>
</div>

<div class="grid gap-6 lg:grid-cols-3">
    <section class="space-y-6 lg:col-span-2">
        <div class="rounded-lg bg-white p-6 shadow">
            <h2 class="mb-4 font-semibold">Datos de la solicitud</h2>
            <dl class="grid gap-3 text-sm sm:grid-cols-2">
                <div><dt class="font-medium text-gray-500">Solicitante</dt><dd>{{ $serviceRequest->requester_name }}</dd></div>
                <div><dt class="font-medium text-gray-500">Identificación</dt><dd>{{ $serviceRequest->identification }}</dd></div>
                <div><dt class="font-medium text-gray-500">Correo</dt><dd>{{ $serviceRequest->requester_email }}</dd></div>
                <div><dt class="font-medium text-gray-500">Teléfono</dt><dd>{{ $serviceRequest->requester_phone ?? '—' }}</dd></div>
                <div><dt class="font-medium text-gray-500">Categoría</dt><dd>{{ $serviceRequest->category->name }}</dd></div>
                <div><dt class="font-medium text-gray-500">Tipo de producto</dt><dd>{{ $serviceRequest->productType->name }}</dd></div>
                <div><dt class="font-medium text-gray-500">Marca y modelo</dt><dd>{{ $serviceRequest->product_brand_model }}</dd></div>
                <div><dt class="font-medium text-gray-500">Número de serie</dt><dd>{{ $serviceRequest->serial_number ?? '—' }}</dd></div>
                <div><dt class="font-medium text-gray-500">Factura</dt><dd>{{ $serviceRequest->invoice_number }}</dd></div>
                <div><dt class="font-medium text-gray-500">Fecha de compra</dt><dd>{{ $serviceRequest->purchase_date->format('d/m/Y') }}</dd></div>
            </dl>

            <h3 class="mb-1 mt-5 text-sm font-medium text-gray-500">Descripción</h3>
            {{-- whitespace-pre-line respeta los saltos de línea; {{ }} sigue escapando el HTML --}}
            <p class="whitespace-pre-line text-sm">{{ $serviceRequest->description }}</p>
        </div>

        <div class="rounded-lg bg-white p-6 shadow">
            <h2 class="mb-4 font-semibold">Historial de cambios</h2>
            <ol class="space-y-4 border-l-2 border-gray-200 pl-4">
                @foreach ($serviceRequest->histories as $history)
                    <li>
                        <p class="text-sm font-medium">
                            @if ($history->from_status) {{ $history->from_status->label() }} → @endif
                            {{ $history->to_status->label() }}
                        </p>
                        <p class="text-xs text-gray-500">
                            {{ $history->created_at->format('d/m/Y H:i') }}
                            · {{ $history->author?->name ?? 'Sistema' }}
                        </p>
                        @if ($history->note)
                            <p class="mt-1 whitespace-pre-line text-sm text-gray-700">{{ $history->note }}</p>
                        @endif
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <aside>
        <div class="rounded-lg bg-white p-6 shadow">
            <h2 class="mb-4 font-semibold">Cambiar estado</h2>

            @php $options = $serviceRequest->status->allowedTransitions(); @endphp

            @if (count($options) === 0)
                <p class="text-sm text-gray-600">Esta solicitud está cerrada y no admite más cambios.</p>
            @else
                <form method="POST" action="{{ route('admin.requests.status', $serviceRequest) }}" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="to_status" class="block text-sm font-medium text-gray-700">Nuevo estado</label>
                        <select id="to_status" name="to_status" required
                                class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2">
                            @foreach ($options as $option)
                                <option value="{{ $option->value }}" @selected(old('to_status') === $option->value)>
                                    {{ $option->label() }}
                                </option>
                            @endforeach
                        </select>
                        @error('to_status') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="note" class="block text-sm font-medium text-gray-700">
                            Observación <span class="text-xs text-gray-500">(obligatoria al rechazar)</span>
                        </label>
                        <textarea id="note" name="note" rows="4" maxlength="1000"
                                  class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2">{{ old('note') }}</textarea>
                        @error('note') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit"
                            class="w-full rounded-md bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">
                        Guardar cambio
                    </button>
                </form>
            @endif
        </div>
    </aside>
</div>
@endsection