<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                <div class="bg-red-600 px-6 py-4">
                    <h2 class="text-xl font-bold text-white">❌ إلغاء البوليصة</h2>
                </div>

                <div class="p-6">
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                        <h3 class="font-bold text-red-800 mb-2">معلومات البوليصة</h3>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div><span class="text-gray-600">العميل:</span> <span class="font-bold">{{ $policy->client->full_name ?? '-' }}</span></div>
                            <div><span class="text-gray-600">رقم البوليصة:</span> <span class="font-mono">{{ $policy->policy_number }}</span></div>
                            <div><span class="text-gray-600">اللوحة:</span> {{ $policy->vehicle_plate ?? '-' }}</div>
                            <div><span class="text-gray-600">الإجمالي:</span> <span class="font-bold">{{ number_format($policy->total_amount, 2) }} د.م</span></div>
                            <div><span class="text-gray-600">المدفوع:</span> {{ number_format($policy->amount_paid, 2) }} د.م</div>
                            <div><span class="text-gray-600">المتبقي:</span> {{ number_format($policy->amount_remaining, 2) }} د.م</div>
                            <div><span class="text-gray-600">بداية:</span> {{ $policy->start_date->format('Y-m-d') }}</div>
                            <div><span class="text-gray-600">انتهاء:</span> {{ $policy->end_date->format('Y-m-d') }}</div>
                        </div>
                    </div>

                    <form action="{{ route('policies.cancel.store', $policy) }}" method="POST" class="space-y-4">
                        @csrf

                        <div class="bg-yellow-50 border border-yellow-300 rounded-lg p-4">
                            <label class="block text-sm font-medium text-gray-700">المبلغ المسترجع للعميل (د.م) *</label>
                            <input type="number" name="refund_amount" step="0.01" min="0" max="{{ $policy->amount_paid }}" required
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500">
                            <p class="text-xs text-gray-500 mt-1">لا يمكن استرجاع أكثر مما دفعه العميل: {{ number_format($policy->amount_paid, 2) }} د.م</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">تاريخ الإلغاء *</label>
                            <input type="date" name="refund_date" required value="{{ now()->format('Y-m-d') }}"
                                   class="mt-1 block w-full border-gray-300 rounded-lg">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">حساب الاسترجاع *</label>
                            <select name="cash_box_id" required class="mt-1 block w-full border-gray-300 rounded-lg">
                                @foreach($cashBoxes as $box)
                                    <option value="{{ $box->id }}">{{ $box->name }} - {{ $box->type_label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">السبب</label>
                            <textarea name="reason" rows="2" class="mt-1 block w-full border-gray-300 rounded-lg"></textarea>
                        </div>

                        <div class="bg-gray-100 rounded-lg p-4">
                            <p class="text-sm text-gray-700">⚠️ سيتم:</p>
                            <ul class="text-sm text-gray-600 list-disc list-inside mt-1">
                                <li>تغيير حالة البوليصة إلى "ملغاة"</li>
                                <li>تسجيل المبلغ المسترجع في نظام المحاسبة</li>
                                <li>تسجيل العملية في سجل الإنتاج</li>
                            </ul>
                        </div>

                        <div class="flex justify-end gap-4 pt-4 border-t">
                            <a href="{{ route('policies.show', $policy) }}" class="bg-gray-500 text-white py-2 px-6 rounded-lg">إلغاء</a>
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-8 rounded-lg shadow-lg">
                                ⚠️ تأكيد الإلغاء
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
