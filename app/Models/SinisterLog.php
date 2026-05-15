<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

class SinisterLog extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'sinisters_log';

    protected $fillable = [
        'policy_id',
        'client_id',
        'insurance_company_id',
        'insurance_type_id',
        'sinister_number',
        'sinister_type',
        'sinister_date',
        'declaration_date',
        'description',
        'damage_amount',
        'indemnity_amount',
        'status',
        'file_reference',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'sinister_date' => 'date',
        'declaration_date' => 'date',
        'damage_amount' => 'decimal:2',
        'indemnity_amount' => 'decimal:2',
        'sinister_type' => 'string',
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

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ==================== Scopes ====================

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
     * نطاق: حسب حالة الحادث
     */
    public function scopeByStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    /**
     * نطاق: حسب نوع الحادث
     */
    public function scopeBySinisterType(Builder $query, string $type): Builder
    {
        return $query->where('sinister_type', $type);
    }

    /**
     * نطاق: حسب فترة تاريخ الحادث
     */
    public function scopeByPeriod(Builder $query, string $from, string $to): Builder
    {
        return $query->whereBetween('sinister_date', [$from, $to]);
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
     * نطاق: حوادث تم حلها
     */
    public function scopeResolved(Builder $query): Builder
    {
        return $query->where('status', 'resolved');
    }

    /**
     * نطاق: حوادث مفتوحة (لم يتم حلها بعد)
     */
    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereIn('status', ['reported', 'in_progress']);
    }

    /**
     * نطاق: البحث برقم الحادث
     */
    public function scopeBySinisterNumber(Builder $query, string $number): Builder
    {
        return $query->where('sinister_number', 'like', '%' . $number . '%');
    }
}
