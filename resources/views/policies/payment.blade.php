<x-app-layout>
    <div class="py-6">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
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

            <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-800">{{ __('سداد دفعات البوليصة') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('يمكن تسجيل دفعة واحدة أو عدة دفعات/شيكات في نفس العملية') }}</p>

                <div class="mt-5 grid grid-cols-1 gap-3 md:grid-cols-4">
                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-3">
                        <div class="text-xs font-semibold text-slate-500">{{ __('البوليصة') }}</div>
                        <div class="mt-1 font-semibold text-slate-800">{{ $policy->policy_number }}</div>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-3">
                        <div class="text-xs font-semibold text-slate-500">{{ __('العميل') }}</div>
                        <div class="mt-1 font-semibold text-slate-800">{{ $policy->client->full_name ?? '-' }}</div>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-3">
                        <div class="text-xs font-semibold text-slate-500">{{ __('المدفوع') }}</div>
                        <div class="mt-1 font-semibold text-emerald-700">{{ number_format((float) $policy->amount_paid, 2) }} {{ __('د.م') }}</div>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-3">
                        <div class="text-xs font-semibold text-slate-500">{{ __('المتبقي') }}</div>
                        <div class="mt-1 font-semibold text-rose-700">{{ number_format((float) $policy->amount_remaining, 2) }} {{ __('د.م') }}</div>
                    </div>
                </div>
            </div>

            <form action="{{ route('policies.payment.store', $policy) }}" method="POST" id="multiPaymentForm" class="space-y-4">
                @csrf

                <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-4 py-3">
                        <h3 class="text-sm font-semibold text-slate-800">{{ __('تفاصيل الدفعات') }}</h3>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-3 py-2 text-right text-xs font-semibold text-slate-600">{{ __('المبلغ') }}</th>
                                    <th class="px-3 py-2 text-right text-xs font-semibold text-slate-600">{{ __('التاريخ') }}</th>
                                    <th class="px-3 py-2 text-right text-xs font-semibold text-slate-600">{{ __('الطريقة') }}</th>
                                    <th class="px-3 py-2 text-right text-xs font-semibold text-slate-600">{{ __('الحساب') }}</th>
                                    <th class="px-3 py-2 text-right text-xs font-semibold text-slate-600">{{ __('مرجع/شيك') }}</th>
                                    <th class="px-3 py-2 text-right text-xs font-semibold text-slate-600">{{ __('بنك الشيك') }}</th>
                                    <th class="px-3 py-2 text-right text-xs font-semibold text-slate-600">{{ __('استحقاق الشيك') }}</th>
                                    <th class="px-3 py-2 text-center text-xs font-semibold text-slate-600">{{ __('إزالة') }}</th>
                                </tr>
                            </thead>
                            <tbody id="paymentRows" class="divide-y divide-slate-100 bg-white"></tbody>
                        </table>
                    </div>

                    <div class="flex items-center justify-between border-t border-slate-200 px-4 py-3">
                        <button type="button" id="addPaymentRow" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                            {{ __('إضافة سطر دفع') }}
                        </button>
                        <div class="text-sm font-semibold text-slate-700">
                            {{ __('إجمالي الدفعات') }}:
                            <span id="totalPayments" class="text-sky-700">0.00</span>
                            {{ __('د.م') }}
                        </div>
                    </div>
                </section>

                <div>
                    <label class="block text-sm font-semibold text-slate-700">{{ __('ملاحظة عامة') }}</label>
                    <textarea name="notes" rows="2" class="mt-1 block w-full rounded-lg border-slate-300"></textarea>
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('policies.show', $policy) }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        {{ __('إلغاء') }}
                    </a>
                    <button type="submit" class="inline-flex items-center rounded-lg bg-sky-600 px-5 py-2 text-sm font-semibold text-white hover:bg-sky-700">
                        {{ __('تسجيل الدفعات') }}
                    </button>
                </div>
            </form>

            <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-4 py-3">
                    <h3 class="text-sm font-semibold text-slate-800">{{ __('الدفعات السابقة') }}</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-3 py-2 text-right text-xs font-semibold text-slate-600">#</th>
                                <th class="px-3 py-2 text-right text-xs font-semibold text-slate-600">{{ __('التاريخ') }}</th>
                                <th class="px-3 py-2 text-right text-xs font-semibold text-slate-600">{{ __('المبلغ') }}</th>
                                <th class="px-3 py-2 text-right text-xs font-semibold text-slate-600">{{ __('الطريقة') }}</th>
                                <th class="px-3 py-2 text-right text-xs font-semibold text-slate-600">{{ __('الحساب') }}</th>
                                <th class="px-3 py-2 text-right text-xs font-semibold text-slate-600">{{ __('مرجع') }}</th>
                                <th class="px-3 py-2 text-right text-xs font-semibold text-slate-600">{{ __('حالة الشيك') }}</th>
                                <th class="px-3 py-2 text-right text-xs font-semibold text-slate-600">{{ __('المسجل') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse($payments as $pay)
                                <tr>
                                    <td class="px-3 py-2 text-slate-500">{{ $loop->iteration }}</td>
                                    <td class="px-3 py-2 text-slate-700">{{ optional($pay->payment_date)->format('Y-m-d') }}</td>
                                    <td class="px-3 py-2 font-semibold text-emerald-700">{{ number_format((float) $pay->amount, 2) }} {{ __('د.م') }}</td>
                                    <td class="px-3 py-2 text-slate-700">{{ $pay->payment_method_label }}</td>
                                    <td class="px-3 py-2 text-slate-700">{{ $pay->cashBox->name ?? '-' }}</td>
                                    <td class="px-3 py-2 text-slate-600">{{ $pay->bank_reference ?? $pay->check_number ?? '-' }}</td>
                                    <td class="px-3 py-2 text-slate-600">{{ $pay->check_status_label }}</td>
                                    <td class="px-3 py-2 text-slate-500">{{ $pay->creator->full_name ?? $pay->creator->name ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-8 text-center text-sm text-slate-500">{{ __('لا توجد دفعات سابقة') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    <template id="paymentRowTemplate">
        <tr>
            <td class="px-3 py-2">
                <input type="number" step="0.01" min="0.01" name="payments[__INDEX__][amount]" class="w-32 rounded-lg border-slate-300 text-sm amount-input" required>
            </td>
            <td class="px-3 py-2">
                <input type="date" name="payments[__INDEX__][payment_date]" value="{{ now()->format('Y-m-d') }}" class="rounded-lg border-slate-300 text-sm" required>
            </td>
            <td class="px-3 py-2">
                <select name="payments[__INDEX__][payment_method]" class="rounded-lg border-slate-300 text-sm payment-method-select" required>
                    <option value="cash">{{ __('نقدي') }}</option>
                    <option value="bank_transfer">{{ __('تحويل بنكي') }}</option>
                    <option value="check">{{ __('شيك') }}</option>
                </select>
            </td>
            <td class="px-3 py-2">
                <select name="payments[__INDEX__][cash_box_id]" class="rounded-lg border-slate-300 text-sm" required>
                    <option value="">{{ __('اختر الحساب') }}</option>
                    @foreach($cashBoxes as $cashBox)
                        <option value="{{ $cashBox->id }}">{{ $cashBox->name }}</option>
                    @endforeach
                </select>
            </td>
            <td class="px-3 py-2">
                <input type="text" name="payments[__INDEX__][check_number]" class="w-36 rounded-lg border-slate-300 text-sm check-only-field hidden" placeholder="{{ __('رقم الشيك') }}">
                <input type="text" name="payments[__INDEX__][bank_reference]" class="w-36 rounded-lg border-slate-300 text-sm transfer-only-field hidden" placeholder="{{ __('مرجع التحويل') }}">
            </td>
            <td class="px-3 py-2">
                <input type="text" name="payments[__INDEX__][check_bank_name]" class="w-32 rounded-lg border-slate-300 text-sm check-only-field hidden" placeholder="{{ __('اسم بنك الشيك') }}">
            </td>
            <td class="px-3 py-2">
                <input type="date" name="payments[__INDEX__][check_due_date]" class="rounded-lg border-slate-300 text-sm check-only-field hidden">
            </td>
            <td class="px-3 py-2 text-center">
                <button type="button" class="remove-row rounded-lg border border-rose-300 bg-rose-50 px-2 py-1 text-xs font-semibold text-rose-700 hover:bg-rose-100">{{ __('حذف') }}</button>
            </td>
        </tr>
    </template>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const rowsWrap = document.getElementById('paymentRows');
            const addButton = document.getElementById('addPaymentRow');
            const template = document.getElementById('paymentRowTemplate').innerHTML;
            const totalElement = document.getElementById('totalPayments');
            let idx = 0;

            const remaining = Number.parseFloat(@json((float) $policy->amount_remaining));
            const overMessage = @json(__('إجمالي الدفعات أكبر من المبلغ المتبقي.'));

            function refreshTotal() {
                let total = 0;
                rowsWrap.querySelectorAll('.amount-input').forEach((input) => {
                    total += Number.parseFloat(input.value || '0');
                });
                totalElement.textContent = total.toFixed(2);
                totalElement.classList.toggle('text-rose-700', total > remaining);
                totalElement.classList.toggle('text-sky-700', total <= remaining);
            }

            function toggleFields(row, method) {
                const checkFields = row.querySelectorAll('.check-only-field');
                const transferFields = row.querySelectorAll('.transfer-only-field');

                checkFields.forEach((el) => {
                    const enabled = method === 'check';
                    el.classList.toggle('hidden', !enabled);
                    el.required = enabled;
                    if (!enabled) {
                        el.value = '';
                    }
                });

                transferFields.forEach((el) => {
                    const enabled = method === 'bank_transfer';
                    el.classList.toggle('hidden', !enabled);
                    el.required = false;
                    if (!enabled) {
                        el.value = '';
                    }
                });
            }

            function addRow() {
                const html = template.replaceAll('__INDEX__', String(idx++));
                const temp = document.createElement('tbody');
                temp.innerHTML = html.trim();
                const row = temp.firstElementChild;
                rowsWrap.appendChild(row);

                const methodSelect = row.querySelector('.payment-method-select');
                toggleFields(row, methodSelect.value);

                methodSelect.addEventListener('change', function () {
                    toggleFields(row, methodSelect.value);
                });

                row.querySelectorAll('.amount-input').forEach((input) => {
                    input.addEventListener('input', refreshTotal);
                });

                row.querySelector('.remove-row').addEventListener('click', function () {
                    row.remove();
                    refreshTotal();
                });

                refreshTotal();
            }

            document.getElementById('multiPaymentForm').addEventListener('submit', function (event) {
                refreshTotal();
                const total = Number.parseFloat(totalElement.textContent || '0');
                if (total <= 0) {
                    event.preventDefault();
                    return;
                }
                if (total > remaining) {
                    event.preventDefault();
                    alert(overMessage);
                }
            });

            addButton.addEventListener('click', addRow);
            addRow();
        });
    </script>
</x-app-layout>
