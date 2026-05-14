<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('بيانات العميل') }}
            </h2>
            <a href="{{ route('clients.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
                {{ __('رجوع') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
                <div class="p-8">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('المعلومات الشخصية') }}</h3>

                            <div class="space-y-4">
                                <div>
                                    <span class="text-gray-500 text-sm">{{ __('الاسم الكامل') }}</span>
                                    <p class="text-lg font-medium text-gray-900">{{ $client->full_name }}</p>
                                </div>
                                <div>
                                    <span class="text-gray-500 text-sm">{{ __('الهاتف') }}</span>
                                    <p class="text-lg font-medium text-gray-900">{{ $client->phone }}</p>
                                </div>
                                <div>
                                    <span class="text-gray-500 text-sm">{{ __('الهاتف 2') }}</span>
                                    <p class="text-lg font-medium text-gray-900">{{ $client->phone2 ?? '-' }}</p>
                                </div>
                                <div>
                                    <span class="text-gray-500 text-sm">{{ __('رقم البطاقة') }}</span>
                                    <p class="text-lg font-medium text-gray-900">{{ $client->id_card_number ?? '-' }}</p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('معلومات إضافية') }}</h3>

                            <div class="space-y-4">
                                <div>
                                    <span class="text-gray-500 text-sm">{{ __('تم الإضافة بواسطة') }}</span>
                                    <p class="text-lg font-medium text-gray-900">{{ $client->creator->name ?? '-' }}</p>
                                </div>
                                <div>
                                    <span class="text-gray-500 text-sm">{{ __('تاريخ الإضافة') }}</span>
                                    <p class="text-lg font-medium text-gray-900">{{ $client->created_at->format('Y-m-d') }}</p>
                                </div>
                                <div>
                                    <span class="text-gray-500 text-sm">{{ __('ملاحظات') }}</span>
                                    <p class="text-lg font-medium text-gray-900">{{ $client->notes ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t flex justify-end gap-4">
                        <a href="{{ route('clients.edit', $client) }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg transition duration-300">
                            {{ __('تعديل') }}
                        </a>
                    </div>

                </div>
            </div>

            <!-- بواليص العميل -->
            <div class="mt-6 bg-white overflow-hidden shadow-lg sm:rounded-lg">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">{{ __('بواليص العميل') }}</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('رقم البوليصة') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('النوع') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('المبلغ') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('الحالة') }}</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($client->policies as $policy)
                            <tr>
                                <td class="px-4 py-3 text-sm">{{ $policy->policy_number }}</td>
                                <td class="px-4 py-3 text-sm">{{ $policy->insuranceType->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm">{{ number_format($policy->total_amount, 2) }} درهم</td>
                                <td class="px-4 py-3 text-sm">
                                    <span class="px-2 py-1 text-xs rounded-full {{ $policy->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                        {{ $policy->status == 'active' ? 'نشطة' : 'منتهية' }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-gray-500">{{ __('لا توجد بواليص') }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
