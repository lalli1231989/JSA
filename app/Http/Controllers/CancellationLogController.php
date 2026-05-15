<?php

namespace App\Http\Controllers;

use App\Models\CancellationLog;
use App\Models\InsuranceCompany;
use App\Models\InsuranceType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Writer;
use OpenSpout\Writer\XLSX\Options;
use Carbon\Carbon;

class CancellationLogController extends Controller
{
    /**
     * عرض قائمة سجل الإلغاءات والفسخ مع الفلاتر والإحصائيات
     * هذا Controller يقرأ فقط من جدول cancellations_log
     * السجلات تُسجل تلقائياً من PolicyController
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = CancellationLog::query()
            ->with(['policy', 'client', 'insuranceCompany', 'insuranceType', 'cashBox', 'creator'])
            ->when($user->role !== 'admin', function($q) use ($user) {
                $q->where('created_by', $user->id);
            });

        // فلترة حسب الفترة
        if ($request->filled('period_type')) {
            $period = $request->input('period_type');
            $now = Carbon::now();
            match($period) {
                'this_month' => $query->whereMonth('cancellation_date', $now->month)->whereYear('cancellation_date', $now->year),
                'last_month' => $query->whereMonth('cancellation_date', $now->copy()->subMonth()->month)->whereYear('cancellation_date', $now->copy()->subMonth()->year),
                'this_year' => $query->whereYear('cancellation_date', $now->year),
                'last_year' => $query->whereYear('cancellation_date', $now->year - 1),
                'custom' => null,
                default => null,
            };
        }

        // فلترة حسب التاريخ المخصص
        if ($request->filled('date_from')) {
            $query->whereDate('cancellation_date', '>=', $request->input('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('cancellation_date', '<=', $request->input('date_to'));
        }

        // فلترة حسب نوع الإلغاء
        if ($request->filled('cancellation_type')) {
            $query->where('cancellation_type', $request->input('cancellation_type'));
        }

        // فلاتر أخرى
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('insurance_company_id')) {
            $query->where('insurance_company_id', $request->input('insurance_company_id'));
        }
        if ($request->filled('insurance_type_id')) {
            $query->where('insurance_type_id', $request->input('insurance_type_id'));
        }

        // إحصائيات
        $stats = [
            'total' => (clone $query)->count(),
            'total_refund' => (clone $query)->sum('refund_amount'),
            'total_penalty' => (clone $query)->sum('penalty_amount'),
            'total_net_refund' => (clone $query)->sum('net_refund'),
            'cancellation' => (clone $query)->where('cancellation_type', 'cancellation')->count(),
            'termination' => (clone $query)->where('cancellation_type', 'termination')->count(),
            'annulment' => (clone $query)->where('cancellation_type', 'annulment')->count(),
        ];

        $cancellations = $query->latest('cancellation_date')->paginate(20)->withQueryString();

        $companies = InsuranceCompany::all();
        $types = InsuranceType::all();

        return view('cancellations-log.index', compact('cancellations', 'stats', 'companies', 'types'));
    }

    /**
     * عرض تفاصيل سجل إلغاء
     */
    public function show(CancellationLog $cancellation)
    {
        $cancellation->load(['policy', 'client', 'insuranceCompany', 'insuranceType', 'cashBox', 'creator']);
        return view('cancellations-log.show', compact('cancellation'));
    }

    /**
     * تصدير سجل الإلغاءات إلى Excel
     */
    public function exportExcel(Request $request)
    {
        $query = CancellationLog::query()
            ->with(['policy', 'client', 'insuranceCompany', 'insuranceType', 'cashBox'])
            ->when(auth()->user()->role !== 'admin', function($q) {
                $q->where('created_by', auth()->id());
            });

        // تطبيق نفس الفلاتر
        if ($request->filled('date_from')) $query->whereDate('cancellation_date', '>=', $request->input('date_from'));
        if ($request->filled('date_to')) $query->whereDate('cancellation_date', '<=', $request->input('date_to'));
        if ($request->filled('cancellation_type')) $query->where('cancellation_type', $request->input('cancellation_type'));
        if ($request->filled('status')) $query->where('status', $request->input('status'));
        if ($request->filled('insurance_company_id')) $query->where('insurance_company_id', $request->input('insurance_company_id'));

        $cancellations = $query->latest('cancellation_date')->get();

        $fileName = 'cancellations_' . now()->format('Y-m-d_His') . '.xlsx';
        $options = new Options();
        $writer = new Writer($options);
        $writer->openToBrowser($fileName);

        // ترويسة الجدول
        $headerStyle = new Style();
        $headerStyle->setFontBold(true);
        $headerStyle->setFontSize(12);
        $writer->addRow(Row::fromValues([
            'N° Police', 'Client', 'Compagnie', 'Type Assurance', 'Type Opération',
            'Date Opération', 'Montant Remboursé', 'Montant Pénalité', 'Montant Net',
            'Motif', 'Statut', 'Notes'
        ], $headerStyle));

        foreach ($cancellations as $c) {
            // ترجمة نوع العملية
            $typeLabel = match($c->cancellation_type) {
                'cancellation' => 'Annulation',
                'termination' => 'Résiliation',
                'annulment' => 'Annulation (nullité)',
                default => $c->cancellation_type,
            };

            $writer->addRow(Row::fromValues([
                $c->policy_number ?? $c->policy?->policy_number ?? '-',
                $c->client?->full_name ?? '-',
                $c->insuranceCompany?->name ?? '-',
                $c->insuranceType?->name ?? '-',
                $typeLabel,
                $c->cancellation_date?->format('d/m/Y') ?? '-',
                number_format($c->refund_amount, 2),
                number_format($c->penalty_amount ?? 0, 2),
                number_format($c->net_refund ?? 0, 2),
                $c->reason ?? '-',
                $c->status ?? '-',
                $c->notes ?? '-',
            ]));
        }

        $writer->close();
    }

    /**
     * طباعة تقرير سجل الإلغاءات
     */
    public function printReport(Request $request)
    {
        $query = CancellationLog::query()
            ->with(['policy', 'client', 'insuranceCompany', 'insuranceType', 'cashBox'])
            ->when(auth()->user()->role !== 'admin', function($q) {
                $q->where('created_by', auth()->id());
            });

        if ($request->filled('date_from')) $query->whereDate('cancellation_date', '>=', $request->input('date_from'));
        if ($request->filled('date_to')) $query->whereDate('cancellation_date', '<=', $request->input('date_to'));
        if ($request->filled('cancellation_type')) $query->where('cancellation_type', $request->input('cancellation_type'));
        if ($request->filled('status')) $query->where('status', $request->input('status'));
        if ($request->filled('insurance_company_id')) $query->where('insurance_company_id', $request->input('insurance_company_id'));

        $cancellations = $query->latest('cancellation_date')->get();
        $stats = [
            'total' => $cancellations->count(),
            'total_refund' => $cancellations->sum('refund_amount'),
            'total_penalty' => $cancellations->sum('penalty_amount'),
            'total_net_refund' => $cancellations->sum('net_refund'),
            'cancellation_count' => $cancellations->where('cancellation_type', 'cancellation')->count(),
            'termination_count' => $cancellations->where('cancellation_type', 'termination')->count(),
            'annulment_count' => $cancellations->where('cancellation_type', 'annulment')->count(),
        ];

        return view('cancellations-log.print', compact('cancellations', 'stats'));
    }
}
