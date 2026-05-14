<x-app-layout>
    <div class="py-6">
        <div class="mx-auto max-w-[95%] space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-800">{{ __('أداءات شركات التأمين') }}</h2>
                    <p class="text-sm text-slate-500">{{ __('تتبع المستحقات على الشركات وتسجيل دفعات الأداء حسب الصندوق') }}</p>
                </div>
            </div>

            @if(session('success'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-800">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3">
                    <ul class="space-y-1 text-sm text-rose-700">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="GET" class="grid grid-cols-1 gap-4 rounded-lg border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-4">
                <div>
                    <label for="month" class="block text-sm font-semibold text-slate-700">{{ __('الشهر') }}</label>
                    <input id="month" type="month" name="month" value="{{ request('month', now()->format('Y-m')) }}" class="mt-1 block w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label for="filterCompanyId" class="block text-sm font-semibold text-slate-700">{{ __('الشركة') }}</label>
                    <select name="company_id" id="filterCompanyId" class="mt-1 block w-full rounded-lg border-slate-300">
                        <option value="">{{ __('الكل') }}</option>
                        @foreach($companies as $company)
                            <option value="{{ $company->id }}" @selected((string) request('company_id') === (string) $company->id)>
                                {{ $company->localized_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="payment_status" class="block text-sm font-semibold text-slate-700">{{ __('حالة الأداء') }}</label>
                    <select id="payment_status" name="payment_status" class="mt-1 block w-full rounded-lg border-slate-300">
                        <option value="">{{ __('الكل') }}</option>
                        <option value="pending" @selected(request('payment_status') === 'pending')>{{ __('غير مؤداة') }}</option>
                        <option value="paid" @selected(request('payment_status') === 'paid')>{{ __('مؤداة') }}</option>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="inline-flex items-center rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-900">
                        {{ __('عرض') }}
                    </button>
                    <a href="{{ route('company-payments.index') }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        {{ __('إلغاء') }}
                    </a>
                </div>
            </form>

            <section class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="rounded-lg border border-amber-200 bg-amber-50 p-4 shadow-sm">
                    <div class="text-xs font-semibold text-amber-700">{{ __('غير مؤداة') }}</div>
                    <div class="mt-2 text-2xl font-bold text-amber-900">{{ number_format((float) $totalPending, 2) }} {{ __('د.م') }}</div>
                    <div class="mt-1 text-sm text-amber-700">{{ $pendingPolicies->count() }} {{ __('بوليصة') }}</div>
                </div>
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-4 shadow-sm">
                    <div class="text-xs font-semibold text-emerald-700">{{ __('مؤداة') }}</div>
                    <div class="mt-2 text-2xl font-bold text-emerald-900">{{ number_format((float) $totalPaid, 2) }} {{ __('د.م') }}</div>
                    <div class="mt-1 text-sm text-emerald-700">{{ $paidPolicies->count() }} {{ __('بوليصة') }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('الإجمالي') }}</div>
                    <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format((float) ($totalPending + $totalPaid), 2) }} {{ __('د.م') }}</div>
                    <div class="mt-1 text-sm text-slate-500">{{ $policies->count() }} {{ __('بوليصة') }}</div>
                </div>
            </section>

            <form action="{{ route('company-payments.store') }}" method="POST" id="paymentForm" class="space-y-4">
                @csrf
                <input type="hidden" name="insurance_company_id" id="insuranceCompanyId" value="{{ request('company_id') }}">

                <section id="paymentFields" class="hidden rounded-lg border border-sky-200 bg-sky-50 p-4 shadow-sm">
                    <h3 class="text-base font-semibold text-slate-800">{{ __('تسجيل أداء للشركة') }}</h3>

                    <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-5">
                        <div>
                            <label for="payment_date" class="block text-sm font-semibold text-slate-700">{{ __('تاريخ الدفع') }} *</label>
                            <input id="payment_date" type="date" name="payment_date" required value="{{ now()->format('Y-m-d') }}" class="mt-1 block w-full rounded-lg border-slate-300">
                        </div>
                        <div>
                            <label for="payment_method" class="block text-sm font-semibold text-slate-700">{{ __('طريقة الدفع') }} *</label>
                            <select id="payment_method" name="payment_method" required class="mt-1 block w-full rounded-lg border-slate-300">
                                <option value="bank_transfer">{{ __('تحويل بنكي') }}</option>
                                <option value="cash">{{ __('نقدي') }}</option>
                                <option value="check">{{ __('شيك') }}</option>
                            </select>
                        </div>
                        <div>
                            <label for="bank_reference" class="block text-sm font-semibold text-slate-700">{{ __('رقم العملية البنكية') }}</label>
                            <input id="bank_reference" type="text" name="bank_reference" placeholder="{{ __('مثال: TR-2026-05-001') }}" class="mt-1 block w-full rounded-lg border-slate-300">
                        </div>
                        <div>
                            <label for="notes" class="block text-sm font-semibold text-slate-700">{{ __('ملاحظات') }}</label>
                            <input id="notes" type="text" name="notes" class="mt-1 block w-full rounded-lg border-slate-300">
                        </div>
                        <div>
                            <label for="cash_box_id" class="block text-sm font-semibold text-slate-700">{{ __('الصندوق') }} *</label>
                            <select id="cash_box_id" name="cash_box_id" required class="mt-1 block w-full rounded-lg border-slate-300">
                                <option value="">{{ __('اختر الصندوق') }}</option>
                                @foreach($cashBoxes as $cashBox)
                                    <option value="{{ $cashBox->id }}">{{ $cashBox->name }} - {{ number_format((float) $cashBox->current_balance, 2) }} {{ __('د.م') }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mt-4 flex flex-col gap-3 border-t border-sky-200 pt-4 md:flex-row md:items-center md:justify-between">
                        <div class="text-sm font-semibold text-slate-700">
                            {{ __('إجمالي المستحق') }}:
                            <span id="totalSelected" class="text-lg font-bold text-sky-700">0.00</span>
                            {{ __('د.م') }}
                            <span class="text-slate-500">(<span id="countSelected">0</span> {{ __('بوليصة') }})</span>
                        </div>

                        <button type="submit" class="inline-flex items-center rounded-lg bg-emerald-600 px-5 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">
                            {{ __('تسجيل الأداء') }}
                        </button>
                    </div>
                </section>

                <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-3 py-3 text-center text-xs font-semibold text-slate-600">
                                        <input type="checkbox" id="selectAll" class="rounded border-slate-300 text-slate-700 focus:ring-slate-500">
                                    </th>
                                    <th class="px-3 py-3 text-right text-xs font-semibold text-slate-600">{{ __('رقم البوليصة') }}</th>
                                    <th class="px-3 py-3 text-right text-xs font-semibold text-slate-600">{{ __('العميل') }}</th>
                                    <th class="px-3 py-3 text-right text-xs font-semibold text-slate-600">{{ __('النوع') }}</th>
                                    <th class="px-3 py-3 text-right text-xs font-semibold text-slate-600">{{ __('الشركة') }}</th>
                                    <th class="px-3 py-3 text-right text-xs font-semibold text-slate-600">{{ __('الإجمالي') }}</th>
                                    <th class="px-3 py-3 text-right text-xs font-semibold text-slate-600">{{ __('العمولة') }}</th>
                                    <th class="px-3 py-3 text-right text-xs font-semibold text-slate-600">{{ __('المستحق للشركة') }}</th>
                                    <th class="px-3 py-3 text-right text-xs font-semibold text-slate-600">{{ __('الحالة') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @forelse($policies as $policy)
                                    @php
                                        $isPending = $policy->company_payment_status === 'pending';
                                        $commissionRate = (float) ($policy->insuranceType->commission_rate ?? 0);
                                        $commissionValue = (float) $policy->price * ($commissionRate / 100);
                                    @endphp
                                    <tr class="hover:bg-slate-50 {{ $isPending ? '' : 'bg-emerald-50/40' }}">
                                        <td class="px-3 py-3 text-center">
                                            @if($isPending)
                                                <input
                                                    type="checkbox"
                                                    name="policy_ids[]"
                                                    value="{{ $policy->id }}"
                                                    class="policy-checkbox rounded border-slate-300 text-sky-600 focus:ring-sky-500"
                                                    data-amount="{{ (float) $policy->company_due }}"
                                                    data-company-id="{{ $policy->insurance_company_id }}"
                                                >
                                            @else
                                                <span class="rounded-full bg-emerald-100 px-2 py-1 text-xs font-semibold text-emerald-800">{{ __('مؤداة') }}</span>
                                            @endif
                                        </td>
                                        <td class="px-3 py-3 text-sm font-semibold text-slate-900">{{ $policy->policy_number }}</td>
                                        <td class="px-3 py-3 text-sm text-slate-700">{{ $policy->client->full_name ?? '-' }}</td>
                                        <td class="px-3 py-3 text-sm text-slate-700">{{ $policy->insuranceType->name ?? '-' }}</td>
                                        <td class="px-3 py-3 text-sm text-slate-700">{{ $policy->insuranceCompany->name ?? '-' }}</td>
                                        <td class="px-3 py-3 text-sm text-slate-700">{{ number_format((float) $policy->total_amount, 2) }}</td>
                                        <td class="px-3 py-3 text-sm text-violet-700">{{ number_format($commissionValue, 2) }} ({{ rtrim(rtrim(number_format($commissionRate, 2), '0'), '.') }}%)</td>
                                        <td class="px-3 py-3 text-sm font-semibold text-sky-700">{{ number_format((float) $policy->company_due, 2) }}</td>
                                        <td class="px-3 py-3 text-sm">
                                            @if($isPending)
                                                <span class="rounded-full bg-amber-100 px-2 py-1 text-xs font-semibold text-amber-800">{{ __('غير مؤداة') }}</span>
                                            @else
                                                <span class="rounded-full bg-emerald-100 px-2 py-1 text-xs font-semibold text-emerald-800">{{ __('مؤداة') }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="px-4 py-10 text-center text-sm text-slate-500">
                                            {{ __('لا توجد بواليص في هذا الشهر') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const checkboxes = Array.from(document.querySelectorAll('.policy-checkbox'));
            const selectAll = document.getElementById('selectAll');
            const paymentFields = document.getElementById('paymentFields');
            const totalSelected = document.getElementById('totalSelected');
            const countSelected = document.getElementById('countSelected');
            const form = document.getElementById('paymentForm');
            const companyIdField = document.getElementById('insuranceCompanyId');

            const noSelectionMessage = @json(__('يجب تحديد بوليصة واحدة على الأقل!'));
            const noCompanyMessage = @json(__('لم يتم تحديد شركة التأمين! حدد بوليصة واحدة على الأقل.'));
            const mixedCompanyMessage = @json(__('يجب أن تكون جميع البوالص المحددة لنفس شركة التأمين.'));

            function updateTotals(showMixedAlert = false) {
                let total = 0;
                let count = 0;
                let selectedCompanyId = null;
                let mixedDetected = false;

                checkboxes.forEach((checkbox) => {
                    if (!checkbox.checked) {
                        return;
                    }

                    if (selectedCompanyId === null) {
                        selectedCompanyId = checkbox.dataset.companyId;
                    } else if (checkbox.dataset.companyId !== selectedCompanyId) {
                        checkbox.checked = false;
                        mixedDetected = true;
                        return;
                    }

                    total += Number.parseFloat(checkbox.dataset.amount || '0');
                    count++;
                });

                if (showMixedAlert && mixedDetected) {
                    alert(mixedCompanyMessage);
                }

                totalSelected.textContent = total.toFixed(2);
                countSelected.textContent = String(count);

                if (selectedCompanyId) {
                    companyIdField.value = selectedCompanyId;
                } else {
                    companyIdField.value = '';
                }

                if (count > 0) {
                    paymentFields.classList.remove('hidden');
                } else {
                    paymentFields.classList.add('hidden');
                }
            }

            checkboxes.forEach((checkbox) => {
                checkbox.addEventListener('change', function () {
                    updateTotals(true);
                });
            });

            if (selectAll) {
                selectAll.addEventListener('change', function () {
                    checkboxes.forEach((checkbox) => {
                        checkbox.checked = selectAll.checked;
                    });
                    updateTotals(true);
                });
            }

            form.addEventListener('submit', function (event) {
                const selected = checkboxes.filter((checkbox) => checkbox.checked);
                if (selected.length === 0) {
                    event.preventDefault();
                    alert(noSelectionMessage);
                    return;
                }

                if (!companyIdField.value) {
                    event.preventDefault();
                    alert(noCompanyMessage);
                    return;
                }
            });

            updateTotals(false);
        });
    </script>
</x-app-layout>
