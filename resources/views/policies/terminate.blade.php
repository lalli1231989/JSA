<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                <div class="bg-gray-700 px-6 py-4">
                    <h2 class="text-xl font-bold text-white flex items-center gap-2">⛔ فسخ البوليصة</h2>
                    <p class="text-gray-300 text-sm">فسخ العقد ضمن 15 يوم من بداية العقد - استرجاع كامل بدون رسوم</p>
                </div>

                <div class="p-6 space-y-6">
                    <!-- معلومات البوليصة -->
                    <div class="bg-gray-50 rounded-lg p-4 border">
                        <h3 class="font-bold text-gray-800 mb-3">معلومات البوليصة</h3>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div><span class="text-gray-500">العميل:</span> <span class="font-bold">{{ $policy->client->full_name ?? '-' }}</span></div>
                            <div><span class="text-gray-500">رقم البوليصة:</span> <span class="font-bold">{{ $policy->policy_number }}</span></div>
                            <div><span class="text-gray-500">اللوحة:</span> <span class="font-bold">{{ $policy->vehicle_plate ?? '-' }}</span></div>
                            <div><span class="text-gray-500">الإجمالي:</span> <span class="font-bold">{{ number_format($policy->total_amount, 2) }} د.م</span></div>
                            <div><span class="text-gray-500">بداية العقد:</span> <span class="font-bold">{{ $policy->start_date }}</span></div>
                            <div><span class="text-gray-500">اليوم:</span> <span class="font-bold">{{ $daysSinceStart }} يوم من البداية</span></div>
                        </div>
                    </div>

                    <!-- نموذج الفسخ -->
                    <form action="{{ route('policies.terminate.store', $policy) }}" method="POST">
                        @csrf

                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                            <label class="block text-sm font-bold text-green-800 mb-2">المبلغ المسترجع (د.م) *</label>
                            <input type="number" name="refund_amount" step="0.01" min="0" max="{{ $policy->amount_paid }}"
                                   value="{{ $policy->amount_paid }}" required
                                   class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 text-lg font-bold">
                            <p class="text-green-600 text-xs mt-1">💡 الحد الأقصى: {{ number_format($policy->amount_paid, 2) }} د.م (ما دفعه العميل فقط)</p>
                            @error('refund_amount')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700">تاريخ الفسخ *</label>
                            <input type="date" name="refund_date" value="{{ now()->format('Y-m-d') }}" required
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                        </div>

                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700">حساب الاسترجاع *</label>
                            <select name="cash_box_id" required class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                                @foreach($cashBoxes as $box)
                                    <option value="{{ $box->id }}">{{ $box->name }} - {{ $box->type_label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700">السبب</label>
                            <textarea name="reason" rows="3"
                                      class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm"></textarea>
                        </div>

                        <div class="mt-4 bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                            <p class="text-yellow-800 text-sm font-bold">⚠️ تنبيه:</p>
                            <ul class="text-yellow-700 text-xs list-disc list-inside mt-1">
                                <li>فسخ العقد ضمن الأجل القانوني (15 يوماً)</li>
                                <li>استرجاع المبلغ المدفوع دون أي نقصان</li>
                                <li>تسجيل في نظام المحاسبة وسجل الإنتاج</li>
                            </ul>
                        </div>

                        <div class="flex justify-end gap-4 pt-4 border-t mt-6">
                            <a href="{{ route('policies.show', $policy) }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg">إلغاء</a>
                            <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white font-bold py-2 px-8 rounded-lg shadow-lg">⛔ تأكيد الفسخ</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
