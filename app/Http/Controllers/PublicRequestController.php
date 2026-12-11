<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceRequestRequest;
use App\Models\Category;
use App\Models\ProductType;
use App\Services\ServiceRequestService;
use App\Models\ServiceRequest;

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
    $validated = $request->validated();

    // 🔍 Deduplicación: si ya existe una idéntica reciente, devolver esa
    $existing = $service->findRecentDuplicate($validated);

    if ($existing) {
        session(['last_tracking_code' => $existing->tracking_code]);
        return redirect()->route('requests.confirmation')
            ->with('info', 'Esta solicitud ya había sido registrada. Este es su código de seguimiento.');
    }

    // ✅ Si no es duplicado, crear normalmente
    $serviceRequest = $service->create($validated);
    session(['last_tracking_code' => $serviceRequest->tracking_code]);

    return redirect()->route('requests.confirmation');
}



   public function confirmation()
{
    $code = session('last_tracking_code');

    if (! $code) {
        return redirect()
            ->route('requests.create')
            ->with('error', 'No hay una solicitud reciente para mostrar.');
    }

    $serviceRequest = ServiceRequest::where('tracking_code', $code)->firstOrFail();

    // ✅ DESPUÉS (busca en public/)
return view('public.confirmation', compact('serviceRequest'));
}
}