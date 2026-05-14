<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PolicyPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'policy_id', 'amount', 'payment_date', 'payment_method',
        'cash_box_id', 'bank_reference', 'check_number', 'check_bank_name',
        'check_due_date', 'check_status', 'notes', 'created_by'
    ];

    protected $casts = [
        'payment_date' => 'date',
        'check_due_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function policy()
    {
        return $this->belongsTo(Policy::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function cashBox()
    {
        return $this->belongsTo(CashBox::class);
    }

    public function getPaymentMethodLabelAttribute()
    {
        return match($this->payment_method) {
            'cash' => __('نقدي'),
            'bank_transfer' => __('تحويل بنكي'),
            'check' => __('شيك'),
            'refund' => __('استرداد'),
            default => $this->payment_method,
        };
    }

    public function getCheckStatusLabelAttribute()
    {
        return match($this->check_status) {
            'received' => __('مستلم'),
            'deposited' => __('مودع'),
            'encashed' => __('محصل'),
            'rejected' => __('مرفوض'),
            default => '-',
        };
    }
}
