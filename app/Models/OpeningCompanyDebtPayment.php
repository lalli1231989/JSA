<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OpeningCompanyDebtPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'opening_company_debt_id',
        'amount',
        'payment_date',
        'payment_method',
        'bank_reference',
        'check_number',
        'check_bank_name',
        'check_due_date',
        'check_status',
        'cash_box_id',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'date',
        'check_due_date' => 'date',
    ];

    public function debt()
    {
        return $this->belongsTo(OpeningCompanyDebt::class, 'opening_company_debt_id');
    }

    public function cashBox()
    {
        return $this->belongsTo(CashBox::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

