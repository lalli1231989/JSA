<x-app-layout>
    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">📝 {{ __('إضافة مطالبة جديدة') }}</h2>
            </div>

            @if(session('error'))
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6 text-red-800 font-bold">
                {{ session('error') }}
            </div>
            @endif

            @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                <h3 class="text-red-800 font-bold mb-2">⚠️ هناك أخطاء:</h3>
                <ul class="list-disc list-inside text-red-600 text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('claims.store') }}" method="POST" class="bg-white rounded-lg shadow-lg p-6 space-y-6">
                @csrf

                <!-- ✅ حقل البحث عن البوليصة -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                    <label class="block text-sm font-bold text-blue-800 mb-2">
                        🔍 رقم البوليصة أو رقم اللوحة *
                    </label>
                    <input type="text" name="policy_search" id="policySearch" required
                           placeholder="اكتب رقم البوليصة أو اللوحة..."
                           value="{{ old('policy_search') }}"
                           class="block w-full border-blue-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 text-lg"
                           autocomplete="off">
                    <p class="text-xs text-blue-600 mt-1">بمجرد الكتابة ستظهر معلومات العميل والسيارة تلقائياً</p>
                </div>

                <!-- ✅ معلومات العميل والسيارة (تظهر تلقائياً) -->
                <div id="policyInfo" class="hidden bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                    <h3 class="text-green-800 font-bold mb-3 flex items-center gap-2">
                        📋 معلومات البوليصة
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                        <div>
                            <span class="text-gray-500">العميل:</span>
                            <span id="infoClient" class="font-bold text-gray-800 block">-</span>
                        </div>
                        <div>
                            <span class="text-gray-500">الهاتف:</span>
                            <span id="infoPhone" class="font-bold text-gray-800 block">-</span>
                        </div>
                        <div>
                            <span class="text-gray-500">اللوحة:</span>
                            <span id="infoPlate" class="font-bold text-gray-800 block">-</span>
                        </div>
                        <div>
                            <span class="text-gray-500">نوع التأمين:</span>
                            <span id="infoType" class="font-bold text-gray-800 block">-</span>
                        </div>
                        <div>
                            <span class="text-gray-500">الشركة:</span>
                            <span id="infoCompany" class="font-bold text-gray-800 block">-</span>
                        </div>
                        <div>
                            <span class="text-gray-500">الصلاحية:</span>
                            <span id="infoDates" class="font-bold text-gray-800 block">-</span>
                        </div>
                    </div>
                </div>

                <!-- نوع المطالبة -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">نوع المطالبة *</label>
                    <select name="claim_type_id" required class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                        <option value="">اختر نوع المطالبة</option>
                        @foreach($claimTypes as $type)
                        <option value="{{ $type->id }}" {{ old('claim_type_id')==$type->id?'selected':'' }}>
                            {{ $type->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- رقم إبلاغ المطالبة -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">رقم إبلاغ المطالبة *</label>
                        <input type="text" name="claim_number" required value="{{ old('claim_number') }}"
                               class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                    </div>

                    <!-- تاريخ الحادث -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">تاريخ الحادث *</label>
                        <input type="date" name="incident_date" required value="{{ old('incident_date') }}"
                               class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                    </div>

                    <!-- ✅ تاريخ الإبلاغ (report_date في قاعدة البيانات) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">تاريخ الإبلاغ *</label>
                        <input type="date" name="report_date" required value="{{ old('report_date', now()->format('Y-m-d')) }}"
                               class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                    </div>

                    <!-- ✅ مبلغ التعويض الممنوح (amount_settled في قاعدة البيانات) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">مبلغ التعويض الممنوح من شركة التأمين</label>
                        <input type="number" name="amount_settled" step="0.01" min="0" value="{{ old('amount_settled') }}"
                               placeholder="0.00"
                               class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                    </div>

                    <!-- ✅ تاريخ التسوية (settlement_date في قاعدة البيانات) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">تاريخ التسوية</label>
                        <input type="date" name="settlement_date" value="{{ old('settlement_date') }}"
                               class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                    </div>

                    <!-- ✅ طريقة التسوية (settlement_payment_method في قاعدة البيانات) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">طريقة التسوية</label>
                        <select name="settlement_payment_method" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                            <option value="">اختر</option>
                            <option value="cash" {{ old('settlement_payment_method')=='cash'?'selected':'' }}>💵 نقدي</option>
                            <option value="bank_transfer" {{ old('settlement_payment_method')=='bank_transfer'?'selected':'' }}>🏦 تحويل بنكي</option>
                            <option value="check" {{ old('settlement_payment_method')=='check'?'selected':'' }}>📝 شيك</option>
                        </select>
                    </div>
                </div>

                <!-- وصف الحادث -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">وصف الحادث / التفاصيل</label>
                    <textarea name="description" rows="3"
                              class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">{{ old('description') }}</textarea>
                </div>

                <!-- ملاحظات -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">ملاحظات إضافية</label>
                    <textarea name="notes" rows="2"
                              class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">{{ old('notes') }}</textarea>
                </div>

                <!-- الأزرار -->
                <div class="flex justify-end gap-4 pt-4 border-t">
                    <a href="{{ route('claims.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg">
                        إلغاء
                    </a>
                    <button type="submit" class="bg-orange-600 hover:bg-orange-700 text-white font-bold py-2 px-8 rounded-lg shadow-lg">
                        💾 حفظ المطالبة
                    </button>
                </div>
            </form>

        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('policySearch');
        const infoBox = document.getElementById('policyInfo');
        const infoClient = document.getElementById('infoClient');
        const infoPhone = document.getElementById('infoPhone');
        const infoPlate = document.getElementById('infoPlate');
        const infoType = document.getElementById('infoType');
        const infoCompany = document.getElementById('infoCompany');
        const infoDates = document.getElementById('infoDates');

        let timeout = null;

        searchInput.addEventListener('input', function() {
            const value = this.value.trim();

            if (value.length < 2) {
                infoBox.classList.add('hidden');
                return;
            }

            clearTimeout(timeout);
            timeout = setTimeout(() => {
                fetch('{{ route("claims.search-policy") }}?q=' + encodeURIComponent(value))
                    .then(response => response.json())
                    .then(data => {
                        if (data) {
                            infoClient.textContent = data.client_name;
                            infoPhone.textContent = data.client_phone;
                            infoPlate.textContent = data.vehicle_plate;
                            infoType.textContent = data.insurance_type;
                            infoCompany.textContent = data.company;
                            infoDates.textContent = data.start_date + ' → ' + data.end_date;
                            infoBox.classList.remove('hidden');
                        } else {
                            infoClient.textContent = '⚠️ لم يتم العثور على بوليصة';
                            infoPhone.textContent = '-';
                            infoPlate.textContent = '-';
                            infoType.textContent = '-';
                            infoCompany.textContent = '-';
                            infoDates.textContent = '-';
                            infoBox.classList.remove('hidden');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                    });
            }, 500);
        });
    });
    </script>
</x-app-layout>
