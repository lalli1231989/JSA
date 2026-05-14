<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                <div class="bg-purple-600 px-6 py-4">
                    <h2 class="text-xl font-bold text-white">🚗 تبديل العربة (Changement véhicule)</h2>
                </div>

                <div class="p-6">
                    <div class="bg-gray-50 rounded-lg p-4 mb-6 space-y-2 text-sm">
                        <div class="grid grid-cols-2 gap-4">
                            <div><span class="text-gray-500">رقم البوليصة:</span> <span class="font-mono font-bold">{{ $policy->policy_number }}</span></div>
                            <div><span class="text-gray-500">العميل:</span> <span class="font-bold">{{ $policy->client->full_name ?? '-' }}</span></div>
                            <div><span class="text-gray-500">النوع:</span> {{ $policy->insuranceType->name ?? '-' }}</div>
                            <div><span class="text-gray-500">الشركة:</span> {{ $policy->insuranceCompany->name ?? '-' }}</div>
                            <div><span class="text-gray-500">السعر:</span> {{ number_format($policy->price, 2) }} د.م</div>
                            <div><span class="text-gray-500">الإجمالي الحالي:</span> {{ number_format($policy->total_amount, 2) }} د.م</div>
                            <div><span class="text-gray-500">بداية السريان:</span> {{ $policy->start_date->format('Y-m-d') }}</div>
                            <div><span class="text-gray-500">انتهاء السريان:</span> {{ $policy->end_date->format('Y-m-d') }}</div>
                        </div>
                    </div>

                    <div class="bg-purple-50 border border-purple-300 rounded-lg p-4 mb-6">
                        <p class="text-sm text-purple-800">⚠️ سيتم إضافة رسوم الشهادة: <span class="font-bold">17 درهم</span></p>
                        <p class="text-sm text-purple-700">الإجمالي الجديد: {{ number_format($policy->total_amount + 17, 2) }} د.م</p>
                    </div>

                    <form action="{{ route('policies.change-vehicle.store', $policy) }}" method="POST" class="space-y-4">
                        @csrf

                        <div class="bg-yellow-50 border border-yellow-300 rounded-lg p-4">
                            <label class="block text-sm font-medium text-gray-700">رقم لوحة العربة الجديدة *</label>
                            <input type="text" name="vehicle_plate" required
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-purple-500 focus:ring-purple-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">ملاحظات</label>
                            <textarea name="notes" rows="2" class="mt-1 block w-full border-gray-300 rounded-lg"></textarea>
                        </div>

                        <div class="flex justify-end gap-4 pt-4 border-t">
                            <a href="{{ route('policies.show', $policy) }}" class="bg-gray-500 text-white py-2 px-6 rounded-lg">إلغاء</a>
                            <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-8 rounded-lg shadow-lg">
                                ✅ تنفيذ التبديل (+17 د.م)
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
