<?php

namespace App\Http\Requests;

use App\Enums\RequestStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Solo usuarios autenticados (además del middleware de la ruta)
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'to_status' => ['required', Rule::enum(RequestStatus::class)],
            'note'      => [
                // Al rechazar, la observación es obligatoria
                Rule::requiredIf($this->input('to_status') === RequestStatus::Rejected->value),
                'nullable', 'string', 'max:1000',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'to_status' => 'nuevo estado',
            'note'      => 'observación',
        ];
    }
}