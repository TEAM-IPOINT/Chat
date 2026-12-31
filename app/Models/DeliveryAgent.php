<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeliveryAgent extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'agent_code',
        'phone',
        'verification_status',
        'availability_status',
        'vehicle_type',
        'vehicle_registration_number',
        'vehicle_make',
        'vehicle_model',
        'service_areas',
        'is_suspended',
        'suspension_reason',
        'verified_by',
        'verified_at',
        'rejected_at',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'service_areas' => 'array',
            'is_suspended' => 'boolean',
            'verified_at' => 'datetime',
            'rejected_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function deliveries(): HasMany
    {
        return $this->hasMany(Delivery::class, 'delivery_agent_id', 'user_id');
    }
}