<x-app-layout>
    <div class="py-6">
        <div class="mx-auto max-w-[95%] space-y-6 px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <div class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400">
                <a href="{{ route('dashboard') }}" class="hover:text-slate-700 dark:hover:text-slate-300">{{ __('لوحة التحكم') }}</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                <a href="{{ route('sinisters-log.index') }}" class="hover:text-slate-700 dark:hover:text-slate-300">{{ __('سجل الحوادث') }}</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                <span>{{ $sinister->sinister_number ?? __('تفاصيل الحادث') }}</span>
            </div>

            <!-- Header -->
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div class="flex items-center gap-3">
                    <div class="p-2 rounded-lg bg-rose-50 dark:bg-rose-900/20 border border-rose-200 dark:border-rose-800">
                        <svg class="w-6 h-6 text-rose-600 dark:text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">{{ $sinister->sinister_number }}</h2>
                        <div class="flex items-center gap-2 mt-1">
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
                                $statusLabels = [
                                    'reported' => __('مُبلغ'), 'under_review' => __('قيد المراجعة'), 'expert_assigned' => __('تم تعيين خبير'),
                                    'approved' => __('مقبول'), 'rejected' => __('مرفوض'), 'compensated' => __('تم التعويض'), 'closed' => __('مغلق'),
                                ];
                            @endphp
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $statusColors[$sinister->status] ?? 'bg-slate-100 text-slate-700' }}">
                                {{ $statusLabels[$sinister->status] ?? $sinister->status }}
                            </span>
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ $sinister->type_label }}</span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('sinisters-log.print', $sinister) }}" target="_blank" class="inline-flex items-center rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-300 transition hover:bg-slate-50 dark:hover:bg-slate-700">
                        <svg class="w-4 h-4 ms-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        {{ __('طباعة') }}
                    </a>
                    <a href="{{ route('sinisters-log.edit', $sinister) }}" class="inline-flex items-center rounded-lg border border-sky-300 dark:border-sky-700 bg-sky-50 dark:bg-sky-900/20 px-4 py-2 text-sm font-semibold text-sky-700 dark:text-sky-400 transition hover:bg-sky-100 dark:hover:bg-sky-900/30">
                        <svg class="w-4 h-4 ms-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        {{ __('تعديل') }}
                    </a>
                    <form action="{{ route('sinisters-log.destroy', $sinister) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('هل أنت متأكد من حذف هذا الحادث؟') }}')">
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
                <!-- Incident Info -->
                <div class="rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm p-6">
                    <h3 class="text-base font-bold text-slate-800 dark:text-slate-100 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ __('معلومات الحادث') }}
                    </h3>
                    <div class="space-y-3">
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('نوع الحادث') }}</span>
                            <span class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ $sinister->type_label }}</span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('تاريخ الحادث') }}</span>
                            <span class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ optional($sinister->incident_date)->format('Y-m-d') }}</span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('تاريخ التصريح') }}</span>
                            <span class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ optional($sinister->declaration_date)->format('Y-m-d') }}</span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('تاريخ الإنشاء') }}</span>
                            <span class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ optional($sinister->created_at)->format('Y-m-d H:i') }}</span>
                        </div>
                        @if($sinister->expert_name)
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('الخبير') }}</span>
                            <span class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ $sinister->expert_name }}</span>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Financial Info -->
                <div class="rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm p-6">
                    <h3 class="text-base font-bold text-slate-800 dark:text-slate-100 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ __('المعلومات المالية') }}
                    </h3>
                    <div class="space-y-3">
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('مبلغ الضرر') }}</span>
                            <span class="text-sm font-bold text-rose-600 dark:text-rose-400">{{ $sinister->damage_amount ? number_format($sinister->damage_amount, 2) . ' ' . __('د.م') : '-' }}</span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('مبلغ التعويض') }}</span>
                            <span class="text-sm font-bold text-emerald-600 dark:text-emerald-400">{{ $sinister->compensation_amount ? number_format($sinister->compensation_amount, 2) . ' ' . __('د.م') : '-' }}</span>
                        </div>
                        @if($sinister->damage_amount && $sinister->compensation_amount)
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('نسبة التعويض') }}</span>
                            <span class="text-sm font-bold text-slate-800 dark:text-slate-200">{{ number_format(($sinister->compensation_amount / $sinister->damage_amount) * 100, 1) }}%</span>
                        </div>
                        @endif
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
                            <a href="{{ route('policies.show', $sinister->policy) }}" class="text-sm font-bold text-[#1e3a5f] dark:text-[#4a8fd9] hover:underline">{{ $sinister->policy->policy_number ?? '-' }}</a>
                        </div>
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('نوع التأمين') }}</span>
                            <span class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ $sinister->policy->insuranceType->name ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('الشركة') }}</span>
                            <span class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ $sinister->policy->company->name ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('تاريخ البداية') }}</span>
                            <span class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ optional($sinister->policy->start_date)->format('Y-m-d') }}</span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('تاريخ النهاية') }}</span>
                            <span class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ optional($sinister->policy->end_date)->format('Y-m-d') }}</span>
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
                            <a href="{{ route('clients.show', $sinister->policy->client) }}" class="text-sm font-bold text-[#1e3a5f] dark:text-[#4a8fd9] hover:underline">{{ $sinister->policy->client->full_name ?? '-' }}</a>
                        </div>
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('رقم الهاتف') }}</span>
                            <span class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ $sinister->policy->client->phone ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('البريد الإلكتروني') }}</span>
                            <span class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ $sinister->policy->client->email ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700">
                            <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('رقم المركبة') }}</span>
                            <span class="text-sm font-semibold font-mono text-slate-800 dark:text-slate-200">{{ $sinister->policy->vehicle_plate ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description & Notes -->
            @if($sinister->description || $sinister->notes)
            <div class="rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm p-6">
                <h3 class="text-base font-bold text-slate-800 dark:text-slate-100 mb-4">{{ __('التفاصيل والملاحظات') }}</h3>
                @if($sinister->description)
                <div class="mb-4">
                    <span class="text-sm font-semibold text-slate-500 dark:text-slate-400">{{ __('وصف الحادث') }}:</span>
                    <p class="mt-1 text-sm text-slate-700 dark:text-slate-300 leading-relaxed">{{ $sinister->description }}</p>
                </div>
                @endif
                @if($sinister->notes)
                <div>
                    <span class="text-sm font-semibold text-slate-500 dark:text-slate-400">{{ __('ملاحظات') }}:</span>
                    <p class="mt-1 text-sm text-slate-700 dark:text-slate-300 leading-relaxed">{{ $sinister->notes }}</p>
                </div>
                @endif
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
