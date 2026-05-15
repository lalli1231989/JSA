<x-app-layout>
    <div class="py-6">
        <div class="mx-auto max-w-[95%] space-y-6 px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <div class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400 mb-1">
                        <a href="{{ route('dashboard') }}" class="hover:text-slate-700 dark:hover:text-slate-300">{{ __('لوحة التحكم') }}</a>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        <span>{{ __('سجل أداءات الشركات') }}</span>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">{{ __('سجل أداءات الشركات') }}</h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('متابعة ومتابعة مدفوعات شركات التأمين') }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('company-payments-log.print') }}?{{ http_build_query(request()->all()) }}" target="_blank" class="inline-flex items-center rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-300 transition hover:bg-slate-50 dark:hover:bg-slate-700">
                        <svg class="w-4 h-4 ms-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        {{ __('طباعة') }}
                    </a>
                    <a href="{{ route('company-payments-log.export') }}?{{ http_build_query(request()->all()) }}" class="inline-flex items-center rounded-lg border border-emerald-300 dark:border-emerald-700 bg-emerald-50 dark:bg-emerald-900/20 px-4 py-2 text-sm font-semibold text-emerald-700 dark:text-emerald-400 transition hover:bg-emerald-100 dark:hover:bg-emerald-900/30">
                        <svg class="w-4 h-4 ms-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        {{ __('تصدير Excel') }}
                    </a>
                    <a href="{{ route('company-payments-log.create') }}" class="inline-flex items-center rounded-lg bg-[#1e3a5f] dark:bg-[#2a4f7f] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#152d4a] dark:hover:bg-[#1e3a5f]">
                        <svg class="w-4 h-4 ms-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        {{ __('إضافة دفعة') }}
                    </a>
                </div>
            </div>

            <!-- Statistics Cards -->
            <section class="grid grid-cols-2 gap-3 lg:grid-cols-4">
                <div class="rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 text-center shadow-sm transition-colors">
                    <div class="text-xs font-semibold text-slate-500 dark:text-slate-400">{{ __('إجمالي الدفعات') }}</div>
                    <div class="mt-2 text-2xl font-bold text-slate-900 dark:text-slate-100">{{ number_format($stats['total'] ?? 0) }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 text-center shadow-sm transition-colors">
                    <div class="text-xs font-semibold text-slate-500 dark:text-slate-400">{{ __('هذا الشهر') }}</div>
                    <div class="mt-2 text-2xl font-bold text-sky-600 dark:text-sky-400">{{ number_format($stats['this_month'] ?? 0) }}</div>
                </div>
                <div class="rounded-lg border border-emerald-200 dark:border-emerald-800 bg-white dark:bg-slate-800 p-4 text-center shadow-sm transition-colors">
                    <div class="text-xs font-semibold text-emerald-600 dark:text-emerald-400">{{ __('إجمالي المبالغ') }}</div>
                    <div class="mt-2 text-2xl font-bold text-emerald-700 dark:text-emerald-400">{{ number_format($stats['total_amount'] ?? 0, 2) }} {{ __('د.م') }}</div>
                </div>
                <div class="rounded-lg border border-sky-200 dark:border-sky-800 bg-white dark:bg-slate-800 p-4 text-center shadow-sm transition-colors">
                    <div class="text-xs font-semibold text-sky-600 dark:text-sky-400">{{ __('هذا الشهر') }}</div>
                    <div class="mt-2 text-2xl font-bold text-sky-700 dark:text-sky-400">{{ number_format($stats['this_month_amount'] ?? 0, 2) }} {{ __('د.م') }}</div>
                </div>
            </section>

            <!-- Filters -->
            <section x-data="{ showFilters: false }" class="rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm transition-colors">
                <div class="flex items-center justify-between px-4 py-3 border-b border-slate-100 dark:border-slate-700">
                    <h3 class="text-sm font-bold text-slate-700 dark:text-slate-200">{{ __('الفلاتر') }}</h3>
                    <button @click="showFilters = !showFilters" class="text-sm text-[#1e3a5f] dark:text-[#4a8fd9] font-semibold hover:underline">
                        <span x-text="showFilters ? '{{ __('إخفاء') }}' : '{{ __('عرض') }}'"></span>
                    </button>
                </div>
                <div x-show="showFilters" x-cloak x-transition class="p-4">
                    <form method="GET" action="{{ route('company-payments-log.index') }}" class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">{{ __('الفترة') }}</label>
                            <select name="period" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm">
                                <option value="">{{ __('الكل') }}</option>
                                <option value="this_month" @selected(request('period') === 'this_month')>{{ __('هذا الشهر') }}</option>
                                <option value="last_month" @selected(request('period') === 'last_month')>{{ __('الشهر الماضي') }}</option>
                                <option value="this_year" @selected(request('period') === 'this_year')>{{ __('هذه السنة') }}</option>
                                <option value="last_year" @selected(request('period') === 'last_year')>{{ __('السنة الماضية') }}</option>
                                <option value="custom" @selected(request('period') === 'custom')>{{ __('فترة مخصصة') }}</option>
                            </select>
                        </div>
                        @if(request('period') === 'custom')
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">{{ __('من') }}</label>
                            <input type="date" name="date_from" value="{{ request('date_from') }}" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">{{ __('إلى') }}</label>
                            <input type="date" name="date_to" value="{{ request('date_to') }}" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm">
                        </div>
                        @endif
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">{{ __('الشركة') }}</label>
                            <select name="company_id" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm">
                                <option value="">{{ __('الكل') }}</option>
                                @foreach($companies ?? [] as $company)
                                    <option value="{{ $company->id }}" @selected(request('company_id') == $company->id)>{{ $company->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">{{ __('طريقة الدفع') }}</label>
                            <select name="payment_method" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm">
                                <option value="">{{ __('الكل') }}</option>
                                <option value="cash" @selected(request('payment_method') === 'cash')>{{ __('نقدي') }}</option>
                                <option value="check" @selected(request('payment_method') === 'check')>{{ __('شيك') }}</option>
                                <option value="bank_transfer" @selected(request('payment_method') === 'bank_transfer')>{{ __('تحويل بنكي') }}</option>
                                <option value="direct_debit" @selected(request('payment_method') === 'direct_debit')>{{ __('خصم مباشر') }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">{{ __('بحث') }}</label>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('رقم الشيك، البوليصة، الشركة...') }}" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm">
                        </div>
                        <div class="flex items-end gap-2 md:col-span-2 lg:col-span-4">
                            <button type="submit" class="inline-flex items-center rounded-lg bg-slate-800 dark:bg-slate-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-900 dark:hover:bg-slate-600">
                                <svg class="w-4 h-4 ms-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                {{ __('تطبيق') }}
                            </button>
                            <a href="{{ route('company-payments-log.index') }}" class="inline-flex items-center rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-300 transition hover:bg-slate-50 dark:hover:bg-slate-700">
                                {{ __('إلغاء') }}
                            </a>
                        </div>
                    </form>
                </div>
            </section>

            <!-- Table -->
            <section class="overflow-hidden rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm transition-colors">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700">
                        <thead class="bg-slate-50 dark:bg-slate-700/50">
                            <tr>
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-600 dark:text-slate-400">{{ __('#') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-600 dark:text-slate-400">{{ __('الشركة') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-600 dark:text-slate-400">{{ __('الفترة') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-600 dark:text-slate-400">{{ __('التاريخ') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-600 dark:text-slate-400">{{ __('المبلغ') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-600 dark:text-slate-400">{{ __('طريقة الدفع') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-600 dark:text-slate-400">{{ __('تفاصيل') }}</th>
                                <th class="px-4 py-3 text-center text-xs font-bold text-slate-600 dark:text-slate-400">{{ __('إجراءات') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700 bg-white dark:bg-slate-800">
                            @forelse($payments ?? [] as $payment)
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
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                                    <td class="px-4 py-3 text-sm text-slate-500 dark:text-slate-400">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-3 text-sm font-semibold text-slate-800 dark:text-slate-200">{{ $payment->company->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-slate-700 dark:text-slate-300">
                                        @if($payment->month && $payment->year)
                                            {{ $payment->month }}/{{ $payment->year }}
                                        @elseif($payment->period_start && $payment->period_end)
                                            {{ $payment->period_start }} {{ __('إلى') }} {{ $payment->period_end }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm text-slate-700 dark:text-slate-300">{{ optional($payment->payment_date)->format('Y-m-d') }}</td>
                                    <td class="px-4 py-3 text-sm font-bold text-emerald-600 dark:text-emerald-400">{{ number_format($payment->amount, 2) }} {{ __('د.م') }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $methodColors[$payment->payment_method] ?? 'bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300' }}">
                                            {{ $methodLabels[$payment->payment_method] ?? $payment->payment_method }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-slate-600 dark:text-slate-400">
                                        @if($payment->check_number)
                                            {{ __('شيك') }}: {{ $payment->check_number }}
                                        @elseif($payment->reference)
                                            {{ __('مرجع') }}: {{ $payment->reference }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center text-sm">
                                        <div class="flex items-center justify-center gap-1">
                                            <a href="{{ route('company-payments-log.show', $payment) }}" class="rounded-md border border-slate-300 dark:border-slate-600 px-2 py-1 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700" title="{{ __('عرض') }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            </a>
                                            <a href="{{ route('company-payments-log.edit', $payment) }}" class="rounded-md border border-sky-300 dark:border-sky-700 bg-sky-50 dark:bg-sky-900/20 px-2 py-1 text-xs font-semibold text-sky-700 dark:text-sky-400 hover:bg-sky-100 dark:hover:bg-sky-900/30" title="{{ __('تعديل') }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </a>
                                            <form action="{{ route('company-payments-log.destroy', $payment) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('هل أنت متأكد؟') }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-md border border-rose-300 dark:border-rose-700 bg-rose-50 dark:bg-rose-900/20 px-2 py-1 text-xs font-semibold text-rose-700 dark:text-rose-400 hover:bg-rose-100 dark:hover:bg-rose-900/30" title="{{ __('حذف') }}">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-12 text-center">
                                        <svg class="mx-auto w-12 h-12 text-slate-300 dark:text-slate-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                        <div class="text-sm text-slate-500 dark:text-slate-400">{{ __('لا توجد دفعات مسجلة') }}</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if(isset($payments) && $payments->hasPages())
                    <div class="border-t border-slate-200 dark:border-slate-700 px-4 py-3">
                        {{ $payments->links() }}
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
