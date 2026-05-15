<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

class CancellationLog extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'cancellations_log';

    protected $fillable = [
        'policy_id',
        'client_id',
        'insurance_company_id',
        'insurance_type_id',
        'cancellation_type',
        'policy_number',
        'cancellation_date',
        'refund_amount',
        'penalty_amount',
        'net_refund',
        'reason',
        'cash_box_id',
        'status',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'cancellation_date' => 'date',
        'refund_amount' => 'decimal:2',
        'penalty_amount' => 'decimal:2',
        'net_refund' => 'decimal:2',
        'cancellation_type' => 'string',
        'status' => 'string',
        'deleted_at' => 'datetime',
    ];

    // ==================== العلاقات ====================

    public function policy(): BelongsTo
    {
        return $this->belongsTo(Policy::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function insuranceCompany(): BelongsTo
    {
        return $this->belongsTo(InsuranceCompany::class);
    }

    public function insuranceType(): BelongsTo
    {
        return $this->belongsTo(InsuranceType::class);
    }

    public function cashBox(): BelongsTo
    {
        return $this->belongsTo(CashBox::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ==================== Scopes ====================

    /**
     * نطاق: حسب نوع الإلغاء
     */
    public function scopeByType(Builder $query, string $type): Builder
    {
        return $query->where('cancellation_type', $type);
    }

    /**
     * نطاق: حسب الشركة
     */
    public function scopeByCompany(Builder $query, int $companyId): Builder
    {
        return $query->where('insurance_company_id', $companyId);
    }

    /**
     * نطاق: حسب نوع التأمين
     */
    public function scopeByInsuranceType(Builder $query, int $typeId): Builder
    {
        return $query->where('insurance_type_id', $typeId);
    }

    /**
     * نطاق: حسب الحالة
     */
    public function scopeByStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    /**
     * نطاق: حسب العميل
     */
    public function scopeByClient(Builder $query, int $clientId): Builder
    {
        return $query->where('client_id', $clientId);
    }

    /**
     * نطاق: حسب البوليصة
     */
    public function scopeByPolicy(Builder $query, int $policyId): Builder
    {
        return $query->where('policy_id', $policyId);
    }

    /**
     * نطاق: حسب فترة التاريخ
     */
    public function scopeByPeriod(Builder $query, string $from, string $to): Builder
    {
        return $query->whereBetween('cancellation_date', [$from, $to]);
    }

    /**
     * نطاق: حسب الصندوق
     */
    public function scopeByCashBox(Builder $query, int $cashBoxId): Builder
    {
        return $query->where('cash_box_id', $cashBoxId);
    }

    /**
     * نطاق: الإلغاءات
     */
    public function scopeCancellations(Builder $query): Builder
    {
        return $query->where('cancellation_type', 'cancellation');
    }

    /**
     * نطاق: الفسوخات
     */
    public function scopeTerminations(Builder $query): Builder
    {
        return $query->where('cancellation_type', 'termination');
    }

    /**
     * نطاق: البطلانات
     */
    public function scopeAnnulments(Builder $query): Builder
    {
        return $query->where('cancellation_type', 'annulment');
    }

    /**
     * نطاق: المسترجعات المعلقة
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    /**
     * نطاق: المسترجعات المعالجة
     */
    public function scopeProcessed(Builder $query): Builder
    {
        return $query->where('status', 'processed');
    }

    /**
     * نطاق: المسترجعات المستردة
     */
    public function scopeRefunded(Builder $query): Builder
    {
        return $query->where('status', 'refunded');
    }

    /**
     * نطاق: البحث برقم البوليصة
     */
    public function scopeByPolicyNumber(Builder $query, string $number): Builder
    {
        return $query->where('policy_number', 'like', '%' . $number . '%');
    }
}
