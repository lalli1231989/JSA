<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                <div class="bg-orange-600 px-6 py-4">
                    <h2 class="text-xl font-bold text-white">📝 تغيير بوليصة (Remplacement)</h2>
                    <p class="text-sm text-white/80">بعد 24 ساعة من الانتهاء - رقم بوليصة جديد مطلوب</p>
                </div>

                <div class="p-6">
                    <div class="bg-gray-50 rounded-lg p-4 mb-6 space-y-2 text-sm">
                        <div class="grid grid-cols-2 gap-4">
                            <div><span class="text-gray-500">البوليصة القديمة:</span> <span class="font-mono text-red-600">{{ $policy->policy_number }}</span></div>
                            <div><span class="text-gray-500">العميل:</span> <span class="font-bold">{{ $policy->client->full_name ?? '-' }}</span></div>
                            <div><span class="text-gray-500">اللوحة:</span> <span class="font-mono">{{ $policy->vehicle_plate ?? '-' }}</span></div>
                            <div><span class="text-gray-500">النوع:</span> {{ $policy->insuranceType->name ?? '-' }}</div>
                            <div><span class="text-gray-500">الشركة:</span> {{ $policy->insuranceCompany->name ?? '-' }}</div>
                        </div>
                    </div>

                    <form action="{{ route('policies.change.store', $policy) }}" method="POST" class="space-y-4">
                        @csrf

                        <div class="bg-yellow-50 border border-yellow-300 rounded-lg p-4">
                            <label class="block text-sm font-medium text-gray-700">رقم البوليصة الجديد *</label>
                            <input type="text" name="policy_number" required
                                   class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-orange-500">
                            <p class="text-xs text-gray-500 mt-1">يجب أن يكون فريداً (ما عدا Flotte)</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">السعر (د.م) *</label>
                                <input type="number" name="price" step="0.01" min="0" required
                                       class="mt-1 block w-full border-gray-300 rounded-lg">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">نوع الدفع *</label>
                                <select name="payment_type" required class="mt-1 block w-full border-gray-300 rounded-lg">
                                    <option value="full">كامل</option>
                                    <option value="installment_2x">دفعتين (+17)</option>
                                    <option value="installment_3x">3 دفعات (+34)</option>
                                    <option value="installment_4x">4 دفعات (+51)</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">حالة الدفع *</label>
                                <select name="payment_status" required class="mt-1 block w-full border-gray-300 rounded-lg">
                                    <option value="paid">مدفوع كامل</option>
                                    <option value="partial">جزئي</option>
                                    <option value="debt">دين</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">المبلغ المدفوع</label>
                                <input type="number" name="amount_paid" step="0.01" min="0" value="0"
                                       class="mt-1 block w-full border-gray-300 rounded-lg">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">حساب الاستلام</label>
                                <select name="cash_box_id" class="mt-1 block w-full border-gray-300 rounded-lg">
                                    <option value="">الصندوق النقدي الافتراضي</option>
                                    @foreach($cashBoxes as $box)
                                        <option value="{{ $box->id }}">{{ $box->name }} - {{ $box->type_label }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">تاريخ البداية *</label>
                                <input type="date" name="start_date" required value="{{ now()->format('Y-m-d') }}"
                                       class="mt-1 block w-full border-gray-300 rounded-lg">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">تاريخ الانتهاء *</label>
                                <input type="date" name="end_date" required value="{{ now()->addYear()->format('Y-m-d') }}"
                                       class="mt-1 block w-full border-gray-300 rounded-lg">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">ملاحظات</label>
                            <textarea name="notes" rows="2" class="mt-1 block w-full border-gray-300 rounded-lg"></textarea>
                        </div>

                        <div class="flex justify-end gap-4 pt-4 border-t">
                            <a href="{{ route('policies.show', $policy) }}" class="bg-gray-500 text-white py-2 px-6 rounded-lg">إلغاء</a>
                            <button type="submit" class="bg-orange-600 hover:bg-orange-700 text-white font-bold py-2 px-8 rounded-lg shadow-lg">
                                ✅ إنشاء البوليصة الجديدة
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
