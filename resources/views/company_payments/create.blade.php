<x-app-layout>
    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                <div class="bg-blue-600 px-6 py-4">
                    <h2 class="text-xl font-bold text-white">➕ تسجيل دفعة لشركة تأمين</h2>
                </div>

                <form action="{{ route('company-payments.store') }}" method="POST" class="p-6 space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- الشركة -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">شركة التأمين *</label>
                            <select name="insurance_company_id" required class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                                <option value="">اختر الشركة</option>
                                @foreach($companies as $company)
                                <option value="{{ $company->id }}">{{ $company->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- البوليصة -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">البوليصة (اختياري)</label>
                            <select name="policy_id" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                                <option value="">-- لا يوجد --</option>
                                @foreach($policies as $policy)
                                <option value="{{ $policy->id }}">{{ $policy->policy_number }} - {{ $policy->client->full_name ?? 'بدون عميل' }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- المبلغ -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">المبلغ (درهم) *</label>
                            <input type="number" name="amount" step="0.01" min="0" required class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                        </div>

                        <!-- التاريخ -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">تاريخ الدفع *</label>
                            <input type="date" name="payment_date" required class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                        </div>

                        <!-- الطريقة -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">طريقة الدفع *</label>
                            <select name="payment_method" required class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                                <option value="cash">💵 نقدي</option>
                                <option value="bank_transfer">🏦 تحويل بنكي</option>
                                <option value="check">📋 شيك</option>
                            </select>
                        </div>

                        <!-- ملاحظات -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">ملاحظات</label>
                            <textarea name="notes" rows="2" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm"></textarea>
                        </div>

                    </div>

                    <div class="flex justify-end gap-4 pt-4 border-t">
                        <a href="{{ route('company-payments.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg">إلغاء</a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-8 rounded-lg shadow-lg">💾 حفظ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
