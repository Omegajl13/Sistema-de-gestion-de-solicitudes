<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TrackingSearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'tracking_code'  => strtoupper(trim((string) $this->tracking_code)),
            'identification' => strtoupper(trim((string) $this->identification)),
        ]);
    }

    public function rules(): array
    {
        return [
            'tracking_code'  => ['required', 'string', 'max:20', 'regex:/^[A-Z0-9\-]+$/'],
            'identification' => ['required', 'string', 'max:30', 'regex:/^[A-Z0-9\-]+$/'],
        ];
    }

    public function attributes(): array
    {
        return [
            'tracking_code'  => 'código de seguimiento',
            'identification' => 'identificación',
        ];
    }
}