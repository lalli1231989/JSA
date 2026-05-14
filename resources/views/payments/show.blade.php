<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('تفاصيل الدفعة') }}
            </h2>
            <a href="{{ route('payments.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
                {{ __('رجوع') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
                <div class="p-8">

                    <div class="space-y-6">
                        <div>
                            <span class="text-gray-500 text-sm">{{ __('رقم البوليصة') }}</span>
                            <p class="text-lg font-medium text-gray-900">{{ $payment->policy->policy_number ?? '-' }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500 text-sm">{{ __('العميل') }}</span>
                            <p class="text-lg font-medium text-gray-900">{{ $payment->policy->client->full_name ?? '-' }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500 text-sm">{{ __('المبلغ') }}</span>
                            <p class="text-2xl font-bold text-green-600">{{ number_format($payment->amount, 2) }} درهم</p>
                        </div>
                        <div>
                            <span class="text-gray-500 text-sm">{{ __('تاريخ الدفع') }}</span>
                            <p class="text-lg font-medium text-gray-900">{{ $payment->payment_date->format('Y-m-d') }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500 text-sm">{{ __('طريقة الدفع') }}</span>
                            <p class="text-lg font-medium text-gray-900">
                                @php
                                    $methods = ['cash' => 'نقدي', 'bank_transfer' => 'تحويل بنكي', 'check' => 'شيك', 'other' => 'أخرى'];
                                @endphp
                                {{ $methods[$payment->payment_method] ?? $payment->payment_method }}
                            </p>
                        </div>
                        <div>
                            <span class="text-gray-500 text-sm">{{ __('رقم المرجع') }}</span>
                            <p class="text-lg font-medium text-gray-900">{{ $payment->reference_number ?? '-' }}</p>
                        </div>
                        @if($payment->notes)
                        <div>
                            <span class="text-gray-500 text-sm">{{ __('ملاحظات') }}</span>
                            <p class="text-lg text-gray-900">{{ $payment->notes }}</p>
                        </div>
                        @endif
                    </div>

                    <div class="mt-8 pt-6 border-t flex justify-end gap-4">
                        <a href="{{ route('payments.edit', $payment) }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg transition duration-300">
                            {{ __('تعديل') }}
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
