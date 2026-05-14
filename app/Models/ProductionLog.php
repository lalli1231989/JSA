<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductionLog extends Model
{
    use HasFactory;

    protected $table = 'policy_logs'; // ← هذا السطر يحدد الجدول

    protected $fillable = [
        'policy_id', 'operation_type', 'client_name', 'client_phone',
        'insurance_company', 'insurance_type_name', 'policy_number', 'certificate_number',
        'vehicle_plate', 'price', 'installment_fees', 'start_date',
        'end_date', 'total_amount', 'amount_paid', 'amount_remaining',
        'payment_status', 'policy_status', 'payment_method',
        'company_payment_date', 'bank_reference', 'commission_rate',
        'commission_amount', 'company_due', 'notes', 'created_by'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'company_payment_date' => 'date',
        'price' => 'decimal:2',
        'installment_fees' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'amount_remaining' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'company_due' => 'decimal:2',
    ];

    public function policy(): BelongsTo
    {
        return $this->belongsTo(Policy::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getOperationTypeLabelAttribute()
    {
        return match($this->operation_type) {
            'new', 'create' => __('جديدة'),
            'renewal', 'renew' => __('تجديد'),
            'change_policy', 'change' => __('تغيير'),
            'change_vehicle' => __('تغيير مركبة'),
            'plate_change' => __('تغيير ترقيم'),
            'cancel' => __('إلغاء'),
            'terminate' => __('فسخ'),
            'payment' => __('دفع'),
            'company_payment' => __('أداء لشركة'),
            default => $this->operation_type,
        };
    }

    public function getOperationTypeColorAttribute()
    {
        return match($this->operation_type) {
            'new', 'create' => 'bg-green-100 text-green-800',
            'renewal', 'renew' => 'bg-blue-100 text-blue-800',
            'change_policy', 'change' => 'bg-yellow-100 text-yellow-800',
            'change_vehicle' => 'bg-orange-100 text-orange-800',
            'plate_change' => 'bg-pink-100 text-pink-800',
            'cancel' => 'bg-red-100 text-red-800',
            'terminate' => 'bg-gray-100 text-gray-800',
            'payment' => 'bg-purple-100 text-purple-800',
            'company_payment' => 'bg-indigo-100 text-indigo-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getPaymentStatusLabelAttribute()
    {
        return match($this->payment_status) {
            'paid' => __('مدفوع'),
            'partial' => __('جزئي'),
            'debt' => __('دين'),
            'pending' => __('معلق'),
            default => $this->payment_status,
        };
    }

    public function getPaymentStatusColorAttribute()
    {
        return match($this->payment_status) {
            'paid' => 'bg-green-100 text-green-800',
            'partial' => 'bg-yellow-100 text-yellow-800',
            'debt' => 'bg-red-100 text-red-800',
            'pending' => 'bg-gray-100 text-gray-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getPaymentMethodLabelAttribute()
    {
        return match($this->payment_method) {
            'cash' => __('نقدي'),
            'bank_transfer' => __('تحويل بنكي'),
            'check' => __('شيك'),
            default => $this->payment_method ?? '-',
        };
    }
}
