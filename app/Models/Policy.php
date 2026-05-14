<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Policy extends Model
{
    use HasFactory;

    protected $fillable = [
        'policy_number',
        'certificate_number',
        'certificate_number_id',
        'client_id',
        'insurance_company_id',
        'insurance_type_id',
        'vehicle_plate',
        'additional_vehicle_plates',
        'price',
        'payment_type',
        'installment_fees',
        'operation_fees',
        'total_amount',
        'payment_status',
        'amount_paid',
        'company_payment_id',
        'company_payment_status',
        'amount_remaining',
        'start_date',
        'end_date',
        'status',
        'must_renew',
        'renewed_policy_id',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'must_renew' => 'boolean',
        'additional_vehicle_plates' => 'array',
        'price' => 'decimal:2',
        'installment_fees' => 'decimal:2',
        'operation_fees' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'amount_remaining' => 'decimal:2',
    ];

    // العلاقات
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function insuranceCompany()
    {
        return $this->belongsTo(InsuranceCompany::class);
    }

    public function insuranceType()
    {
        return $this->belongsTo(InsuranceType::class);
    }

    public function certificateNumberRecord()
    {
        return $this->belongsTo(CertificateNumber::class, 'certificate_number_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function renewedPolicy()
    {
        return $this->belongsTo(Policy::class, 'renewed_policy_id');
    }

    public function payments()
    {
        return $this->hasMany(PolicyPayment::class);
    }

    public function claims()
    {
        return $this->hasMany(Claim::class);
    }

    public function reminders()
    {
        return $this->hasMany(Reminder::class);
    }

    /**
     * ✅ الربح النظري: عمولة على سعر التأمين فقط (بدون رسوم)
     */
    public function getProfitAttribute()
    {
        if ($this->insuranceType && $this->insuranceType->commission_rate > 0) {
            return $this->price * ($this->insuranceType->commission_rate / 100);
        }
        return 0;
    }

    /**
     * ✅ إجمالي الرسوم (لا عمولة عليها)
     */
    public function getFeesAttribute()
    {
        return ($this->installment_fees ?? 0) + ($this->operation_fees ?? 0);
    }

    /**
     * ✅ الربح المحقق: عمولة على المدفوع فعلياً من price فقط
     */
    public function getRealizedProfitAttribute()
    {
        if (!$this->insuranceType || $this->insuranceType->commission_rate <= 0) {
            return 0;
        }

        // المدفوع من price (بحد أقصى price)
        $pricePaid = min($this->amount_paid, $this->price);

        return $pricePaid * ($this->insuranceType->commission_rate / 100);
    }

    public function productionLogs()
    {
        return $this->hasMany(ProductionLog::class);
    }
}
