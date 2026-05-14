<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OpeningCompanyDebt extends Model
{
    use HasFactory;

    protected $fillable = [
        'insurance_company_id',
        'amount_due',
        'amount_paid',
        'payment_status',
        'as_of_date',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'amount_due' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'as_of_date' => 'date',
    ];

    public function company()
    {
        return $this->belongsTo(InsuranceCompany::class, 'insurance_company_id');
    }

    public function payments()
    {
        return $this->hasMany(OpeningCompanyDebtPayment::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getAmountRemainingAttribute(): float
    {
        return max(0, (float) $this->amount_due - (float) $this->amount_paid);
    }
}

