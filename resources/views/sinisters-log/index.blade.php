<x-app-layout>
    <div class="py-6">
        <div class="mx-auto max-w-[95%] space-y-6 px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <div class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400 mb-1">
                        <a href="{{ route('dashboard') }}" class="hover:text-slate-700 dark:hover:text-slate-300">{{ __('لوحة التحكم') }}</a>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        <span>{{ __('سجل الحوادث') }}</span>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">{{ __('سجل الحوادث') }}</h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('متابعة وتسجيل الحوادث المرتبطة بالبواليص') }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('sinisters-log.print') }}?{{ http_build_query(request()->all()) }}" target="_blank" class="inline-flex items-center rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-300 transition hover:bg-slate-50 dark:hover:bg-slate-700">
                        <svg class="w-4 h-4 ms-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        {{ __('طباعة') }}
                    </a>
                    <a href="{{ route('sinisters-log.export') }}?{{ http_build_query(request()->all()) }}" class="inline-flex items-center rounded-lg border border-emerald-300 dark:border-emerald-700 bg-emerald-50 dark:bg-emerald-900/20 px-4 py-2 text-sm font-semibold text-emerald-700 dark:text-emerald-400 transition hover:bg-emerald-100 dark:hover:bg-emerald-900/30">
                        <svg class="w-4 h-4 ms-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        {{ __('تصدير Excel') }}
                    </a>
                    <a href="{{ route('sinisters-log.create') }}" class="inline-flex items-center rounded-lg bg-[#1e3a5f] dark:bg-[#2a4f7f] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#152d4a] dark:hover:bg-[#1e3a5f]">
                        <svg class="w-4 h-4 ms-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        {{ __('إضافة حادث') }}
                    </a>
                </div>
            </div>

            <!-- Statistics Cards -->
            <section class="grid grid-cols-2 gap-3 lg:grid-cols-4">
                <div class="rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 text-center shadow-sm transition-colors">
                    <div class="text-xs font-semibold text-slate-500 dark:text-slate-400">{{ __('إجمالي الحوادث') }}</div>
                    <div class="mt-2 text-2xl font-bold text-slate-900 dark:text-slate-100">{{ number_format($stats['total'] ?? 0) }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 text-center shadow-sm transition-colors">
                    <div class="text-xs font-semibold text-slate-500 dark:text-slate-400">{{ __('قيد الانتظار') }}</div>
                    <div class="mt-2 text-2xl font-bold text-amber-600 dark:text-amber-400">{{ number_format($stats['pending'] ?? 0) }}</div>
                </div>
                <div class="rounded-lg border border-rose-200 dark:border-rose-800 bg-white dark:bg-slate-800 p-4 text-center shadow-sm transition-colors">
                    <div class="text-xs font-semibold text-rose-600 dark:text-rose-400">{{ __('إجمالي الأضرار') }}</div>
                    <div class="mt-2 text-2xl font-bold text-rose-700 dark:text-rose-400">{{ number_format($stats['total_damage'] ?? 0, 2) }} {{ __('د.م') }}</div>
                </div>
                <div class="rounded-lg border border-emerald-200 dark:border-emerald-800 bg-white dark:bg-slate-800 p-4 text-center shadow-sm transition-colors">
                    <div class="text-xs font-semibold text-emerald-600 dark:text-emerald-400">{{ __('إجمالي التعويضات') }}</div>
                    <div class="mt-2 text-2xl font-bold text-emerald-700 dark:text-emerald-400">{{ number_format($stats['total_compensation'] ?? 0, 2) }} {{ __('د.م') }}</div>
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
                    <form method="GET" action="{{ route('sinisters-log.index') }}" class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
                        <!-- Period Filter -->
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
                        <!-- Type Filter -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">{{ __('نوع الحادث') }}</label>
                            <select name="type" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm">
                                <option value="">{{ __('الكل') }}</option>
                                <option value="accident" @selected(request('type') === 'accident')>{{ __('حادثة') }}</option>
                                <option value="theft" @selected(request('type') === 'theft')>{{ __('سرقة') }}</option>
                                <option value="fire" @selected(request('type') === 'fire')>{{ __('حريق') }}</option>
                                <option value="natural_disaster" @selected(request('type') === 'natural_disaster')>{{ __('كارثة طبيعية') }}</option>
                                <option value="glass_breakage" @selected(request('type') === 'glass_breakage')>{{ __('كسور زجاج') }}</option>
                                <option value="other" @selected(request('type') === 'other')>{{ __('أخرى') }}</option>
                            </select>
                        </div>
                        <!-- Status Filter -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">{{ __('الحالة') }}</label>
                            <select name="status" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm">
                                <option value="">{{ __('الكل') }}</option>
                                <option value="reported" @selected(request('status') === 'reported')>{{ __('مُبلغ') }}</option>
                                <option value="under_review" @selected(request('status') === 'under_review')>{{ __('قيد المراجعة') }}</option>
                                <option value="expert_assigned" @selected(request('status') === 'expert_assigned')>{{ __('تم تعيين خبير') }}</option>
                                <option value="approved" @selected(request('status') === 'approved')>{{ __('مقبول') }}</option>
                                <option value="rejected" @selected(request('status') === 'rejected')>{{ __('مرفوض') }}</option>
                                <option value="compensated" @selected(request('status') === 'compensated')>{{ __('تم التعويض') }}</option>
                                <option value="closed" @selected(request('status') === 'closed')>{{ __('مغلق') }}</option>
                            </select>
                        </div>
                        <!-- Company Filter -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">{{ __('الشركة') }}</label>
                            <select name="company_id" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm">
                                <option value="">{{ __('الكل') }}</option>
                                @foreach($companies ?? [] as $company)
                                    <option value="{{ $company->id }}" @selected(request('company_id') == $company->id)>{{ $company->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <!-- Search -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">{{ __('بحث') }}</label>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('رقم الحادث، البوليصة، العميل...') }}" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm">
                        </div>
                        <!-- Submit -->
                        <div class="flex items-end gap-2 md:col-span-2 lg:col-span-4">
                            <button type="submit" class="inline-flex items-center rounded-lg bg-slate-800 dark:bg-slate-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-900 dark:hover:bg-slate-600">
                                <svg class="w-4 h-4 ms-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                {{ __('تطبيق') }}
                            </button>
                            <a href="{{ route('sinisters-log.index') }}" class="inline-flex items-center rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-300 transition hover:bg-slate-50 dark:hover:bg-slate-700">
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
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-600 dark:text-slate-400">{{ __('رقم الحادث') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-600 dark:text-slate-400">{{ __('البوليصة') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-600 dark:text-slate-400">{{ __('العميل') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-600 dark:text-slate-400">{{ __('النوع') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-600 dark:text-slate-400">{{ __('تاريخ الحادث') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-600 dark:text-slate-400">{{ __('مبلغ الضرر') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-600 dark:text-slate-400">{{ __('التعويض') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-600 dark:text-slate-400">{{ __('الحالة') }}</th>
                                <th class="px-4 py-3 text-center text-xs font-bold text-slate-600 dark:text-slate-400">{{ __('إجراءات') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700 bg-white dark:bg-slate-800">
                            @forelse($sinisters ?? [] as $sinister)
                                @php
                                    $statusColors = [
                                        'reported' => 'bg-sky-100 dark:bg-sky-900/30 text-sky-800 dark:text-sky-300',
                                        'under_review' => 'bg-amber-100 dark:bg-amber-900/30 text-amber-800 dark:text-amber-300',
                                        'expert_assigned' => 'bg-violet-100 dark:bg-violet-900/30 text-violet-800 dark:text-violet-300',
                                        'approved' => 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-800 dark:text-emerald-300',
                                        'rejected' => 'bg-rose-100 dark:bg-rose-900/30 text-rose-800 dark:text-rose-300',
                                        'compensated' => 'bg-teal-100 dark:bg-teal-900/30 text-teal-800 dark:text-teal-300',
                                        'closed' => 'bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300',
                                    ];
                                    $typeColors = [
                                        'accident' => 'text-rose-600 dark:text-rose-400',
                                        'theft' => 'text-amber-600 dark:text-amber-400',
                                        'fire' => 'text-orange-600 dark:text-orange-400',
                                        'natural_disaster' => 'text-sky-600 dark:text-sky-400',
                                        'glass_breakage' => 'text-cyan-600 dark:text-cyan-400',
                                        'other' => 'text-slate-600 dark:text-slate-400',
                                    ];
                                    $typeLabels = [
                                        'accident' => __('حادثة'), 'theft' => __('سرقة'), 'fire' => __('حريق'),
                                        'natural_disaster' => __('كارثة طبيعية'), 'glass_breakage' => __('كسور زجاج'), 'other' => __('أخرى'),
                                    ];
                                    $statusLabels = [
                                        'reported' => __('مُبلغ'), 'under_review' => __('قيد المراجعة'), 'expert_assigned' => __('تم تعيين خبير'),
                                        'approved' => __('مقبول'), 'rejected' => __('مرفوض'), 'compensated' => __('تم التعويض'), 'closed' => __('مغلق'),
                                    ];
                                @endphp
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                                    <td class="px-4 py-3 text-sm font-bold text-[#1e3a5f] dark:text-[#4a8fd9]">{{ $sinister->sinister_number }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        <div class="font-semibold text-slate-800 dark:text-slate-200">{{ $sinister->policy->policy_number ?? '-' }}</div>
                                        <div class="text-xs text-slate-500 dark:text-slate-400">{{ $sinister->policy->insuranceType->name ?? '-' }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-slate-700 dark:text-slate-300">{{ $sinister->policy->client->full_name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm font-semibold {{ $typeColors[$sinister->type] ?? 'text-slate-600' }}">{{ $typeLabels[$sinister->type] ?? $sinister->type }}</td>
                                    <td class="px-4 py-3 text-sm text-slate-700 dark:text-slate-300">{{ optional($sinister->incident_date)->format('Y-m-d') }}</td>
                                    <td class="px-4 py-3 text-sm font-semibold text-rose-600 dark:text-rose-400">{{ $sinister->damage_amount ? number_format($sinister->damage_amount, 2) . ' ' . __('د.م') : '-' }}</td>
                                    <td class="px-4 py-3 text-sm font-semibold text-emerald-600 dark:text-emerald-400">{{ $sinister->compensation_amount ? number_format($sinister->compensation_amount, 2) . ' ' . __('د.م') : '-' }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $statusColors[$sinister->status] ?? 'bg-slate-100 text-slate-700' }}">
                                            {{ $statusLabels[$sinister->status] ?? $sinister->status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center text-sm">
                                        <div class="flex items-center justify-center gap-1">
                                            <a href="{{ route('sinisters-log.show', $sinister) }}" class="rounded-md border border-slate-300 dark:border-slate-600 px-2 py-1 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700" title="{{ __('عرض') }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            </a>
                                            <a href="{{ route('sinisters-log.edit', $sinister) }}" class="rounded-md border border-sky-300 dark:border-sky-700 bg-sky-50 dark:bg-sky-900/20 px-2 py-1 text-xs font-semibold text-sky-700 dark:text-sky-400 hover:bg-sky-100 dark:hover:bg-sky-900/30" title="{{ __('تعديل') }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </a>
                                            <form action="{{ route('sinisters-log.destroy', $sinister) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('هل أنت متأكد من حذف هذا الحادث؟') }}')">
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
                                    <td colspan="9" class="px-4 py-12 text-center">
                                        <svg class="mx-auto w-12 h-12 text-slate-300 dark:text-slate-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                                        <div class="text-sm text-slate-500 dark:text-slate-400">{{ __('لا توجد حوادث مسجلة') }}</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if(isset($sinisters) && $sinisters->hasPages())
                    <div class="border-t border-slate-200 dark:border-slate-700 px-4 py-3">
                        {{ $sinisters->links() }}
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
