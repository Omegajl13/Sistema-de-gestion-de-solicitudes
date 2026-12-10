<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceRequestRequest extends FormRequest
{
    
    public function authorize(): bool
    {
        return true;
    }

   
    protected function prepareForValidation(): void
    {
        $this->merge([
            'identification' => isset($this->identification)
                ? strtoupper(trim((string) $this->identification))
                : null,
            'invoice_number' => isset($this->invoice_number)
                ? strtoupper(trim((string) $this->invoice_number))
                : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'requester_name'      => ['required', 'string', 'min:3', 'max:120', "regex:/^[\pL\s.'-]+$/u"],
            'requester_email'     => ['required', 'email:rfc', 'max:150'],
            'requester_phone'     => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{7,30}$/'],
            'identification'      => ['required', 'string', 'max:30', 'regex:/^[A-Z0-9\-]{5,30}$/'],
            'category_id'         => ['required', 'integer', 'exists:categories,id'],
            'product_type_id'     => ['required', 'integer', 'exists:product_types,id'],
            'product_brand_model' => ['required', 'string', 'min:2', 'max:120'],
            'serial_number'       => ['nullable', 'string', 'max:60', 'regex:/^[A-Za-z0-9\-_.\/]+$/'],
            'invoice_number'      => ['required', 'string', 'max:50', 'regex:/^[A-Z0-9\-\/]+$/'],
            'purchase_date'       => ['required', 'date', 'before_or_equal:today', 'after_or_equal:2000-01-01'],
            'description'         => ['required', 'string', 'min:20', 'max:2000'],
        ];
    }

    
    public function attributes(): array
    {
        return [
            'requester_name'      => 'nombre completo',
            'requester_email'     => 'correo electrónico',
            'requester_phone'     => 'teléfono',
            'identification'      => 'identificación',
            'category_id'         => 'categoría',
            'product_type_id'     => 'tipo de producto',
            'product_brand_model' => 'marca y modelo',
            'serial_number'       => 'número de serie',
            'invoice_number'      => 'número de factura',
            'purchase_date'       => 'fecha de compra',
            'description'         => 'descripción',
        ];
    }
}