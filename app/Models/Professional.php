<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Professional extends Model
{
    protected $fillable = [
        'user_id',
        'specialization',
        'bio',
        'hourly_rate',
        'kyc_status',
        'bgv_status',
        'aadhaar_number',
        'aadhaar_confidence',
        'face_match_score',
        'criminal_record_status',
        'kyc_approved_at',
        'kyc_approved_by',
        'is_available',
        'latitude',
        'longitude',
    ];

    protected function casts(): array
    {
        return [
            'hourly_rate' => 'decimal:2',
            'kyc_approved_at' => 'datetime',
            'is_available' => 'boolean',
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kyc_approved_by');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function payouts(): HasMany
    {
        return $this->hasMany(Payout::class);
    }

    public function isKycApproved(): bool
    {
        return $this->kyc_status === 'approved';
    }

    public function isKycPending(): bool
    {
        return in_array($this->kyc_status, ['pending', 'in_review']);
    }
}
