<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Claim extends Model
{
        protected $fillable = [
        'policy_id', 'claim_type_id', 'claim_number', 'vehicle_plate',
        'incident_date', 'report_date', 'description', 'status',
        'amount_claimed', 'amount_settled', 'settlement_date',
        'settlement_payment_method', 'notes', 'created_by'
    ];

        protected $casts = [
        'incident_date' => 'date',
        'report_date' => 'date',           // ← كان claim_date
        'settlement_date' => 'date',       // ← كان repair_date
        'amount_settled' => 'decimal:2',   // ← تم إضافته
        'amount_claimed' => 'decimal:2',   // ← تم إضافته
    ];

    public function policy()
    {
        return $this->belongsTo(Policy::class);
    }

    public function claimType()
    {
        return $this->belongsTo(ClaimType::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'reported' => __('مُبلغة'),
            'under_review' => __('قيد المراجعة'),
            'approved' => __('مقبولة'),
            'rejected' => __('مرفوضة'),
            'settled' => __('مُحسومة'),
            default => $this->status,
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'reported' => 'bg-blue-100 text-blue-800',
            'under_review' => 'bg-yellow-100 text-yellow-800',
            'approved' => 'bg-green-100 text-green-800',
            'rejected' => 'bg-red-100 text-red-800',
            'settled' => 'bg-purple-100 text-purple-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}
