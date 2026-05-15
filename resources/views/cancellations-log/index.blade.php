<x-app-layout>
    <div class="py-6">
        <div class="mx-auto max-w-[95%] space-y-6 px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <div class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400 mb-1">
                        <a href="{{ route('dashboard') }}" class="hover:text-slate-700 dark:hover:text-slate-300">{{ __('لوحة التحكم') }}</a>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        <span>{{ __('سجل الإلغاءات والفسخ') }}</span>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">{{ __('سجل الإلغاءات والفسخ') }}</h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('متابعة سجل إلغاءات وفسخيات البواليص') }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('cancellations-log.print') }}?{{ http_build_query(request()->all()) }}" target="_blank" class="inline-flex items-center rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-300 transition hover:bg-slate-50 dark:hover:bg-slate-700">
                        <svg class="w-4 h-4 ms-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        {{ __('طباعة') }}
                    </a>
                    <a href="{{ route('cancellations-log.export') }}?{{ http_build_query(request()->all()) }}" class="inline-flex items-center rounded-lg border border-emerald-300 dark:border-emerald-700 bg-emerald-50 dark:bg-emerald-900/20 px-4 py-2 text-sm font-semibold text-emerald-700 dark:text-emerald-400 transition hover:bg-emerald-100 dark:hover:bg-emerald-900/30">
                        <svg class="w-4 h-4 ms-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        {{ __('تصدير Excel') }}
                    </a>
                </div>
            </div>

            <!-- Statistics Cards -->
            <section class="grid grid-cols-2 gap-3 lg:grid-cols-4">
                <div class="rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 text-center shadow-sm transition-colors">
                    <div class="text-xs font-semibold text-slate-500 dark:text-slate-400">{{ __('إجمالي الإلغاءات') }}</div>
                    <div class="mt-2 text-2xl font-bold text-slate-900 dark:text-slate-100">{{ number_format($stats['total'] ?? 0) }}</div>
                </div>
                <div class="rounded-lg border border-rose-200 dark:border-rose-800 bg-white dark:bg-slate-800 p-4 text-center shadow-sm transition-colors">
                    <div class="text-xs font-semibold text-rose-600 dark:text-rose-400">{{ __('إلغاءات') }}</div>
                    <div class="mt-2 text-2xl font-bold text-rose-700 dark:text-rose-400">{{ number_format($stats['cancellations'] ?? 0) }}</div>
                </div>
                <div class="rounded-lg border border-amber-200 dark:border-amber-800 bg-white dark:bg-slate-800 p-4 text-center shadow-sm transition-colors">
                    <div class="text-xs font-semibold text-amber-600 dark:text-amber-400">{{ __('فسخيات') }}</div>
                    <div class="mt-2 text-2xl font-bold text-amber-700 dark:text-amber-400">{{ number_format($stats['rescissions'] ?? 0) }}</div>
                </div>
                <div class="rounded-lg border border-emerald-200 dark:border-emerald-800 bg-white dark:bg-slate-800 p-4 text-center shadow-sm transition-colors">
                    <div class="text-xs font-semibold text-emerald-600 dark:text-emerald-400">{{ __('إجمالي المسترجع') }}</div>
                    <div class="mt-2 text-2xl font-bold text-emerald-700 dark:text-emerald-400">{{ number_format($stats['total_refund'] ?? 0, 2) }} {{ __('د.م') }}</div>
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
                    <form method="GET" action="{{ route('cancellations-log.index') }}" class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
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
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">{{ __('النوع') }}</label>
                            <select name="type" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm">
                                <option value="">{{ __('الكل') }}</option>
                                <option value="cancellation" @selected(request('type') === 'cancellation')>{{ __('إلغاء') }}</option>
                                <option value="rescission" @selected(request('type') === 'rescission')>{{ __('فسخ') }}</option>
                                <option value="expiration" @selected(request('type') === 'expiration')>{{ __('انتهاء صلاحية') }}</option>
                                <option value="transfer" @selected(request('type') === 'transfer')>{{ __('تحويل') }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">{{ ('الشركة') }}</label>
                            <select name="company_id" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm">
                                <option value="">{{ __('الكل') }}</option>
                                @foreach($companies ?? [] as $company)
                                    <option value="{{ $company->id }}" @selected(request('company_id') == $company->id)>{{ $company->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">{{ __('بحث') }}</label>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('رقم البوليصة، العميل...') }}" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm">
                        </div>
                        <div class="flex items-end gap-2 md:col-span-2 lg:col-span-4">
                            <button type="submit" class="inline-flex items-center rounded-lg bg-slate-800 dark:bg-slate-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-900 dark:hover:bg-slate-600">
                                <svg class="w-4 h-4 ms-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                {{ __('تطبيق') }}
                            </button>
                            <a href="{{ route('cancellations-log.index') }}" class="inline-flex items-center rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-300 transition hover:bg-slate-50 dark:hover:bg-slate-700">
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
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-600 dark:text-slate-400">{{ __('البوليصة') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-600 dark:text-slate-400">{{ __('العميل') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-600 dark:text-slate-400">{{ __('النوع') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-600 dark:text-slate-400">{{ __('التاريخ') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-600 dark:text-slate-400">{{ __('المبلغ المسترجع') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-600 dark:text-slate-400">{{ __('الشركة') }}</th>
                                <th class="px-4 py-3 text-center text-xs font-bold text-slate-600 dark:text-slate-400">{{ __('إجراءات') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700 bg-white dark:bg-slate-800">
                            @forelse($cancellations ?? [] as $cancellation)
                                @php
                                    $typeColors = [
                                        'cancellation' => 'bg-rose-100 dark:bg-rose-900/30 text-rose-800 dark:text-rose-300',
                                        'rescission' => 'bg-amber-100 dark:bg-amber-900/30 text-amber-800 dark:text-amber-300',
                                        'expiration' => 'bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300',
                                        'transfer' => 'bg-sky-100 dark:bg-sky-900/30 text-sky-800 dark:text-sky-300',
                                    ];
                                    $typeLabels = [
                                        'cancellation' => __('إلغاء'),
                                        'rescission' => __('فسخ'),
                                        'expiration' => __('انتهاء صلاحية'),
                                        'transfer' => __('تحويل'),
                                    ];
                                @endphp
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                                    <td class="px-4 py-3 text-sm text-slate-500 dark:text-slate-400">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-3 text-sm font-semibold text-[#1e3a5f] dark:text-[#4a8fd9]">{{ $cancellation->policy->policy_number ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-slate-700 dark:text-slate-300">{{ $cancellation->policy->client->full_name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $typeColors[$cancellation->type] ?? 'bg-slate-100 text-slate-700' }}">
                                            {{ $typeLabels[$cancellation->type] ?? $cancellation->type }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-slate-700 dark:text-slate-300">{{ optional($cancellation->cancellation_date)->format('Y-m-d') }}</td>
                                    <td class="px-4 py-3 text-sm font-semibold text-emerald-600 dark:text-emerald-400">
                                        {{ $cancellation->refund_amount ? number_format($cancellation->refund_amount, 2) . ' ' . __('د.م') : '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-slate-700 dark:text-slate-300">{{ $cancellation->policy->company->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-center text-sm">
                                        <div class="flex items-center justify-center gap-1">
                                            <a href="{{ route('cancellations-log.show', $cancellation) }}" class="rounded-md border border-slate-300 dark:border-slate-600 px-2 py-1 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700" title="{{ __('عرض') }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-12 text-center">
                                        <svg class="mx-auto w-12 h-12 text-slate-300 dark:text-slate-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        <div class="text-sm text-slate-500 dark:text-slate-400">{{ __('لا توجد إلغاءات مسجلة') }}</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if(isset($cancellations) && $cancellations->hasPages())
                    <div class="border-t border-slate-200 dark:border-slate-700 px-4 py-3">
                        {{ $cancellations->links() }}
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
