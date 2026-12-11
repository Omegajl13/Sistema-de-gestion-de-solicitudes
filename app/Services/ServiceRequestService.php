<?php

namespace App\Services;

use App\Enums\RequestStatus;
use App\Models\ServiceRequest;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class ServiceRequestService
{
    
    public function create(array $data): ServiceRequest
    {
        return DB::transaction(function () use ($data) {
            $serviceRequest = new ServiceRequest($data); // solo campos de $fillable
            $serviceRequest->tracking_code = $this->generateTrackingCode();
            $serviceRequest->status = RequestStatus::Received;
            $serviceRequest->save();

            $serviceRequest->histories()->create([
                'from_status' => null,
                'to_status'   => RequestStatus::Received,
                'user_id'     => null, // lo creó el sistema (alta pública)
                'note'        => 'Solicitud registrada por el cliente.',
            ]);

            return $serviceRequest;
        });
    }

    /**
 * Cambia el estado y registra el historial en una sola transacción.
 */
public function changeStatus(
    ServiceRequest $serviceRequest,
    RequestStatus $to,
    User $author,
    ?string $note
): ServiceRequest {
    return DB::transaction(function () use ($serviceRequest, $to, $author, $note) {
        // lockForUpdate: bloquea la fila para que dos administradores
        // no cambien el estado al mismo tiempo (condición de carrera).
        $locked = ServiceRequest::lockForUpdate()->findOrFail($serviceRequest->id);
        $from   = $locked->status;

        if (! $from->canTransitionTo($to)) {
            throw ValidationException::withMessages([
                'to_status' => "No se puede pasar de «{$from->label()}» a «{$to->label()}».",
            ]);
        }

        $locked->status = $to;
        $locked->save();

        $locked->histories()->create([
            'from_status' => $from,
            'to_status'   => $to,
            'user_id'     => $author->id, // viene de la sesión, NUNCA del formulario
            'note'        => $note,
        ]);

        return $locked;
    });
}

   
    private function generateTrackingCode(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // 32 caracteres

        do {
            $suffix = '';
            for ($i = 0; $i < 8; $i++) {
                $suffix .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
            $code = 'POS-' . now()->year . '-' . $suffix;
        } while (ServiceRequest::where('tracking_code', $code)->exists());

        return $code;
    }
    public function findRecentDuplicate(array $data, int $minutes = 5): ?ServiceRequest
{
    return ServiceRequest::query()
        ->where('identification', $data['identification'])
        ->where('invoice_number', $data['invoice_number'] ?? null)
        ->where('description', $data['description'])
        ->where('created_at', '>=', now()->subMinutes($minutes))
        ->latest('id')
        ->first();
}
}