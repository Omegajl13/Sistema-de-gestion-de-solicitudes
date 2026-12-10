<?php

namespace App\Models;

use App\Enums\RequestStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceRequest extends Model
{
    /**
     * Solo estos campos pueden asignarse en masa (create / fill).
     * Ojo: "status" y "tracking_code" NO están. Los asigna el servidor.
     */
    protected $fillable = [
        'requester_name',
        'requester_email',
        'requester_phone',
        'identification',
        'category_id',
        'product_type_id',
        'product_brand_model',
        'serial_number',
        'invoice_number',
        'purchase_date',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'status'        => RequestStatus::class,
            'purchase_date' => 'date',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function productType(): BelongsTo
    {
        return $this->belongsTo(ProductType::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(RequestStatusHistory::class)->orderBy('created_at');
    }
}