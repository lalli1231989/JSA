<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CertificateBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'insurance_type_id',
        'year',
        'color_name',
        'color_hex',
        'start_number',
        'end_number',
        'total_count',
        'low_stock_threshold',
        'notes',
        'created_by',
    ];

    public function insuranceType()
    {
        return $this->belongsTo(InsuranceType::class);
    }

    public function numbers()
    {
        return $this->hasMany(CertificateNumber::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

