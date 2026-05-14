<x-app-layout>
    <div class="py-6">
        <div class="mx-auto max-w-[95%] space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-800">{{ __('سجل الإنتاج الشامل') }}</h2>
                    <p class="text-sm text-slate-500">{{ __('كل العمليات مسجلة تلقائياً') }}</p>
                </div>
            </div>

            @php
                $types = [
                    'new' => __('إنشاء'),
                    'renewal' => __('تجديد'),
                    'change' => __('تغيير'),
                    'cancel' => __('إلغاء'),
                    'terminate' => __('فسخ'),
                    'payment' => __('دفع'),
                    'company_payment' => __('أداء'),
                ];
                $typeColors = [
                    'new' => 'bg-emerald-100 text-emerald-800',
                    'renewal' => 'bg-sky-100 text-sky-800',
                    'change' => 'bg-amber-100 text-amber-800',
                    'cancel' => 'bg-rose-100 text-rose-800',
                    'terminate' => 'bg-slate-200 text-slate-700',
                    'payment' => 'bg-violet-100 text-violet-800',
                    'company_payment' => 'bg-indigo-100 text-indigo-800',
                ];
            @endphp

            <section class="grid grid-cols-2 gap-3 md:grid-cols-4 xl:grid-cols-7">
                @foreach($types as $key => $label)
                    <div class="rounded-lg border border-slate-200 bg-white p-3 text-center shadow-sm">
                        <div class="text-xs font-semibold text-slate-500">{{ $label }}</div>
                        <div class="mt-1 text-xl font-bold text-slate-900">{{ $countByType[$key] ?? 0 }}</div>
                    </div>
                @endforeach
            </section>

            <section class="grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-5">
                <div class="rounded-lg border border-slate-200 bg-white p-3 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('إجمالي السعر') }}</div>
                    <div class="mt-1 text-xl font-bold text-slate-900">{{ number_format($totalPrice, 2) }} {{ __('د.م') }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-3 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('الرسوم') }}</div>
                    <div class="mt-1 text-xl font-bold text-slate-900">{{ number_format($totalFees, 2) }} {{ __('د.م') }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-3 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('إجمالي المبالغ') }}</div>
                    <div class="mt-1 text-xl font-bold text-slate-900">{{ number_format($totalAmount, 2) }} {{ __('د.م') }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-3 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('إجمالي العمولات') }}</div>
                    <div class="mt-1 text-xl font-bold text-slate-900">{{ number_format($totalCommission, 2) }} {{ __('د.م') }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-3 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('إجمالي مستحق/مدفوع للشركة') }}</div>
                    <div class="mt-1 text-xl font-bold text-slate-900">{{ number_format($totalCompanyDue, 2) }} {{ __('د.م') }}</div>
                </div>
            </section>

            <form method="GET" class="grid grid-cols-1 gap-4 rounded-lg border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700">{{ __('نوع العملية') }}</label>
                    <select name="operation_type" class="mt-1 block w-full rounded-md border-slate-300">
                        <option value="">{{ __('الكل') }}</option>
                        <option value="new" @selected(request('operation_type') === 'new')>{{ __('إنشاء') }}</option>
                        <option value="renewal" @selected(request('operation_type') === 'renewal')>{{ __('تجديد') }}</option>
                        <option value="change_policy" @selected(request('operation_type') === 'change_policy')>{{ __('تغيير') }}</option>
                        <option value="cancel" @selected(request('operation_type') === 'cancel')>{{ __('إلغاء') }}</option>
                        <option value="terminate" @selected(request('operation_type') === 'terminate')>{{ __('فسخ') }}</option>
                        <option value="payment" @selected(request('operation_type') === 'payment')>{{ __('دفع') }}</option>
                        <option value="company_payment" @selected(request('operation_type') === 'company_payment')>{{ __('أداء شركة') }}</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">{{ __('اسم العميل') }}</label>
                    <input type="text" name="client_name" value="{{ request('client_name') }}" placeholder="{{ __('ابحث...') }}" class="mt-1 block w-full rounded-md border-slate-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">{{ __('من تاريخ') }}</label>
                    <input type="date" name="from_date" value="{{ request('from_date') }}" class="mt-1 block w-full rounded-md border-slate-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">{{ __('إلى تاريخ') }}</label>
                    <input type="date" name="to_date" value="{{ request('to_date') }}" class="mt-1 block w-full rounded-md border-slate-300">
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="inline-flex items-center rounded-md bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900">{{ __('تصفية') }}</button>
                    <a href="{{ route('production-logs.index') }}" class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">{{ __('إلغاء') }}</a>
                </div>
            </form>

            <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-xs">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-2 py-3 text-right font-semibold text-slate-600">#</th>
                                <th class="px-2 py-3 text-right font-semibold text-slate-600">{{ __('التاريخ') }}</th>
                                <th class="px-2 py-3 text-right font-semibold text-slate-600">{{ __('النوع') }}</th>
                                <th class="px-2 py-3 text-right font-semibold text-slate-600">{{ __('العميل') }}</th>
                                <th class="px-2 py-3 text-right font-semibold text-slate-600">{{ __('الهاتف') }}</th>
                                <th class="px-2 py-3 text-right font-semibold text-slate-600">{{ __('شركة التأمين') }}</th>
                                <th class="px-2 py-3 text-right font-semibold text-slate-600">{{ __('نوع التأمين') }}</th>
                                <th class="px-2 py-3 text-right font-semibold text-slate-600">{{ __('رقم البوليصة') }}</th>
                                <th class="px-2 py-3 text-right font-semibold text-slate-600">{{ __('رقم العربة') }}</th>
                                <th class="px-2 py-3 text-right font-semibold text-slate-600">{{ __('حالة البوليصة') }}</th>
                                <th class="px-2 py-3 text-right font-semibold text-slate-600">{{ __('البداية') }}</th>
                                <th class="px-2 py-3 text-right font-semibold text-slate-600">{{ __('النهاية') }}</th>
                                <th class="px-2 py-3 text-right font-semibold text-slate-600">{{ __('السعر') }}</th>
                                <th class="px-2 py-3 text-right font-semibold text-slate-600">{{ __('الرسوم') }}</th>
                                <th class="px-2 py-3 text-right font-semibold text-slate-600">{{ __('الإجمالي') }}</th>
                                <th class="px-2 py-3 text-right font-semibold text-slate-600">{{ __('حالة دفع العميل') }}</th>
                                <th class="px-2 py-3 text-right font-semibold text-slate-600">{{ __('مدفوع للشركة') }}</th>
                                <th class="px-2 py-3 text-right font-semibold text-slate-600">{{ __('العمولة') }}</th>
                                <th class="px-2 py-3 text-right font-semibold text-slate-600">{{ __('تاريخ الأداء') }}</th>
                                <th class="px-2 py-3 text-right font-semibold text-slate-600">{{ __('طريقة الدفع') }}</th>
                                <th class="px-2 py-3 text-right font-semibold text-slate-600">{{ __('رقم العملية') }}</th>
                                <th class="px-2 py-3 text-right font-semibold text-slate-600">{{ __('الموظف') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse($logs as $log)
                                @php
                                    $operationLabel = match($log->operation_type) {
                                        'new', 'create' => __('إنشاء'),
                                        'renewal', 'renew' => __('تجديد'),
                                        'change_policy', 'change', 'change_vehicle', 'plate_change' => __('تغيير'),
                                        'cancel' => __('إلغاء'),
                                        'terminate' => __('فسخ'),
                                        'payment' => __('دفع'),
                                        'company_payment' => __('أداء شركة'),
                                        default => $log->operation_type,
                                    };
                                    $operationKey = match($log->operation_type) {
                                        'new', 'create' => 'new',
                                        'renewal', 'renew' => 'renewal',
                                        'change_policy', 'change', 'change_vehicle', 'plate_change' => 'change',
                                        'cancel' => 'cancel',
                                        'terminate' => 'terminate',
                                        'payment' => 'payment',
                                        'company_payment' => 'company_payment',
                                        default => 'terminate',
                                    };
                                    $statusColors = [
                                        'active' => 'bg-emerald-100 text-emerald-800',
                                        'expired' => 'bg-rose-100 text-rose-800',
                                        'cancelled' => 'bg-slate-200 text-slate-700',
                                        'terminated' => 'bg-slate-200 text-slate-700',
                                        'renewed' => 'bg-sky-100 text-sky-800',
                                    ];
                                    $statusLabels = [
                                        'active' => __('نشطة'),
                                        'expired' => __('منتهية'),
                                        'cancelled' => __('ملغاة'),
                                        'terminated' => __('مفسوخة'),
                                        'renewed' => __('مجددة'),
                                    ];
                                    $paymentColor = match($log->payment_status) {
                                        'paid' => 'bg-emerald-100 text-emerald-800',
                                        'partial' => 'bg-amber-100 text-amber-800',
                                        'debt' => 'bg-rose-100 text-rose-800',
                                        default => 'bg-slate-100 text-slate-700',
                                    };
                                    $paymentLabel = match($log->payment_status) {
                                        'paid' => __('مستوفى'),
                                        'partial' => __('جزئي'),
                                        'debt' => __('مديون'),
                                        'company_paid' => __('مدفوع للشركة'),
                                        default => '-',
                                    };
                                @endphp
                                <tr class="hover:bg-slate-50">
                                    <td class="px-2 py-2 text-slate-500">{{ $loop->iteration }}</td>
                                    <td class="px-2 py-2 font-medium text-slate-700">{{ $log->created_at->format('Y-m-d H:i') }}</td>
                                    <td class="px-2 py-2">
                                        <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $typeColors[$operationKey] ?? 'bg-slate-100 text-slate-700' }}">
                                            {{ $operationLabel }}
                                        </span>
                                    </td>
                                    <td class="px-2 py-2 font-medium text-slate-900">{{ $log->client_name }}</td>
                                    <td class="px-2 py-2 text-slate-600">{{ $log->client_phone ?? '-' }}</td>
                                    <td class="px-2 py-2 text-slate-600">{{ $log->insurance_company ?? '-' }}</td>
                                    <td class="px-2 py-2 text-slate-600">{{ $log->insurance_type_name }}</td>
                                    <td class="px-2 py-2 font-mono text-slate-800">{{ $log->policy_number ?? '-' }}</td>
                                    <td class="px-2 py-2 font-mono text-slate-800">{{ $log->vehicle_plate ?? '-' }}</td>
                                    <td class="px-2 py-2">
                                        <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $statusColors[$log->policy_status] ?? 'bg-slate-100 text-slate-700' }}">
                                            {{ $statusLabels[$log->policy_status] ?? ($log->policy_status ?? '-') }}
                                        </span>
                                    </td>
                                    <td class="px-2 py-2 text-slate-600">{{ $log->start_date?->format('Y-m-d') ?? '-' }}</td>
                                    <td class="px-2 py-2 text-slate-600">{{ $log->end_date?->format('Y-m-d') ?? '-' }}</td>
                                    <td class="px-2 py-2 text-slate-800">{{ number_format($log->price ?? 0, 2) }}</td>
                                    <td class="px-2 py-2 text-slate-600">{{ ($log->installment_fees ?? 0) > 0 ? number_format($log->installment_fees, 2) : '-' }}</td>
                                    <td class="px-2 py-2 font-semibold text-slate-900">{{ number_format(abs($log->total_amount), 2) }}</td>
                                    <td class="px-2 py-2">
                                        @if($log->operation_type === 'company_payment' || $log->payment_status === 'company_paid')
                                            <span class="rounded-full bg-indigo-100 px-2 py-1 text-xs font-semibold text-indigo-800">{{ __('مدفوع للشركة') }}</span>
                                        @else
                                            <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $paymentColor }}">{{ $paymentLabel }}</span>
                                        @endif
                                    </td>
                                    <td class="px-2 py-2 font-semibold text-slate-800">{{ $log->company_due ? number_format(abs($log->company_due), 2) : '-' }}</td>
                                    <td class="px-2 py-2 text-slate-700">{{ $log->commission_amount ? number_format($log->commission_amount, 2) : '-' }}</td>
                                    <td class="px-2 py-2 text-slate-600">{{ $log->company_payment_date?->format('Y-m-d') ?? '-' }}</td>
                                    <td class="px-2 py-2 text-slate-600">{{ $log->payment_method_label }}</td>
                                    <td class="px-2 py-2 font-mono text-slate-700">{{ $log->bank_reference ?? '-' }}</td>
                                    <td class="px-2 py-2 text-slate-500">{{ $log->creator->full_name ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="22" class="px-4 py-8 text-center text-sm text-slate-500">{{ __('لا توجد عمليات مسجلة') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
            <div>{{ $logs->links() }}</div>
        </div>
    </div>
</x-app-layout>
