<?php

namespace App\Http\Controllers;

use App\Models\PolicyPayment;
use App\Models\Policy;
use App\Models\CashBox;
use App\Services\FinancialLedgerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class PolicyPaymentController extends Controller
{
    public function __construct(private readonly FinancialLedgerService $ledger)
    {
    }

    public function index(Request $request)
    {
        $query = PolicyPayment::with(['policy.client', 'creator', 'cashBox'])->latest();
        $this->applyPolicyScopeToPayments($query);

        if ($request->filled('policy_id')) {
            $query->where('policy_id', $request->policy_id);
        }
        if ($request->filled('from_date')) {
            $query->whereDate('payment_date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('payment_date', '<=', $request->to_date);
        }

        $payments = $query->paginate(30);
        $totalPayments = (clone $query)->sum('amount');

        return view('payments.index', compact('payments', 'totalPayments'));
    }

    public function create(Request $request)
    {
        $policies = $this->scopedPolicyQuery()->with('client')->where('payment_status', '!=', 'paid')->get();
        $preselectedPolicy = null;
        $cashBoxes = CashBox::where('is_active', true)->get();

        if ($request->filled('policy_id')) {
            $preselectedPolicy = $this->scopedPolicyQuery()->with('client')->find($request->policy_id);
        }

        return view('payments.create', compact('policies', 'preselectedPolicy', 'cashBoxes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'policy_id' => 'required|exists:policies,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:cash,bank_transfer,check',
            'cash_box_id' => 'required|exists:cash_boxes,id',
            'bank_reference' => 'nullable|string|max:120',
            'check_number' => 'nullable|string|max:120',
            'check_bank_name' => 'nullable|string|max:120',
            'check_due_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        if ($validated['payment_method'] === 'check') {
            if (empty($validated['check_number']) || empty($validated['check_bank_name']) || empty($validated['check_due_date'])) {
                return redirect()->back()->withInput()->with('error', 'بيانات الشيك غير مكتملة. رقم الشيك واسم البنك وتاريخ الاستحقاق إلزامية.');
            }
            $validated['check_status'] = 'received';
        } else {
            $validated['check_number'] = null;
            $validated['check_bank_name'] = null;
            $validated['check_due_date'] = null;
            $validated['check_status'] = null;
        }

        $policy = Policy::findOrFail($validated['policy_id']);
        $this->authorizePolicyScope($policy);
        $remaining = (float) $policy->amount_remaining;

        if ($validated['amount'] > $remaining) {
            return redirect()->back()->withInput()->with('error',
                'المبلغ المتبقي للبوليصة هو ' . number_format($remaining, 2) . ' درهم فقط!'
            );
        }

        try {
            $validated['created_by'] = Auth::id();
            [$policy] = $this->ledger->recordPolicyPayments($policy, [$validated]);

            return redirect()->route('payments.index')->with('success',
                'تم تسجيل الدفعة بنجاح! المتبقي: ' . number_format($policy->amount_remaining, 2) . ' د.م'
            );
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }

    public function destroy(PolicyPayment $payment)
    {
        $payment->loadMissing('policy');
        $this->authorizePolicyScope($payment->policy);

        try {
            $this->ledger->reversePolicyPayment($payment);

            return redirect()->back()->with('success', 'تم حذف الدفعة وتحديث حالة البوليصة والصندوق');
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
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

    private function applyPolicyScopeToPayments($query): void
    {
        $permission = auth()->user()?->getPermission();

        if (auth()->user()?->role !== 'admin' && $permission?->policies_scope === 'own') {
            $query->whereHas('policy', fn ($policyQuery) => $policyQuery->where('created_by', auth()->id()));
        }
    }

    private function authorizePolicyScope(?Policy $policy): void
    {
        if (!$policy) {
            abort(404);
        }

        $permission = auth()->user()?->getPermission();
        if (auth()->user()?->role !== 'admin' && $permission?->policies_scope === 'own' && (int) $policy->created_by !== (int) auth()->id()) {
            abort(403, 'ليس لديك صلاحية الوصول إلى هذه البوليصة.');
        }
    }
}
