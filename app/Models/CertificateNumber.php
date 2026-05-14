<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CertificateNumber extends Model
{
    use HasFactory;

    protected $fillable = [
        'certificate_batch_id',
        'insurance_type_id',
        'year',
        'certificate_number',
        'status',
        'consumed_at',
        'consumed_by_policy_id',
        'consumed_by_user_id',
    ];

    protected $casts = [
        'consumed_at' => 'datetime',
    ];

    public function batch()
    {
        return $this->belongsTo(CertificateBatch::class, 'certificate_batch_id');
    }

    public function insuranceType()
    {
        return $this->belongsTo(InsuranceType::class);
    }

    public function consumedPolicy()
    {
        return $this->belongsTo(Policy::class, 'consumed_by_policy_id');
    }

    public function consumedByUser()
    {
        return $this->belongsTo(User::class, 'consumed_by_user_id');
    }
}

