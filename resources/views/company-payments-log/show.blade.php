<x-app-layout>
    <div class="py-6">
        <div class="mx-auto max-w-[95%] space-y-6 px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <div class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400">
                <a href="{{ route('dashboard') }}" class="hover:text-slate-700 dark:hover:text-slate-300">{{ __('لوحة التحكم') }}</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                <a href="{{ route('company-payments-log.index') }}" class="hover:text-slate-700 dark:hover:text-slate-300">{{ __('سجل أداءات الشركات') }}</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                <span>{{ __('دفعة') }} #{{ $payment->id }}</span>
            </div>

            <!-- Header -->
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div class="flex items-center gap-3">
                    <div class="p-2 rounded-lg bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800">
                        <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">{{ __('دفعة') }} #{{ $payment->id }}</h2>
                        <div class="flex items-center gap-2 mt-1">
                            @php
                                $methodColors = [
                                    'cash' => 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-800 dark:text-emerald-300',
                                    'check' => 'bg-amber-100 dark:bg-amber-900/30 text-amber-800 dark:text-amber-300',
                                    'bank_transfer' => 'bg-sky-100 dark:bg-sky-900/30 text-sky-800 dark:text-sky-300',
                                    'direct_debit' => 'bg-violet-100 dark:bg-violet-900/30 text-violet-800 dark:text-violet-300',
                                ];
                                $methodLabels = [
                                    'cash' => __('نقدي'), 'check' => __('شيك'),
                                    'bank_transfer' => __('تحويل بنكي'), 'direct_debit' => __('خصم مباشر'),
                                ];
                            @endphp
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $methodColors[$payment->payment_method] ?? 'bg-slate-100 text-slate-700' }}">
                                {{ $methodLabels[$payment->payment_method] ?? $payment->payment_method }}
                            </span>
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ $payment->company->name ?? '-' }}</span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('company-payments-log.print', $payment) }}" target="_blank" class="inline-flex items-center rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-300 transition hover:bg-slate-50 dark:hover:bg-slate-700">
                        <svg class="w-4 h-4 ms-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        {{ __('طباعة') }}
                    </a>
                    <a href="{{ route('company-payments-log.edit', $payment) }}" class="inline-flex items-center rounded-lg border border-sky-300 dark:border-sky-700 bg-sky-50 dark:bg-sky-900/20 px-4 py-2 text-sm font-semibold text-sky-700 dark:text-sky-400 transition hover:bg-sky-100 dark:hover:bg-sky-900/30">
                        <svg class="w-4 h-4 ms-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        {{ __('تعديل') }}
                    </a>
                    <form action="{{ route('company-payments-log.destroy', $payment) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('هل أنت متأكد؟') }}')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center rounded-lg border border-rose-300 dark:border-rose-700 bg-rose-50 dark:bg-rose-900/20 px-4 py-2 text-sm font-semibold text-rose-700 dark:text-rose-400 transition hover:bg-rose-100 dark:hover:bg-rose-900/30">
                            <svg class="w-4 h-4 ms-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            {{ __('حذف') }}
                        </button>
                    </form>
                </div>
            </div>

            <!-- Details Grid -->
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <!-- Payment Info -->
                <div class="rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm p-6">
                    <h3 class="text-base font-bold text-slate-800 dark:text-slate-100 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ __('معلومات الدفع') }}
                    </h3>
                    <div class="space-y-3">
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('الشركة') }}</span>
                            <span class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ $payment->company->name ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('المبلغ') }}</span>
                            <span class="text-sm font-bold text-emerald-600 dark:text-emerald-400">{{ number_format($payment->amount, 2) }} {{ __('د.م') }}</span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('طريقة الدفع') }}</span>
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $methodColors[$payment->payment_method] ?? '' }}">
                                {{ $methodLabels[$payment->payment_method] ?? $payment->payment_method }}
                            </span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('تاريخ الدفع') }}</span>
                            <span class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ optional($payment->payment_date)->format('Y-m-d') }}</span>
                        </div>
                        @if($payment->month && $payment->year)
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('الفترة') }}</span>
                            <span class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ $payment->month }}/{{ $payment->year }}</span>
                        </div>
                        @endif
                        @if($payment->period_start && $payment->period_end)
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('الفترة') }}</span>
                            <span class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ $payment->period_start }} {{ __('إلى') }} {{ $payment->period_end }}</span>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Check Details -->
                @if($payment->payment_method === 'check' && ($payment->check_number || $payment->bank_name))
                <div class="rounded-lg border border-amber-200 dark:border-amber-800 bg-amber-50 dark:bg-amber-900/10 shadow-sm p-6">
                    <h3 class="text-base font-bold text-slate-800 dark:text-slate-100 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        {{ __('تفاصيل الشيك') }}
                    </h3>
                    <div class="space-y-3">
                        @if($payment->check_number)
                        <div class="flex justify-between py-2 border-b border-amber-200 dark:border-amber-800">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('رقم الشيك') }}</span>
                            <span class="text-sm font-semibold text-slate-800 dark:text-slate-200 font-mono">{{ $payment->check_number }}</span>
                        </div>
                        @endif
                        @if($payment->check_date)
                        <div class="flex justify-between py-2 border-b border-amber-200 dark:border-amber-800">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('تاريخ الشيك') }}</span>
                            <span class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ optional($payment->check_date)->format('Y-m-d') }}</span>
                        </div>
                        @endif
                        @if($payment->bank_name)
                        <div class="flex justify-between py-2 border-b border-amber-200 dark:border-amber-800">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('البنك') }}</span>
                            <span class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ $payment->bank_name }}</span>
                        </div>
                        @endif
                        @if($payment->check_due_date)
                        <div class="flex justify-between py-2 border-b border-amber-200 dark:border-amber-800">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('تاريخ الاستحقاق') }}</span>
                            <span class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ optional($payment->check_due_date)->format('Y-m-d') }}</span>
                        </div>
                        @endif
                    </div>
                </div>
                @endif

                <!-- Reference Info (bank transfer) -->
                @if($payment->reference)
                <div class="rounded-lg border border-sky-200 dark:border-sky-800 bg-sky-50 dark:bg-sky-900/10 shadow-sm p-6">
                    <h3 class="text-base font-bold text-slate-800 dark:text-slate-100 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                        {{ __('معلومات المرجع') }}
                    </h3>
                    <div class="flex justify-between py-2">
                        <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('المرجع') }}</span>
                        <span class="text-sm font-semibold text-slate-800 dark:text-slate-200 font-mono">{{ $payment->reference }}</span>
                    </div>
                </div>
                @endif

                <!-- Description -->
                @if($payment->description)
                <div class="rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm p-6 lg:col-span-2">
                    <h3 class="text-base font-bold text-slate-800 dark:text-slate-100 mb-4">{{ __('الوصف') }}</h3>
                    <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed">{{ $payment->description }}</p>
                </div>
                @endif

                <!-- Metadata -->
                <div class="rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 shadow-sm p-6 lg:col-span-2">
                    <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                        <span>{{ __('تم الإنشاء') }}: {{ optional($payment->created_at)->format('Y-m-d H:i') }}</span>
                        <span>{{ __('آخر تحديث') }}: {{ optional($payment->updated_at)->format('Y-m-d H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
