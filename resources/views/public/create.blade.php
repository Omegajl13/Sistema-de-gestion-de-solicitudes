@extends('layouts.app')

@section('title', 'Registrar solicitud')

@section('content')
<h1 class="mb-1 text-2xl font-bold">Registrar solicitud de postventa</h1>
<p class="mb-6 text-sm text-gray-600">
    Complete el formulario para reportar un problema con su equipo. Los campos con * son obligatorios.
</p>

@if ($errors->any())
    <div class="mb-6 rounded-md border border-red-300 bg-red-50 p-4 text-sm text-red-800">
        Revise los campos marcados: hay errores en el formulario.
    </div>
@endif

<form method="POST" action="{{ route('requests.store') }}" class="space-y-8 rounded-lg bg-white p-6 shadow">
   @csrf
<input type="hidden" name="submission_token" value="{{ (string) Str::uuid() }}">

    <fieldset class="space-y-4">
        <legend class="mb-2 text-lg font-semibold">Sus datos</legend>
        <div class="grid gap-4 sm:grid-cols-2">
            <x-input label="Nombre completo" name="requester_name" required maxlength="120" />
            <x-input label="Identificación (cédula, NIT, documento)" name="identification" required maxlength="30" />
            <x-input label="Correo electrónico" name="requester_email" type="email" required maxlength="150" />
            <x-input label="Teléfono" name="requester_phone" type="tel" maxlength="30" />
        </div>
    </fieldset>

    <fieldset class="space-y-4">
        <legend class="mb-2 text-lg font-semibold">Su solicitud</legend>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="category_id" class="block text-sm font-medium text-gray-700">
                    Categoría <span class="text-red-600">*</span>
                </label>
                <select id="category_id" name="category_id" required
                        class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">
                    <option value="">Seleccione...</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="product_type_id" class="block text-sm font-medium text-gray-700">
                    Tipo de producto <span class="text-red-600">*</span>
                </label>
                <select id="product_type_id" name="product_type_id" required
                        class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">
                    <option value="">Seleccione...</option>
                    @foreach ($productTypes as $type)
                        <option value="{{ $type->id }}" @selected(old('product_type_id') == $type->id)>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
                @error('product_type_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <x-input label="Marca y modelo del equipo" name="product_brand_model" required maxlength="120" />
            <x-input label="Número de serie" name="serial_number" maxlength="60" />
            <x-input label="Número de factura" name="invoice_number" required maxlength="50" />
            <x-input label="Fecha de compra" name="purchase_date" type="date" required max="{{ date('Y-m-d') }}" />
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-gray-700">
                Descripción del problema <span class="text-red-600">*</span>
            </label>
            <textarea id="description" name="description" rows="5" required minlength="20" maxlength="2000"
                      class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">{{ old('description') }}</textarea>
            @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    </fieldset>

    <button type="submit"
            class="w-full rounded-md bg-indigo-600 px-4 py-3 font-semibold text-white hover:bg-indigo-700 sm:w-auto">
        Enviar solicitud
    </button>
</form>
@endsection