<?php

namespace App\Http\Controllers;

use App\Models\Policy;
use App\Models\Client;
use App\Models\InsuranceCompany;
use App\Models\InsuranceType;
use App\Models\PolicyLog;
use App\Models\PolicyPayment;
use App\Models\Expense;
use App\Models\AccountingJournal;
use App\Models\CashBox;
use App\Models\Setting;
use App\Models\CancellationLog;
use App\Services\CertificateInventoryService;
use App\Services\FinancialLedgerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use RuntimeException;

class PolicyController extends Controller
{
    public function __construct(
        private readonly CertificateInventoryService $certificateInventory,
        private readonly FinancialLedgerService $ledger
    )
    {
    }

    private function authorizePolicyScope(Policy $policy): void
    {
        $user = auth()->user();
        $permission = $user?->getPermission();

        if ($user?->role !== 'admin' && $permission?->policies_scope === 'own' && (int) $policy->created_by !== (int) $user->id) {
            abort(403, 'ليس لديك صلاحية الوصول إلى هذه البوليصة.');
        }
    }

    private function getCommissionData($policy)
    {
        $commissionRate = $policy->insuranceType->commission_rate ?? 0;
        $commissionAmount = $policy->price * ($commissionRate / 100);
        $companyDue = $policy->total_amount - $commissionAmount;
        return [$commissionRate, $commissionAmount, $companyDue];
    }

    private function installmentFees(string $paymentType): float
    {
        $fee4x = (float) Setting::get('installment_fee_4x', 51);
        $fee3x = (float) Setting::get('installment_fee_3x', 34);
        $fee2x = (float) Setting::get('installment_fee_2x', 17);

        return match ($paymentType) {
            'installment_4x' => $fee4x,
            'installment_3x' => $fee3x,
            'installment_2x' => $fee2x,
            default => 0,
        };
    }

    private function paymentStatus(float $totalAmount, float $amountPaid): string
    {
        if ($amountPaid >= $totalAmount && $totalAmount > 0) {
            return 'paid';
        }

        return $amountPaid > 0 ? 'partial' : 'debt';
    }

    private function recordInitialPayment(Policy $policy, float $amount, string $paymentDate, ?string $notes = null, ?int $cashBoxId = null): void
    {
        if ($amount <= 0) {
            return;
        }

        $this->ledger->recordPolicyPayments($policy, [[
            'amount' => $amount,
            'payment_date' => $paymentDate,
            'payment_method' => 'cash',
            'cash_box_id' => $cashBoxId ?: $this->ledger->defaultReceivingCashBoxId(),
            'notes' => $notes,
            'created_by' => Auth::id(),
        ]]);
    }

    public function index()
    {
        $baseQuery = Policy::query()
            ->when(optional(auth()->user()->getPermission())->policies_scope === 'own', function ($query) {
                $query->where('created_by', auth()->id());
            });

        $stats = [
            'total' => (clone $baseQuery)->count(),
            'active' => (clone $baseQuery)->where('status', 'active')->count(),
            'expired' => (clone $baseQuery)->where('status', 'expired')->count(),
            'debt' => (clone $baseQuery)->where('payment_status', 'debt')->count(),
        ];

        $types = InsuranceType::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'name_fr']);

        $policies = $baseQuery
            ->with(['client', 'insuranceCompany', 'insuranceType'])
            ->when(request('search'), function($query, $search) {
                $query->where(function($q) use ($search) {
                    $q->where('policy_number', 'like', "%{$search}%")
                      ->orWhere('certificate_number', 'like', "%{$search}%")
                      ->orWhere('vehicle_plate', 'like', "%{$search}%")
                      ->orWhereHas('client', function($clientQuery) use ($search) {
                          $clientQuery->where('full_name', 'like', "%{$search}%")
                                      ->orWhere('id_card_number', 'like', "%{$search}%")
                                      ->orWhere('phone', 'like', "%{$search}%");
                      });
                });
            })
            ->when(request('status'), function($query, $status) {
                if ($status === 'debt') {
                    $query->where('payment_status', 'debt');
                } else {
                    $query->where('status', $status);
                }
            })
            ->when(request('type'), function($query, $type) {
                $query->where('insurance_type_id', $type);
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('policies.index', compact('policies', 'types', 'stats'));
    }

    public function create()
    {
        $clients = Client::query()
            ->when(optional(auth()->user()->getPermission())->clients_scope === 'own', function ($query) {
                $query->where('created_by', auth()->id());
            })
            ->get();
        $companies = InsuranceCompany::all();
        $types = InsuranceType::all();
        $cashBoxes = CashBox::where('is_active', true)->orderBy('type')->orderBy('name')->get();

        return view('policies.create', compact('clients', 'companies', 'types', 'cashBoxes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'nullable|exists:clients,id',
            'full_name' => 'required_without:client_id|string|max:255',
            'phone' => 'required_without:client_id|string|max:50',
            'phone2' => 'nullable|string|max:50',
            'id_card_number' => 'nullable|string|max:100',
            'client_notes' => 'nullable|string|max:1000',
            'policy_number' => 'required|string|max:100',
            'certificate_number' => 'nullable|string|max:100',
            'insurance_company_id' => 'required|exists:insurance_companies,id',
            'insurance_type_id' => 'required|exists:insurance_types,id',
            'vehicle_plate' => 'nullable|string|max:50',
            'vehicle_plates' => 'nullable|array',
            'vehicle_plates.*' => 'nullable|string|max:50',
            'price' => 'required|numeric|min:0',
            'payment_type' => 'required|in:full,installment_4x,installment_3x,installment_2x',
            'payment_status' => 'required|in:paid,debt,partial',
            'amount_paid' => 'nullable|numeric|min:0',
            'cash_box_id' => 'nullable|exists:cash_boxes,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'notes' => 'nullable|string',
        ]);

        $selectedType = InsuranceType::find($validated['insurance_type_id']);
        $isVehicleInsurance = (bool) ($selectedType?->is_vehicle_insurance ?? true);
        $typeName = strtolower($selectedType->name ?? '');
        $isFlotte = str_contains($typeName, 'flotte');

        $validated['vehicle_plate'] = !empty($validated['vehicle_plate']) ? trim((string) $validated['vehicle_plate']) : null;

        $extraPlates = collect($request->input('vehicle_plates', []))
            ->map(fn ($plate) => trim((string) $plate))
            ->filter(fn ($plate) => $plate !== '')
            ->values()
            ->all();

        $validated['additional_vehicle_plates'] = $extraPlates !== [] ? $extraPlates : null;

        if ($isVehicleInsurance && empty($validated['vehicle_plate'])) {
            throw ValidationException::withMessages([
                'vehicle_plate' => __('رقم العربة إجباري لهذا النوع من التأمين.'),
            ]);
        }

        if ($isVehicleInsurance && empty($validated['certificate_number'])) {
            throw ValidationException::withMessages([
                'certificate_number' => __('رقم الشهادة إجباري لهذا النوع من التأمين.'),
            ]);
        }

        if ($isFlotte) {
            $vehicleCount = ($validated['vehicle_plate'] ? 1 : 0) + count($extraPlates);
            if ($vehicleCount < 2) {
                throw ValidationException::withMessages([
                    'vehicle_plates' => __('Flotte يتطلب عربتين على الأقل'),
                ]);
            }
        }

        $validated['certificate_number'] = $isVehicleInsurance
            ? $this->certificateInventory->normalize((string) ($validated['certificate_number'] ?? ''))
            : null;

        $fees = $this->installmentFees($validated['payment_type']);
        $validated['installment_fees'] = $fees;
        $validated['operation_fees'] = 0;
        $validated['total_amount'] = $validated['price'] + $fees;
        $validated['amount_paid'] = (float) ($validated['amount_paid'] ?? 0);

        if ($validated['amount_paid'] > $validated['total_amount']) {
            throw ValidationException::withMessages([
                'amount_paid' => __('المبلغ المدفوع لا يمكن أن يتجاوز إجمالي البوليصة.'),
            ]);
        }

        $validated['payment_status'] = $this->paymentStatus((float) $validated['total_amount'], (float) $validated['amount_paid']);
        $validated['amount_remaining'] = $validated['total_amount'] - $validated['amount_paid'];
        $validated['status'] = 'active';
        $validated['created_by'] = auth()->id();

        $policy = DB::transaction(function () use ($request, $validated, $isVehicleInsurance, $isFlotte) {
            $clientId = (int) ($validated['client_id'] ?? 0);
            if ($clientId <= 0) {
                $client = Client::create([
                    'full_name' => $validated['full_name'],
                    'phone' => $validated['phone'],
                    'phone2' => $validated['phone2'] ?? null,
                    'id_card_number' => $validated['id_card_number'] ?? null,
                    'notes' => $validated['client_notes'] ?? null,
                    'created_by' => Auth::id(),
                ]);
                $clientId = (int) $client->id;
            }

            if (!$isFlotte) {
                $exists = Policy::where('policy_number', $validated['policy_number'])->exists();
                if ($exists) {
                    throw ValidationException::withMessages([
                        'policy_number' => __('رقم البوليصة مستخدم مسبقًا! (ما عدا Flotte)'),
                    ]);
                }
            }

            $payload = $validated;
            $initialAmountPaid = (float) $payload['amount_paid'];
            unset($payload['client_id'], $payload['full_name'], $payload['phone'], $payload['phone2'], $payload['id_card_number'], $payload['client_notes'], $payload['vehicle_plates'], $payload['cash_box_id']);
            $payload['client_id'] = $clientId;
            $payload['amount_paid'] = 0;
            $payload['amount_remaining'] = $payload['total_amount'];
            $payload['payment_status'] = 'debt';

            $policy = Policy::create($payload);

            if ($isVehicleInsurance) {
                $certificateYear = (int) Carbon::parse($payload['start_date'])->year;

                try {
                    $certificate = $this->certificateInventory->consumeForPolicy(
                        (int) $payload['insurance_type_id'],
                        $certificateYear,
                        (string) $payload['certificate_number'],
                        (int) $policy->id,
                        (int) Auth::id()
                    );
                } catch (RuntimeException $exception) {
                    throw ValidationException::withMessages([
                        'certificate_number' => $exception->getMessage(),
                    ]);
                }

                $policy->update([
                    'certificate_number_id' => $certificate->id,
                    'certificate_number' => $certificate->certificate_number,
                ]);
            }

            $this->recordInitialPayment(
                $policy,
                $initialAmountPaid,
                $payload['start_date'],
                'دفعة أولية عند إنشاء البوليصة',
                isset($validated['cash_box_id']) ? (int) $validated['cash_box_id'] : null
            );
            $policy = $policy->fresh();
            $policy->load(['client', 'insuranceType', 'insuranceCompany']);
            list($commissionRate, $commissionAmount, $companyDue) = $this->getCommissionData($policy);

            PolicyLog::create([
                'policy_id' => $policy->id,
                'operation_type' => 'new',
                'client_name' => $policy->client->full_name ?? 'غير معروف',
                'client_phone' => $policy->client->phone ?? null,
                'insurance_company' => $policy->insuranceCompany->name ?? null,
                'insurance_type_name' => $policy->insuranceType->name ?? 'غير معروف',
                'policy_number' => $policy->policy_number,
                'certificate_number' => $policy->certificate_number,
                'vehicle_plate' => $policy->vehicle_plate,
                'price' => $policy->price,
                'installment_fees' => $policy->installment_fees,
                'start_date' => $policy->start_date,
                'end_date' => $policy->end_date,
                'total_amount' => $policy->total_amount,
                'payment_status' => $policy->payment_status,
                'policy_status' => $policy->status,
                'commission_rate' => $commissionRate,
                'commission_amount' => $commissionAmount,
                'company_due' => $companyDue,
                'notes' => 'إنشاء بوليصة جديدة رقم: ' . $policy->policy_number,
                'created_by' => Auth::id(),
            ]);

            return $policy;
        });

        return redirect()->route('policies.show', $policy)->with('success',
            'تم إنشاء البوليصة بنجاح! ' . ($policy->client->full_name ?? '')
        );
    }

    public function show(Policy $policy)
    {
        $this->authorizePolicyScope($policy);

        $payments = PolicyPayment::where('policy_id', $policy->id)->with('creator')->latest()->get();

        $now = Carbon::now();
        $startDate = Carbon::parse($policy->start_date);
        $endDate = Carbon::parse($policy->end_date);
        $hoursAfterExpiry = $now->diffInHours($endDate, false);
        $daysSinceStart = $startDate->diffInDays($now, false);

        $canRenew = in_array($policy->status, ['active', 'expired']) && $hoursAfterExpiry >= -24;
        $canChangePolicy = $hoursAfterExpiry < -24;
        $canChangeVehicle = $policy->status === 'active';
        $canChangePlate = $policy->status === 'active';
        $canCancel = $policy->status === 'active';
        $canTerminate = $policy->status === 'active' && $daysSinceStart >= 0 && $daysSinceStart <= 15;
        $canPay = $policy->amount_remaining > 0;

        return view('policies.show', compact(
            'policy', 'payments', 'canRenew', 'canChangePolicy',
            'canChangeVehicle', 'canChangePlate', 'canCancel',
            'canTerminate', 'canPay', 'hoursAfterExpiry', 'daysSinceStart'
        ));
    }

    public function edit(Policy $policy)
    {
        $this->authorizePolicyScope($policy);

        $clients = Client::all();
        $types = InsuranceType::all();
        $companies = InsuranceCompany::all();
        return view('policies.edit', compact('policy', 'clients', 'types', 'companies'));
    }

    public function update(Request $request, Policy $policy)
    {
        $this->authorizePolicyScope($policy);

        $validated = $request->validate([
            'policy_number' => 'required|string|max:100',
            'certificate_number' => 'nullable|string|max:100',
            'client_id' => 'required|exists:clients,id',
            'insurance_company_id' => 'required|exists:insurance_companies,id',
            'insurance_type_id' => 'required|exists:insurance_types,id',
            'vehicle_plate' => 'nullable|string|max:50',
            'price' => 'required|numeric|min:0',
            'payment_type' => 'required|in:full,installment_4x,installment_3x,installment_2x',
            'payment_status' => 'required|in:paid,debt,partial',
            'amount_paid' => 'nullable|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:active,expired,renewed,cancelled,terminated',
            'notes' => 'nullable|string',
        ]);

        $selectedType = InsuranceType::find($validated['insurance_type_id']);
        $isVehicleInsurance = (bool) ($selectedType?->is_vehicle_insurance ?? true);
        $typeName = strtolower($selectedType->name ?? '');
        $isFlotte = str_contains($typeName, 'flotte');

        if ($isVehicleInsurance) {
            if (empty($validated['vehicle_plate'])) {
                return redirect()->back()->withInput()->with('error', __('رقم العربة إجباري لهذا النوع من التأمين.'));
            }
            if (empty($validated['certificate_number'])) {
                return redirect()->back()->withInput()->with('error', __('رقم الشهادة إجباري لهذا النوع من التأمين.'));
            }
        }

        if (!$isFlotte && $validated['policy_number'] !== $policy->policy_number) {
            $exists = Policy::where('policy_number', $validated['policy_number'])->where('id', '!=', $policy->id)->exists();
            if ($exists) {
                return redirect()->back()->withInput()->with('error', 'رقم البوليصة مستخدم مسبقاً!');
            }
        }

        $fees = $this->installmentFees($validated['payment_type']);

        $validated['installment_fees'] = $fees;
        $validated['total_amount'] = $validated['price'] + $fees + ($policy->operation_fees ?? 0);
        $validated['amount_paid'] = $validated['amount_paid'] ?? 0;
        if ($validated['amount_paid'] > $validated['total_amount']) {
            return redirect()->back()->withInput()->with('error', 'المبلغ المدفوع لا يمكن أن يتجاوز إجمالي البوليصة.');
        }
        $validated['payment_status'] = $this->paymentStatus((float) $validated['total_amount'], (float) $validated['amount_paid']);
        $validated['amount_remaining'] = $validated['total_amount'] - $validated['amount_paid'];

        if ($isVehicleInsurance) {
            $validated['certificate_number'] = $this->certificateInventory->normalize((string) $validated['certificate_number']);

            if (!empty($policy->certificate_number) && $validated['certificate_number'] !== $policy->certificate_number) {
                return redirect()->back()->withInput()->with('error', 'لا يمكن تغيير رقم الشهادة بعد استهلاكها.');
            }

            $certificateYear = (int) Carbon::parse($validated['start_date'])->year;
            try {
                $certificate = $this->certificateInventory->consumeForPolicy(
                    (int) $validated['insurance_type_id'],
                    $certificateYear,
                    $validated['certificate_number'],
                    (int) $policy->id,
                    (int) Auth::id()
                );
                $validated['certificate_number_id'] = $certificate->id;
                $validated['certificate_number'] = $certificate->certificate_number;
            } catch (RuntimeException $exception) {
                return redirect()->back()->withInput()->with('error', $exception->getMessage());
            }
        } else {
            $validated['certificate_number'] = null;
            $validated['certificate_number_id'] = null;
        }

        $policy->update($validated);
        $policy->load(['client', 'insuranceType', 'insuranceCompany']);
        list($commissionRate, $commissionAmount, $companyDue) = $this->getCommissionData($policy);

        PolicyLog::create([
            'policy_id' => $policy->id,
            'operation_type' => 'change_policy',
            'client_name' => $policy->client->fresh()->full_name ?? 'غير معروف',
            'client_phone' => $policy->client->fresh()->phone ?? null,
            'insurance_company' => $policy->insuranceCompany->fresh()->name ?? null,
            'insurance_type_name' => $policy->insuranceType->fresh()->name ?? 'غير معروف',
            'policy_number' => $policy->policy_number,
            'vehicle_plate' => $policy->vehicle_plate,
            'price' => $policy->price,
            'installment_fees' => $policy->installment_fees,
            'start_date' => $policy->start_date,
            'end_date' => $policy->end_date,
            'total_amount' => $policy->total_amount,
            'payment_status' => $policy->payment_status,
            'policy_status' => $policy->status,
            'commission_rate' => $commissionRate,
            'commission_amount' => $commissionAmount,
            'company_due' => $companyDue,
            'notes' => 'تعديل بيانات البوليصة رقم: ' . $policy->policy_number,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('policies.show', $policy)->with('success', 'تم تحديث البوليصة بنجاح');
    }

    public function updateSmart(Request $request, Policy $policy)
    {
        $this->authorizePolicyScope($policy);

        $validated = $request->validate([
            'policy_number' => 'required|string|max:100',
            'certificate_number' => 'nullable|string|max:100',
            'client_id' => 'required|exists:clients,id',
            'insurance_company_id' => 'required|exists:insurance_companies,id',
            'insurance_type_id' => 'required|exists:insurance_types,id',
            'vehicle_plate' => 'nullable|string|max:50',
            'price' => 'required|numeric|min:0',
            'payment_type' => 'required|in:full,installment_4x,installment_3x,installment_2x',
            'payment_status' => 'required|in:paid,debt,partial',
            'amount_paid' => 'nullable|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:active,expired,renewed,cancelled,terminated',
            'notes' => 'nullable|string',
        ]);

        $selectedType = InsuranceType::find($validated['insurance_type_id']);
        $isVehicleInsurance = (bool) ($selectedType?->is_vehicle_insurance ?? true);
        $typeName = strtolower($selectedType->name ?? '');
        $isFlotte = str_contains($typeName, 'flotte');

        if ($isVehicleInsurance) {
            if (empty($validated['vehicle_plate'])) {
                return redirect()->back()->withInput()->with('error', __('رقم العربة إجباري لهذا النوع من التأمين.'));
            }
            if (empty($validated['certificate_number'])) {
                return redirect()->back()->withInput()->with('error', __('رقم الشهادة إجباري لهذا النوع من التأمين.'));
            }
        }

        if (!$isFlotte && $validated['policy_number'] !== $policy->policy_number) {
            $exists = Policy::where('policy_number', $validated['policy_number'])
                ->where('id', '!=', $policy->id)
                ->exists();
            if ($exists) {
                return redirect()->back()->withInput()->with('error', __('رقم البوليصة مستخدم مسبقًا!'));
            }
        }

        $fees = $this->installmentFees($validated['payment_type']);
        $validated['installment_fees'] = $fees;
        $validated['total_amount'] = $validated['price'] + $fees + ($policy->operation_fees ?? 0);
        $validated['amount_paid'] = $validated['amount_paid'] ?? 0;
        if ($validated['amount_paid'] > $validated['total_amount']) {
            return redirect()->back()->withInput()->with('error', __('المبلغ المدفوع لا يمكن أن يتجاوز إجمالي البوليصة.'));
        }

        $validated['payment_status'] = $this->paymentStatus((float) $validated['total_amount'], (float) $validated['amount_paid']);
        $validated['amount_remaining'] = $validated['total_amount'] - $validated['amount_paid'];
        $validated['vehicle_plate'] = !empty($validated['vehicle_plate']) ? trim((string) $validated['vehicle_plate']) : null;

        if ($isVehicleInsurance) {
            $validated['certificate_number'] = $this->certificateInventory->normalize((string) $validated['certificate_number']);

            if (!empty($policy->certificate_number) && $validated['certificate_number'] !== $policy->certificate_number) {
                return redirect()->back()->withInput()->with('error', __('لا يمكن تغيير رقم الشهادة بعد استهلاكها.'));
            }

            $certificateYear = (int) Carbon::parse($validated['start_date'])->year;
            try {
                $certificate = $this->certificateInventory->consumeForPolicy(
                    (int) $validated['insurance_type_id'],
                    $certificateYear,
                    (string) $validated['certificate_number'],
                    (int) $policy->id,
                    (int) Auth::id()
                );
                $validated['certificate_number_id'] = $certificate->id;
                $validated['certificate_number'] = $certificate->certificate_number;
            } catch (RuntimeException $exception) {
                return redirect()->back()->withInput()->with('error', $exception->getMessage());
            }
        } else {
            $validated['certificate_number'] = null;
            $validated['certificate_number_id'] = null;
        }

        $policy->update($validated);
        $policy->load(['client', 'insuranceType', 'insuranceCompany']);
        list($commissionRate, $commissionAmount, $companyDue) = $this->getCommissionData($policy);

        PolicyLog::create([
            'policy_id' => $policy->id,
            'operation_type' => 'change_policy',
            'client_name' => $policy->client->fresh()->full_name ?? 'غير معروف',
            'client_phone' => $policy->client->fresh()->phone ?? null,
            'insurance_company' => $policy->insuranceCompany->fresh()->name ?? null,
            'insurance_type_name' => $policy->insuranceType->fresh()->name ?? 'غير معروف',
            'policy_number' => $policy->policy_number,
            'vehicle_plate' => $policy->vehicle_plate,
            'price' => $policy->price,
            'installment_fees' => $policy->installment_fees,
            'start_date' => $policy->start_date,
            'end_date' => $policy->end_date,
            'total_amount' => $policy->total_amount,
            'payment_status' => $policy->payment_status,
            'policy_status' => $policy->status,
            'commission_rate' => $commissionRate,
            'commission_amount' => $commissionAmount,
            'company_due' => $companyDue,
            'notes' => 'تعديل بيانات البوليصة رقم: ' . $policy->policy_number,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('policies.show', $policy)->with('success', __('تم تحديث البوليصة بنجاح'));
    }

    public function renewForm(Policy $policy)
    {
        $this->authorizePolicyScope($policy);

        $now = Carbon::now();
        $endDate = Carbon::parse($policy->end_date);
        $hoursAfter = $now->diffInHours($endDate, false);

        if ($hoursAfter < -24) {
            return redirect()->route('policies.show', $policy)->with('error', 'لا يمكن التجديد! تجاوزت 24 ساعة من الانتهاء.');
        }

        $cashBoxes = CashBox::where('is_active', true)->orderBy('type')->orderBy('name')->get();

        return view('policies.renew', compact('policy', 'cashBoxes'));
    }

    public function renew(Request $request, Policy $policy)
    {
        $this->authorizePolicyScope($policy);

        $validated = $request->validate([
            'price' => 'required|numeric|min:0',
            'payment_type' => 'required|in:full,installment_4x,installment_3x,installment_2x',
            'payment_status' => 'required|in:paid,debt,partial',
            'amount_paid' => 'nullable|numeric|min:0',
            'cash_box_id' => 'nullable|exists:cash_boxes,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'notes' => 'nullable|string',
        ]);

        $fees = $this->installmentFees($validated['payment_type']);

        $totalAmount = $validated['price'] + $fees + ($policy->operation_fees ?? 0);
        $amountPaid = $validated['amount_paid'] ?? 0;
        if ($amountPaid > $totalAmount) {
            return redirect()->back()->withInput()->with('error', 'المبلغ المدفوع لا يمكن أن يتجاوز إجمالي البوليصة.');
        }
        $oldEndDate = $policy->end_date;

        $policy->update([
            'price' => $validated['price'],
            'payment_type' => $validated['payment_type'],
            'payment_status' => 'debt',
            'installment_fees' => $fees,
            'total_amount' => $totalAmount,
            'amount_paid' => 0,
            'amount_remaining' => $totalAmount,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'status' => 'active',
            'notes' => ($policy->notes ? $policy->notes . "\n" : '') . 'تجديد بتاريخ: ' . now()->format('Y-m-d') . "\n" . ($validated['notes'] ?? ''),
        ]);

        $this->recordInitialPayment(
            $policy,
            (float) $amountPaid,
            $validated['start_date'],
            'دفعة أولية عند تجديد البوليصة',
            isset($validated['cash_box_id']) ? (int) $validated['cash_box_id'] : null
        );
        $policy = $policy->fresh();

        $policy->load(['client', 'insuranceType', 'insuranceCompany']);
        list($commissionRate, $commissionAmount, $companyDue) = $this->getCommissionData($policy);

        PolicyLog::create([
            'policy_id' => $policy->id,
            'operation_type' => 'renewal',
            'client_name' => $policy->client->full_name ?? 'غير معروف',
            'client_phone' => $policy->client->phone ?? null,
            'insurance_company' => $policy->insuranceCompany->name ?? null,
            'insurance_type_name' => $policy->insuranceType->name ?? 'غير معروف',
            'policy_number' => $policy->policy_number,
            'vehicle_plate' => $policy->vehicle_plate,
            'price' => $policy->price,
            'installment_fees' => $policy->installment_fees,
            'start_date' => $policy->start_date,
            'end_date' => $policy->end_date,
            'total_amount' => $policy->total_amount,
            'payment_status' => $policy->payment_status,
            'policy_status' => $policy->status,
            'commission_rate' => $commissionRate,
            'commission_amount' => $commissionAmount,
            'company_due' => $companyDue,
            'notes' => 'تجديد بوليصة رقم ' . $policy->policy_number . ' - تاريخ الانتهاء السابق: ' . $oldEndDate,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('policies.show', $policy)->with('success', 'تم تجديد البوليصة بنجاح!');
    }

    public function changeForm(Policy $policy)
    {
        $this->authorizePolicyScope($policy);

        $now = Carbon::now();
        $endDate = Carbon::parse($policy->end_date);
        $hoursAfter = $now->diffInHours($endDate, false);

        if ($hoursAfter >= -24) {
            return redirect()->route('policies.show', $policy)->with('error', 'لا يمكن "تغيير البوليصة" إلا بعد 24 ساعة من الانتهاء! استخدم "تجديد".');
        }

        $cashBoxes = CashBox::where('is_active', true)->orderBy('type')->orderBy('name')->get();

        return view('policies.change', compact('policy', 'cashBoxes'));
    }

    public function changePolicy(Request $request, Policy $policy)
    {
        $this->authorizePolicyScope($policy);

        $validated = $request->validate([
            'policy_number' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'payment_type' => 'required|in:full,installment_4x,installment_3x,installment_2x',
            'payment_status' => 'required|in:paid,debt,partial',
            'amount_paid' => 'nullable|numeric|min:0',
            'cash_box_id' => 'nullable|exists:cash_boxes,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'notes' => 'nullable|string',
        ]);

        $typeName = strtolower($policy->insuranceType->name ?? '');
        $isFlotte = str_contains($typeName, 'flotte');

        if (!$isFlotte) {
            $exists = Policy::where('policy_number', $validated['policy_number'])->exists();
            if ($exists) {
                return redirect()->back()->withInput()->with('error', 'رقم البوليصة الجديد مستخدم مسبقاً!');
            }
        }

        $fees = $this->installmentFees($validated['payment_type']);

        $totalAmount = $validated['price'] + $fees;
        $amountPaid = $validated['amount_paid'] ?? 0;
        if ($amountPaid > $totalAmount) {
            return redirect()->back()->withInput()->with('error', 'المبلغ المدفوع لا يمكن أن يتجاوز إجمالي البوليصة.');
        }

        $newPolicy = Policy::create([
            'policy_number' => $validated['policy_number'],
            'client_id' => $policy->client_id,
            'insurance_company_id' => $policy->insurance_company_id,
            'insurance_type_id' => $policy->insurance_type_id,
            'vehicle_plate' => $policy->vehicle_plate,
            'price' => $validated['price'],
            'payment_type' => $validated['payment_type'],
            'payment_status' => 'debt',
            'installment_fees' => $fees,
            'operation_fees' => 0,
            'total_amount' => $totalAmount,
            'amount_paid' => 0,
            'amount_remaining' => $totalAmount,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'status' => 'active',
            'notes' => 'تغيير بوليصة (Remplacement) - الرقم القديم: ' . $policy->policy_number . "\n" . ($validated['notes'] ?? ''),
            'created_by' => Auth::id(),
        ]);
        $this->recordInitialPayment(
            $newPolicy,
            (float) $amountPaid,
            $validated['start_date'],
            'دفعة أولية عند تغيير البوليصة',
            isset($validated['cash_box_id']) ? (int) $validated['cash_box_id'] : null
        );
        $newPolicy = $newPolicy->fresh();

        $policy->update(['status' => 'expired']);
        $newPolicy->load(['client', 'insuranceType', 'insuranceCompany']);
        list($commissionRate, $commissionAmount, $companyDue) = $this->getCommissionData($newPolicy);

        PolicyLog::create([
            'policy_id' => $newPolicy->id,
            'operation_type' => 'change_policy',
            'client_name' => $newPolicy->client->full_name ?? 'غير معروف',
            'client_phone' => $newPolicy->client->phone ?? null,
            'insurance_company' => $newPolicy->insuranceCompany->name ?? null,
            'insurance_type_name' => $newPolicy->insuranceType->name ?? 'غير معروف',
            'policy_number' => $newPolicy->policy_number,
            'vehicle_plate' => $newPolicy->vehicle_plate,
            'price' => $newPolicy->price,
            'installment_fees' => $newPolicy->installment_fees,
            'start_date' => $newPolicy->start_date,
            'end_date' => $newPolicy->end_date,
            'total_amount' => $newPolicy->total_amount,
            'payment_status' => $newPolicy->payment_status,
            'policy_status' => $newPolicy->status,
            'commission_rate' => $commissionRate,
            'commission_amount' => $commissionAmount,
            'company_due' => $companyDue,
            'notes' => 'تغيير بوليصة (Remplacement) - القديم: ' . $policy->policy_number . ' - الجديد: ' . $newPolicy->policy_number,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('policies.show', $newPolicy)->with('success', 'تم إنشاء البوليصة الجديدة بنجاح! الرقم: ' . $newPolicy->policy_number);
    }

    public function changeVehicleForm(Policy $policy)
    {
        $this->authorizePolicyScope($policy);

        return view('policies.change_vehicle', compact('policy'));
    }

    public function changeVehicle(Request $request, Policy $policy)
    {
        $this->authorizePolicyScope($policy);

        $validated = $request->validate([
            'vehicle_plate' => 'required|string|max:50',
            'notes' => 'nullable|string',
        ]);

        $oldPlate = $policy->vehicle_plate;
        $newFees = ($policy->operation_fees ?? 0) + 17;
        $totalAmount = $policy->price + $policy->installment_fees + $newFees;

        $policy->update([
            'vehicle_plate' => $validated['vehicle_plate'],
            'operation_fees' => $newFees,
            'total_amount' => $totalAmount,
            'amount_remaining' => $totalAmount - $policy->amount_paid,
            'notes' => ($policy->notes ? $policy->notes . "\n" : '') . 'تبديل العربة من: ' . $oldPlate . ' إلى: ' . $validated['vehicle_plate'] . ' - رسوم: 17 درهم',
        ]);

        $policy->load(['client', 'insuranceType', 'insuranceCompany']);
        list($commissionRate, $commissionAmount, $companyDue) = $this->getCommissionData($policy);

        PolicyLog::create([
            'policy_id' => $policy->id,
            'operation_type' => 'change_vehicle',
            'client_name' => $policy->client->full_name ?? 'غير معروف',
            'client_phone' => $policy->client->phone ?? null,
            'insurance_company' => $policy->insuranceCompany->name ?? null,
            'insurance_type_name' => $policy->insuranceType->name ?? 'غير معروف',
            'policy_number' => $policy->policy_number,
            'vehicle_plate' => $policy->vehicle_plate,
            'price' => 17,
            'installment_fees' => 0,
            'start_date' => $policy->start_date,
            'end_date' => $policy->end_date,
            'total_amount' => 17,
            'payment_status' => $policy->payment_status,
            'policy_status' => $policy->status,
            'commission_rate' => $commissionRate,
            'commission_amount' => 17 * ($commissionRate / 100),
            'company_due' => 17 - (17 * ($commissionRate / 100)),
            'notes' => 'تبديل العربة من ' . $oldPlate . ' إلى ' . $validated['vehicle_plate'] . ' - رسوم الشهادة 17 درهم',
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('policies.show', $policy)->with('success', 'تم تبديل العربة بنجاح! الرسوم: 17 درهم');
    }

    public function changePlateForm(Policy $policy)
    {
        $this->authorizePolicyScope($policy);

        return view('policies.change_plate', compact('policy'));
    }

    public function changePlate(Request $request, Policy $policy)
    {
        $this->authorizePolicyScope($policy);

        $validated = $request->validate([
            'vehicle_plate' => 'required|string|max:50',
            'notes' => 'nullable|string',
        ]);

        $oldPlate = $policy->vehicle_plate;
        $newFees = ($policy->operation_fees ?? 0) + 17;
        $totalAmount = $policy->price + $policy->installment_fees + $newFees;

        $policy->update([
            'vehicle_plate' => $validated['vehicle_plate'],
            'operation_fees' => $newFees,
            'total_amount' => $totalAmount,
            'amount_remaining' => $totalAmount - $policy->amount_paid,
            'notes' => ($policy->notes ? $policy->notes . "\n" : '') . 'تغيير الترقيم من: ' . $oldPlate . ' إلى: ' . $validated['vehicle_plate'] . ' - رسوم: 17 درهم',
        ]);

        $policy->load(['client', 'insuranceType', 'insuranceCompany']);
        list($commissionRate, $commissionAmount, $companyDue) = $this->getCommissionData($policy);

        PolicyLog::create([
            'policy_id' => $policy->id,
            'operation_type' => 'plate_change',
            'client_name' => $policy->client->full_name ?? 'غير معروف',
            'client_phone' => $policy->client->phone ?? null,
            'insurance_company' => $policy->insuranceCompany->name ?? null,
            'insurance_type_name' => $policy->insuranceType->name ?? 'غير معروف',
            'policy_number' => $policy->policy_number,
            'vehicle_plate' => $policy->vehicle_plate,
            'price' => 17,
            'installment_fees' => 0,
            'start_date' => $policy->start_date,
            'end_date' => $policy->end_date,
            'total_amount' => 17,
            'payment_status' => $policy->payment_status,
            'policy_status' => $policy->status,
            'commission_rate' => $commissionRate,
            'commission_amount' => 17 * ($commissionRate / 100),
            'company_due' => 17 - (17 * ($commissionRate / 100)),
            'notes' => 'تغيير الترقيم من ' . $oldPlate . ' إلى ' . $validated['vehicle_plate'] . ' - رسوم الشهادة 17 درهم',
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('policies.show', $policy)->with('success', 'تم تغيير الترقيم بنجاح! الرسوم: 17 درهم');
    }

    public function cancelForm(Policy $policy)
    {
        $this->authorizePolicyScope($policy);

        $cashBoxes = CashBox::where('is_active', true)->orderBy('type')->orderBy('name')->get();

        return view('policies.cancel', compact('policy', 'cashBoxes'));
    }

    public function cancel(Request $request, Policy $policy)
    {
        $this->authorizePolicyScope($policy);

        $validated = $request->validate([
            'refund_amount' => 'required|numeric|min:0|max:' . $policy->amount_paid,
            'refund_date' => 'required|date',
            'cash_box_id' => 'required|exists:cash_boxes,id',
            'reason' => 'nullable|string',
        ]);

        DB::transaction(function () use ($policy, $validated) {
            $policy->update([
                'status' => 'cancelled',
                'amount_remaining' => 0,
                'notes' => ($policy->notes ? $policy->notes . "\n" : '') .
                           'إلغاء بتاريخ: ' . $validated['refund_date'] .
                           ' | مبلغ المسترجع: ' . $validated['refund_amount'] .
                           ' | السبب: ' . ($validated['reason'] ?? '-'),
            ]);

            $expense = Expense::create([
                'title' => 'إلغاء بوليصة - مسترجع للعميل: ' . ($policy->client->full_name ?? ''),
                'category' => 'other',
                'amount' => $validated['refund_amount'],
                'expense_date' => $validated['refund_date'],
                'cash_box_id' => $validated['cash_box_id'],
                'description' => 'إلغاء بوليصة رقم ' . $policy->policy_number . ' - سبب: ' . ($validated['reason'] ?? '-'),
                'created_by' => Auth::id(),
            ]);

            $this->ledger->recordCashBoxMovement(
                cashBoxId: (int) $validated['cash_box_id'],
                date: $validated['refund_date'],
                referenceType: 'policy_refund',
                referenceId: (int) $expense->id,
                description: 'إلغاء بوليصة - مسترجع للعميل: ' . ($policy->client->full_name ?? '') . ' - ' . $policy->policy_number,
                debit: 0,
                credit: (float) $validated['refund_amount'],
                userId: (int) Auth::id(),
                preventNegative: true
            );

            $policy->load(['client', 'insuranceType', 'insuranceCompany']);
            [$commissionRate, $commissionAmount, $companyDue] = $this->getCommissionData($policy);

            PolicyLog::create([
                'policy_id' => $policy->id,
                'operation_type' => 'cancel',
                'client_name' => $policy->client->full_name ?? 'غير معروف',
                'client_phone' => $policy->client->phone ?? null,
                'insurance_company' => $policy->insuranceCompany->name ?? null,
                'insurance_type_name' => $policy->insuranceType->name ?? 'غير معروف',
                'policy_number' => $policy->policy_number,
                'vehicle_plate' => $policy->vehicle_plate,
                'price' => -$validated['refund_amount'],
                'installment_fees' => 0,
                'start_date' => $policy->start_date,
                'end_date' => $policy->end_date,
                'total_amount' => -$validated['refund_amount'],
                'payment_status' => 'cancelled',
                'policy_status' => $policy->status,
                'commission_rate' => $commissionRate,
                'commission_amount' => -$commissionAmount,
                'company_due' => -$companyDue,
                'notes' => 'إلغاء بوليصة رقم ' . $policy->policy_number . ' - مسترجع: ' . $validated['refund_amount'] . ' - سبب: ' . ($validated['reason'] ?? '-'),
                'created_by' => Auth::id(),
            ]);

            // تسجيل الإلغاء تلقائياً في سجل الإلغاءات
            CancellationLog::create([
                'policy_id' => $policy->id,
                'client_id' => $policy->client_id,
                'insurance_company_id' => $policy->insurance_company_id,
                'insurance_type_id' => $policy->insurance_type_id,
                'cancellation_type' => 'cancellation',
                'policy_number' => $policy->policy_number,
                'cancellation_date' => $validated['refund_date'],
                'refund_amount' => $validated['refund_amount'],
                'penalty_amount' => 0,
                'net_refund' => $validated['refund_amount'],
                'reason' => $validated['reason'] ?? null,
                'cash_box_id' => $validated['cash_box_id'],
                'status' => 'processed',
                'notes' => 'إلغاء بوليصة - مسترجع: ' . $validated['refund_amount'] . ' درهم',
                'created_by' => Auth::id(),
            ]);
        });

        return redirect()->route('policies.show', $policy)->with('success',
            'تم إلغاء العقد. المبلغ المسترجع: ' . number_format($validated['refund_amount'], 2) . ' درهم'
        );
    }

        public function terminateForm(Policy $policy)
    {
        $this->authorizePolicyScope($policy);

        $now = Carbon::now();
        $startDate = Carbon::parse($policy->start_date);
        $daysSinceStart = (int) $startDate->diffInDays($now, false); // ✅ إزالة الأرقام العشرية

        if ($daysSinceStart > 15) {
            return redirect()->route('policies.show', $policy)->with('error', 'لا يمكن الفسخ! تجاوزت 15 يوم من بداية العقد. استخدم "إلغاء".');
        }

        $cashBoxes = CashBox::where('is_active', true)->orderBy('type')->orderBy('name')->get();

        return view('policies.terminate', compact('policy', 'daysSinceStart', 'cashBoxes'));
    }

    public function terminate(Request $request, Policy $policy)
    {
        $this->authorizePolicyScope($policy);

        // ✅ لا يمكن استرجاع أكثر من المدفوع
        $validated = $request->validate([
            'refund_amount' => 'required|numeric|min:0|max:' . $policy->amount_paid,
            'refund_date' => 'required|date',
            'cash_box_id' => 'required|exists:cash_boxes,id',
            'reason' => 'nullable|string',
        ]);

        DB::transaction(function () use ($policy, $validated) {
            $policy->update([
                'status' => 'terminated',
                'amount_remaining' => 0,
                'notes' => ($policy->notes ? $policy->notes . "\n" : '') .
                           'فسخ بتاريخ: ' . $validated['refund_date'] .
                           ' | مبلغ المسترجع: ' . $validated['refund_amount'] .
                           ' | السبب: ' . ($validated['reason'] ?? '-'),
            ]);

            $expense = Expense::create([
                'title' => 'فسخ بوليصة - مسترجع للعميل: ' . ($policy->client->full_name ?? ''),
                'category' => 'other',
                'amount' => $validated['refund_amount'],
                'expense_date' => $validated['refund_date'],
                'cash_box_id' => $validated['cash_box_id'],
                'description' => 'فسخ بوليصة رقم ' . $policy->policy_number . ' ضمن 15 يوم - سبب: ' . ($validated['reason'] ?? '-'),
                'created_by' => Auth::id(),
            ]);

            $this->ledger->recordCashBoxMovement(
                cashBoxId: (int) $validated['cash_box_id'],
                date: $validated['refund_date'],
                referenceType: 'policy_refund',
                referenceId: (int) $expense->id,
                description: 'فسخ بوليصة - مسترجع للعميل: ' . ($policy->client->full_name ?? '') . ' - ' . $policy->policy_number,
                debit: 0,
                credit: (float) $validated['refund_amount'],
                userId: (int) Auth::id(),
                preventNegative: true
            );

            $policy->load(['client', 'insuranceType', 'insuranceCompany']);
            [$commissionRate, $commissionAmount, $companyDue] = $this->getCommissionData($policy);

            PolicyLog::create([
                'policy_id' => $policy->id,
                'operation_type' => 'terminate',
                'client_name' => $policy->client->full_name ?? 'غير معروف',
                'client_phone' => $policy->client->phone ?? null,
                'insurance_company' => $policy->insuranceCompany->name ?? null,
                'insurance_type_name' => $policy->insuranceType->name ?? 'غير معروف',
                'policy_number' => $policy->policy_number,
                'vehicle_plate' => $policy->vehicle_plate,
                'price' => -$validated['refund_amount'],
                'installment_fees' => 0,
                'start_date' => $policy->start_date,
                'end_date' => $policy->end_date,
                'total_amount' => -$validated['refund_amount'],
                'payment_status' => 'terminated',
                'policy_status' => $policy->status,
                'commission_rate' => $commissionRate,
                'commission_amount' => -$commissionAmount,
                'company_due' => -$companyDue,
                'notes' => 'فسخ بوليصة رقم ' . $policy->policy_number . ' - مسترجع: ' . $validated['refund_amount'] . ' - سبب: ' . ($validated['reason'] ?? '-'),
                'created_by' => Auth::id(),
            ]);

            // تسجيل الفسخ تلقائياً في سجل الإلغاءات
            CancellationLog::create([
                'policy_id' => $policy->id,
                'client_id' => $policy->client_id,
                'insurance_company_id' => $policy->insurance_company_id,
                'insurance_type_id' => $policy->insurance_type_id,
                'cancellation_type' => 'termination',
                'policy_number' => $policy->policy_number,
                'cancellation_date' => $validated['refund_date'],
                'refund_amount' => $validated['refund_amount'],
                'penalty_amount' => 0,
                'net_refund' => $validated['refund_amount'],
                'reason' => $validated['reason'] ?? null,
                'cash_box_id' => $validated['cash_box_id'],
                'status' => 'processed',
                'notes' => 'فسخ بوليصة ضمن 15 يوم - مسترجع: ' . $validated['refund_amount'] . ' درهم',
                'created_by' => Auth::id(),
            ]);
        });

        return redirect()->route('policies.show', $policy)->with('success',
            'تم فسخ العقد. المبلغ المسترجع: ' . number_format($validated['refund_amount'], 2) . ' درهم'
        );
    }

    public function paymentForm(Policy $policy)
    {
        $this->authorizePolicyScope($policy);

        $payments = PolicyPayment::where('policy_id', $policy->id)
            ->with(['creator', 'cashBox'])
            ->latest()
            ->get();
        $cashBoxes = CashBox::where('is_active', true)->get();

        return view('policies.payment', compact('policy', 'payments', 'cashBoxes'));
    }

    public function payment(Request $request, Policy $policy)
    {
        $this->authorizePolicyScope($policy);

        $rows = collect($request->input('payments', []))
            ->filter(function ($row) {
                return is_array($row) && (float) ($row['amount'] ?? 0) > 0;
            })
            ->values();

        if ($rows->isEmpty()) {
            $validatedSingle = $request->validate([
                'amount' => 'required|numeric|min:0.01|max:' . $policy->amount_remaining,
                'payment_date' => 'required|date',
                'payment_method' => 'required|in:cash,bank_transfer,check',
                'cash_box_id' => 'required|exists:cash_boxes,id',
                'bank_reference' => 'nullable|string|max:120',
                'check_number' => 'nullable|string|max:120',
                'check_bank_name' => 'nullable|string|max:120',
                'check_due_date' => 'nullable|date',
                'notes' => 'nullable|string',
            ]);

            $rows = collect([[
                'amount' => $validatedSingle['amount'],
                'payment_date' => $validatedSingle['payment_date'],
                'payment_method' => $validatedSingle['payment_method'],
                'cash_box_id' => $validatedSingle['cash_box_id'],
                'bank_reference' => $validatedSingle['bank_reference'] ?? null,
                'check_number' => $validatedSingle['check_number'] ?? null,
                'check_bank_name' => $validatedSingle['check_bank_name'] ?? null,
                'check_due_date' => $validatedSingle['check_due_date'] ?? null,
                'notes' => $validatedSingle['notes'] ?? null,
            ]]);
        }

        $normalizedRows = [];
        foreach ($rows as $index => $row) {
            $validator = Validator::make($row, [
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

            if ($validator->fails()) {
                throw ValidationException::withMessages([
                    'payments.' . $index => implode(' | ', $validator->errors()->all()),
                ]);
            }

            $validated = $validator->validated();

            if (($validated['payment_method'] ?? null) === 'check') {
                if (empty($validated['check_number']) || empty($validated['check_bank_name']) || empty($validated['check_due_date'])) {
                    throw ValidationException::withMessages([
                        'payments.' . $index => __('بيانات الشيك غير مكتملة. رقم الشيك واسم البنك وتاريخ الاستحقاق إلزامية.'),
                    ]);
                }
            } else {
                $validated['check_number'] = null;
                $validated['check_bank_name'] = null;
                $validated['check_due_date'] = null;
            }

            $normalizedRows[] = $validated;
        }

        $totalInput = collect($normalizedRows)->sum(fn ($row) => (float) $row['amount']);
        if ($totalInput > (float) $policy->amount_remaining) {
            throw ValidationException::withMessages([
                'payments' => __('إجمالي الدفعات يتجاوز المبلغ المتبقي للبوليصة.'),
            ]);
        }

        try {
            $policy = DB::transaction(function () use ($policy, $normalizedRows, $totalInput) {
                $rowsWithUser = collect($normalizedRows)
                    ->map(function (array $row) {
                        $row['created_by'] = Auth::id();
                        return $row;
                    })
                    ->all();

                [$updatedPolicy] = $this->ledger->recordPolicyPayments($policy, $rowsWithUser);

                $updatedPolicy->load(['client', 'insuranceType', 'insuranceCompany']);
                [$commissionRate] = $this->getCommissionData($updatedPolicy);

                $methods = collect($normalizedRows)->pluck('payment_method')->unique()->values()->all();
                $methodLabel = count($methods) === 1 ? ($methods[0] ?? 'cash') : 'mixed';

                PolicyLog::create([
                    'policy_id' => $updatedPolicy->id,
                    'operation_type' => 'payment',
                    'client_name' => $updatedPolicy->client->full_name ?? 'غير معروف',
                    'client_phone' => $updatedPolicy->client->phone ?? null,
                    'insurance_company' => $updatedPolicy->insuranceCompany->name ?? null,
                    'insurance_type_name' => $updatedPolicy->insuranceType->name ?? 'غير معروف',
                    'policy_number' => $updatedPolicy->policy_number,
                    'vehicle_plate' => $updatedPolicy->vehicle_plate,
                    'price' => $totalInput,
                    'installment_fees' => 0,
                    'start_date' => $updatedPolicy->start_date,
                    'end_date' => $updatedPolicy->end_date,
                    'total_amount' => $totalInput,
                    'payment_status' => $updatedPolicy->payment_status,
                    'policy_status' => $updatedPolicy->status,
                    'payment_method' => $methodLabel,
                    'commission_rate' => $commissionRate,
                    'commission_amount' => $totalInput * ($commissionRate / 100),
                    'company_due' => $totalInput - ($totalInput * ($commissionRate / 100)),
                    'notes' => 'دفعة على بوليصة ' . $updatedPolicy->policy_number
                        . ' - عدد الدفعات: ' . count($normalizedRows)
                        . ' - المتبقي: ' . number_format($updatedPolicy->amount_remaining, 2),
                    'created_by' => Auth::id(),
                ]);

                return $updatedPolicy;
            });

            return redirect()->route('policies.show', $policy)->with('success',
                'تم تسجيل ' . count($normalizedRows) . ' دفعة بنجاح! المتبقي: ' . number_format($policy->amount_remaining, 2) . ' د.م'
            );
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'حدث خطأ أثناء تسجيل الدفعة: ' . $e->getMessage());
        }
    }

    public function destroy(Policy $policy)
    {
        $this->authorizePolicyScope($policy);

        if (Auth::user()->role !== 'admin') {
            return redirect()->back()->with('error', 'ليس لديك صلاحية الحذف! فقط المدير يمكنه الحذف.');
        }

        $policy->load(['client', 'insuranceType', 'insuranceCompany']);
        list($commissionRate, $commissionAmount, $companyDue) = $this->getCommissionData($policy);

        PolicyLog::create([
            'policy_id' => $policy->id,
            'operation_type' => 'terminate',
            'client_name' => $policy->client->full_name ?? 'غير معروف',
            'client_phone' => $policy->client->phone ?? null,
            'insurance_company' => $policy->insuranceCompany->name ?? null,
            'insurance_type_name' => $policy->insuranceType->name ?? 'غير معروف',
            'policy_number' => $policy->policy_number,
            'vehicle_plate' => $policy->vehicle_plate,
            'price' => $policy->price,
            'installment_fees' => $policy->installment_fees,
            'start_date' => $policy->start_date,
            'end_date' => $policy->end_date,
            'total_amount' => $policy->total_amount,
            'payment_status' => $policy->payment_status,
            'policy_status' => $policy->status,
            'commission_rate' => $commissionRate,
            'commission_amount' => $commissionAmount,
            'company_due' => $companyDue,
            'notes' => 'حذف نهائي للبوليصة رقم ' . $policy->policy_number,
            'created_by' => Auth::id(),
        ]);

        $policy->delete();
        return redirect()->route('policies.index')->with('success', 'تم حذف البوليصة بنجاح!');
    }
}
