<x-app-layout>
    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">✏️ {{ __('تعديل المطالبة') }}</h2>
            </div>

            <form action="{{ route('claims.update', $claim) }}" method="POST" class="bg-white rounded-lg shadow-lg p-6 space-y-6">
                @csrf
                @method('PUT')

                <!-- معلومات البوليصة (قراءة فقط) -->
                <div class="bg-gray-100 border border-gray-200 rounded-lg p-4 mb-4">
                    <h3 class="text-gray-800 font-bold mb-2">📋 البوليصة المرتبطة</h3>
                    <p class="text-sm text-gray-600">
                        رقم البوليصة: <span class="font-bold">{{ $claim->policy->policy_number ?? '-' }}</span> |
                        العميل: <span class="font-bold">{{ $claim->policy->client->full_name ?? '-' }}</span> |
                        اللوحة: <span class="font-bold">{{ $claim->policy->vehicle_plate ?? '-' }}</span>
                    </p>
                </div>

                <!-- نوع المطالبة -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">نوع المطالبة *</label>
                    <select name="claim_type_id" required class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                        <option value="">اختر نوع المطالبة</option>
                        @foreach($claimTypes as $type)
                        <option value="{{ $type->id }}" {{ old('claim_type_id', $claim->claim_type_id)==$type->id?'selected':'' }}>
                            {{ $type->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- رقم إبلاغ المطالبة -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">رقم إبلاغ المطالبة *</label>
                        <input type="text" name="claim_number" required
                               value="{{ old('claim_number', $claim->claim_number) }}"
                               class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                    </div>

                    <!-- تاريخ الحادث -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">تاريخ الحادث *</label>
                        <input type="date" name="incident_date" required
                               value="{{ old('incident_date', $claim->incident_date ? $claim->incident_date->format('Y-m-d') : '') }}"
                               class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                    </div>

                    <!-- ✅ تاريخ الإبلاغ (report_date) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">تاريخ الإبلاغ *</label>
                        <input type="date" name="report_date" required
                               value="{{ old('report_date', $claim->report_date ? $claim->report_date->format('Y-m-d') : '') }}"
                               class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                    </div>

                    <!-- ✅ مبلغ التعويض (amount_settled) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">مبلغ التعويض الممنوح من شركة التأمين</label>
                        <input type="number" name="amount_settled" step="0.01" min="0"
                               value="{{ old('amount_settled', $claim->amount_settled) }}"
                               class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                    </div>

                    <!-- ✅ تاريخ التسوية (settlement_date) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">تاريخ التسوية</label>
                        <input type="date" name="settlement_date"
                               value="{{ old('settlement_date', $claim->settlement_date ? $claim->settlement_date->format('Y-m-d') : '') }}"
                               class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                    </div>

                    <!-- ✅ طريقة التسوية (settlement_payment_method) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">طريقة التسوية</label>
                        <select name="settlement_payment_method" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                            <option value="">اختر</option>
                            <option value="cash" {{ old('settlement_payment_method', $claim->settlement_payment_method)=='cash'?'selected':'' }}>💵 نقدي</option>
                            <option value="bank_transfer" {{ old('settlement_payment_method', $claim->settlement_payment_method)=='bank_transfer'?'selected':'' }}>🏦 تحويل بنكي</option>
                            <option value="check" {{ old('settlement_payment_method', $claim->settlement_payment_method)=='check'?'selected':'' }}>📝 شيك</option>
                        </select>
                    </div>
                </div>

                <!-- الحالة -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">حالة المطالبة *</label>
                    <select name="status" required class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                        <option value="reported" {{ old('status', $claim->status)=='reported'?'selected':'' }}>📢 مُبلغة</option>
                        <option value="under_review" {{ old('status', $claim->status)=='under_review'?'selected':'' }}>🔍 قيد المراجعة</option>
                        <option value="approved" {{ old('status', $claim->status)=='approved'?'selected':'' }}>✅ مقبولة</option>
                        <option value="rejected" {{ old('status', $claim->status)=='rejected'?'selected':'' }}>❌ مرفوضة</option>
                        <option value="settled" {{ old('status', $claim->status)=='settled'?'selected':'' }}>💰 مُحسومة</option>
                    </select>
                </div>

                <!-- وصف الحادث -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">وصف الحادث / التفاصيل</label>
                    <textarea name="description" rows="3"
                              class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">{{ old('description', $claim->description) }}</textarea>
                </div>

                <!-- ملاحظات -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">ملاحظات إضافية</label>
                    <textarea name="notes" rows="2"
                              class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">{{ old('notes', $claim->notes) }}</textarea>
                </div>

                <!-- الأزرار -->
                <div class="flex justify-end gap-4 pt-4 border-t">
                    <a href="{{ route('claims.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg">
                        إلغاء
                    </a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-8 rounded-lg shadow-lg">
                        💾 تحديث المطالبة
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
