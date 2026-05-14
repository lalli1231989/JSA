<x-app-layout>
    <div class="py-6">
        <div class="mx-auto max-w-[95%] space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-800">{{ __('قائمة المطالبات') }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ __('متابعة تصريحات الحوادث وحالة معالجة كل ملف') }}</p>
                </div>

                <a href="{{ route('claims.create') }}" class="inline-flex items-center rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-sky-700">
                    {{ __('إضافة مطالبة جديدة') }}
                </a>
            </div>

            @if(session('success'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-800">
                    {{ session('error') }}
                </div>
            @endif

            <section class="grid grid-cols-2 gap-3 lg:grid-cols-5">
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('إجمالي المطالبات') }}</div>
                    <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($stats['total'] ?? 0) }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('مُبلغة') }}</div>
                    <div class="mt-2 text-2xl font-bold text-sky-700">{{ number_format($stats['reported'] ?? 0) }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('قيد المراجعة') }}</div>
                    <div class="mt-2 text-2xl font-bold text-amber-700">{{ number_format($stats['under_review'] ?? 0) }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('مقبولة') }}</div>
                    <div class="mt-2 text-2xl font-bold text-emerald-700">{{ number_format($stats['approved'] ?? 0) }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('مُحسومة') }}</div>
                    <div class="mt-2 text-2xl font-bold text-violet-700">{{ number_format($stats['settled'] ?? 0) }}</div>
                </div>
            </section>

            <form method="GET" action="{{ route('claims.index') }}" class="grid grid-cols-1 gap-4 rounded-lg border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-3">
                <div>
                    <label for="search" class="block text-sm font-semibold text-slate-700">{{ __('بحث') }}</label>
                    <input
                        id="search"
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="{{ __('رقم البوليصة أو رقم الإبلاغ أو رقم العربة...') }}"
                        class="mt-1 block w-full rounded-lg border-slate-300"
                    >
                </div>
                <div>
                    <label for="status" class="block text-sm font-semibold text-slate-700">{{ __('الحالة') }}</label>
                    <select id="status" name="status" class="mt-1 block w-full rounded-lg border-slate-300">
                        <option value="">{{ __('الكل') }}</option>
                        <option value="reported" @selected(request('status') === 'reported')>{{ __('مُبلغة') }}</option>
                        <option value="under_review" @selected(request('status') === 'under_review')>{{ __('قيد المراجعة') }}</option>
                        <option value="approved" @selected(request('status') === 'approved')>{{ __('مقبولة') }}</option>
                        <option value="rejected" @selected(request('status') === 'rejected')>{{ __('مرفوضة') }}</option>
                        <option value="settled" @selected(request('status') === 'settled')>{{ __('مُحسومة') }}</option>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="inline-flex items-center rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-900">
                        {{ __('بحث') }}
                    </button>
                    <a href="{{ route('claims.index') }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        {{ __('إلغاء') }}
                    </a>
                </div>
            </form>

            <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('رقم الإبلاغ') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('البوليصة / العميل') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('نوع المطالبة') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('رقم العربة') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('تاريخ الحادث') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('المبلغ المطالب') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('المبلغ المحسوم') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('الحالة') }}</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-slate-600">{{ __('الإجراءات') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse($claims as $claim)
                                @php
                                    $statusColor = match($claim->status) {
                                        'reported' => 'bg-sky-100 text-sky-800',
                                        'under_review' => 'bg-amber-100 text-amber-800',
                                        'approved' => 'bg-emerald-100 text-emerald-800',
                                        'rejected' => 'bg-rose-100 text-rose-800',
                                        'settled' => 'bg-violet-100 text-violet-800',
                                        default => 'bg-slate-100 text-slate-700',
                                    };
                                @endphp
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 text-sm font-semibold text-slate-900">{{ $claim->claim_number }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        <div class="font-semibold text-slate-800">{{ $claim->policy->policy_number ?? '-' }}</div>
                                        <div class="text-slate-500">{{ $claim->policy->client->full_name ?? '-' }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-slate-700">{{ $claim->claimType->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm font-mono text-slate-700">{{ $claim->policy->vehicle_plate ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-slate-700">{{ optional($claim->incident_date)->format('Y-m-d') }}</td>
                                    <td class="px-4 py-3 text-sm text-slate-700">
                                        {{ $claim->amount_claimed !== null ? number_format((float) $claim->amount_claimed, 2) . ' ' . __('د.م') : '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm font-semibold text-slate-900">
                                        {{ $claim->amount_settled !== null ? number_format((float) $claim->amount_settled, 2) . ' ' . __('د.م') : '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusColor }}">
                                            {{ $claim->status_label }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center text-sm">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('claims.show', $claim) }}" class="rounded-md border border-slate-300 px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                                {{ __('عرض') }}
                                            </a>
                                            <a href="{{ route('claims.edit', $claim) }}" class="rounded-md border border-sky-200 bg-sky-50 px-2.5 py-1 text-xs font-semibold text-sky-700 hover:bg-sky-100">
                                                {{ __('تعديل') }}
                                            </a>
                                            <form action="{{ route('claims.destroy', $claim) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('هل أنت متأكد؟') }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-md border border-rose-200 bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700 hover:bg-rose-100">
                                                    {{ __('حذف') }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-4 py-10 text-center text-sm text-slate-500">
                                        {{ __('لا توجد مطالبات مسجلة') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-200 px-4 py-3">
                    {{ $claims->links() }}
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
