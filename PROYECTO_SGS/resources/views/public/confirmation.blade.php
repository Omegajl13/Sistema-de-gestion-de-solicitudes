
@section('title', 'Solicitud registrada')

@section('content')
<div class="rounded-lg bg-white p-8 text-center shadow">
    <h1 class="mb-2 text-2xl font-bold text-green-700">¡Solicitud registrada!</h1>
    <p class="mb-6 text-gray-600">Guarde este código. Lo necesitará para consultar el estado de su caso.</p>

    <p class="mb-6 inline-block rounded-md border-2 border-dashed border-indigo-400 bg-indigo-50 px-6 py-4 font-mono text-3xl font-bold tracking-widest text-indigo-800">
        {{ $code }}
    </p>

    <p class="mb-6 text-sm text-gray-600">
        Para consultar necesitará este código y su número de identificación.
    </p>

    <a href="{{ route('tracking.form') }}"
       class="rounded-md bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">
        Consultar estado
    </a>
</div>
@endsection