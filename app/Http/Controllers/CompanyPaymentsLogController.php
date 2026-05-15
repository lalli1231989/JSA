<?php

namespace App\Http\Controllers;

use App\Models\CompanyPaymentsLog;
use App\Models\InsuranceCompany;
use App\Models\CashBox;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Writer;
use OpenSpout\Writer\XLSX\Options;
use Carbon\Carbon;

class CompanyPaymentsLogController extends Controller
{
    /**
     * التحقق من الصلاحيات - فقط المالك أو الأدمن
     */
    private function authorizePaymentScope(CompanyPaymentsLog $payment): void
    {
        $user = auth()->user();
        if ($user?->role !== 'admin' && $payment->created_by !== $user?->id) {
            abort(403, 'ليس لديك صلاحية الوصول إلى هذا السجل.');
        }
    }

    /**
     * عرض قائمة سجل مدفوعات الشركات مع الفلاتر والإحصائيات
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = CompanyPaymentsLog::query()
            ->with(['insuranceCompany', 'cashBox', 'creator'])
            ->when($user->role !== 'admin', function($q) use ($user) {
                $q->where('created_by', $user->id);
            });

        // فلترة حسب الفترة
        if ($request->filled('period_type')) {
            $period = $request->input('period_type');
            $now = Carbon::now();
            match($period) {
                'this_month' => $query->whereMonth('payment_date', $now->month)->whereYear('payment_date', $now->year),
                'last_month' => $query->whereMonth('payment_date', $now->copy()->subMonth()->month)->whereYear('payment_date', $now->copy()->subMonth()->year),
                'this_year' => $query->whereYear('payment_date', $now->year),
                'last_year' => $query->whereYear('payment_date', $now->year - 1),
                'custom' => null,
                default => null,
            };
        }

        // فلترة حسب التاريخ المخصص
        if ($request->filled('date_from')) {
            $query->whereDate('payment_date', '>=', $request->input('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('payment_date', '<=', $request->input('date_to'));
        }

        // فلاتر أخرى
        if ($request->filled('insurance_company_id')) {
            $query->where('insurance_company_id', $request->input('insurance_company_id'));
        }
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->input('payment_method'));
        }

        // إحصائيات
        $stats = [
            'total' => (clone $query)->count(),
            'total_amount' => (clone $query)->sum('amount'),
            'cash_count' => (clone $query)->where('payment_method', 'cash')->count(),
            'bank_transfer_count' => (clone $query)->where('payment_method', 'bank_transfer')->count(),
            'check_count' => (clone $query)->where('payment_method', 'check')->count(),
        ];

        $payments = $query->latest('payment_date')->paginate(20)->withQueryString();

        $companies = InsuranceCompany::all();
        $cashBoxes = CashBox::where('is_active', true)->get();

        return view('company-payments-log.index', compact('payments', 'stats', 'companies', 'cashBoxes'));
    }

    /**
     * نموذج إنشاء سجل دفع جديد
     */
    public function create()
    {
        $companies = InsuranceCompany::all();
        $cashBoxes = CashBox::where('is_active', true)->get();
        return view('company-payments-log.create', compact('companies', 'cashBoxes'));
    }

    /**
     * تخزين سجل دفع جديد
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'insurance_company_id' => 'required|exists:insurance_companies,id',
            'payment_date' => 'required|date',
            'period_month' => 'nullable|integer|min:1|max:12',
            'period_year' => 'nullable|integer|min:2000|max:2100',
            'period_from' => 'nullable|date',
            'period_to' => 'nullable|date|after_or_equal:period_from',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,bank_transfer,check',
            'check_number' => 'nullable|string|max:100',
            'check_bank' => 'nullable|string|max:100',
            'check_date' => 'nullable|date',
            'reference' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:5000',
            'cash_box_id' => 'nullable|exists:cash_boxes,id',
            'policies_count' => 'nullable|integer|min:0',
            'total_policies_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:5000',
        ]);

        $validated['created_by'] = Auth::id();
        $payment = CompanyPaymentsLog::create($validated);

        return redirect()->route('company-payments-log.show', $payment)->with('success', __('تم تسجيل الدفع بنجاح'));
    }

    /**
     * عرض تفاصيل سجل دفع
     */
    public function show(CompanyPaymentsLog $payment)
    {
        $this->authorizePaymentScope($payment);
        $payment->load(['insuranceCompany', 'cashBox', 'creator']);
        return view('company-payments-log.show', compact('payment'));
    }

    /**
     * نموذج تعديل سجل دفع
     */
    public function edit(CompanyPaymentsLog $payment)
    {
        $this->authorizePaymentScope($payment);
        $payment->load(['insuranceCompany', 'cashBox']);
        $companies = InsuranceCompany::all();
        $cashBoxes = CashBox::where('is_active', true)->get();
        return view('company-payments-log.edit', compact('payment', 'companies', 'cashBoxes'));
    }

    /**
     * تحديث سجل دفع
     */
    public function update(Request $request, CompanyPaymentsLog $payment)
    {
        $this->authorizePaymentScope($payment);

        $validated = $request->validate([
            'insurance_company_id' => 'required|exists:insurance_companies,id',
            'payment_date' => 'required|date',
            'period_month' => 'nullable|integer|min:1|max:12',
            'period_year' => 'nullable|integer|min:2000|max:2100',
            'period_from' => 'nullable|date',
            'period_to' => 'nullable|date|after_or_equal:period_from',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,bank_transfer,check',
            'check_number' => 'nullable|string|max:100',
            'check_bank' => 'nullable|string|max:100',
            'check_date' => 'nullable|date',
            'reference' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:5000',
            'cash_box_id' => 'nullable|exists:cash_boxes,id',
            'policies_count' => 'nullable|integer|min:0',
            'total_policies_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:5000',
        ]);

        $payment->update($validated);
        return redirect()->route('company-payments-log.show', $payment)->with('success', __('تم تحديث سجل الدفع بنجاح'));
    }

    /**
     * حذف سجل دفع
     */
    public function destroy(CompanyPaymentsLog $payment)
    {
        $this->authorizePaymentScope($payment);

        if (Auth::user()->role !== 'admin') {
            return redirect()->back()->with('error', 'ليس لديك صلاحية الحذف! فقط المدير يمكنه الحذف.');
        }

        $payment->delete();
        return redirect()->route('company-payments-log.index')->with('success', __('تم حذف سجل الدفع بنجاح'));
    }

    /**
     * تصدير سجل المدفوعات إلى Excel
     */
    public function exportExcel(Request $request)
    {
        $query = CompanyPaymentsLog::query()
            ->with(['insuranceCompany', 'cashBox'])
            ->when(auth()->user()->role !== 'admin', function($q) {
                $q->where('created_by', auth()->id());
            });

        // تطبيق نفس الفلاتر
        if ($request->filled('date_from')) $query->whereDate('payment_date', '>=', $request->input('date_from'));
        if ($request->filled('date_to')) $query->whereDate('payment_date', '<=', $request->input('date_to'));
        if ($request->filled('insurance_company_id')) $query->where('insurance_company_id', $request->input('insurance_company_id'));
        if ($request->filled('payment_method')) $query->where('payment_method', $request->input('payment_method'));

        $payments = $query->latest('payment_date')->get();

        $fileName = 'paiements_compagnies_' . now()->format('Y-m-d_His') . '.xlsx';
        $options = new Options();
        $writer = new Writer($options);
        $writer->openToBrowser($fileName);

        // ترويسة الجدول
        $headerStyle = new Style();
        $headerStyle->setFontBold(true);
        $headerStyle->setFontSize(12);
        $writer->addRow(Row::fromValues([
            'Compagnie', 'Date Paiement', 'Mois', 'Année', 'Montant', 'Méthode Paiement',
            'N° Chèque', 'Banque', 'Date Chèque', 'Référence', 'Description', 'N° Polices', 'Montant Total Polices', 'Notes'
        ], $headerStyle));

        foreach ($payments as $p) {
            $writer->addRow(Row::fromValues([
                $p->insuranceCompany?->name ?? '-',
                $p->payment_date?->format('d/m/Y') ?? '-',
                $p->period_month ?? '-',
                $p->period_year ?? '-',
                number_format($p->amount, 2),
                $p->payment_method,
                $p->check_number ?? '-',
                $p->check_bank ?? '-',
                $p->check_date?->format('d/m/Y') ?? '-',
                $p->reference ?? '-',
                $p->description ?? '-',
                $p->policies_count ?? '-',
                number_format($p->total_policies_amount ?? 0, 2),
                $p->notes ?? '-',
            ]));
        }

        $writer->close();
    }

    /**
     * طباعة تقرير سجل المدفوعات
     */
    public function printReport(Request $request)
    {
        $query = CompanyPaymentsLog::query()
            ->with(['insuranceCompany', 'cashBox'])
            ->when(auth()->user()->role !== 'admin', function($q) {
                $q->where('created_by', auth()->id());
            });

        if ($request->filled('date_from')) $query->whereDate('payment_date', '>=', $request->input('date_from'));
        if ($request->filled('date_to')) $query->whereDate('payment_date', '<=', $request->input('date_to'));
        if ($request->filled('insurance_company_id')) $query->where('insurance_company_id', $request->input('insurance_company_id'));
        if ($request->filled('payment_method')) $query->where('payment_method', $request->input('payment_method'));

        $payments = $query->latest('payment_date')->get();
        $stats = [
            'total' => $payments->count(),
            'total_amount' => $payments->sum('amount'),
            'cash_total' => $payments->where('payment_method', 'cash')->sum('amount'),
            'bank_transfer_total' => $payments->where('payment_method', 'bank_transfer')->sum('amount'),
            'check_total' => $payments->where('payment_method', 'check')->sum('amount'),
        ];

        return view('company-payments-log.print', compact('payments', 'stats'));
    }
}
