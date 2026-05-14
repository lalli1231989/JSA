<?php

namespace App\Http\Controllers;

use App\Models\CashBox;
use App\Models\CompanyPayment;
use App\Models\InsuranceCompany;
use App\Models\Policy;
use App\Models\PolicyLog;
use App\Services\FinancialLedgerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CompanyPaymentController extends Controller
{
    public function __construct(private readonly FinancialLedgerService $ledger)
    {
    }

    public function index(Request $request)
    {
        $companies = InsuranceCompany::all();
        $cashBoxes = CashBox::where('is_active', true)->get();

        $query = Policy::with(['client', 'insuranceType', 'insuranceCompany'])
            ->when($request->filled('month'), function ($q) use ($request) {
                $q->whereYear('start_date', substr($request->month, 0, 4))
                    ->whereMonth('start_date', substr($request->month, 5, 2));
            })
            ->when($request->filled('company_id'), function ($q) use ($request) {
                $q->where('insurance_company_id', $request->company_id);
            })
            ->when($request->filled('payment_status'), function ($q) use ($request) {
                if ($request->payment_status === 'paid') {
                    $q->where('company_payment_status', 'paid');
                } elseif ($request->payment_status === 'pending') {
                    $q->where('company_payment_status', 'pending');
                }
            })
            ->latest();

        $policies = $query->get();

        foreach ($policies as $policy) {
            $commissionRate = $policy->insuranceType->commission_rate ?? 0;
            $policy->company_due = $policy->total_amount - ($policy->price * ($commissionRate / 100));
        }

        $pendingPolicies = $policies->where('company_payment_status', 'pending');
        $paidPolicies = $policies->where('company_payment_status', 'paid');

        $totalPending = $pendingPolicies->sum('company_due');
        $totalPaid = $paidPolicies->sum('company_due');

        return view('company_payments.index', compact(
            'policies',
            'companies',
            'cashBoxes',
            'pendingPolicies',
            'paidPolicies',
            'totalPending',
            'totalPaid'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'policy_ids' => 'required|array',
            'policy_ids.*' => 'exists:policies,id',
            'insurance_company_id' => 'required|exists:insurance_companies,id',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:cash,bank_transfer,check',
            'cash_box_id' => 'required|exists:cash_boxes,id',
            'bank_reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $companyId = (int) $validated['insurance_company_id'];
        $company = InsuranceCompany::findOrFail($companyId);
        $totalAmount = 0;
        $policiesCount = 0;

        try {
            DB::transaction(function () use ($validated, $companyId, $company, &$totalAmount, &$policiesCount) {
            $policies = Policy::with(['insuranceType', 'client', 'insuranceCompany'])
                ->whereIn('id', $validated['policy_ids'])
                ->lockForUpdate()
                ->get();

            if ($policies->count() !== count(array_unique($validated['policy_ids']))) {
                throw ValidationException::withMessages([
                    'policy_ids' => __('بعض البوالص المحددة غير موجودة.'),
                ]);
            }

            if ($policies->where('company_payment_status', 'paid')->isNotEmpty()) {
                throw ValidationException::withMessages([
                    'policy_ids' => __('تم أداء واحدة أو أكثر من البوالص المحددة للشركة مسبقاً.'),
                ]);
            }

            foreach ($policies as $policy) {
                if ((int) $policy->insurance_company_id !== $companyId) {
                    throw ValidationException::withMessages([
                        'policy_ids' => __('يجب أن تكون جميع البوالص المحددة لنفس شركة التأمين.'),
                    ]);
                }
            }

            $policiesCount = $policies->count();
            $totalAmount = 0;

            foreach ($policies as $policy) {
                $commissionRate = $policy->insuranceType->commission_rate ?? 0;
                $totalAmount += (float) $policy->total_amount - ((float) $policy->price * ($commissionRate / 100));
            }

            $companyPayment = CompanyPayment::create([
                'insurance_company_id' => $companyId,
                'payment_date' => $validated['payment_date'],
                'payment_method' => $validated['payment_method'],
                'cash_box_id' => $validated['cash_box_id'],
                'bank_reference' => $validated['bank_reference'] ?? null,
                'total_amount' => $totalAmount,
                'policies_count' => $policiesCount,
                'notes' => $validated['notes'] ?? null,
                'created_by' => Auth::id(),
            ]);

            foreach ($policies as $policy) {
                $policy->update([
                    'company_payment_id' => $companyPayment->id,
                    'company_payment_status' => 'paid',
                ]);
            }

            $cashBox = $this->ledger->recordCashBoxMovement(
                cashBoxId: (int) $validated['cash_box_id'],
                date: $validated['payment_date'],
                referenceType: 'company_payment',
                referenceId: (int) $companyPayment->id,
                description: 'أداء لشركة ' . $company->name . ' - عدد البوالص: ' . $policiesCount,
                debit: 0,
                credit: (float) $totalAmount,
                userId: (int) Auth::id(),
                preventNegative: true
            );

            $firstPolicy = $policies->first();
            $firstPolicy->load(['client', 'insuranceType', 'insuranceCompany']);

            $commissionRate = $firstPolicy->insuranceType->commission_rate ?? 0;
            $commissionAmount = $firstPolicy->price * ($commissionRate / 100);

            PolicyLog::create([
                'policy_id' => $firstPolicy->id,
                'operation_type' => 'company_payment',
                'client_name' => $firstPolicy->client->full_name ?? 'غير معروف',
                'client_phone' => $firstPolicy->client->phone ?? null,
                'insurance_company' => $company->name,
                'insurance_type_name' => $firstPolicy->insuranceType->name ?? 'غير معروف',
                'policy_number' => $firstPolicy->policy_number,
                'vehicle_plate' => $firstPolicy->vehicle_plate,
                'price' => $firstPolicy->price,
                'installment_fees' => $firstPolicy->installment_fees ?? 0,
                'start_date' => $firstPolicy->start_date,
                'end_date' => $firstPolicy->end_date,
                'total_amount' => $totalAmount,
                'payment_status' => 'company_paid',
                'payment_method' => $companyPayment->payment_method,
                'company_payment_date' => $companyPayment->payment_date,
                'bank_reference' => $companyPayment->bank_reference,
                'commission_rate' => $commissionRate,
                'commission_amount' => $commissionAmount,
                'company_due' => $totalAmount,
                'policy_status' => $firstPolicy->status,
                'notes' => 'أداء لشركة ' . $company->name
                    . ' - عدد البوالص: ' . $policiesCount
                    . ' - الصندوق: ' . $cashBox->name
                    . ' - طريقة: ' . ($companyPayment->payment_method ?? '-')
                    . ' - رقم العملية: ' . ($companyPayment->bank_reference ?? '-'),
                'created_by' => Auth::id(),
            ]);
            });
        } catch (ValidationException $e) {
            throw $e;
        }

        return redirect()->route('company-payments.index')->with('success',
            'تم تسجيل الأداء بنجاح! المبلغ: ' . number_format($totalAmount, 2) . ' د.م لـ ' . $policiesCount . ' بوليصة'
        );
    }
}
