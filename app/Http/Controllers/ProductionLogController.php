<?php

namespace App\Http\Controllers;

use App\Models\ProductionLog;
use Illuminate\Http\Request;

class ProductionLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ProductionLog::with(['policy.client', 'policy.insuranceType', 'creator'])
            ->latest();

        $permission = auth()->user()->getPermission();

        // تطبيق صلاحيات الموظف
        if ($permission && auth()->user()->role !== 'admin') {
            switch ($permission->production_log_scope) {
                case 'today':
                    $query->whereDate('created_at', today());
                    break;
                case 'week':
                    $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                    break;
                case 'month':
                    $query->whereMonth('created_at', now()->month)
                          ->whereYear('created_at', now()->year);
                    break;
                case 'all':
                default:
                    break;
            }
        }

        // فلترة حسب نوع العملية
        if ($request->filled('operation_type')) {
            $query->where('operation_type', $request->operation_type);
        }

        // فلترة حسب اسم العميل
        if ($request->filled('client_name')) {
            $query->where('client_name', 'like', '%' . $request->client_name . '%');
        }

        // فلترة حسب التاريخ
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $summaryLogs = (clone $query)->get();
        $logs = $query->paginate(50)->withQueryString();

        // ✅ إحصائيات مطابقة لقيم قاعدة البيانات الفعلية
        $countByType = [
            'new' => $summaryLogs->where('operation_type', 'new')->count(),
            'renewal' => $summaryLogs->where('operation_type', 'renewal')->count(),
            'change' => $summaryLogs->whereIn('operation_type', ['change_policy', 'change_vehicle', 'plate_change'])->count(),
            'cancel' => $summaryLogs->where('operation_type', 'cancel')->count(),
            'terminate' => $summaryLogs->where('operation_type', 'terminate')->count(),
            'payment' => $summaryLogs->where('operation_type', 'payment')->count(),
            'company_payment' => $summaryLogs->where('operation_type', 'company_payment')->count(),
        ];

        // ✅ إجماليات مالية (بالموجب)
        $totalAmount = $summaryLogs->sum(function($log) {
            return abs($log->total_amount);
        });
        $totalPrice = $summaryLogs->sum('price');
        $totalFees = $summaryLogs->sum('installment_fees');
        $totalCommission = $summaryLogs->sum('commission_amount');
        $totalCompanyDue = $summaryLogs->sum(function($log) {
            return abs($log->company_due);
        });

        return view('production_logs.index', compact(
            'logs', 'totalAmount', 'totalPrice', 'totalFees',
            'totalCommission', 'totalCompanyDue', 'countByType'
        ));
    }
}
