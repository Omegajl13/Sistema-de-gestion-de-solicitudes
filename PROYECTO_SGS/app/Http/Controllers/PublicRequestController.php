<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceRequestRequest;
use App\Models\Category;
use App\Models\ProductType;
use App\Services\ServiceRequestService;

class PublicRequestController extends Controller
{
    public function create()
    {
        return view('public.create', [
            'categories'   => Category::orderBy('name')->get(),
            'productTypes' => ProductType::orderBy('name')->get(),
        ]);
    }

    public function store(StoreServiceRequestRequest $request, ServiceRequestService $service)
    {
        // validated() devuelve SOLO los campos que pasaron las reglas
        $serviceRequest = $service->create($request->validated());

        session(['last_tracking_code' => $serviceRequest->tracking_code]);

        // Post/Redirect/Get: evita que al refrescar se reenvíe el formulario
        return redirect()->route('requests.confirmation');
    }

    public function confirmation()
    {
        $code = session('last_tracking_code');

        if (! $code) {
            return redirect()->route('requests.create');
        }

        return view('public.confirmation', ['code' => $code]);
    }
}