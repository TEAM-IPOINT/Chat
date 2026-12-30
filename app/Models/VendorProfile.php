<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class VendorProfile extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_SUSPENDED = 'suspended';

    protected $fillable = [
        'user_id',
        'business_name',
        'business_type',
        'business_registration_number',
        'tax_identification_number',
        'business_email',
        'business_phone',
        'alternative_phone',
        'country',
        'state',
        'lga',
        'city',
        'address',
        'postal_code',
        'verification_status',
        'verification_notes',
        'rejection_reason',
        'submitted_at',
        'verified_at',
        'verified_by',
        'is_active',
        'suspended_at',
        'suspension_reason',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'submitted_at' => 'datetime',
            'verified_at' => 'datetime',
            'suspended_at' => 'datetime',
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

    public function stores(): HasMany
    {
        return $this->hasMany(Store::class);
    }

    public function documents(): HasMany
{
    return $this->hasMany(VendorDocument::class);
}
}
