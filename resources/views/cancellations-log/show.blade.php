<x-app-layout>
    <div class="py-6">
        <div class="mx-auto max-w-[95%] space-y-6 px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <div class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400">
                <a href="{{ route('dashboard') }}" class="hover:text-slate-700 dark:hover:text-slate-300">{{ __('لوحة التحكم') }}</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                <a href="{{ route('cancellations-log.index') }}" class="hover:text-slate-700 dark:hover:text-slate-300">{{ __('سجل الإلغاءات') }}</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                <span>
                    @php
                        $typeLabels = [
                            'cancellation' => __('إلغاء'),
                            'rescission' => __('فسخ'),
                            'expiration' => __('انتهاء صلاحية'),
                            'transfer' => __('تحويل'),
                        ];
                    @endphp
                    {{ $typeLabels[$cancellation->type] ?? $cancellation->type }}
                </span>
            </div>

            <!-- Header -->
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div class="flex items-center gap-3">
                    <div class="p-2 rounded-lg
                        @if($cancellation->type === 'cancellation') bg-rose-50 dark:bg-rose-900/20 border border-rose-200 dark:border-rose-800
                        @elseif($cancellation->type === 'rescission') bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800
                        @elseif($cancellation->type === 'transfer') bg-sky-50 dark:bg-sky-900/20 border border-sky-200 dark:border-sky-800
                        @else bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 @endif">
                        <svg class="w-6 h-6
                            @if($cancellation->type === 'cancellation') text-rose-600 dark:text-rose-400
                            @elseif($cancellation->type === 'rescission') text-amber-600 dark:text-amber-400
                            @elseif($cancellation->type === 'transfer') text-sky-600 dark:text-sky-400
                            @else text-slate-600 dark:text-slate-400 @endif" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            @if($cancellation->type === 'cancellation')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            @elseif($cancellation->type === 'rescission')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            @elseif($cancellation->type === 'transfer')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                            @else
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            @endif
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">{{ $typeLabels[$cancellation->type] ?? $cancellation->type }} - {{ $cancellation->policy->policy_number ?? '-' }}</h2>
                        <div class="flex items-center gap-2 mt-1">
                            @php
                                $typeColors = [
                                    'cancellation' => 'bg-rose-100 dark:bg-rose-900/30 text-rose-800 dark:text-rose-300',
                                    'rescission' => 'bg-amber-100 dark:bg-amber-900/30 text-amber-800 dark:text-amber-300',
                                    'expiration' => 'bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300',
                                    'transfer' => 'bg-sky-100 dark:bg-sky-900/30 text-sky-800 dark:text-sky-300',
                                ];
                            @endphp
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $typeColors[$cancellation->type] ?? 'bg-slate-100 text-slate-700' }}">
                                {{ $typeLabels[$cancellation->type] ?? $cancellation->type }}
                            </span>
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ optional($cancellation->cancellation_date)->format('Y-m-d') }}</span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('cancellations-log.print', $cancellation) }}" target="_blank" class="inline-flex items-center rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-300 transition hover:bg-slate-50 dark:hover:bg-slate-700">
                        <svg class="w-4 h-4 ms-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        {{ __('طباعة') }}
                    </a>
                </div>
            </div>

            <!-- Details Grid -->
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <!-- Cancellation Info -->
                <div class="rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm p-6">
                    <h3 class="text-base font-bold text-slate-800 dark:text-slate-100 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-[#1e3a5f] dark:text-[#4a8fd9]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ __('معلومات الإلغاء/الفسخ') }}
                    </h3>
                    <div class="space-y-3">
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('النوع') }}</span>
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $typeColors[$cancellation->type] ?? '' }}">
                                {{ $typeLabels[$cancellation->type] ?? $cancellation->type }}
                            </span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('التاريخ') }}</span>
                            <span class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ optional($cancellation->cancellation_date)->format('Y-m-d') }}</span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('المبلغ المسترجع') }}</span>
                            <span class="text-sm font-bold text-emerald-600 dark:text-emerald-400">
                                {{ $cancellation->refund_amount ? number_format($cancellation->refund_amount, 2) . ' ' . __('د.م') : '-' }}
                            </span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('تاريخ الإنشاء') }}</span>
                            <span class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ optional($cancellation->created_at)->format('Y-m-d H:i') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Policy Info -->
                <div class="rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm p-6">
                    <h3 class="text-base font-bold text-slate-800 dark:text-slate-100 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-[#1e3a5f] dark:text-[#4a8fd9]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        {{ __('معلومات البوليصة') }}
                    </h3>
                    <div class="space-y-3">
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('رقم البوليصة') }}</span>
                            <a href="{{ route('policies.show', $cancellation->policy) }}" class="text-sm font-bold text-[#1e3a5f] dark:text-[#4a8fd9] hover:underline">{{ $cancellation->policy->policy_number ?? '-' }}</a>
                        </div>
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('نوع التأمين') }}</span>
                            <span class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ $cancellation->policy->insuranceType->name ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('الشركة') }}</span>
                            <span class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ $cancellation->policy->company->name ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('قسط البوليصة') }}</span>
                            <span class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ $cancellation->policy->premium_amount ? number_format($cancellation->policy->premium_amount, 2) . ' ' . __('د.م') : '-' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Client Info -->
                <div class="rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm p-6">
                    <h3 class="text-base font-bold text-slate-800 dark:text-slate-100 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        {{ __('معلومات العميل') }}
                    </h3>
                    <div class="space-y-3">
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('الاسم') }}</span>
                            <a href="{{ route('clients.show', $cancellation->policy->client) }}" class="text-sm font-bold text-[#1e3a5f] dark:text-[#4a8fd9] hover:underline">{{ $cancellation->policy->client->full_name ?? '-' }}</a>
                        </div>
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('رقم الهاتف') }}</span>
                            <span class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ $cancellation->policy->client->phone ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('رقم المركبة') }}</span>
                            <span class="text-sm font-semibold font-mono text-slate-800 dark:text-slate-200">{{ $cancellation->policy->vehicle_plate ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Reason -->
                @if($cancellation->reason)
                <div class="rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm p-6">
                    <h3 class="text-base font-bold text-slate-800 dark:text-slate-100 mb-4">{{ __('السبب') }}</h3>
                    <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed">{{ $cancellation->reason }}</p>
                </div>
                @endif

                <!-- Notes -->
                @if($cancellation->notes)
                <div class="rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm p-6 lg:col-span-2">
                    <h3 class="text-base font-bold text-slate-800 dark:text-slate-100 mb-4">{{ __('ملاحظات') }}</h3>
                    <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed">{{ $cancellation->notes }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
