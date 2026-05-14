<?php

namespace App\Http\Controllers;

use App\Models\Policy;
use App\Models\PolicyLog;
use App\Models\Expense;
use App\Models\Client;
use App\Models\CashBox;
use App\Models\AccountingJournal;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $role = $user->role;
        $today = now()->toDateString();

        // الحالات المستبعدة من الحسابات المالية
        $excludedStatuses = ['cancelled', 'terminated', 'annulled'];

        if ($role === 'admin') {
            // ========== لوحة المدير ==========

            // إحصائيات البواليص (الكل للعرض)
            $totalPolicies = Policy::count();
            $activePolicies = Policy::whereDate('end_date', '>=', now())
                ->whereNotIn('status', $excludedStatuses)
                ->count();
            $expiredPolicies = Policy::whereDate('end_date', '<', now())
                ->whereNotIn('status', $excludedStatuses)
                ->count();

            // ✅ المبالغ - فقط البواليص النشطة
            $activePoliciesQuery = Policy::whereNotIn('status', $excludedStatuses);

            $totalRevenue = (clone $activePoliciesQuery)->sum('total_amount');

            // ✅ المدفوع = مجموع amount_paid من البواليص النشطة
            $totalPaid = (clone $activePoliciesQuery)->sum('amount_paid');

            $totalPending = (clone $activePoliciesQuery)
                ->whereIn('payment_status', ['pending', 'partial'])
                ->sum('amount_remaining');

            $totalDebt = (clone $activePoliciesQuery)
                ->where('payment_status', 'debt')
                ->sum('amount_remaining');

            // المصاريف
            $totalExpenses = Expense::sum('amount');
            $monthlyExpenses = Expense::whereMonth('expense_date', now()->month)
                ->whereYear('expense_date', now()->year)
                ->sum('amount');

            // ✅ الأرباح - الربح المحقق فقط (على المدفوع الفعلي)
            $profitPolicies = Policy::with('insuranceType')
                ->whereNotIn('status', $excludedStatuses)
                ->whereIn('payment_status', ['paid', 'partial'])
                ->get();

            $totalProfit = 0;
            foreach ($profitPolicies as $policy) {
                $totalProfit += $policy->realized_profit ?? 0;
            }
            $netProfit = $totalProfit - $totalExpenses;

            // العملاء
            $totalClients = Client::count();

            // ✅ التذكيرات - فقط النشطة
            $upcomingRenewals = Policy::whereDate('end_date', '<=', now()->addDays(30))
                ->whereDate('end_date', '>=', now())
                ->whereNotIn('status', $excludedStatuses)
                ->with('client')
                ->get();

            // ✅ أرصدة الصناديق
            $cashBoxes = CashBox::where('is_active', true)->get();
            $todayCashMovements = $this->getTodayCashMovements($today);
            $todayCashIn = $todayCashMovements->sum('total_in');
            $todayCashOut = $todayCashMovements->sum('total_out');
            $todayCashNet = $todayCashIn - $todayCashOut;

            return view('dashboard', compact(
                'totalPolicies', 'activePolicies', 'expiredPolicies',
                'totalRevenue', 'totalPaid', 'totalPending', 'totalDebt',
                'totalExpenses', 'monthlyExpenses',
                'totalProfit', 'netProfit',
                'totalClients', 'upcomingRenewals', 'cashBoxes',
                'todayCashMovements', 'todayCashIn', 'todayCashOut', 'todayCashNet',
                'role'
            ));

        } else {
            // ========== لوحة الموظف ==========

            $query = PolicyLog::whereDate('created_at', $today);

            $permission = $user->getPermission();
            if ($permission && $permission->policies_scope === 'own') {
                $query->where('created_by', $user->id);
            }

            $todayLogs = $query->where('operation_type', '!=', 'company_payment')->get();

            // الإحصائيات
            $todayCount = $todayLogs->count();
            $todayNew = $todayLogs->where('operation_type', 'new')->count();
            $todayRenew = $todayLogs->where('operation_type', 'renewal')->count();
            $todayChange = $todayLogs->whereIn('operation_type', ['change_policy', 'change_vehicle', 'plate_change'])->count();
            $todayCancel = $todayLogs->where('operation_type', 'cancel')->count();
            $todayTerminate = $todayLogs->where('operation_type', 'terminate')->count();
            $todayPayment = $todayLogs->where('operation_type', 'payment')->count();

            // ✅ استبعاد البوليصات الملغاة من الحسابات المالية
            $excludedPolicyIds = $todayLogs
                ->whereIn('operation_type', ['cancel', 'terminate', 'annulation'])
                ->pluck('policy_id')
                ->unique()
                ->toArray();

            $financialLogs = $todayLogs->reject(function ($log) use ($excludedPolicyIds) {
                return in_array($log->policy_id, $excludedPolicyIds);
            });

            // ✅ الإجمالي = total_amount للبواليص النشطة
            $todayAmount = $financialLogs->whereIn('operation_type', ['new', 'renewal', 'change_policy', 'change_vehicle', 'plate_change'])->sum('total_amount');

            // ✅ المدفوع = amount_paid من البواليص + الدفعات المنفصلة
            $todayPaid = $financialLogs->whereIn('operation_type', ['new', 'renewal', 'change_policy', 'change_vehicle', 'plate_change'])
                                       ->whereIn('payment_status', ['paid', 'partial'])
                                       ->sum('amount_paid')
                     + $financialLogs->where('operation_type', 'payment')
                                       ->sum('amount_paid');

            // ✅ المتبقي
            $todayRemaining = $financialLogs->whereIn('operation_type', ['new', 'renewal', 'change_policy', 'change_vehicle', 'plate_change'])
                                            ->sum('amount_remaining');

            $upcomingRenewals = collect();
            $cashBoxes = CashBox::where('is_active', true)->get();
            $todayCashMovements = $this->getTodayCashMovements($today);
            $todayCashIn = $todayCashMovements->sum('total_in');
            $todayCashOut = $todayCashMovements->sum('total_out');
            $todayCashNet = $todayCashIn - $todayCashOut;

            return view('dashboard', compact(
                'todayCount', 'todayNew', 'todayRenew', 'todayChange', 'todayCancel', 'todayTerminate', 'todayPayment',
                'todayAmount', 'todayPaid', 'todayRemaining',
                'upcomingRenewals', 'cashBoxes',
                'todayCashMovements', 'todayCashIn', 'todayCashOut', 'todayCashNet',
                'role'
            ));
        }
    }

    private function getTodayCashMovements(string $today)
    {
        return AccountingJournal::query()
            ->selectRaw('cash_box_id, SUM(debit) as total_in, SUM(credit) as total_out')
            ->whereDate('date', $today)
            ->whereNotNull('cash_box_id')
            ->groupBy('cash_box_id')
            ->get()
            ->keyBy('cash_box_id');
    }
}
