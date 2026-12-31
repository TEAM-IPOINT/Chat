<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Delivery extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_id',
        'vendor_order_id',
        'delivery_number',
        'delivery_agent_id',
        'delivery_method',
        'status',

        'pickup_contact_name',
        'pickup_contact_phone',
        'pickup_address',
        'pickup_scheduled_at',
        'picked_up_at',

        'recipient_name',
        'recipient_phone',
        'delivery_address',
        'delivery_city',
        'delivery_state',
        'delivery_postal_code',
        'delivery_country',
        'delivery_instructions',

        'base_fee',
        'distance_fee',
        'weight_fee',
        'urgency_fee',
        'additional_fee',
        'discount',
        'total_fee',
        'currency',

        'estimated_delivery_at',
        'delivered_at',

        'failure_reason',
        'failure_notes',
        'failed_at',
        'return_required',
        'return_status',

        'recipient_otp_hash',
        'proof_photo_path',
        'pickup_photo_path',
        'recipient_signature_path',
        'confirmed_recipient_name',
        'proof_submitted_at',
        'delivery_latitude',
        'delivery_longitude',

        'internal_notes',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'pickup_scheduled_at' => 'datetime',
            'picked_up_at' => 'datetime',
            'estimated_delivery_at' => 'datetime',
            'delivered_at' => 'datetime',
            'failed_at' => 'datetime',
            'proof_submitted_at' => 'datetime',

            'return_required' => 'boolean',

            'base_fee' => 'decimal:2',
            'distance_fee' => 'decimal:2',
            'weight_fee' => 'decimal:2',
            'urgency_fee' => 'decimal:2',
            'additional_fee' => 'decimal:2',
            'discount' => 'decimal:2',
            'total_fee' => 'decimal:2',

            'delivery_latitude' => 'decimal:7',
            'delivery_longitude' => 'decimal:7',

            'metadata' => 'array',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function vendorOrder(): BelongsTo
    {
        return $this->belongsTo(VendorOrder::class);
    }

    public function deliveryAgent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'delivery_agent_id');
    }

    public function events(): HasMany
    {
        return $this->hasMany(DeliveryEvent::class);
    }
}
