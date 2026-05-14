<?php

namespace App\Http\Controllers;

use App\Models\AccountTransfer;
use App\Models\AccountingJournal;
use App\Models\CashBox;
use App\Models\Client;
use App\Models\CompanyPayment;
use App\Models\Expense;
use App\Models\InsuranceCompany;
use App\Models\InsuranceType;
use App\Models\OpeningCompanyDebt;
use App\Models\OpeningCompanyDebtPayment;
use App\Models\Policy;
use App\Models\PolicyLog;
use App\Models\PolicyPayment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Reader\Common\Creator\ReaderFactory;
use OpenSpout\Writer\Common\Creator\WriterFactory;
use Throwable;

class InitialDataController extends Controller
{
    public function index()
    {
        $cashBoxes = CashBox::query()->orderBy('type')->orderBy('name')->get();
        $transfers = AccountTransfer::query()
            ->with(['fromCashBox', 'toCashBox', 'creator'])
            ->latest('transfer_date')
            ->latest('id')
            ->limit(40)
            ->get();

        $companies = InsuranceCompany::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $openingDebts = OpeningCompanyDebt::query()
            ->with(['company', 'payments.cashBox'])
            ->latest('as_of_date')
            ->latest('id')
            ->get();

        $openingDebtPayments = OpeningCompanyDebtPayment::query()
            ->with(['debt.company', 'cashBox', 'creator'])
            ->latest('payment_date')
            ->latest('id')
            ->limit(40)
            ->get();

        return view('setup.initial_data', compact(
            'cashBoxes',
            'transfers',
            'companies',
            'openingDebts',
            'openingDebtPayments',
        ));
    }

    public function storeAccount(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'type' => 'required|in:cash,bank,check',
            'is_active' => 'nullable|boolean',
        ]);

        CashBox::create([
            'name' => $validated['name'],
            'type' => $validated['type'],
            'is_active' => $request->boolean('is_active', true),
            'current_balance' => 0,
        ]);

        return redirect()->route('setup.initial-data.index')->with('success', __('تمت إضافة الحساب المالي بنجاح.'));
    }

    public function updateAccount(Request $request, CashBox $cashBox)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'type' => 'required|in:cash,bank,check',
            'is_active' => 'nullable|boolean',
        ]);

        $cashBox->update([
            'name' => $validated['name'],
            'type' => $validated['type'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('setup.initial-data.index')->with('success', __('تم تحديث الحساب المالي بنجاح.'));
    }

    public function destroyAccount(CashBox $cashBox)
    {
        $usage = $this->cashBoxUsage($cashBox->id);
        $usedBuckets = array_filter($usage, static fn (int $count): bool => $count > 0);
        $usageLabels = [
            'payments' => __('دفعات البوليص'),
            'company_payments' => __('أداءات الشركات'),
            'journal' => __('قيود اليومية'),
            'transfers' => __('التحويلات'),
            'opening_debt_payments' => __('سدادات الديون الافتتاحية'),
            'expenses' => __('المصاريف'),
        ];

        if ($usedBuckets !== []) {
            $details = collect($usedBuckets)
                ->map(function (int $count, string $bucket) use ($usageLabels): string {
                    $label = $usageLabels[$bucket] ?? $bucket;
                    return $label . ': ' . $count;
                })
                ->implode(' | ');
            return redirect()->route('setup.initial-data.index')->with('error', __(
                'لا يمكن حذف هذا الحساب لأنه مستخدم في عمليات سابقة. يمكنك فقط تعطيله.'
            ) . ' ' . __('تفاصيل الارتباطات') . ': ' . $details);
        }

        if (abs((float) $cashBox->current_balance) > 0.0001) {
            return redirect()->route('setup.initial-data.index')->with('error', __(
                'لا يمكن حذف الحساب ما دام رصيده غير صفر. قم بتصفية الرصيد أولا.'
            ));
        }

        try {
            $cashBox->delete();
        } catch (QueryException) {
            return redirect()->route('setup.initial-data.index')->with('error', __(
                'لا يمكن حذف الحساب لوجود ارتباطات مالية مباشرة. قم بتعطيله بدلا من حذفه.'
            ));
        }

        return redirect()->route('setup.initial-data.index')->with('success', __('تم حذف الحساب المالي بنجاح.'));
    }

    public function setOpeningBalance(Request $request)
    {
        $validated = $request->validate([
            'cash_box_id' => 'required|exists:cash_boxes,id',
            'opening_balance' => 'required|numeric',
            'as_of_date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
        ]);

        $cashBoxId = (int) $validated['cash_box_id'];
        $alreadyHasEntries = AccountingJournal::query()
            ->where('cash_box_id', $cashBoxId)
            ->exists();

        if ($alreadyHasEntries) {
            return redirect()->route('setup.initial-data.index')->with('error', __(
                'الرصيد الافتتاحي يُسجل مرة واحدة فقط عند البداية، ولا يمكن تعديله بعد وجود حركات.'
            ));
        }

        DB::transaction(function () use ($validated, $cashBoxId) {
            $cashBox = CashBox::lockForUpdate()->findOrFail($cashBoxId);
            $target = (float) $validated['opening_balance'];

            $cashBox->current_balance = $target;
            $cashBox->save();

            AccountingJournal::create([
                'date' => $validated['as_of_date'],
                'time' => now()->format('H:i:s'),
                'reference_type' => 'opening_balance',
                'reference_id' => $cashBox->id,
                'user_id' => Auth::id(),
                'cash_box_id' => $cashBox->id,
                'description' => 'رصيد افتتاحي - ' . $cashBox->name . ($validated['notes'] ? ' - ' . $validated['notes'] : ''),
                'debit' => $target >= 0 ? abs($target) : 0,
                'credit' => $target < 0 ? abs($target) : 0,
                'balance' => $cashBox->current_balance,
            ]);
        });

        return redirect()->route('setup.initial-data.index')->with('success', __('تم تسجيل الرصيد الافتتاحي للحساب.'));
    }

    public function storeTransfer(Request $request)
    {
        $validated = $request->validate([
            'from_cash_box_id' => 'required|exists:cash_boxes,id|different:to_cash_box_id',
            'to_cash_box_id' => 'required|exists:cash_boxes,id|different:from_cash_box_id',
            'amount' => 'required|numeric|min:0.01',
            'transfer_date' => 'required|date',
            'reference_number' => 'nullable|string|max:120',
            'notes' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($validated) {
            $from = CashBox::lockForUpdate()->findOrFail((int) $validated['from_cash_box_id']);
            $to = CashBox::lockForUpdate()->findOrFail((int) $validated['to_cash_box_id']);
            $amount = (float) $validated['amount'];

            if ((float) $from->current_balance < $amount) {
                throw ValidationException::withMessages([
                    'amount' => __('رصيد الحساب المحول منه غير كافٍ.'),
                ]);
            }

            $from->current_balance -= $amount;
            $to->current_balance += $amount;
            $from->save();
            $to->save();

            $transfer = AccountTransfer::create([
                'from_cash_box_id' => $from->id,
                'to_cash_box_id' => $to->id,
                'amount' => $amount,
                'transfer_date' => $validated['transfer_date'],
                'reference_number' => $validated['reference_number'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'created_by' => Auth::id(),
            ]);

            AccountingJournal::create([
                'date' => $validated['transfer_date'],
                'time' => now()->format('H:i:s'),
                'reference_type' => 'account_transfer_out',
                'reference_id' => $transfer->id,
                'user_id' => Auth::id(),
                'cash_box_id' => $from->id,
                'description' => 'تحويل من ' . $from->name . ' إلى ' . $to->name,
                'debit' => 0,
                'credit' => $amount,
                'balance' => $from->current_balance,
            ]);

            AccountingJournal::create([
                'date' => $validated['transfer_date'],
                'time' => now()->format('H:i:s'),
                'reference_type' => 'account_transfer_in',
                'reference_id' => $transfer->id,
                'user_id' => Auth::id(),
                'cash_box_id' => $to->id,
                'description' => 'تحويل من ' . $from->name . ' إلى ' . $to->name,
                'debit' => $amount,
                'credit' => 0,
                'balance' => $to->current_balance,
            ]);
        });

        return redirect()->route('setup.initial-data.index')->with('success', __('تم تسجيل التحويل المالي بنجاح.'));
    }

    public function storeOpeningDebt(Request $request)
    {
        $validated = $request->validate([
            'insurance_company_id' => 'required|exists:insurance_companies,id',
            'amount_due' => 'required|numeric|min:0.01',
            'as_of_date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
        ]);

        OpeningCompanyDebt::create([
            'insurance_company_id' => $validated['insurance_company_id'],
            'amount_due' => $validated['amount_due'],
            'amount_paid' => 0,
            'payment_status' => 'pending',
            'as_of_date' => $validated['as_of_date'],
            'notes' => $validated['notes'] ?? null,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('setup.initial-data.index')->with('success', __('تم تسجيل دين الشركة الافتتاحي بنجاح.'));
    }

    public function payOpeningDebt(Request $request, OpeningCompanyDebt $debt)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:cash,bank_transfer,check',
            'cash_box_id' => 'required|exists:cash_boxes,id',
            'bank_reference' => 'nullable|string|max:120',
            'check_number' => 'nullable|string|max:120',
            'check_bank_name' => 'nullable|string|max:120',
            'check_due_date' => 'nullable|date',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ((float) $validated['amount'] > (float) $debt->amount_remaining) {
            return redirect()->route('setup.initial-data.index')->with('error', __('المبلغ أكبر من المتبقي في الدين الافتتاحي.'));
        }

        if (
            $validated['payment_method'] === 'check' &&
            (empty($validated['check_number']) || empty($validated['check_bank_name']) || empty($validated['check_due_date']))
        ) {
            return redirect()->route('setup.initial-data.index')->with('error', __('بيانات الشيك غير مكتملة.'));
        }

        DB::transaction(function () use ($debt, $validated) {
            $cashBox = CashBox::lockForUpdate()->findOrFail((int) $validated['cash_box_id']);
            $amount = (float) $validated['amount'];

            if ((float) $cashBox->current_balance < $amount) {
                throw ValidationException::withMessages([
                    'amount' => __('رصيد الحساب غير كافٍ.'),
                ]);
            }

            $cashBox->current_balance -= $amount;
            $cashBox->save();

            OpeningCompanyDebtPayment::create([
                'opening_company_debt_id' => $debt->id,
                'amount' => $amount,
                'payment_date' => $validated['payment_date'],
                'payment_method' => $validated['payment_method'],
                'bank_reference' => $validated['bank_reference'] ?? null,
                'check_number' => $validated['check_number'] ?? null,
                'check_bank_name' => $validated['check_bank_name'] ?? null,
                'check_due_date' => $validated['check_due_date'] ?? null,
                'check_status' => $validated['payment_method'] === 'check' ? 'received' : null,
                'cash_box_id' => $cashBox->id,
                'notes' => $validated['notes'] ?? null,
                'created_by' => Auth::id(),
            ]);

            $debt->amount_paid = (float) $debt->amount_paid + $amount;
            $debt->payment_status = match (true) {
                (float) $debt->amount_paid <= 0 => 'pending',
                (float) $debt->amount_paid < (float) $debt->amount_due => 'partial',
                default => 'paid',
            };
            $debt->save();

            AccountingJournal::create([
                'date' => $validated['payment_date'],
                'time' => now()->format('H:i:s'),
                'reference_type' => 'opening_company_debt_payment',
                'reference_id' => $debt->id,
                'user_id' => Auth::id(),
                'cash_box_id' => $cashBox->id,
                'description' => 'سداد دين افتتاحي لشركة: ' . ($debt->company->name ?? '-'),
                'debit' => 0,
                'credit' => $amount,
                'balance' => $cashBox->current_balance,
            ]);
        });

        return redirect()->route('setup.initial-data.index')->with('success', __('تم تسجيل سداد الدين الافتتاحي بنجاح.'));
    }

    public function downloadOpeningDebtsTemplate()
    {
        $path = $this->buildXlsxTemplate(
            'opening_company_debts_template',
            [
                ['company_name', 'amount_due', 'amount_paid', 'as_of_date', 'payment_status', 'notes'],
                ['Wafa Assurance', '125000', '45000', '2025-12-31', 'partial', 'Solde ancien'],
                ['AtlantaSanad', '80000', '80000', '2025-12-31', 'paid', 'Déjà réglé'],
                ['RMA', '62000', '0', '2025-12-31', 'pending', 'À payer'],
            ]
        );

        return response()->download($path, 'opening_company_debts_template.xlsx')->deleteFileAfterSend(true);
    }

    public function importOpeningDebts(Request $request)
    {
        $validated = $request->validate([
            'opening_debts_file' => 'required|file|mimes:xlsx,csv,ods,txt|max:4096',
        ]);

        $rows = $this->readSpreadsheetRows($validated['opening_debts_file']);
        if (count($rows) < 2) {
            return redirect()->route('setup.initial-data.index')->with('error', __('ملف الديون فارغ أو لا يحتوي بيانات.'));
        }

        [$headers, $records] = $this->mapSpreadsheetRows($rows);
        $imported = 0;
        $skipped = 0;

        foreach ($records as $rowIndex => $row) {
            $companyName = $this->pickValue($row, $headers, ['company_name', 'company', 'entreprise']);
            $amountDue = $this->toFloat($this->pickValue($row, $headers, ['amount_due', 'montant', 'amount']));
            $amountPaidRaw = $this->pickValue($row, $headers, ['amount_paid', 'paid']);
            $amountPaid = $amountPaidRaw === null || trim((string) $amountPaidRaw) === '' ? null : $this->toFloat($amountPaidRaw);
            $asOfDateRaw = $this->pickValue($row, $headers, ['as_of_date', 'date', 'date_reference']);
            $statusRaw = strtolower(trim((string) ($this->pickValue($row, $headers, ['payment_status', 'status', 'etat']) ?? '')));
            $notes = $this->pickValue($row, $headers, ['notes', 'note']);

            if ($companyName === null || trim($companyName) === '' || $amountDue <= 0) {
                $skipped++;
                continue;
            }

            $company = InsuranceCompany::query()
                ->whereRaw('LOWER(name) = ?', [mb_strtolower(trim($companyName))])
                ->orWhereRaw('LOWER(COALESCE(name_fr, "")) = ?', [mb_strtolower(trim($companyName))])
                ->first();

            if (!$company) {
                $skipped++;
                continue;
            }

            if ($amountPaid === null) {
                $amountPaid = match ($statusRaw) {
                    'paid' => $amountDue,
                    'partial' => 0.0,
                    default => 0.0,
                };
            }

            if ($amountPaid < 0 || $amountPaid > $amountDue) {
                $skipped++;
                continue;
            }

            $status = 'pending';
            if ($amountPaid >= $amountDue && $amountDue > 0) {
                $status = 'paid';
                $amountPaid = $amountDue;
            } elseif ($amountPaid > 0) {
                $status = 'partial';
            }

            $asOfDate = $this->parseDateOrDefault($asOfDateRaw, now()->toDateString());
            if ($asOfDate === null) {
                $skipped++;
                continue;
            }

            OpeningCompanyDebt::create([
                'insurance_company_id' => $company->id,
                'amount_due' => $amountDue,
                'amount_paid' => $amountPaid,
                'payment_status' => $status,
                'as_of_date' => $asOfDate,
                'notes' => $notes,
                'created_by' => Auth::id(),
            ]);

            $imported++;
        }

        return redirect()->route('setup.initial-data.index')->with('success', __('تم استيراد الديون بنجاح: ') . $imported . ' | ' . __('تم تخطي: ') . $skipped);
    }

    public function downloadLegacyPoliciesTemplate()
    {
        $path = $this->buildXlsxTemplate(
            'legacy_policies_template',
            [
                [
                    'client_full_name',
                    'phone',
                    'id_card_number',
                    'policy_number',
                    'insurance_company',
                    'insurance_type',
                    'certificate_number',
                    'vehicle_plate',
                    'start_date',
                    'end_date',
                    'price',
                    'fees',
                    'total_amount',
                    'amount_paid',
                    'amount_remaining',
                    'commission_rate',
                    'payment_type',
                    'policy_status',
                    'notes',
                ],
                [
                    'Ahmed El Fassi',
                    '0612345678',
                    'BE123456',
                    'P-2024-00125',
                    'Wafa Assurance',
                    'Tourisme',
                    '205597025',
                    '12345-A-6',
                    '2024-01-15',
                    '2025-01-14',
                    '3200',
                    '34',
                    '3234',
                    '1800',
                    '1434',
                    '10',
                    'installment_3x',
                    'active',
                    'Client ancien avec reste à payer',
                ],
            ]
        );

        return response()->download($path, 'legacy_policies_template.xlsx')->deleteFileAfterSend(true);
    }

    public function importLegacyPolicies(Request $request)
    {
        $validated = $request->validate([
            'legacy_policies_file' => 'required|file|mimes:xlsx,csv,ods,txt|max:6144',
        ]);

        $rows = $this->readSpreadsheetRows($validated['legacy_policies_file']);
        if (count($rows) < 2) {
            return redirect()->route('setup.initial-data.index')->with('error', __('ملف البواليص القديمة فارغ أو لا يحتوي بيانات.'));
        }

        [$headers, $records] = $this->mapSpreadsheetRows($rows);

        $imported = 0;
        $skipped = 0;
        $skipExamples = [];

        DB::transaction(function () use ($headers, $records, &$imported, &$skipped, &$skipExamples) {
            foreach ($records as $rowIndex => $row) {
                $skip = function (string $reason) use (&$skipped, &$skipExamples, $rowIndex): void {
                    $skipped++;
                    if (count($skipExamples) < 8) {
                        $skipExamples[] = __('السطر') . ' ' . ($rowIndex + 2) . ': ' . $reason;
                    }
                };
                $fullName = trim((string) ($this->pickValue($row, $headers, [
                    'client_full_name', 'full_name', 'client_name', 'name', 'nom', 'nom_client', 'assure',
                    'الاسم الكامل', 'الاسم', 'اسم العميل', 'المؤمن له',
                ]) ?? ''));
                $phone = trim((string) ($this->pickValue($row, $headers, [
                    'phone', 'client_phone', 'telephone', 'tel', 'mobile', 'gsm',
                    'الهاتف', 'رقم الهاتف', 'تلفون',
                ]) ?? ''));
                $idCard = trim((string) ($this->pickValue($row, $headers, [
                    'id_card_number', 'cin', 'cni', 'identity_number', 'رقم البطاقة', 'رقم البطاقة الوطنية',
                ]) ?? ''));
                $policyNumber = trim((string) ($this->pickValue($row, $headers, [
                    'policy_number', 'police_number', 'numero_police', 'n_police', 'contract_number',
                    'رقم البوليصة', 'رقم العقد',
                ]) ?? ''));
                $companyName = trim((string) ($this->pickValue($row, $headers, [
                    'insurance_company', 'company_name', 'company', 'compagnie', 'assureur',
                    'شركة التأمين', 'الشركة',
                ]) ?? ''));
                $typeName = trim((string) ($this->pickValue($row, $headers, [
                    'insurance_type', 'type_name', 'type', 'branche', 'product',
                    'نوع التأمين', 'النوع',
                ]) ?? ''));

                if ($fullName === '' || $phone === '' || $policyNumber === '') {
                    $skip(__('الاسم الكامل ورقم الهاتف ورقم البوليصة حقول إلزامية.'));
                    continue;
                }

                if (Policy::query()->where('policy_number', $policyNumber)->exists()) {
                    $skip(__('رقم البوليصة موجود مسبقا.'));
                    continue;
                }

                $startDate = $this->parseDateOrDefault($this->pickValue($row, $headers, [
                    'start_date', 'date_start', 'effective_date', 'date_effet', 'du', 'from',
                    'تاريخ البداية', 'بداية العقد', 'من',
                ]), null);
                $endDate = $this->parseDateOrDefault($this->pickValue($row, $headers, [
                    'end_date', 'date_end', 'expiry_date', 'expiration_date', 'date_expiration', 'au', 'to',
                    'تاريخ النهاية', 'تاريخ الانتهاء', 'نهاية العقد', 'إلى',
                ]), null);
                if ($startDate === null || $endDate === null) {
                    $skip(__('تاريخ البداية أو النهاية غير صالح.'));
                    continue;
                }

                $price = $this->toFloat($this->pickValue($row, $headers, [
                    'price', 'base_amount', 'premium', 'prime', 'net_amount', 'montant_net', 'montant',
                    'المبلغ', 'القسط', 'القسط الصافي',
                ]));
                $installmentFees = $this->toFloat($this->pickValue($row, $headers, [
                    'installment_fees', 'installment_fee', 'fractionnement', 'frais_fractionnement',
                    'رسوم التقسيط',
                ]));
                $operationFees = $this->toFloat($this->pickValue($row, $headers, [
                    'operation_fees', 'operation_fee', 'stamp_fees', 'taxes', 'tax', 'frais',
                    'fees', 'fee_amount', 'مبلغ الرسوم', 'الرسوم',
                ]));
                $amountPaid = $this->toFloat($this->pickValue($row, $headers, [
                    'amount_paid', 'paid', 'paid_amount', 'regle', 'paye', 'versement',
                    'المدفوع', 'كم المدفوع', 'المبلغ المدفوع',
                ]));
                $remainingRaw = $this->pickValue($row, $headers, [
                    'amount_remaining', 'remaining', 'remaining_amount', 'reste', 'reste_a_payer', 'solde',
                    'المتبقي', 'كم المتبقي', 'الباقي', 'الدين',
                ]);
                $remaining = $remainingRaw === null || trim((string) $remainingRaw) === ''
                    ? null
                    : $this->toFloat($remainingRaw);
                $totalRaw = $this->pickValue($row, $headers, [
                    'total_amount', 'total', 'grand_total', 'amount_total', 'montant_total', 'prime_totale',
                    'الإجمالي', 'الاجمالي', 'المبلغ الإجمالي', 'المبلغ الاجمالي',
                ]);
                $totalAmount = $totalRaw === null || trim((string) $totalRaw) === ''
                    ? 0.0
                    : $this->toFloat($totalRaw);

                if ($remaining !== null && ($amountPaid + $remaining) > ($totalAmount + 0.01)) {
                    $totalAmount = $amountPaid + $remaining;
                }
                if ($totalAmount <= 0 && $remaining !== null) {
                    $totalAmount = $amountPaid + $remaining;
                }
                if ($totalAmount <= 0) {
                    $totalAmount = max(0, $price + $installmentFees + $operationFees);
                }
                if ($price <= 0 && $totalAmount > 0) {
                    $price = max(0, $totalAmount - $installmentFees - $operationFees);
                }
                if ($remaining === null) {
                    $remaining = max(0, $totalAmount - $amountPaid);
                } elseif ($amountPaid <= 0 && $totalAmount > $remaining) {
                    $amountPaid = max(0, $totalAmount - $remaining);
                }

                if ($totalAmount <= 0 || $amountPaid < 0 || $remaining < 0 || $amountPaid > ($totalAmount + 0.01)) {
                    $skip(__('المبالغ غير صالحة أو غير متوازنة.'));
                    continue;
                }

                $commissionRateRaw = $this->pickValue($row, $headers, [
                    'commission_rate', 'commission', 'agency_commission_rate', 'taux_commission',
                    'نسبة العمولة', 'العمولة',
                ]);
                $commissionRate = $commissionRateRaw === null || trim((string) $commissionRateRaw) === ''
                    ? null
                    : max(0, min(100, $this->toFloat($commissionRateRaw)));

                $remaining = max(0, min($remaining, $totalAmount));
                $amountPaid = max(0, min($amountPaid, $totalAmount));
                $paymentStatus = $amountPaid >= $totalAmount ? 'paid' : ($amountPaid > 0 ? 'partial' : 'debt');
                $paymentType = $this->normalizePaymentType($this->pickValue($row, $headers, ['payment_type']));
                $policyStatus = $this->normalizePolicyStatus($this->pickValue($row, $headers, ['policy_status']), $endDate);
                $certificateNumber = $this->nullableTrim($this->pickValue($row, $headers, ['certificate_number']));
                $vehiclePlate = $this->nullableTrim($this->pickValue($row, $headers, [
                    'vehicle_plate', 'plate', 'matricule', 'immatriculation', 'رقم اللوحة', 'رقم العربة',
                ]));
                $notes = $this->nullableTrim($this->pickValue($row, $headers, ['notes']));

                $company = $this->resolveInsuranceCompany($companyName);
                $type = $this->resolveInsuranceType($typeName, $vehiclePlate !== null, $commissionRate);
                $client = $this->resolveClient($fullName, $phone, $idCard);

                $policy = Policy::create([
                    'policy_number' => $policyNumber,
                    'certificate_number' => $certificateNumber,
                    'client_id' => $client->id,
                    'insurance_company_id' => $company->id,
                    'insurance_type_id' => $type->id,
                    'vehicle_plate' => $vehiclePlate,
                    'price' => $price,
                    'payment_type' => $paymentType,
                    'installment_fees' => $installmentFees,
                    'operation_fees' => $operationFees,
                    'total_amount' => $totalAmount,
                    'payment_status' => $paymentStatus,
                    'amount_paid' => $amountPaid,
                    'company_payment_status' => 'pending',
                    'amount_remaining' => $remaining,
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'status' => $policyStatus,
                    'notes' => $notes,
                    'created_by' => Auth::id(),
                ]);

                $historicalTimestamp = Carbon::parse($startDate)->setTime(9, 0, 0);
                $policy->timestamps = false;
                $policy->created_at = $historicalTimestamp;
                $policy->updated_at = $historicalTimestamp;
                $policy->save();

                if ($amountPaid > 0) {
                    $payment = PolicyPayment::create([
                        'policy_id' => $policy->id,
                        'amount' => $amountPaid,
                        'payment_date' => $startDate,
                        'payment_method' => 'cash',
                        'notes' => 'دفعة تاريخية مستوردة عند التهيئة الافتتاحية',
                        'created_by' => Auth::id(),
                    ]);
                    $payment->timestamps = false;
                    $payment->created_at = $historicalTimestamp;
                    $payment->updated_at = $historicalTimestamp;
                    $payment->save();
                }

                $commissionRate = (float) ($type->commission_rate ?? 0);
                $commissionAmount = $price * ($commissionRate / 100);
                $companyDue = $totalAmount - $commissionAmount;

                $log = PolicyLog::create([
                    'policy_id' => $policy->id,
                    'operation_type' => 'new',
                    'client_name' => $client->full_name,
                    'client_phone' => $client->phone,
                    'insurance_company' => $company->name,
                    'insurance_type_name' => $type->name,
                    'policy_number' => $policy->policy_number,
                    'certificate_number' => $policy->certificate_number,
                    'vehicle_plate' => $policy->vehicle_plate,
                    'price' => $price,
                    'installment_fees' => $installmentFees,
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'total_amount' => $totalAmount,
                    'amount_paid' => $amountPaid,
                    'amount_remaining' => $remaining,
                    'payment_status' => $paymentStatus,
                    'policy_status' => $policyStatus,
                    'commission_rate' => $commissionRate,
                    'commission_amount' => $commissionAmount,
                    'company_due' => $companyDue,
                    'notes' => 'استيراد بوليصة قديمة من ملف التهيئة',
                    'created_by' => Auth::id(),
                ]);
                $log->timestamps = false;
                $log->created_at = $historicalTimestamp;
                $log->updated_at = $historicalTimestamp;
                $log->save();

                $imported++;
            }
        });

        $successMessage = __('تم استيراد البوالص القديمة: ') . $imported . ' | ' . __('تم تخطي: ') . $skipped;
        $redirect = redirect()->route('setup.initial-data.index');

        if ($imported === 0) {
            return $redirect->with('error', $successMessage . ($skipExamples ? ' | ' . implode(' / ', $skipExamples) : ''));
        }

        if ($skipExamples) {
            return $redirect
                ->with('success', $successMessage)
                ->with('error', __('أمثلة على الصفوف المتخطاة: ') . implode(' / ', $skipExamples));
        }

        return $redirect->with('success', $successMessage);
    }

    /**
     * @return array{0: array<int, string>, 1: array<int, array<int, string|null>>}
     */
    private function mapSpreadsheetRows(array $rows): array
    {
        $headers = [];
        foreach (($rows[0] ?? []) as $index => $cell) {
            $headers[$index] = $this->normalizeHeader((string) $cell);
        }

        $records = [];
        foreach (array_slice($rows, 1) as $row) {
            if (!is_array($row)) {
                continue;
            }
            if ($this->isSpreadsheetRowEmpty($row)) {
                continue;
            }
            $records[] = $row;
        }

        return [$headers, $records];
    }

    private function pickValue(array $row, array $headers, array $aliases): ?string
    {
        $aliases = array_map(fn ($v) => $this->normalizeHeader((string) $v), $aliases);
        foreach ($headers as $index => $header) {
            if (in_array($header, $aliases, true)) {
                $value = $row[$index] ?? null;
                if ($value === null) {
                    return null;
                }

                return trim((string) $value);
            }
        }

        return null;
    }

    private function normalizeHeader(string $header): string
    {
        $header = trim(Str::lower($header));
        $header = str_replace(["\u{00A0}", "\t"], ' ', $header);
        $header = preg_replace('/[^\p{L}\p{N}]+/u', '_', $header) ?? $header;
        return trim(preg_replace('/_+/', '_', $header) ?? $header, '_');
    }

    private function isSpreadsheetRowEmpty(array $row): bool
    {
        foreach ($row as $cell) {
            if (trim((string) $cell) !== '') {
                return false;
            }
        }
        return true;
    }

    /**
     * @return array<int, array<int, string|null>>
     */
    private function readSpreadsheetRows(UploadedFile $file): array
    {
        $tmpDir = storage_path('app/tmp');
        if (!is_dir($tmpDir)) {
            mkdir($tmpDir, 0775, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'xlsx');
        $tmpPath = $tmpDir . DIRECTORY_SEPARATOR . 'import_' . Str::uuid() . '.' . $ext;
        copy($file->getRealPath(), $tmpPath);

        $rows = [];
        try {
            $reader = ReaderFactory::createFromFile($tmpPath);
            $reader->open($tmpPath);
            foreach ($reader->getSheetIterator() as $sheet) {
                foreach ($sheet->getRowIterator() as $row) {
                    $rows[] = array_map(static function ($value) {
                        if ($value === null) {
                            return null;
                        }

                        if ($value instanceof \DateTimeInterface) {
                            return $value->format('Y-m-d');
                        }

                        return is_scalar($value) ? (string) $value : (string) json_encode($value);
                    }, $row->toArray());
                }
                break;
            }
            $reader->close();
        } catch (Throwable $e) {
            throw ValidationException::withMessages([
                'file' => __('تعذر قراءة ملف Excel. تأكد من تنسيق الملف والقالب المعتمد.'),
            ]);
        } finally {
            if (is_file($tmpPath)) {
                @unlink($tmpPath);
            }
        }

        return $rows;
    }

    private function buildXlsxTemplate(string $name, array $rows): string
    {
        $tmpDir = storage_path('app/tmp');
        if (!is_dir($tmpDir)) {
            mkdir($tmpDir, 0775, true);
        }

        $path = $tmpDir . DIRECTORY_SEPARATOR . $name . '_' . now()->format('Ymd_His') . '.xlsx';
        $writer = WriterFactory::createFromFile($path);
        $writer->openToFile($path);

        foreach ($rows as $values) {
            $writer->addRow(Row::fromValues($values));
        }

        $writer->close();
        return $path;
    }

    private function toFloat(mixed $value): float
    {
        if ($value === null) {
            return 0.0;
        }

        $raw = preg_replace('/[^\d,\.\-]/u', '', trim((string) $value)) ?? '';
        if ($raw === '' || $raw === '-' || $raw === ',' || $raw === '.') {
            return 0.0;
        }

        $comma = strrpos($raw, ',');
        $dot = strrpos($raw, '.');
        if ($comma !== false && $dot !== false) {
            if ($comma > $dot) {
                $raw = str_replace('.', '', $raw);
                $raw = str_replace(',', '.', $raw);
            } else {
                $raw = str_replace(',', '', $raw);
            }
        } elseif ($comma !== false) {
            $raw = str_replace(',', '.', $raw);
        }

        return is_numeric($raw) ? (float) $raw : 0.0;
    }

    private function parseDateOrDefault(mixed $value, ?string $default): ?string
    {
        if ($value === null || trim((string) $value) === '') {
            return $default;
        }

        $raw = trim((string) $value);

        // Excel serial number support
        if (is_numeric($raw)) {
            $serial = (float) $raw;
            if ($serial > 59) {
                $timestamp = (int) round(($serial - 25569) * 86400);
                return gmdate('Y-m-d', $timestamp);
            }
        }

        try {
            return Carbon::parse($raw)->format('Y-m-d');
        } catch (Throwable) {
            return null;
        }
    }

    private function normalizePaymentType(?string $value): string
    {
        $raw = strtolower(trim((string) $value));
        if ($raw === '' || $raw === 'full' || $raw === 'cash') {
            return 'full';
        }
        if (in_array($raw, ['installment_2x', '2x', '2'], true)) {
            return 'installment_2x';
        }
        if (in_array($raw, ['installment_3x', '3x', '3'], true)) {
            return 'installment_3x';
        }
        if (in_array($raw, ['installment_4x', '4x', '4'], true)) {
            return 'installment_4x';
        }
        return 'full';
    }

    private function normalizePolicyStatus(?string $value, string $endDate): string
    {
        $raw = strtolower(trim((string) $value));
        if (in_array($raw, ['active', 'actif', 'نشطة'], true)) {
            return 'active';
        }
        if (in_array($raw, ['expired', 'expirée', 'منتهية'], true)) {
            return 'expired';
        }
        if (in_array($raw, ['cancelled', 'canceled', 'annulled', 'ملغاة'], true)) {
            return 'cancelled';
        }
        if (in_array($raw, ['terminated', 'فسخ'], true)) {
            return 'terminated';
        }
        if (in_array($raw, ['renewed', 'مجدد'], true)) {
            return 'renewed';
        }

        return Carbon::parse($endDate)->isPast() ? 'expired' : 'active';
    }

    private function nullableTrim(?string $value): ?string
    {
        $v = trim((string) $value);
        return $v === '' ? null : $v;
    }

    private function resolveInsuranceCompany(string $companyName): InsuranceCompany
    {
        $name = trim($companyName) !== '' ? trim($companyName) : 'شركة غير محددة';
        $normalized = mb_strtolower($name);

        $company = InsuranceCompany::query()
            ->whereRaw('LOWER(name) = ?', [$normalized])
            ->orWhereRaw('LOWER(COALESCE(name_fr, "")) = ?', [$normalized])
            ->first();

        if ($company) {
            return $company;
        }

        return InsuranceCompany::create([
            'name' => $name,
            'is_active' => true,
        ]);
    }

    private function resolveInsuranceType(string $typeName, bool $hasVehiclePlate, ?float $commissionRate = null): InsuranceType
    {
        $name = trim($typeName) !== '' ? trim($typeName) : 'استيراد قديم';
        $normalized = mb_strtolower($name);

        $type = InsuranceType::query()
            ->whereRaw('LOWER(name) = ?', [$normalized])
            ->orWhereRaw('LOWER(COALESCE(name_fr, "")) = ?', [$normalized])
            ->first();

        if ($type) {
            if ($commissionRate !== null && abs((float) $type->commission_rate - $commissionRate) > 0.0001) {
                $type->commission_rate = $commissionRate;
                $type->save();
            }

            return $type;
        }

        return InsuranceType::create([
            'name' => $name,
            'description' => 'نوع تم إنشاؤه تلقائيا أثناء استيراد البوالص القديمة.',
            'is_active' => true,
            'is_vehicle_insurance' => $hasVehiclePlate,
            'commission_rate' => $commissionRate ?? 0,
        ]);
    }

    private function resolveClient(string $fullName, string $phone, string $idCard): Client
    {
        if ($idCard !== '') {
            $client = Client::query()->where('id_card_number', $idCard)->first();
            if ($client) {
                if ($client->full_name !== $fullName || $client->phone !== $phone) {
                    $client->update([
                        'full_name' => $fullName,
                        'phone' => $phone,
                    ]);
                }

                return $client;
            }
        }

        return Client::firstOrCreate(
            ['full_name' => $fullName, 'phone' => $phone],
            [
                'id_card_number' => $idCard !== '' ? $idCard : null,
                'created_by' => Auth::id(),
            ]
        );
    }

    /**
     * @return array{payments:int,company_payments:int,journal:int,transfers:int,opening_debt_payments:int,expenses:int}
     */
    private function cashBoxUsage(int $cashBoxId): array
    {
        return [
            'payments' => PolicyPayment::query()->where('cash_box_id', $cashBoxId)->count(),
            'company_payments' => CompanyPayment::query()->where('cash_box_id', $cashBoxId)->count(),
            'journal' => AccountingJournal::query()->where('cash_box_id', $cashBoxId)->count(),
            'transfers' => AccountTransfer::query()
                ->where('from_cash_box_id', $cashBoxId)
                ->orWhere('to_cash_box_id', $cashBoxId)
                ->count(),
            'opening_debt_payments' => OpeningCompanyDebtPayment::query()->where('cash_box_id', $cashBoxId)->count(),
            'expenses' => Expense::query()->where('cash_box_id', $cashBoxId)->count(),
        ];
    }
}
