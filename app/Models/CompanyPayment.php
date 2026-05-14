<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'insurance_company_id', 'payment_date', 'payment_method',
        'bank_reference', 'total_amount', 'policies_count',
        'cash_box_id', 'notes', 'created_by'
    ];

    protected $casts = [
        'payment_date' => 'date',
        'total_amount' => 'decimal:2',
    ];

    public function company()
    {
        return $this->belongsTo(InsuranceCompany::class, 'insurance_company_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function cashBox()
    {
        return $this->belongsTo(CashBox::class);
    }

    public function policies()
    {
        return $this->hasMany(Policy::class);
    }

    public function getPaymentMethodLabelAttribute()
    {
        return match($this->payment_method) {
            'cash' => __('نقدي'),
            'bank_transfer' => __('تحويل بنكي'),
            'check' => __('شيك'),
            default => $this->payment_method,
        };
    }
}
