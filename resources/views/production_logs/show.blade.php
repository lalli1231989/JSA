<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('تفاصيل سجل الإنتاج') }}
            </h2>
            <a href="{{ route('production-logs.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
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
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('معلومات العميل') }}</h3>
                            <div class="space-y-3">
                                <div>
                                    <span class="text-gray-500 text-sm">{{ __('الاسم') }}</span>
                                    <p class="text-lg font-medium text-gray-900">{{ $productionLog->client_name }}</p>
                                </div>
                                <div>
                                    <span class="text-gray-500 text-sm">{{ __('الهاتف') }}</span>
                                    <p class="text-lg font-medium text-gray-900">{{ $productionLog->client_phone }}</p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('معلومات البوليصة') }}</h3>
                            <div class="space-y-3">
                                <div>
                                    <span class="text-gray-500 text-sm">{{ __('رقم البوليصة') }}</span>
                                    <p class="text-lg font-medium text-gray-900">{{ $productionLog->policy_number }}</p>
                                </div>
                                <div>
                                    <span class="text-gray-500 text-sm">{{ __('النوع') }}</span>
                                    <p class="text-lg font-medium text-gray-900">{{ $productionLog->insurance_type }}</p>
                                </div>
                                <div>
                                    <span class="text-gray-500 text-sm">{{ __('الشركة') }}</span>
                                    <p class="text-lg font-medium text-gray-900">{{ $productionLog->insurance_company }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-6 border-t">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('المعلومات المالية') }}</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div>
                                <span class="text-gray-500 text-sm">{{ __('السعر') }}</span>
                                <p class="text-lg font-medium text-gray-900">{{ number_format($productionLog->price, 2) }} درهم</p>
                            </div>
                            <div>
                                <span class="text-gray-500 text-sm">{{ __('الرسوم') }}</span>
                                <p class="text-lg font-medium text-gray-900">{{ $productionLog->installment_fees > 0 ? number_format($productionLog->installment_fees, 2) . ' درهم' : '-' }}</p>
                            </div>
                            <div>
                                <span class="text-gray-500 text-sm">{{ __('الإجمالي') }}</span>
                                <p class="text-lg font-bold text-green-600">{{ number_format($productionLog->total_amount, 2) }} درهم</p>
                            </div>
                            <div>
                                <span class="text-gray-500 text-sm">{{ __('الحالة') }}</span>
                                <p class="text-lg font-medium">
                                    <span class="px-2 py-1 text-xs rounded-full {{ $productionLog->payment_status == 'paid' ? 'bg-green-100 text-green-800' : ($productionLog->payment_status == 'partial' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                        {{ $productionLog->payment_status == 'paid' ? 'مدفوع' : ($productionLog->payment_status == 'partial' ? 'جزئي' : 'دين') }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-6 border-t">
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            <div>
                                <span class="text-gray-500 text-sm">{{ __('تاريخ البداية') }}</span>
                                <p class="text-lg font-medium text-gray-900">{{ $productionLog->start_date->format('Y-m-d') }}</p>
                            </div>
                            <div>
                                <span class="text-gray-500 text-sm">{{ __('تاريخ الانتهاء') }}</span>
                                <p class="text-lg font-medium text-gray-900">{{ $productionLog->end_date->format('Y-m-d') }}</p>
                            </div>
                            <div>
                                <span class="text-gray-500 text-sm">{{ __('تاريخ الإنشاء') }}</span>
                                <p class="text-lg font-medium text-gray-900">{{ $productionLog->created_at_log->format('Y-m-d') }}</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
