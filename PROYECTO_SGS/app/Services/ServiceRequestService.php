<?php

namespace App\Services;

use App\Enums\RequestStatus;
use App\Models\ServiceRequest;
use Illuminate\Support\Facades\DB;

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
}