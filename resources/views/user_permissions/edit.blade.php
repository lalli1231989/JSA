<x-app-layout>
    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            {{-- العنوان --}}
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">⚙️ تخصيص صلاحيات الموظف</h2>
                    <p class="text-gray-600 mt-1">{{ $user->full_name }} — {{ $user->email }}</p>
                </div>
                <a href="{{ route('user-permissions.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg">
                    ↩️ رجوع
                </a>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('user-permissions.update', $user) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- التبويبات --}}
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">

                    {{-- شريط التبويبات --}}
                    <div class="flex border-b">
                        <button type="button" onclick="switchTab('doors')" id="tab-doors" class="flex-1 py-4 px-6 text-center font-bold text-blue-600 border-b-2 border-blue-600 bg-blue-50">
                            🚪 الأبواب (الأقسام)
                        </button>
                        <button type="button" onclick="switchTab('hands')" id="tab-hands" class="flex-1 py-4 px-6 text-center font-bold text-gray-500 hover:text-gray-700">
                            ✏️ اليد (العمليات)
                        </button>
                        <button type="button" onclick="switchTab('eyes')" id="tab-eyes" class="flex-1 py-4 px-6 text-center font-bold text-gray-500 hover:text-gray-700">
                            👁️ العين (الرؤية)
                        </button>
                    </div>

                    {{-- التبويب الأول: الأبواب --}}
                    <div id="content-doors" class="p-6 space-y-4">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">ما هي الأقسام التي يستطيع الموظف فتحها؟</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @php
                                $doors = [
                                    'can_view_dashboard' => '📊 لوحة التحكم',
                                    'can_view_clients' => '👥 العملاء',
                                    'can_view_policies' => '📄 البواليص',
                                    'can_view_claims' => '🔔 المطالبات',
                                    'can_view_company_payments' => '🏢 أداءات الشركات',
                                    'can_manage_company_payments' => '💳 تسجيل أداءات الشركات',
                                    'can_view_reports' => '📈 التقارير',
                                    'can_view_production_log' => '📝 سجل الإنتاج',
                                ];
                            @endphp

                            @foreach($doors as $field => $label)
                                <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50 transition">
                                    <input type="checkbox" name="{{ $field }}" value="1"
                                           {{ $permission->$field ? 'checked' : '' }}
                                           class="h-5 w-5 text-blue-600 rounded focus:ring-blue-500">
                                    <span class="mr-3 text-gray-700 font-medium">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- التبويب الثاني: اليد --}}
                    <div id="content-hands" class="p-6 space-y-6 hidden">

                        {{-- عمليات البواليص --}}
                        <div>
                            <h3 class="text-lg font-bold text-gray-800 mb-3 border-b pb-2">📄 عمليات البواليص</h3>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                @php
                                    $policyActions = [
                                        'can_create_policy' => '➕ إضافة بوليصة',
                                        'can_edit_policy' => '✏️ تعديل بوليصة',
                                        'can_delete_policy' => '🗑️ حذف بوليصة (ناعم)',
                                        'can_renew_policy' => '🔄 تجديد بوليصة',
                                        'can_export_policy' => '📊 تصدير Excel',
                                        'can_print_policy' => '🖨️ طباعة PDF',
                                    ];
                                @endphp

                                @foreach($policyActions as $field => $label)
                                    <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                                        <input type="checkbox" name="{{ $field }}" value="1"
                                               {{ $permission->$field ? 'checked' : '' }}
                                               class="h-5 w-5 text-green-600 rounded focus:ring-green-500">
                                        <span class="mr-3 text-gray-700 text-sm">{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- عمليات العملاء --}}
                        <div>
                            <h3 class="text-lg font-bold text-gray-800 mb-3 border-b pb-2">👥 عمليات العملاء</h3>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                @php
                                    $clientActions = [
                                        'can_create_client' => '➕ إضافة عميل',
                                        'can_edit_client' => '✏️ تعديل عميل',
                                        'can_delete_client' => '🗑️ حذف عميل',
                                    ];
                                @endphp

                                @foreach($clientActions as $field => $label)
                                    <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                                        <input type="checkbox" name="{{ $field }}" value="1"
                                               {{ $permission->$field ? 'checked' : '' }}
                                               class="h-5 w-5 text-green-600 rounded focus:ring-green-500">
                                        <span class="mr-3 text-gray-700 text-sm">{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- عمليات المطالبات --}}
                        <div>
                            <h3 class="text-lg font-bold text-gray-800 mb-3 border-b pb-2">🔔 عمليات المطالبات</h3>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                @php
                                    $claimActions = [
                                        'can_create_claim' => '➕ إضافة مطالبة',
                                        'can_edit_claim' => '✏️ تعديل مطالبة',
                                        'can_delete_claim' => '🗑️ حذف مطالبة',
                                    ];
                                @endphp

                                @foreach($claimActions as $field => $label)
                                    <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                                        <input type="checkbox" name="{{ $field }}" value="1"
                                               {{ $permission->$field ? 'checked' : '' }}
                                               class="h-5 w-5 text-green-600 rounded focus:ring-green-500">
                                        <span class="mr-3 text-gray-700 text-sm">{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- التبويب الثالث: العين --}}
                    <div id="content-eyes" class="p-6 space-y-6 hidden">

                        {{-- نطاق البيانات --}}
                        <div>
                            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">🔍 نطاق البيانات (Data Scope)</h3>

                            <div class="space-y-4">
                                {{-- سجل الإنتاج --}}
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <label class="block text-sm font-bold text-gray-700 mb-2">📝 سجل الإنتاج — ما الذي يراه؟</label>
                                    <select name="production_log_scope" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                        <option value="today" {{ $permission->production_log_scope == 'today' ? 'selected' : '' }}>📅 اليوم فقط</option>
                                        <option value="week" {{ $permission->production_log_scope == 'week' ? 'selected' : '' }}>📆 الأسبوع الحالي</option>
                                        <option value="month" {{ $permission->production_log_scope == 'month' ? 'selected' : '' }}>🗓️ الشهر الحالي</option>
                                        <option value="all" {{ $permission->production_log_scope == 'all' ? 'selected' : '' }}>📂 الكل</option>
                                    </select>
                                </div>

                                {{-- البواليص --}}
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <label class="block text-sm font-bold text-gray-700 mb-2">📄 البواليص — ما الذي يراه؟</label>
                                    <select name="policies_scope" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                        <option value="own" {{ $permission->policies_scope == 'own' ? 'selected' : '' }}>✋ التي أدخلها هو فقط</option>
                                        <option value="all" {{ $permission->policies_scope == 'all' ? 'selected' : '' }}>👁️ الكل</option>
                                    </select>
                                </div>

                                {{-- العملاء --}}
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <label class="block text-sm font-bold text-gray-700 mb-2">👥 العملاء — ما الذي يراه؟</label>
                                    <select name="clients_scope" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                        <option value="own" {{ $permission->clients_scope == 'own' ? 'selected' : '' }}>✋ الذين أضافهم هو فقط</option>
                                        <option value="all" {{ $permission->clients_scope == 'all' ? 'selected' : '' }}>👁️ الكل</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        {{-- الأعمدة المخفية --}}
                        <div>
                            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">🙈 الأعمدة المخفية في سجل الإنتاج</h3>
                            <p class="text-sm text-gray-500 mb-4">اختر الأعمدة التي <strong>لا</strong> يراها الموظف (يظهر فقط للمدير)</p>

                            @php
                                $columns = [
                                    'commission_rate' => '💰 نسبة العمولة (%)',
                                    'company_amount' => '🏢 المبلغ المستحق للشركة',
                                    'net_profit' => '💵 الربح الصافي',
                                    'policy_cost' => '📊 تكلفة البوليصة',
                                ];
                                $hidden = $permission->hidden_columns ?? [];
                            @endphp

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($columns as $key => $label)
                                    <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-red-50 border-red-200">
                                        <input type="checkbox" name="hidden_columns[]" value="{{ $key }}"
                                               {{ in_array($key, $hidden) ? 'checked' : '' }}
                                               class="h-5 w-5 text-red-600 rounded focus:ring-red-500">
                                        <span class="mr-3 text-gray-700 text-sm font-medium">{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- زر الحفظ --}}
                    <div class="p-6 border-t bg-gray-50">
                        <div class="flex justify-end">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg text-lg">
                                💾 حفظ الصلاحيات
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- JavaScript للتبويبات --}}
    <script>
        function switchTab(tabName) {
            // إخفاء كل المحتويات
            document.getElementById('content-doors').classList.add('hidden');
            document.getElementById('content-hands').classList.add('hidden');
            document.getElementById('content-eyes').classList.add('hidden');

            // إظهار المحتوى المطلوب
            document.getElementById('content-' + tabName).classList.remove('hidden');

            // إعادة تعيين الألوان
            document.getElementById('tab-doors').className = 'flex-1 py-4 px-6 text-center font-bold text-gray-500 hover:text-gray-700';
            document.getElementById('tab-hands').className = 'flex-1 py-4 px-6 text-center font-bold text-gray-500 hover:text-gray-700';
            document.getElementById('tab-eyes').className = 'flex-1 py-4 px-6 text-center font-bold text-gray-500 hover:text-gray-700';

            // تفعيل اللون النشط
            document.getElementById('tab-' + tabName).className = 'flex-1 py-4 px-6 text-center font-bold text-blue-600 border-b-2 border-blue-600 bg-blue-50';
        }
    </script>
</x-app-layout>
