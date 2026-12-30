<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class VendorDocument extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'vendor_profile_id',
        'reviewed_by',
        'document_type',
        'document_name',
        'disk',
        'file_path',
        'original_filename',
        'mime_type',
        'file_size',
        'verification_status',
        'review_notes',
        'reviewed_at',
        'expiry_date',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
            'expiry_date' => 'date',
        ];
    }

    public function vendorProfile(): BelongsTo
    {
        return $this->belongsTo(VendorProfile::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
