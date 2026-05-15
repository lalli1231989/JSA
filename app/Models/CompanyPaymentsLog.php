<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

class CompanyPaymentsLog extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'company_payments_log';

    protected $fillable = [
        'insurance_company_id',
        'payment_date',
        'period_month',
        'period_year',
        'period_from',
        'period_to',
        'amount',
        'payment_method',
        'check_number',
        'check_bank',
        'check_date',
        'reference',
        'description',
        'cash_box_id',
        'policies_count',
        'total_policies_amount',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'period_from' => 'date',
        'period_to' => 'date',
        'check_date' => 'date',
        'amount' => 'decimal:2',
        'total_policies_amount' => 'decimal:2',
        'payment_method' => 'string',
        'deleted_at' => 'datetime',
    ];

    // ==================== العلاقات ====================

    public function insuranceCompany(): BelongsTo
    {
        return $this->belongsTo(InsuranceCompany::class);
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
     * نطاق: حسب الشركة
     */
    public function scopeByCompany(Builder $query, int $companyId): Builder
    {
        return $query->where('insurance_company_id', $companyId);
    }

    /**
     * نطاق: حسب فترة الشهر والسنة
     */
    public function scopeByPeriod(Builder $query, ?int $month, ?int $year): Builder
    {
        $query = $query->when($month, fn($q) => $q->where('period_month', $month));
        return $query->when($year, fn($q) => $q->where('period_year', $year));
    }

    /**
     * نطاق: حسب سنة محددة
     */
    public function scopeByYear(Builder $query, int $year): Builder
    {
        return $query->where('period_year', $year);
    }

    /**
     * نطاق: حسب الشهر
     */
    public function scopeByMonth(Builder $query, int $month): Builder
    {
        return $query->where('period_month', $month);
    }

    /**
     * نطاق: حسب طريقة الدفع
     */
    public function scopeByPaymentMethod(Builder $query, string $method): Builder
    {
        return $query->where('payment_method', $method);
    }

    /**
     * نطاق: حسب فترة التواريخ
     */
    public function scopeByDateRange(Builder $query, string $from, string $to): Builder
    {
        return $query->whereBetween('payment_date', [$from, $to]);
    }

    /**
     * نطاق: حسب الصندوق
     */
    public function scopeByCashBox(Builder $query, int $cashBoxId): Builder
    {
        return $query->where('cash_box_id', $cashBoxId);
    }

    /**
     * نطاق: المدفوعات نقدية
     */
    public function scopeCash(Builder $query): Builder
    {
        return $query->where('payment_method', 'cash');
    }

    /**
     * نطاق: المدفوعات بالشيك
     */
    public function scopeCheck(Builder $query): Builder
    {
        return $query->where('payment_method', 'check');
    }

    /**
     * نطاق: التحويلات البنكية
     */
    public function scopeBankTransfer(Builder $query): Builder
    {
        return $query->where('payment_method', 'bank_transfer');
    }

    /**
     * نطاق: البحث برقم الشيك
     */
    public function scopeByCheckNumber(Builder $query, string $number): Builder
    {
        return $query->where('check_number', 'like', '%' . $number . '%');
    }

    /**
     * نطاق: البحث بالمرجع
     */
    public function scopeByReference(Builder $query, string $reference): Builder
    {
        return $query->where('reference', 'like', '%' . $reference . '%');
    }
}
