<?php

namespace App\Services;

use App\Models\AccountingJournal;
use App\Models\CashBox;
use App\Models\Policy;
use App\Models\PolicyPayment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FinancialLedgerService
{
    public function defaultReceivingCashBoxId(): int
    {
        $cashBoxId = CashBox::query()
            ->where('is_active', true)
            ->where('type', 'cash')
            ->orderBy('id')
            ->value('id');

        $cashBoxId ??= CashBox::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->value('id');

        if (!$cashBoxId) {
            throw ValidationException::withMessages([
                'cash_box_id' => __('لا يوجد حساب مالي نشط لاستقبال الحركة.'),
            ]);
        }

        return (int) $cashBoxId;
    }

    public function recordPolicyPayments(Policy $policy, array $rows): array
    {
        return DB::transaction(function () use ($policy, $rows) {
            $lockedPolicy = Policy::query()->whereKey($policy->id)->lockForUpdate()->firstOrFail();
            $payments = [];
            $totalInput = collect($rows)->sum(fn ($row) => (float) ($row['amount'] ?? 0));

            if ($totalInput <= 0) {
                return [$lockedPolicy, $payments];
            }

            if ($totalInput > ((float) $lockedPolicy->amount_remaining + 0.01)) {
                throw ValidationException::withMessages([
                    'payments' => __('إجمالي الدفعات يتجاوز المبلغ المتبقي للبوليصة.'),
                ]);
            }

            foreach ($rows as $row) {
                $amount = (float) ($row['amount'] ?? 0);
                if ($amount <= 0) {
                    continue;
                }

                $cashBoxId = (int) ($row['cash_box_id'] ?? 0);
                if ($cashBoxId <= 0) {
                    $cashBoxId = $this->defaultReceivingCashBoxId();
                }

                $payment = PolicyPayment::create([
                    'policy_id' => $lockedPolicy->id,
                    'amount' => $amount,
                    'payment_date' => $row['payment_date'],
                    'payment_method' => $row['payment_method'] ?? 'cash',
                    'cash_box_id' => $cashBoxId,
                    'bank_reference' => $row['bank_reference'] ?? null,
                    'check_number' => $row['check_number'] ?? null,
                    'check_bank_name' => $row['check_bank_name'] ?? null,
                    'check_due_date' => $row['check_due_date'] ?? null,
                    'check_status' => ($row['payment_method'] ?? 'cash') === 'check' ? 'received' : null,
                    'notes' => $row['notes'] ?? null,
                    'created_by' => $row['created_by'] ?? Auth::id(),
                ]);

                $cashBox = $this->recordCashBoxMovement(
                    cashBoxId: $cashBoxId,
                    date: (string) $row['payment_date'],
                    referenceType: 'policy_payment',
                    referenceId: (int) $payment->id,
                    description: $this->policyPaymentDescription($lockedPolicy, $row),
                    debit: $amount,
                    credit: 0,
                    userId: (int) ($row['created_by'] ?? Auth::id()),
                    preventNegative: true
                );

                $payment->setRelation('cashBox', $cashBox);
                $payments[] = $payment;
            }

            $this->syncPolicyPaymentTotals($lockedPolicy);

            return [$lockedPolicy->fresh(), $payments];
        });
    }

    public function reversePolicyPayment(PolicyPayment $payment): Policy
    {
        return DB::transaction(function () use ($payment) {
            $lockedPayment = PolicyPayment::query()
                ->whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            $policy = Policy::query()
                ->whereKey($lockedPayment->policy_id)
                ->lockForUpdate()
                ->firstOrFail();

            $cashBox = $lockedPayment->cashBox;
            $amount = (float) $lockedPayment->amount;
            $paymentId = (int) $lockedPayment->id;
            $paymentDate = now()->toDateString();
            $policyNumber = $policy->policy_number;

            $lockedPayment->delete();

            if ($cashBox) {
                $this->recordCashBoxMovement(
                    cashBoxId: (int) $cashBox->id,
                    date: $paymentDate,
                    referenceType: 'policy_payment_reversal',
                    referenceId: $paymentId,
                    description: __('حذف دفعة - استرداد للصندوق - بوليصة:') . ' ' . $policyNumber,
                    debit: 0,
                    credit: $amount,
                    userId: (int) Auth::id(),
                    preventNegative: true
                );
            }

            $this->syncPolicyPaymentTotals($policy);

            return $policy->fresh();
        });
    }

    public function recordCashBoxMovement(
        int $cashBoxId,
        string $date,
        string $referenceType,
        int $referenceId,
        string $description,
        float $debit,
        float $credit,
        ?int $userId = null,
        bool $preventNegative = true
    ): CashBox {
        $cashBox = CashBox::query()->whereKey($cashBoxId)->lockForUpdate()->firstOrFail();

        if (!$cashBox->is_active) {
            throw ValidationException::withMessages([
                'cash_box_id' => __('الحساب المالي المختار غير نشط.'),
            ]);
        }

        $nextBalance = (float) $cashBox->current_balance + $debit - $credit;
        if ($preventNegative && $nextBalance < -0.0001) {
            throw ValidationException::withMessages([
                'cash_box_id' => __('رصيد الحساب المالي غير كافٍ لهذه العملية.'),
            ]);
        }

        $cashBox->current_balance = $nextBalance;
        $cashBox->save();

        AccountingJournal::create([
            'date' => $date,
            'time' => now()->format('H:i:s'),
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'user_id' => $userId ?? Auth::id(),
            'cash_box_id' => $cashBox->id,
            'description' => $description,
            'debit' => $debit,
            'credit' => $credit,
            'balance' => $cashBox->current_balance,
        ]);

        return $cashBox;
    }

    public function syncPolicyPaymentTotals(Policy $policy): void
    {
        $query = PolicyPayment::query()->where('policy_id', $policy->id);

        if ($policy->start_date) {
            $query->whereDate('payment_date', '>=', $policy->start_date);
        }

        $totalPaid = (float) $query->sum('amount');
        $totalAmount = (float) $policy->total_amount;

        $policy->amount_paid = $totalPaid;
        $policy->amount_remaining = max(0, $totalAmount - $totalPaid);

        if ($policy->amount_remaining <= 0.01 && $totalAmount > 0) {
            $policy->payment_status = 'paid';
        } elseif ($totalPaid > 0) {
            $policy->payment_status = 'partial';
        } else {
            $policy->payment_status = 'debt';
        }

        $policy->save();
    }

    private function policyPaymentDescription(Policy $policy, array $row): string
    {
        $policy->loadMissing('client');

        $description = __('دفعة من العميل:') . ' ' . ($policy->client->full_name ?? __('غير معروف'))
            . ' - ' . __('بوليصة:') . ' ' . $policy->policy_number;

        if (($row['payment_method'] ?? null) === 'check' && !empty($row['check_number'])) {
            $description .= ' - ' . __('شيك') . ': ' . $row['check_number'];
        } elseif (($row['payment_method'] ?? null) === 'bank_transfer' && !empty($row['bank_reference'])) {
            $description .= ' - ' . __('تحويل') . ': ' . $row['bank_reference'];
        }

        return $description;
    }
}
