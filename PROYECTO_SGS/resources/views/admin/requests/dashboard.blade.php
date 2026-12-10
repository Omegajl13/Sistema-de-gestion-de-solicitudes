@extends('layouts.admin')

@section('title', 'Indicadores')

@push('head')
    @vite('resources/js/dashboard.js')
@endpush

@section('content')
<h1 class="mb-6 text-2xl font-bold">Indicadores</h1>

<div class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
    <div class="rounded-lg bg-white p-4 shadow">
        <p class="text-sm text-gray-500">Total</p>
        <p class="text-3xl font-bold">{{ $total }}</p>
    </div>
    @foreach ($statuses as $s)
        <div class="rounded-lg bg-white p-4 shadow">
            <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $s['badge'] }}">{{ $s['label'] }}</span>
            <p class="mt-2 text-3xl font-bold">{{ $s['total'] }}</p>
        </div>
    @endforeach
</div>

<div class="grid gap-6 lg:grid-cols-2">
    <section class="rounded-lg bg-white p-6 shadow">
        <h2 class="mb-4 font-semibold">Solicitudes por estado</h2>
        <div class="relative h-64">
            <canvas id="chart-status"
                    data-labels="{{ json_encode($statuses->pluck('label')) }}"
                    data-values="{{ json_encode($statuses->pluck('total')) }}"></canvas>
        </div>
    </section>

    <section class="rounded-lg bg-white p-6 shadow">
        <h2 class="mb-4 font-semibold">Volumen mensual (últimos 6 meses)</h2>
        <div class="relative h-64">
            <canvas id="chart-month"
                    data-labels="{{ json_encode($monthLabels) }}"
                    data-values="{{ json_encode($monthValues) }}"></canvas>
        </div>
    </section>

    <section class="rounded-lg bg-white p-6 shadow lg:col-span-2">
        <h2 class="mb-4 font-semibold">Solicitudes por categoría</h2>
        <div class="relative h-72">
            <canvas id="chart-category"
                    data-labels="{{ json_encode($categories->pluck('name')) }}"
                    data-values="{{ json_encode($categories->pluck('service_requests_count')) }}"></canvas>
        </div>
    </section>
</div>
@endsection