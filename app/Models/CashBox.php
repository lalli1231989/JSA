<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashBox extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'type', 'current_balance', 'is_active'
    ];

    protected $casts = [
        'current_balance' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function payments()
    {
        return $this->hasMany(PolicyPayment::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function companyPayments()
    {
        return $this->hasMany(CompanyPayment::class);
    }

    public function journalEntries()
    {
        return $this->hasMany(AccountingJournal::class);
    }

    public function outgoingTransfers()
    {
        return $this->hasMany(AccountTransfer::class, 'from_cash_box_id');
    }

    public function incomingTransfers()
    {
        return $this->hasMany(AccountTransfer::class, 'to_cash_box_id');
    }

    public function openingDebtPayments()
    {
        return $this->hasMany(OpeningCompanyDebtPayment::class);
    }

    public function getTypeLabelAttribute()
    {
        return match ($this->type) {
            'cash' => __('الصندوق النقدي'),
            'bank' => __('حساب بنكي'),
            'check' => __('شيكات قيد التحصيل'),
            default => $this->type,
        };
    }

    public function getNameAttribute($value): string
    {
        if (app()->getLocale() !== 'fr') {
            return (string) $value;
        }

        return (string) __((string) $value);
    }
}
