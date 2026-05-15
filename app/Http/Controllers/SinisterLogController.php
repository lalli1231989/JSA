<?php

namespace App\Http\Controllers;

use App\Models\SinisterLog;
use App\Models\Policy;
use App\Models\Client;
use App\Models\InsuranceCompany;
use App\Models\InsuranceType;
use App\Models\CashBox;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Writer;
use OpenSpout\Writer\XLSX\Options;
use Carbon\Carbon;

class SinisterLogController extends Controller
{
    private function authorizeSinisterScope(SinisterLog $sinister): void
    {
        $user = auth()->user();
        if ($user?->role !== 'admin' && $sinister->created_by !== $user?->id) {
            abort(403, 'ليس لديك صلاحية الوصول إلى هذا الحادث.');
        }
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = SinisterLog::query()
            ->with(['policy', 'client', 'insuranceCompany', 'insuranceType', 'creator'])
            ->when($user->role !== 'admin', function($q) use ($user) {
                $q->where('created_by', $user->id);
            });

        // فلترة حسب الفترة
        if ($request->filled('period_type')) {
            $period = $request->input('period_type');
            $now = Carbon::now();
            match($period) {
                'this_month' => $query->whereMonth('sinister_date', $now->month)->whereYear('sinister_date', $now->year),
                'last_month' => $query->whereMonth('sinister_date', $now->copy()->subMonth()->month)->whereYear('sinister_date', $now->copy()->subMonth()->year),
                'this_year' => $query->whereYear('sinister_date', $now->year),
                'last_year' => $query->whereYear('sinister_date', $now->year - 1),
                'custom' => null,
                default => null,
            };
        }

        // فلترة حسب التاريخ المخصص
        if ($request->filled('date_from')) {
            $query->whereDate('sinister_date', '>=', $request->input('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('sinister_date', '<=', $request->input('date_to'));
        }

        // فلاتر أخرى
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('sinister_type')) {
            $query->where('sinister_type', $request->input('sinister_type'));
        }
        if ($request->filled('insurance_company_id')) {
            $query->where('insurance_company_id', $request->input('insurance_company_id'));
        }

        // إحصائيات
        $stats = [
            'total' => (clone $query)->count(),
            'total_damage' => (clone $query)->sum('damage_amount'),
            'total_indemnity' => (clone $query)->sum('indemnity_amount'),
            'reported' => (clone $query)->where('status', 'reported')->count(),
            'in_progress' => (clone $query)->where('status', 'in_progress')->count(),
            'resolved' => (clone $query)->where('status', 'resolved')->count(),
        ];

        $sinisters = $query->latest('sinister_date')->paginate(20)->withQueryString();

        $companies = InsuranceCompany::all();
        $types = InsuranceType::all();

        return view('sinisters-log.index', compact('sinisters', 'stats', 'companies', 'types'));
    }

    public function create()
    {
        $policies = Policy::with('client')->where('status', 'active')->latest()->get();
        $companies = InsuranceCompany::all();
        $types = InsuranceType::all();
        return view('sinisters-log.create', compact('policies', 'companies', 'types'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'policy_id' => 'nullable|exists:policies,id',
            'sinister_number' => 'nullable|string|max:100',
            'sinister_type' => 'required|in:accident,theft,fire,glass_breakage,natural_disaster,collision,other',
            'sinister_date' => 'required|date',
            'declaration_date' => 'nullable|date',
            'description' => 'nullable|string|max:5000',
            'damage_amount' => 'required|numeric|min:0',
            'indemnity_amount' => 'nullable|numeric|min:0',
            'status' => 'required|in:reported,in_progress,resolved,closed,rejected',
            'file_reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:5000',
        ]);

        if (!empty($validated['policy_id'])) {
            $policy = Policy::with(['client', 'insuranceCompany', 'insuranceType'])->find($validated['policy_id']);
            $validated['client_id'] = $policy?->client_id;
            $validated['insurance_company_id'] = $policy?->insurance_company_id;
            $validated['insurance_type_id'] = $policy?->insurance_type_id;
        }

        $validated['created_by'] = Auth::id();
        $sinister = SinisterLog::create($validated);

        return redirect()->route('sinisters-log.show', $sinister)->with('success', __('تم تسجيل الحادث بنجاح'));
    }

    public function show(SinisterLog $sinister)
    {
        $this->authorizeSinisterScope($sinister);
        $sinister->load(['policy', 'client', 'insuranceCompany', 'insuranceType', 'creator']);
        return view('sinisters-log.show', compact('sinister'));
    }

    public function edit(SinisterLog $sinister)
    {
        $this->authorizeSinisterScope($sinister);
        $sinister->load(['policy', 'client', 'insuranceCompany', 'insuranceType']);
        $policies = Policy::with('client')->where('status', 'active')->latest()->get();
        $companies = InsuranceCompany::all();
        $types = InsuranceType::all();
        return view('sinisters-log.edit', compact('sinister', 'policies', 'companies', 'types'));
    }

    public function update(Request $request, SinisterLog $sinister)
    {
        $this->authorizeSinisterScope($sinister);

        $validated = $request->validate([
            'policy_id' => 'nullable|exists:policies,id',
            'sinister_number' => 'nullable|string|max:100',
            'sinister_type' => 'required|in:accident,theft,fire,glass_breakage,natural_disaster,collision,other',
            'sinister_date' => 'required|date',
            'declaration_date' => 'nullable|date',
            'description' => 'nullable|string|max:5000',
            'damage_amount' => 'required|numeric|min:0',
            'indemnity_amount' => 'nullable|numeric|min:0',
            'status' => 'required|in:reported,in_progress,resolved,closed,rejected',
            'file_reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:5000',
        ]);

        if (!empty($validated['policy_id'])) {
            $policy = Policy::with(['client', 'insuranceCompany', 'insuranceType'])->find($validated['policy_id']);
            $validated['client_id'] = $policy?->client_id;
            $validated['insurance_company_id'] = $policy?->insurance_company_id;
            $validated['insurance_type_id'] = $policy?->insurance_type_id;
        }

        $sinister->update($validated);
        return redirect()->route('sinisters-log.show', $sinister)->with('success', __('تم تحديث الحادث بنجاح'));
    }

    public function destroy(SinisterLog $sinister)
    {
        $this->authorizeSinisterScope($sinister);
        $sinister->delete();
        return redirect()->route('sinisters-log.index')->with('success', __('تم حذف الحادث بنجاح'));
    }

    public function exportExcel(Request $request)
    {
        $query = SinisterLog::query()
            ->with(['policy', 'client', 'insuranceCompany', 'insuranceType'])
            ->when(auth()->user()->role !== 'admin', function($q) {
                $q->where('created_by', auth()->id());
            });

        // Apply same filters as index
        if ($request->filled('date_from')) $query->whereDate('sinister_date', '>=', $request->input('date_from'));
        if ($request->filled('date_to')) $query->whereDate('sinister_date', '<=', $request->input('date_to'));
        if ($request->filled('status')) $query->where('status', $request->input('status'));
        if ($request->filled('sinister_type')) $query->where('sinister_type', $request->input('sinister_type'));
        if ($request->filled('insurance_company_id')) $query->where('insurance_company_id', $request->input('insurance_company_id'));

        $sinisters = $query->latest('sinister_date')->get();

        $fileName = 'sinistres_' . now()->format('Y-m-d_His') . '.xlsx';
        $options = new Options();
        $writer = new Writer($options);
        $writer->openToBrowser($fileName);

        // Header
        $headerStyle = new Style();
        $headerStyle->setFontBold(true);
        $headerStyle->setFontSize(12);
        $writer->addRow(Row::fromValues(['N° Sinistre', 'Police', 'Client', 'Assureur', 'Type', 'Date Sinistre', 'Date Déclaration', 'Description', 'Montant Dommage', 'Montant Indemnité', 'Statut', 'Référence', 'Notes'], $headerStyle));

        foreach ($sinisters as $s) {
            $writer->addRow(Row::fromValues([
                $s->sinister_number,
                $s->policy?->policy_number ?? '-',
                $s->client?->full_name ?? '-',
                $s->insuranceCompany?->name ?? '-',
                $s->sinister_type,
                $s->sinister_date?->format('d/m/Y') ?? '-',
                $s->declaration_date?->format('d/m/Y') ?? '-',
                $s->description ?? '-',
                number_format($s->damage_amount, 2),
                number_format($s->indemnity_amount, 2),
                $s->status,
                $s->file_reference ?? '-',
                $s->notes ?? '-',
            ]));
        }

        $writer->close();
    }

    public function printReport(Request $request)
    {
        $query = SinisterLog::query()
            ->with(['policy', 'client', 'insuranceCompany', 'insuranceType'])
            ->when(auth()->user()->role !== 'admin', function($q) {
                $q->where('created_by', auth()->id());
            });

        if ($request->filled('date_from')) $query->whereDate('sinister_date', '>=', $request->input('date_from'));
        if ($request->filled('date_to')) $query->whereDate('sinister_date', '<=', $request->input('date_to'));
        if ($request->filled('status')) $query->where('status', $request->input('status'));
        if ($request->filled('insurance_company_id')) $query->where('insurance_company_id', $request->input('insurance_company_id'));

        $sinisters = $query->latest('sinister_date')->get();
        $stats = [
            'total' => $sinisters->count(),
            'total_damage' => $sinisters->sum('damage_amount'),
            'total_indemnity' => $sinisters->sum('indemnity_amount'),
        ];

        return view('sinisters-log.print', compact('sinisters', 'stats'));
    }
}
