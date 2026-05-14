<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\ClaimType;
use App\Models\Client;
use App\Models\Policy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClaimController extends Controller
{
    public function index(Request $request)
    {
        $baseQuery = $this->scopedClaimQuery();

        $stats = [
            'total' => (clone $baseQuery)->count(),
            'reported' => (clone $baseQuery)->where('status', 'reported')->count(),
            'under_review' => (clone $baseQuery)->where('status', 'under_review')->count(),
            'approved' => (clone $baseQuery)->where('status', 'approved')->count(),
            'settled' => (clone $baseQuery)->where('status', 'settled')->count(),
        ];

        $query = $this->scopedClaimQuery()->with(['policy.client', 'policy.insuranceType', 'claimType']);

        if ($request->filled('search')) {
            $query->where(function ($query) use ($request) {
                $query->where('claim_number', 'like', '%' . $request->search . '%')
                    ->orWhereHas('policy', function ($q) use ($request) {
                        $q->where('policy_number', 'like', '%' . $request->search . '%')
                            ->orWhere('vehicle_plate', 'like', '%' . $request->search . '%');
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $claims = $query->latest()->paginate(20)->withQueryString();

        return view('claims.index', compact('claims', 'stats'));
    }

    public function create()
    {
        $claimTypes = ClaimType::where('is_active', true)->get();
        return view('claims.create', compact('claimTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'policy_search' => 'required|string',
        ]);

        $policy = $this->scopedPolicyQuery()
            ->where(function ($query) use ($request) {
                $query->where('policy_number', $request->policy_search)
                    ->orWhere('vehicle_plate', $request->policy_search);
            })
            ->first();

        if (!$policy) {
            return redirect()->back()
                ->with('error', '⚠️ لم يتم العثور على بوليصة بهذا الرقم أو اللوحة!')
                ->withInput();
        }

        $validated = $request->validate([
            'claim_type_id' => 'required|exists:claim_types,id',
            'claim_number' => 'required|string|unique:claims',
            'incident_date' => 'required|date',
            'report_date' => 'required|date',
            'amount_claimed' => 'nullable|numeric|min:0',
            'amount_settled' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'settlement_date' => 'nullable|date',
            'settlement_payment_method' => 'nullable|in:cash,bank_transfer,check',
            'notes' => 'nullable|string',
        ]);

        $validated['policy_id'] = $policy->id;
        $validated['vehicle_plate'] = $policy->vehicle_plate;
        $validated['status'] = 'reported';
        $validated['created_by'] = Auth::id();

        Claim::create($validated);

        return redirect()->route('claims.index')->with('success',
            '✅ تم تسجيل المطالبة بنجاح للبوليصة: ' . $policy->policy_number
        );
    }

    public function edit(Claim $claim)
    {
        $this->authorizeClaimScope($claim);

        $claimTypes = ClaimType::where('is_active', true)->get();
        return view('claims.edit', compact('claim', 'claimTypes'));
    }

    public function show(Claim $claim)
    {
        $this->authorizeClaimScope($claim);

        $claim->load(['policy.client', 'policy.insuranceType', 'claimType']);
        return view('claims.show', compact('claim'));
    }

    public function update(Request $request, Claim $claim)
    {
        $this->authorizeClaimScope($claim);

        $validated = $request->validate([
            'claim_type_id' => 'required|exists:claim_types,id',
            'claim_number' => 'required|string|unique:claims,claim_number,' . $claim->id,
            'incident_date' => 'required|date',
            'report_date' => 'required|date',
            'amount_claimed' => 'nullable|numeric|min:0',
            'amount_settled' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'settlement_date' => 'nullable|date',
            'settlement_payment_method' => 'nullable|in:cash,bank_transfer,check',
            'notes' => 'nullable|string',
            'status' => 'required|in:reported,under_review,approved,rejected,settled',
        ]);

        $claim->update($validated);

        return redirect()->route('claims.index')->with('success', 'تم تحديث المطالبة بنجاح!');
    }
     
    public function search(Request $request)
    {
    $q = $request->get('q', '');
    $clients = Client::where('full_name', 'like', "%{$q}%")
        ->orWhere('id_card_number', 'like', "%{$q}%")
        ->orWhere('phone', 'like', "%{$q}%")
        ->orWhereHas('policies', function($query) use ($q) {
            $query->where('policy_number', 'like', "%{$q}%")
                  ->orWhere('vehicle_plate', 'like', "%{$q}%");
        })
        ->limit(10)
        ->get(['id', 'full_name', 'phone', 'phone2', 'id_card_number', 'notes']);
    
    return response()->json($clients);
    }


    public function destroy(Claim $claim)
    {
        $this->authorizeClaimScope($claim);

        $claim->delete();
        return redirect()->route('claims.index')->with('success', 'تم حذف المطالبة!');
    }

    // ✅ AJAX: البحث عن البوليصة برقمها أو اللوحة
    public function searchPolicy(Request $request)
    {
        $q = $request->get('q');

        $policy = $this->scopedPolicyQuery()
            ->with(['client', 'insuranceType', 'insuranceCompany'])
            ->where(function ($query) use ($q) {
                $query->where('policy_number', 'like', '%' . $q . '%')
                    ->orWhere('vehicle_plate', 'like', '%' . $q . '%');
            })
            ->first();

        if (!$policy) {
            return response()->json(null);
        }

        return response()->json([
            'id' => $policy->id,
            'policy_number' => $policy->policy_number,
            'vehicle_plate' => $policy->vehicle_plate,
            'client_name' => $policy->client->full_name ?? '-',
            'client_phone' => $policy->client->phone ?? '-',
            'insurance_type' => $policy->insuranceType->name ?? '-',
            'company' => $policy->insuranceCompany->name ?? '-',
            'start_date' => $policy->start_date,
            'end_date' => $policy->end_date,
        ]);
    }

    private function scopedClaimQuery()
    {
        $query = Claim::query();

        $permission = auth()->user()?->getPermission();
        if (auth()->user()?->role !== 'admin' && $permission?->policies_scope === 'own') {
            $query->whereHas('policy', fn ($policyQuery) => $policyQuery->where('created_by', auth()->id()));
        }

        return $query;
    }

    private function scopedPolicyQuery()
    {
        $query = Policy::query();

        $permission = auth()->user()?->getPermission();
        if (auth()->user()?->role !== 'admin' && $permission?->policies_scope === 'own') {
            $query->where('created_by', auth()->id());
        }

        return $query;
    }

    private function authorizeClaimScope(Claim $claim): void
    {
        $permission = auth()->user()?->getPermission();
        $claim->loadMissing('policy');

        if (auth()->user()?->role !== 'admin' && $permission?->policies_scope === 'own' && (int) $claim->policy?->created_by !== (int) auth()->id()) {
            abort(403, 'ليس لديك صلاحية الوصول إلى هذه المطالبة.');
        }
    }
}
