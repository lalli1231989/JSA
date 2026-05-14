<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-slate-800">{{ __('لوحة التحكم') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('نظرة سريعة على الإنتاج والمالية') }}</p>
            </div>

            <form action="{{ route('policies.index') }}" method="GET" class="flex w-full max-w-2xl items-center gap-2">
                <div class="relative flex-1">
                    <input
                        type="text"
                        name="search"
                        placeholder="{{ __('ابحث برقم الشهادة أو CIN أو رقم البوليصة أو رقم المركبة...') }}"
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm shadow-sm focus:border-sky-500 focus:ring-1 focus:ring-sky-500"
                    >
                </div>
                <button type="submit" class="inline-flex items-center rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-900">
                    {{ __('بحث') }}
                </button>
            </form>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        @if($role === 'admin')
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('إجمالي البواليص') }}</div>
                    <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($totalPolicies) }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('النشطة') }}</div>
                    <div class="mt-2 text-2xl font-bold text-emerald-700">{{ number_format($activePolicies) }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('المنتهية') }}</div>
                    <div class="mt-2 text-2xl font-bold text-rose-700">{{ number_format($expiredPolicies) }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('العملاء') }}</div>
                    <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($totalClients) }}</div>
                </div>
            </section>

            <section class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('إجمالي الأقساط') }}</div>
                    <div class="mt-2 text-xl font-bold text-slate-900">{{ number_format($totalRevenue, 2) }} {{ __('د.م') }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('المدفوع') }}</div>
                    <div class="mt-2 text-xl font-bold text-emerald-700">{{ number_format($totalPaid, 2) }} {{ __('د.م') }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('المتبقي') }}</div>
                    <div class="mt-2 text-xl font-bold text-amber-700">{{ number_format($totalPending + $totalDebt, 2) }} {{ __('د.م') }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('المصاريف') }}</div>
                    <div class="mt-2 text-xl font-bold text-rose-700">{{ number_format($totalExpenses, 2) }} {{ __('د.م') }}</div>
                </div>
            </section>

            <section class="rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h3 class="text-base font-semibold text-slate-800">{{ __('الصناديق') }}</h3>
                    <p class="mt-1 text-sm text-slate-500">{{ __('الأرصدة الحالية وحركة اليوم') }}</p>
                </div>

                <div class="grid grid-cols-1 gap-4 border-b border-slate-200 px-6 py-4 md:grid-cols-3">
                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-3 text-center">
                        <div class="text-xs font-semibold text-slate-500">{{ __('داخل اليوم') }}</div>
                        <div class="mt-1 text-lg font-bold text-emerald-700">{{ number_format($todayCashIn, 2) }} {{ __('د.م') }}</div>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-3 text-center">
                        <div class="text-xs font-semibold text-slate-500">{{ __('خارج اليوم') }}</div>
                        <div class="mt-1 text-lg font-bold text-rose-700">{{ number_format($todayCashOut, 2) }} {{ __('د.م') }}</div>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-3 text-center">
                        <div class="text-xs font-semibold text-slate-500">{{ __('الصافي') }}</div>
                        <div class="mt-1 text-lg font-bold {{ $todayCashNet >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">{{ number_format($todayCashNet, 2) }} {{ __('د.م') }}</div>
                    </div>
                </div>

                <div class="p-6">
                    @if($cashBoxes->count() > 0)
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
                            @foreach($cashBoxes as $cashBox)
                                @php
                                    $movement = $todayCashMovements->get($cashBox->id);
                                    $boxIn = (float) ($movement->total_in ?? 0);
                                    $boxOut = (float) ($movement->total_out ?? 0);
                                    $boxNet = $boxIn - $boxOut;
                                @endphp
                                <div class="rounded-lg border border-slate-200 bg-white p-4">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <div class="font-semibold text-slate-800">{{ __($cashBox->name) }}</div>
                                            <div class="text-xs text-slate-500">{{ $cashBox->type_label }}</div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-xs text-slate-500">{{ __('الرصيد الحالي') }}</div>
                                            <div class="font-semibold text-sky-700">{{ number_format($cashBox->current_balance, 2) }} {{ __('د.م') }}</div>
                                        </div>
                                    </div>
                                    <div class="mt-4 grid grid-cols-3 gap-2 text-center text-xs">
                                        <div class="rounded border border-slate-200 bg-slate-50 p-2">
                                            <div class="font-semibold text-emerald-700">{{ number_format($boxIn, 2) }}</div>
                                            <div class="text-slate-500">{{ __('داخل') }}</div>
                                        </div>
                                        <div class="rounded border border-slate-200 bg-slate-50 p-2">
                                            <div class="font-semibold text-rose-700">{{ number_format($boxOut, 2) }}</div>
                                            <div class="text-slate-500">{{ __('خارج') }}</div>
                                        </div>
                                        <div class="rounded border border-slate-200 bg-slate-50 p-2">
                                            <div class="font-semibold {{ $boxNet >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">{{ number_format($boxNet, 2) }}</div>
                                            <div class="text-slate-500">{{ __('الصافي') }}</div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-lg border border-dashed border-slate-300 bg-slate-50 px-4 py-8 text-center text-sm text-slate-500">
                            {{ __('لا توجد صناديق نشطة حاليا') }}
                        </div>
                    @endif
                </div>
            </section>

            <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-base font-semibold text-slate-800">{{ __('الميزانية العامة') }}</h3>
                <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                        <div class="text-xs font-semibold text-slate-500">{{ __('إجمالي العمولات (الإيرادات)') }}</div>
                        <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($totalProfit, 2) }} {{ __('د.م') }}</div>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                        <div class="text-xs font-semibold text-slate-500">{{ __('إجمالي المصاريف') }}</div>
                        <div class="mt-2 text-2xl font-bold text-rose-700">{{ number_format($totalExpenses, 2) }} {{ __('د.م') }}</div>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                        <div class="text-xs font-semibold text-slate-500">{{ __('الربح الصافي') }}</div>
                        <div class="mt-2 text-2xl font-bold {{ $netProfit >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">{{ number_format($netProfit, 2) }} {{ __('د.م') }}</div>
                    </div>
                </div>
            </section>
        @else
            <section class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                <h3 class="text-base font-semibold text-slate-800">{{ __('ملخص اليوم') }} {{ now()->format('d/m/Y') }}</h3>
            </section>

            <section class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-6">
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('إجمالي المعاملات') }}</div>
                    <div class="mt-2 text-2xl font-bold text-slate-900">{{ $todayCount }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('إنشاء') }}</div>
                    <div class="mt-2 text-2xl font-bold text-emerald-700">{{ $todayNew }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('تجديد') }}</div>
                    <div class="mt-2 text-2xl font-bold text-sky-700">{{ $todayRenew }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('تغيير') }}</div>
                    <div class="mt-2 text-2xl font-bold text-amber-700">{{ $todayChange }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('إلغاء') }}</div>
                    <div class="mt-2 text-2xl font-bold text-rose-700">{{ $todayCancel }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('دفعات') }}</div>
                    <div class="mt-2 text-2xl font-bold text-violet-700">{{ $todayPayment }}</div>
                </div>
            </section>

            <section class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('إجمالي المبالغ') }}</div>
                    <div class="mt-2 text-xl font-bold text-slate-900">{{ number_format(abs($todayAmount), 2) }} {{ __('د.م') }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('المدفوع') }}</div>
                    <div class="mt-2 text-xl font-bold text-emerald-700">{{ number_format($todayPaid, 2) }} {{ __('د.م') }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('المتبقي') }}</div>
                    <div class="mt-2 text-xl font-bold text-amber-700">{{ number_format(max(0, $todayRemaining), 2) }} {{ __('د.م') }}</div>
                </div>
            </section>

            <section x-data="{ showCashBox: false }" class="rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-col gap-3 border-b border-slate-200 px-6 py-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h3 class="text-base font-semibold text-slate-800">{{ __('صندوق اليوم') }}</h3>
                        <p class="mt-1 text-sm text-slate-500">{{ __('حركات الصناديق المسجلة اليوم') }}</p>
                    </div>
                    <button type="button" @click="showCashBox = !showCashBox" class="inline-flex items-center rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-900">
                        <span x-text="showCashBox ? '{{ __('إخفاء صندوق اليوم') }}' : '{{ __('عرض صندوق اليوم') }}'"></span>
                    </button>
                </div>
                <div x-show="showCashBox" x-cloak class="p-6">
                    @if($todayCashMovements->count() > 0)
                        <div class="mb-4 grid grid-cols-1 gap-4 md:grid-cols-3">
                            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4 text-center">
                                <div class="text-xs font-semibold text-slate-500">{{ __('داخل اليوم') }}</div>
                                <div class="mt-2 text-xl font-bold text-emerald-700">{{ number_format($todayCashIn, 2) }} {{ __('د.م') }}</div>
                            </div>
                            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4 text-center">
                                <div class="text-xs font-semibold text-slate-500">{{ __('خارج اليوم') }}</div>
                                <div class="mt-2 text-xl font-bold text-rose-700">{{ number_format($todayCashOut, 2) }} {{ __('د.م') }}</div>
                            </div>
                            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4 text-center">
                                <div class="text-xs font-semibold text-slate-500">{{ __('الصافي') }}</div>
                                <div class="mt-2 text-xl font-bold {{ $todayCashNet >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">{{ number_format($todayCashNet, 2) }} {{ __('د.م') }}</div>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
                            @foreach($cashBoxes as $cashBox)
                                @php
                                    $movement = $todayCashMovements->get($cashBox->id);
                                    $boxIn = (float) ($movement->total_in ?? 0);
                                    $boxOut = (float) ($movement->total_out ?? 0);
                                    $boxNet = $boxIn - $boxOut;
                                @endphp
                                @if($boxIn > 0 || $boxOut > 0)
                                    <div class="rounded-lg border border-slate-200 bg-white p-4">
                                        <div class="mb-3 flex items-center justify-between gap-3">
                                            <div>
                                                <div class="font-semibold text-slate-800">{{ __($cashBox->name) }}</div>
                                                <div class="text-xs text-slate-500">{{ $cashBox->type_label }}</div>
                                            </div>
                                            <div class="text-sm font-semibold {{ $boxNet >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">{{ number_format($boxNet, 2) }} {{ __('د.م') }}</div>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2 text-center text-xs">
                                            <div class="rounded border border-slate-200 bg-slate-50 p-2">
                                                <div class="font-semibold text-emerald-700">{{ number_format($boxIn, 2) }}</div>
                                                <div class="text-slate-500">{{ __('داخل') }}</div>
                                            </div>
                                            <div class="rounded border border-slate-200 bg-slate-50 p-2">
                                                <div class="font-semibold text-rose-700">{{ number_format($boxOut, 2) }}</div>
                                                <div class="text-slate-500">{{ __('خارج') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-lg border border-dashed border-slate-300 bg-slate-50 px-4 py-8 text-center text-sm text-slate-500">
                            {{ __('لا توجد حركات مالية مسجلة اليوم') }}
                        </div>
                    @endif
                </div>
            </section>
        @endif

        @if($upcomingRenewals->count() > 0)
            <section class="rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 bg-slate-50 px-6 py-4">
                    <h3 class="text-base font-semibold text-slate-800">{{ __('بوليصات تنتهي خلال 30 يوم') }}</h3>
                </div>
                <div class="space-y-3 p-6">
                    @foreach($upcomingRenewals as $policy)
                        <div class="flex flex-col gap-3 rounded-lg border border-slate-200 bg-white p-3 md:flex-row md:items-center md:justify-between">
                            <div class="text-sm text-slate-700">
                                <span class="font-semibold text-slate-900">{{ $policy->client->full_name ?? __('بدون عميل') }}</span>
                                <span class="mx-2 text-slate-400">|</span>
                                <span>{{ $policy->policy_number }}</span>
                                <span class="mx-2 text-slate-400">|</span>
                                <span>{{ $policy->insuranceType->name ?? '-' }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">{{ $policy->end_date->diffInDays(now()) }} {{ __('يوم') }}</span>
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ $policy->end_date->format('Y-m-d') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
