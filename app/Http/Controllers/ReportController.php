<?php

namespace App\Http\Controllers;

use App\Models\Policy;
use App\Models\Expense;
use App\Models\InsuranceType;
use App\Models\InsuranceCompany;
use App\Models\PolicyPayment;
use App\Models\CompanyPayment;
use App\Models\AccountingJournal;
use App\Models\CashBox;
use App\Models\PolicyLog;
use App\Models\Claim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $role = Auth::user()->role;

        $query = $this->scopedPolicyQuery()->with(['client', 'insuranceType', 'insuranceCompany']);

        if ($request->filled('from_date')) {
            $query->whereDate('start_date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('end_date', '<=', $request->to_date);
        }
        if ($request->filled('insurance_type_id')) {
            $query->where('insurance_type_id', $request->insurance_type_id);
        }
        if ($request->filled('company_id')) {
            $query->where('insurance_company_id', $request->company_id);
        }
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $policies = $query->latest()->get();
        $types = InsuranceType::all();
        $companies = InsuranceCompany::orderBy('name')->get();
        $cashBoxes = CashBox::where('is_active', true)->get();

        $totalAmount = $policies->sum('total_amount');
        $totalPaid = $policies->sum('amount_paid');
        $totalPartial = $policies->where('payment_status', 'partial')->sum('amount_remaining');
        $totalDebt = $policies->where('payment_status', 'debt')->sum('amount_remaining');
        $totalPending = $totalPartial + $totalDebt;

        $expenseQuery = Expense::with(['creator', 'cashBox']);
        $paymentQuery = PolicyPayment::with(['policy.client', 'cashBox', 'creator']);
        $companyPaymentQuery = CompanyPayment::with(['company', 'cashBox', 'creator', 'policies.client', 'policies.insuranceType']);
        $journalQuery = AccountingJournal::with(['cashBox', 'user']);
        $cancellationQuery = PolicyLog::with(['policy.client', 'policy.insuranceCompany', 'creator'])
            ->whereIn('operation_type', ['cancel', 'terminate', 'annulation']);
        $claimQuery = Claim::with(['policy.client', 'policy.insuranceCompany', 'policy.insuranceType', 'claimType', 'creator']);

        if ($request->filled('from_date')) {
            $expenseQuery->whereDate('expense_date', '>=', $request->from_date);
            $paymentQuery->whereDate('payment_date', '>=', $request->from_date);
            $companyPaymentQuery->whereDate('payment_date', '>=', $request->from_date);
            $journalQuery->whereDate('date', '>=', $request->from_date);
            $cancellationQuery->whereDate('created_at', '>=', $request->from_date);
            $claimQuery->whereDate('report_date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $expenseQuery->whereDate('expense_date', '<=', $request->to_date);
            $paymentQuery->whereDate('payment_date', '<=', $request->to_date);
            $companyPaymentQuery->whereDate('payment_date', '<=', $request->to_date);
            $journalQuery->whereDate('date', '<=', $request->to_date);
            $cancellationQuery->whereDate('created_at', '<=', $request->to_date);
            $claimQuery->whereDate('report_date', '<=', $request->to_date);
        }
        if ($request->filled('cash_box_id')) {
            $expenseQuery->where('cash_box_id', $request->cash_box_id);
            $paymentQuery->where('cash_box_id', $request->cash_box_id);
            $companyPaymentQuery->where('cash_box_id', $request->cash_box_id);
            $journalQuery->where('cash_box_id', $request->cash_box_id);
        }
        if ($request->filled('company_id')) {
            $companyPaymentQuery->where('insurance_company_id', $request->company_id);
            $claimQuery->whereHas('policy', function ($q) use ($request) {
                $q->where('insurance_company_id', $request->company_id);
            });
        }
        if ($request->filled('claim_status')) {
            $claimQuery->where('status', $request->claim_status);
        }

        $expenses = $expenseQuery->latest('expense_date')->latest('id')->get();
        $policyPayments = $paymentQuery->latest('payment_date')->latest('id')->get();
        $companyPayments = $companyPaymentQuery->latest('payment_date')->latest('id')->get();
        $journalEntries = $journalQuery->latest('date')->latest('time')->latest('id')->get();
        $cancellationLogs = $cancellationQuery->latest('created_at')->get();
        $claims = $claimQuery->latest('report_date')->latest('id')->get();

        $totalExpenses = $expenses->sum('amount');
        $totalPolicyPayments = $policyPayments->sum('amount');
        $totalCompanyPayments = $companyPayments->sum('total_amount');
        $totalClaims = $claims->sum('amount_claimed');
        $totalClaimsSettled = $claims->sum('amount_settled');
        $journalDebit = $journalEntries->sum('debit');
        $journalCredit = $journalEntries->sum('credit');
        $journalNet = $journalDebit - $journalCredit;
        $expensesByCategory = $expenses->groupBy('category')->map->sum('amount');
        $cashBoxSummary = $journalEntries->groupBy('cash_box_id')->map(function ($entries) {
            return [
                'cash_box' => $entries->first()->cashBox,
                'debit' => $entries->sum('debit'),
                'credit' => $entries->sum('credit'),
                'net' => $entries->sum('debit') - $entries->sum('credit'),
            ];
        });

        // حساب الأرباح (للمدير فقط)
        $totalProfit = 0;
        if ($role === 'admin') {
            foreach ($policies as $policy) {
                if ($policy->insuranceType && $policy->insuranceType->commission_rate) {
                    $totalProfit += $policy->price * ($policy->insuranceType->commission_rate / 100);
                }
            }
        }

        return view('reports.index', compact(
            'policies', 'types', 'companies', 'totalAmount', 'totalPaid',
            'totalPending', 'totalPartial', 'totalDebt', 'totalProfit', 'role',
            'cashBoxes', 'expenses', 'policyPayments', 'companyPayments', 'journalEntries',
            'cancellationLogs', 'claims',
            'totalExpenses', 'totalPolicyPayments', 'totalCompanyPayments',
            'totalClaims', 'totalClaimsSettled',
            'journalDebit', 'journalCredit', 'journalNet', 'expensesByCategory',
            'cashBoxSummary'
        ));
    }

public function exportPoliciesExcel()
{
    $policies = $this->scopedPolicyQuery()->with(['client', 'insuranceType', 'insuranceCompany'])->get();

    // إنشاء CSV صحيح
    $filename = 'policies_' . now()->format('Y-m-d') . '.csv';

    $headers = [
        'Content-Type' => 'text/csv; charset=UTF-8',
        'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        'Pragma' => 'no-cache',
        'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
    ];

    $callback = function() use ($policies) {
        $file = fopen('php://output', 'w');

        // ✅ BOM للغة العربية
        fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

        // ✅ العناوين
        fputcsv($file, [
            'رقم البوليصة', 'العميل', 'النوع', 'الشركة',
            'السعر الأساسي', 'الإجمالي', 'العمولة',
            'تاريخ البداية', 'تاريخ الانتهاء', 'حالة الدفع'
        ]);

        // ✅ البيانات
        foreach ($policies as $policy) {
            $commissionRate = $policy->insuranceType->commission_rate ?? 0;
            $commission = $policy->price * ($commissionRate / 100);

            fputcsv($file, [
                $policy->policy_number,
                $policy->client->full_name ?? '-',
                $policy->insuranceType->name ?? '-',
                $policy->insuranceCompany->name ?? '-',
                number_format($policy->price, 2),
                number_format($policy->total_amount, 2),
                number_format($commission, 2),
                $policy->start_date,
                $policy->end_date,
                $policy->payment_status
            ]);
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}


    public function exportCsv(Request $request)
    {
        $query = $this->scopedPolicyQuery()->with(['client', 'insuranceType', 'insuranceCompany']);

        if ($request->filled('from_date')) {
            $query->whereDate('start_date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('end_date', '<=', $request->to_date);
        }
        if ($request->filled('insurance_type_id')) {
            $query->where('insurance_type_id', $request->insurance_type_id);
        }

        $policies = $query->latest()->get();
        $role = Auth::user()->role;

        $filename = 'policies_report_' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($policies, $role) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            $headers = ['رقم البوليصة', 'العميل', 'النوع', 'الشركة', 'السعر', 'الإجمالي', 'حالة الدفع', 'تاريخ البداية', 'تاريخ الانتهاء'];

            if ($role === 'admin') {
                $headers[] = 'الربح';
            }

            fputcsv($file, $headers);

            foreach ($policies as $policy) {
                $row = [
                    $policy->policy_number,
                    $policy->client->full_name ?? '',
                    $policy->insuranceType->name ?? '',
                    $policy->insuranceCompany->name ?? '',
                    $policy->price,
                    $policy->total_amount,
                    $this->translateStatus($policy->payment_status),
                    $policy->start_date,
                    $policy->end_date,
                ];

                if ($role === 'admin' && $policy->insuranceType) {
                    $profit = $policy->price * ($policy->insuranceType->commission_rate / 100);
                    $row[] = number_format($profit, 2);
                }

                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function printPolicies(Request $request)
    {
        $query = $this->scopedPolicyQuery()->with(['client', 'insuranceType', 'insuranceCompany']);

        if ($request->filled('from_date')) {
            $query->whereDate('start_date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('end_date', '<=', $request->to_date);
        }
        if ($request->filled('insurance_type_id')) {
            $query->where('insurance_type_id', $request->insurance_type_id);
        }

        $policies = $query->latest()->get();
        $role = Auth::user()->role;

        return view('reports.policies_print', compact('policies', 'role'));
    }

    public function printDetailed(Request $request, string $type)
    {
        $allowedTypes = ['company-payments', 'expenses', 'cancellations', 'claims'];
        abort_unless(in_array($type, $allowedTypes, true), 404);

        $title = match ($type) {
            'company-payments' => 'تقرير أداءات شركات التأمين',
            'expenses' => 'تقرير المصاريف',
            'cancellations' => 'تقرير الإلغاءات والفسخ',
            'claims' => 'تقرير المطالبات والحوادث',
        };

        $data = $this->buildDetailedReportData($request);

        return view('reports.detailed_print', array_merge($data, [
            'type' => $type,
            'title' => $title,
            'fromDate' => $request->from_date,
            'toDate' => $request->to_date,
        ]));
    }

    private function buildDetailedReportData(Request $request): array
    {
        $expenseQuery = Expense::with(['creator', 'cashBox']);
        $companyPaymentQuery = CompanyPayment::with(['company', 'cashBox', 'creator', 'policies.client', 'policies.insuranceType']);
        $cancellationQuery = PolicyLog::with(['policy.client', 'policy.insuranceCompany', 'creator'])
            ->whereIn('operation_type', ['cancel', 'terminate', 'annulation']);
        $claimQuery = Claim::with(['policy.client', 'policy.insuranceCompany', 'policy.insuranceType', 'claimType', 'creator']);

        if ($request->filled('from_date')) {
            $expenseQuery->whereDate('expense_date', '>=', $request->from_date);
            $companyPaymentQuery->whereDate('payment_date', '>=', $request->from_date);
            $cancellationQuery->whereDate('created_at', '>=', $request->from_date);
            $claimQuery->whereDate('report_date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $expenseQuery->whereDate('expense_date', '<=', $request->to_date);
            $companyPaymentQuery->whereDate('payment_date', '<=', $request->to_date);
            $cancellationQuery->whereDate('created_at', '<=', $request->to_date);
            $claimQuery->whereDate('report_date', '<=', $request->to_date);
        }
        if ($request->filled('cash_box_id')) {
            $expenseQuery->where('cash_box_id', $request->cash_box_id);
            $companyPaymentQuery->where('cash_box_id', $request->cash_box_id);
        }
        if ($request->filled('company_id')) {
            $companyPaymentQuery->where('insurance_company_id', $request->company_id);
            $claimQuery->whereHas('policy', function ($q) use ($request) {
                $q->where('insurance_company_id', $request->company_id);
            });
        }
        if ($request->filled('claim_status')) {
            $claimQuery->where('status', $request->claim_status);
        }

        $expenses = $expenseQuery->latest('expense_date')->latest('id')->get();
        $companyPayments = $companyPaymentQuery->latest('payment_date')->latest('id')->get();
        $cancellationLogs = $cancellationQuery->latest('created_at')->get();
        $claims = $claimQuery->latest('report_date')->latest('id')->get();

        return compact('expenses', 'companyPayments', 'cancellationLogs', 'claims');
    }

    private function translateStatus($status)
    {
        return match($status) {
            'paid' => 'مدفوع',
            'pending' => 'معلق',
            'partial' => 'جزئي',
            'debt' => 'دين',
            default => $status,
        };
    }

    private function scopedPolicyQuery()
    {
        $query = Policy::query();
        $permission = Auth::user()?->getPermission();

        if (Auth::user()?->role !== 'admin' && $permission?->policies_scope === 'own') {
            $query->where('created_by', Auth::id());
        }

        return $query;
    }
}
