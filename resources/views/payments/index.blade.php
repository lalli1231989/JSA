<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">💳 {{ __('سجل الدفعات') }}</h2>
                <a href="{{ route('payments.create') }}"
                   class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-2 px-6 rounded-lg shadow">
                    ➕ {{ __('دفعة جديدة') }}
                </a>
            </div>

            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6 flex justify-between items-center">
                <span class="text-green-800 font-bold text-lg">💰 إجمالي الدفعات المعروضة</span>
                <span class="text-green-900 font-bold text-2xl">{{ number_format($totalPayments, 2) }} د.م</span>
            </div>

            <!-- فلترة -->
            <form method="GET" class="bg-white rounded-lg shadow p-4 mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">رقم البوليصة</label>
                    <input type="text" name="policy_id" value="{{ request('policy_id') }}" placeholder="ID البوليصة..." class="mt-1 block w-full border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">من تاريخ</label>
                    <input type="date" name="from_date" value="{{ request('from_date') }}" class="mt-1 block w-full border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">إلى تاريخ</label>
                    <input type="date" name="to_date" value="{{ request('to_date') }}" class="mt-1 block w-full border-gray-300 rounded-md">
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="bg-gray-600 text-white px-4 py-2 rounded-md">🔍 تصفية</button>
                    <a href="{{ route('payments.index') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md">إلغاء</a>
                </div>
            </form>

            <!-- الجدول -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">#</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">تاريخ الدفع</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">البوليصة</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">العميل</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">المبلغ</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">الطريقة</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">الحساب</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">مرجع</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">حالة الشيك</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">المسجل</th>
                            <th class="px-4 py-3 text-center text-xs font-bold text-gray-500">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($payments as $payment)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3 text-sm font-medium">{{ $payment->payment_date->format('Y-m-d') }}</td>
                            <td class="px-4 py-3 text-sm">{{ $payment->policy->policy_number ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm">{{ $payment->policy->client->full_name ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm font-bold text-green-600">{{ number_format($payment->amount, 2) }} د.م</td>
                            <td class="px-4 py-3 text-sm">{{ $payment->payment_method_label }}</td>
                            <td class="px-4 py-3 text-sm">{{ $payment->cashBox->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm">{{ $payment->bank_reference ?? $payment->check_number ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm">{{ $payment->check_status_label }}</td>
                            <td class="px-4 py-3 text-sm text-gray-500">{{ $payment->creator->full_name ?? '-' }}</td>
                            <td class="px-4 py-3 text-center text-sm">
                                <form action="{{ route('payments.destroy', $payment) }}" method="POST" class="inline" onsubmit="return confirm('هل أنت متأكد؟ سيتم تحديث حالة البوليصة')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 mx-1">🗑️</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="11" class="px-4 py-8 text-center text-gray-500">لا توجد دفعات مسجلة</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $payments->links() }}</div>
        </div>
    </div>
</x-app-layout>
