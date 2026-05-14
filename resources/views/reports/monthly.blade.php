<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('تقرير الإنتاج الشهري') }}
            </h2>
            <div class="flex gap-2">
                <form method="GET" action="{{ route('reports.monthly') }}" class="flex gap-2">
                    <input type="month" name="month" value="{{ $month }}"
                           class="border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500"
                           onchange="this.form.submit()">
                </form>
                <a href="{{ route('production.index', ['export' => 'excel']) }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
                    {{ __('تصدير Excel') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- بطاقات الإحصائيات -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <div class="text-gray-500 text-sm">{{ __('عدد البواليص') }}</div>
                    <div class="text-3xl font-bold text-blue-600">{{ $totalCount }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg p-6 border-l-4 border-green-500">
                    <div class="text-gray-500 text-sm">{{ __('إجمالي الإنتاج') }}</div>
                    <div class="text-3xl font-bold text-green-600">{{ number_format($totalRevenue, 2) }} {{ __('درهم') }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg p-6 border-l-4 border-purple-500">
                    <div class="text-gray-500 text-sm">{{ __('المدفوع') }}</div>
                    <div class="text-3xl font-bold text-purple-600">{{ number_format($totalCash, 2) }} {{ __('درهم') }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg p-6 border-l-4 border-red-500">
                    <div class="text-gray-500 text-sm">{{ __('المتبقي (ديون)') }}</div>
                    <div class="text-3xl font-bold text-red-600">{{ number_format($totalDebt, 2) }} {{ __('درهم') }}</div>
                </div>
            </div>

            <!-- حسب النوع -->
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg mb-6">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold">{{ __('الإنتاج حسب نوع التأمين') }}</h3>
                </div>
                <div class="p-6 grid grid-cols-2 md:grid-cols-5 gap-4">
                    @forelse($byType as $type => $data)
                    <div class="bg-gray-50 rounded-lg p-4 text-center">
                        <div class="text-sm text-gray-500">{{ $type }}</div>
                        <div class="text-xl font-bold text-gray-900">{{ $data['count'] }}</div>
                        <div class="text-sm text-green-600">{{ number_format($data['total'], 2) }} {{ __('درهم') }}</div>
                    </div>
                    @empty
                    <div class="col-span-5 text-center text-gray-500">{{ __('لا توجد بيانات') }}</div>
                    @endforelse
                </div>
            </div>

            <!-- جدول التفاصيل -->
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold">{{ __('تفاصيل البواليص') }}</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('التاريخ') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('رقم البوليصة') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('العميل') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('النوع') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('الشركة') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('المبلغ') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('الحالة') }}</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($monthlyPolicies as $policy)
                            <tr class="hover:bg-gray-50 transition duration-200">
                                <td class="px-4 py-3 text-sm text-gray-500">{{ $policy->created_at->format('Y-m-d') }}</td>
                                <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $policy->policy_number }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ $policy->client->full_name ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm text-gray-500">{{ $policy->insuranceType->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm text-gray-500">{{ $policy->insuranceCompany->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm font-bold text-gray-900">{{ number_format($policy->total_amount, 2) }}</td>
                                <td class="px-4 py-3 text-sm">
                                    <span class="px-2 py-1 text-xs rounded-full {{ $policy->payment_status == 'paid' ? 'bg-green-100 text-green-800' : ($policy->payment_status == 'partial' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                        {{ $policy->payment_status == 'paid' ? 'مدفوع' : ($policy->payment_status == 'partial' ? 'جزئي' : 'دين') }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-500">{{ __('لا توجد بواليص في هذا الشهر') }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
