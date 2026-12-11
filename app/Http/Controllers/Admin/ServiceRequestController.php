<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RequestStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateStatusRequest;
use App\Models\Category;
use App\Models\ServiceRequest;
use App\Services\ServiceRequestService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceRequestController extends Controller
{
    public function index(Request $request)
    {
        // Los filtros también se validan: vienen del usuario.
        $filters = $request->validate([
            'q'           => ['nullable', 'string', 'max:100'],
            'status'      => ['nullable', Rule::enum(RequestStatus::class)],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        $requests = ServiceRequest::with(['category', 'productType'])
            ->when($filters['q'] ?? null, function ($query, $term) {
                // Escapa % _ \ para que el usuario no use comodines de LIKE
                $like = '%' . addcslashes($term, '%_\\') . '%';

                // Agrupado: (código OR nombre OR identificación) AND filtros
                $query->where(function ($q) use ($like) {
                    $q->where('tracking_code', 'ilike', $like)
                      ->orWhere('requester_name', 'ilike', $like)
                      ->orWhere('identification', 'ilike', $like);
                });
            })
            ->when($filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->when($filters['category_id'] ?? null, fn ($q, $c) => $q->where('category_id', $c))
            ->latest()
            ->paginate(15)
            ->withQueryString(); // conserva los filtros al cambiar de página

        return view('admin.requests.index', [
            'requests'   => $requests,
            'statuses'   => RequestStatus::cases(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function show(ServiceRequest $serviceRequest)
    {
        $serviceRequest->load(['category', 'productType', 'histories.author']);

        return view('admin.requests.show', ['serviceRequest' => $serviceRequest]);
    }

    public function updateStatus(
        UpdateStatusRequest $request,
        ServiceRequest $serviceRequest,
        ServiceRequestService $service
    ) {
        $data = $request->validated();

        $service->changeStatus(
            $serviceRequest,
            RequestStatus::from($data['to_status']),
            $request->user(),
            $data['note'] ?? null
        );

        return redirect()
            ->route('admin.requests.show', $serviceRequest)
            ->with('status_message', 'Estado actualizado correctamente.');
    }
}