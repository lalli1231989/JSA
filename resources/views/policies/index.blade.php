<x-app-layout>
    <div class="py-6">
        <div class="mx-auto max-w-[95%] space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-800">{{ __('البواليص') }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ __('إدارة البوالص والبحث السريع برقم الشهادة أو البوليصة أو العربة') }}</p>
                </div>

                <div class="flex flex-wrap gap-2">
                    @if(auth()->user()->hasPermission('can_create_policy'))
                        <a href="{{ route('policies.create') }}" class="inline-flex items-center rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-sky-700">
                            {{ __('إضافة بوليصة') }}
                        </a>
                    @endif

                    @if(auth()->user()->hasPermission('can_export_policy'))
                        <a href="{{ route('reports.export') }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                            {{ __('تصدير Excel') }}
                        </a>
                    @endif
                </div>
            </div>

            @if(session('success'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            <section class="grid grid-cols-2 gap-3 md:grid-cols-4">
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('إجمالي البواليص') }}</div>
                    <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($stats['total'] ?? 0) }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('نشطة') }}</div>
                    <div class="mt-2 text-2xl font-bold text-emerald-700">{{ number_format($stats['active'] ?? 0) }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('منتهية') }}</div>
                    <div class="mt-2 text-2xl font-bold text-rose-700">{{ number_format($stats['expired'] ?? 0) }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">{{ __('ديون') }}</div>
                    <div class="mt-2 text-2xl font-bold text-amber-700">{{ number_format($stats['debt'] ?? 0) }}</div>
                </div>
            </section>

            <form method="GET" action="{{ route('policies.index') }}" class="grid grid-cols-1 gap-4 rounded-lg border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-4">
                <div class="md:col-span-2">
                    <label for="search" class="block text-sm font-semibold text-slate-700">{{ __('بحث سريع') }}</label>
                    <input
                        id="search"
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="{{ __('رقم الشهادة أو رقم البوليصة أو رقم العربة أو اسم العميل أو CIN') }}"
                        class="mt-1 block w-full rounded-lg border-slate-300"
                    >
                </div>

                <div>
                    <label for="status" class="block text-sm font-semibold text-slate-700">{{ __('الحالة') }}</label>
                    <select id="status" name="status" class="mt-1 block w-full rounded-lg border-slate-300">
                        <option value="">{{ __('الكل') }}</option>
                        <option value="active" @selected(request('status') === 'active')>{{ __('نشطة') }}</option>
                        <option value="expired" @selected(request('status') === 'expired')>{{ __('منتهية') }}</option>
                        <option value="renewed" @selected(request('status') === 'renewed')>{{ __('مجددة') }}</option>
                        <option value="cancelled" @selected(request('status') === 'cancelled')>{{ __('ملغاة') }}</option>
                        <option value="terminated" @selected(request('status') === 'terminated')>{{ __('مفسوخة') }}</option>
                        <option value="debt" @selected(request('status') === 'debt')>{{ __('دين') }}</option>
                    </select>
                </div>

                <div>
                    <label for="type" class="block text-sm font-semibold text-slate-700">{{ __('نوع التأمين') }}</label>
                    <select id="type" name="type" class="mt-1 block w-full rounded-lg border-slate-300">
                        <option value="">{{ __('الكل') }}</option>
                        @foreach($types as $type)
                            <option value="{{ $type->id }}" @selected((string) request('type') === (string) $type->id)>
                                {{ app()->getLocale() === 'fr' && !empty($type->name_fr) ? $type->name_fr : $type->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-4 flex flex-wrap gap-2">
                    <button type="submit" class="inline-flex items-center rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-900">
                        {{ __('تصفية') }}
                    </button>
                    <a href="{{ route('policies.index') }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        {{ __('إلغاء') }}
                    </a>
                </div>
            </form>

            <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('رقم البوليصة') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('رقم الشهادة') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('العميل') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('نوع التأمين') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('الشركة') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('رقم العربة') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('المبلغ الإجمالي') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('المتبقي') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">{{ __('الحالة') }}</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-slate-600">{{ __('الإجراءات') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse($policies as $policy)
                                @php
                                    $statusColor = match($policy->status) {
                                        'active' => 'bg-emerald-100 text-emerald-800',
                                        'expired' => 'bg-rose-100 text-rose-800',
                                        'renewed' => 'bg-sky-100 text-sky-800',
                                        'cancelled' => 'bg-slate-200 text-slate-700',
                                        'terminated' => 'bg-slate-200 text-slate-700',
                                        default => 'bg-slate-100 text-slate-700',
                                    };

                                    $statusLabel = match($policy->status) {
                                        'active' => __('نشطة'),
                                        'expired' => __('منتهية'),
                                        'renewed' => __('مجددة'),
                                        'cancelled' => __('ملغاة'),
                                        'terminated' => __('مفسوخة'),
                                        default => $policy->status,
                                    };
                                @endphp

                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 text-sm font-semibold text-slate-900">{{ $policy->policy_number }}</td>
                                    <td class="px-4 py-3 text-sm font-mono text-slate-700">{{ $policy->certificate_number ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-slate-700">{{ $policy->client->full_name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-slate-700">{{ $policy->insuranceType->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-slate-700">{{ $policy->insuranceCompany->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm font-mono text-slate-700">{{ $policy->vehicle_plate ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm font-semibold text-slate-900">{{ number_format((float) $policy->total_amount, 2) }} {{ __('د.م') }}</td>
                                    <td class="px-4 py-3 text-sm {{ (float) $policy->amount_remaining > 0 ? 'font-semibold text-amber-700' : 'text-slate-500' }}">
                                        {{ number_format((float) $policy->amount_remaining, 2) }} {{ __('د.م') }}
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusColor }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center text-sm">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('policies.show', $policy) }}" class="rounded-md border border-slate-300 px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                                {{ __('عرض') }}
                                            </a>

                                            @if(auth()->user()->hasPermission('can_edit_policy'))
                                                <a href="{{ route('policies.edit', $policy) }}" class="rounded-md border border-sky-200 bg-sky-50 px-2.5 py-1 text-xs font-semibold text-sky-700 hover:bg-sky-100">
                                                    {{ __('تعديل') }}
                                                </a>
                                            @endif

                                            @if(auth()->user()->hasPermission('can_renew_policy'))
                                                <a href="{{ route('policies.renew', $policy) }}" class="rounded-md border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 hover:bg-emerald-100">
                                                    {{ __('تجديد') }}
                                                </a>
                                            @endif

                                            @if(auth()->user()->hasPermission('can_delete_policy'))
                                                <form action="{{ route('policies.destroy', $policy) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('هل أنت متأكد من الحذف؟') }}')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="rounded-md border border-rose-200 bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700 hover:bg-rose-100">
                                                        {{ __('حذف') }}
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="px-4 py-10 text-center text-sm text-slate-500">
                                        {{ __('لا توجد بواليص مسجلة') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-200 px-4 py-3">
                    {{ $policies->links() }}
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
