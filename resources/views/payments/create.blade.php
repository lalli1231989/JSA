<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                <div class="bg-amber-500 px-6 py-4">
                    <h2 class="text-xl font-bold text-white">تسجيل دفعة جديدة</h2>
                </div>

                <form action="{{ route('payments.store') }}" method="POST" class="p-6 space-y-6">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700">البوليصة *</label>
                        <select name="policy_id" required class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-amber-500 focus:ring-amber-500">
                            @if($preselectedPolicy)
                                <option value="{{ $preselectedPolicy->id }}" selected>
                                    {{ $preselectedPolicy->policy_number }} - {{ $preselectedPolicy->client->full_name ?? 'بدون عميل' }}
                                    (متبقي: {{ number_format($preselectedPolicy->amount_remaining, 2) }} د.م)
                                </option>
                            @else
                                <option value="">اختر البوليصة</option>
                                @foreach($policies as $pol)
                                    <option value="{{ $pol->id }}">
                                        {{ $pol->policy_number }} - {{ $pol->client->full_name ?? 'بدون عميل' }}
                                        (متبقي: {{ number_format($pol->amount_remaining, 2) }} د.م)
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">مبلغ الدفعة (د.م) *</label>
                            <input type="number" name="amount" step="0.01" min="0.01" required
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-amber-500 focus:ring-amber-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">تاريخ الدفع *</label>
                            <input type="date" name="payment_date" required value="{{ now()->format('Y-m-d') }}"
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-amber-500 focus:ring-amber-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">طريقة الدفع *</label>
                            <select name="payment_method" id="payment_method" required
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-amber-500 focus:ring-amber-500">
                                <option value="cash">نقدي</option>
                                <option value="bank_transfer">تحويل بنكي</option>
                                <option value="check">شيك</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">الصندوق *</label>
                            <select name="cash_box_id" required
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-amber-500 focus:ring-amber-500">
                                <option value="">اختر الصندوق</option>
                                @foreach($cashBoxes as $cashBox)
                                    <option value="{{ $cashBox->id }}">{{ $cashBox->name }} - {{ number_format($cashBox->current_balance, 2) }} د.م</option>
                                @endforeach
                            </select>
                        </div>

                        <div id="bankReferenceWrap" class="md:col-span-2 hidden">
                            <label class="block text-sm font-medium text-gray-700">مرجع التحويل البنكي</label>
                            <input type="text" name="bank_reference"
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-amber-500 focus:ring-amber-500">
                        </div>

                        <div id="checkFieldsWrap" class="md:col-span-2 hidden grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">رقم الشيك</label>
                                <input type="text" id="check_number" name="check_number"
                                       class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-amber-500 focus:ring-amber-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">اسم بنك الشيك</label>
                                <input type="text" id="check_bank_name" name="check_bank_name"
                                       class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-amber-500 focus:ring-amber-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">تاريخ الاستحقاق</label>
                                <input type="date" id="check_due_date" name="check_due_date"
                                       class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-amber-500 focus:ring-amber-500">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">ملاحظات</label>
                        <textarea name="notes" rows="2"
                                  class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-amber-500 focus:ring-amber-500"></textarea>
                    </div>

                    <div class="flex justify-end gap-4 pt-4 border-t">
                        <a href="{{ route('payments.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg">
                            إلغاء
                        </a>
                        <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-2 px-8 rounded-lg shadow-lg">
                            حفظ الدفعة
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const paymentMethod = document.getElementById('payment_method');
            const bankReferenceWrap = document.getElementById('bankReferenceWrap');
            const checkFieldsWrap = document.getElementById('checkFieldsWrap');
            const checkNumber = document.getElementById('check_number');
            const checkBank = document.getElementById('check_bank_name');
            const checkDue = document.getElementById('check_due_date');

            function refreshFields() {
                const method = paymentMethod.value;
                const isCheck = method === 'check';
                const isTransfer = method === 'bank_transfer';

                checkFieldsWrap.classList.toggle('hidden', !isCheck);
                bankReferenceWrap.classList.toggle('hidden', !isTransfer);

                checkNumber.required = isCheck;
                checkBank.required = isCheck;
                checkDue.required = isCheck;
            }

            paymentMethod.addEventListener('change', refreshFields);
            refreshFields();
        });
    </script>
</x-app-layout>
