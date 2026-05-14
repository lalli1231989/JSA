<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('تفاصيل المطالبة') }}
            </h2>
            <a href="{{ route('claims.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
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
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('معلومات المطالبة') }}</h3>

                            <div class="space-y-4">
                                <div>
                                    <span class="text-gray-500 text-sm">{{ __('رقم الإبلاغ') }}</span>
                                    <p class="text-lg font-medium text-gray-900">{{ $claim->claim_number }}</p>
                                </div>
                                <div>
                                    <span class="text-gray-500 text-sm">{{ __('البوليصة') }}</span>
                                    <p class="text-lg font-medium text-gray-900">{{ $claim->policy->policy_number ?? '-' }}</p>
                                </div>
                                <div>
                                    <span class="text-gray-500 text-sm">{{ __('العميل') }}</span>
                                    <p class="text-lg font-medium text-gray-900">{{ $claim->policy->client->full_name ?? '-' }}</p>
                                </div>
                                <div>
                                    <span class="text-gray-500 text-sm">{{ __('ترقيم العربة') }}</span>
                                    <p class="text-lg font-medium text-gray-900">{{ $claim->vehicle_plate ?? '-' }}</p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('معلومات الحادث') }}</h3>

                            <div class="space-y-4">
                                <div>
                                    <span class="text-gray-500 text-sm">{{ __('تاريخ الحادث') }}</span>
                                    <p class="text-lg font-medium text-gray-900">{{ $claim->incident_date->format('Y-m-d') }}</p>
                                </div>
                                <div>
                                    <span class="text-gray-500 text-sm">{{ __('تاريخ الإبلاغ') }}</span>
                                    <p class="text-lg font-medium text-gray-900">{{ $claim->report_date->format('Y-m-d') }}</p>
                                </div>
                                <div>
                                    <span class="text-gray-500 text-sm">{{ __('الحالة') }}</span>
                                    <p class="text-lg font-medium">
                                        @php
                                            $statusLabels = [
                                                'reported' => 'مُبلغ',
                                                'under_review' => 'قيد المراجعة',
                                                'approved' => 'مقبولة',
                                                'rejected' => 'مرفوضة',
                                                'settled' => 'مُحسومة',
                                            ];
                                            $statusColors = [
                                                'reported' => 'bg-blue-100 text-blue-800',
                                                'under_review' => 'bg-yellow-100 text-yellow-800',
                                                'approved' => 'bg-green-100 text-green-800',
                                                'rejected' => 'bg-red-100 text-red-800',
                                                'settled' => 'bg-purple-100 text-purple-800',
                                            ];
                                        @endphp
                                        <span class="px-2 py-1 text-xs rounded-full {{ $statusColors[$claim->status] ?? 'bg-gray-100' }}">
                                            {{ $statusLabels[$claim->status] ?? $claim->status }}
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-6 border-t">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('المبالغ') }}</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <span class="text-gray-500 text-sm">{{ __('المبلغ المطالب') }}</span>
                                <p class="text-lg font-medium text-gray-900">{{ $claim->amount_claimed ? number_format($claim->amount_claimed, 2) . ' درهم' : '-' }}</p>
                            </div>
                            <div>
                                <span class="text-gray-500 text-sm">{{ __('المبلغ المحسوم') }}</span>
                                <p class="text-lg font-bold text-green-600">{{ $claim->amount_settled ? number_format($claim->amount_settled, 2) . ' درهم' : '-' }}</p>
                            </div>
                            <div>
                                <span class="text-gray-500 text-sm">{{ __('تاريخ الاستلام') }}</span>
                                <p class="text-lg font-medium text-gray-900">{{ $claim->settlement_date ? $claim->settlement_date->format('Y-m-d') : '-' }}</p>
                            </div>
                        </div>
                    </div>

                    @if($claim->description)
                    <div class="mt-6 pt-6 border-t">
                        <span class="text-gray-500 text-sm">{{ __('وصف الحادث') }}</span>
                        <p class="mt-2 text-gray-900">{{ $claim->description }}</p>
                    </div>
                    @endif

                    <div class="mt-8 pt-6 border-t flex justify-end gap-4">
                        <a href="{{ route('claims.edit', $claim) }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg transition duration-300">
                            {{ __('تعديل') }}
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
