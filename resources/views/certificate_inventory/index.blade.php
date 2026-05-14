<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-slate-800">{{ __('attestation auto') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('إدارة مخزون الشهادات وترقيمها ومتابعة الكمية المتبقية لكل نوع تأمين') }}</p>
            </div>
            <a href="{{ route('settings.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                {{ __('العودة إلى الإعدادات') }}
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-rose-700">
                    <ul class="space-y-1 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-slate-800">{{ __('إضافة دفعة شهادات') }}</h3>
                <form method="POST" action="{{ route('certificate-inventory.batches.store') }}" class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-semibold text-slate-700">{{ __('نوع التأمين') }}</label>
                        <select name="insurance_type_id" required class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                            <option value="">{{ __('اختر النوع') }}</option>
                            @foreach($types as $type)
                                <option value="{{ $type->id }}" @selected(old('insurance_type_id') == $type->id)>
                                    {{ $type->localized_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700">{{ __('السنة') }}</label>
                        <input
                            type="number"
                            name="year"
                            min="2000"
                            max="2100"
                            required
                            value="{{ old('year', now()->year) }}"
                            class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700">{{ __('رقم البداية') }}</label>
                        <input
                            type="text"
                            name="start_number"
                            required
                            value="{{ old('start_number') }}"
                            class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700">{{ __('رقم النهاية') }}</label>
                        <input
                            type="text"
                            name="end_number"
                            required
                            value="{{ old('end_number') }}"
                            class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700">{{ __('اسم اللون') }}</label>
                        <select name="color_name" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                            <option value="">{{ __('اختياري') }}</option>
                            @php
                                $colorOptions = [
                                    'green' => __('أخضر'),
                                    'blue' => __('أزرق'),
                                    'red' => __('أحمر'),
                                    'orange' => __('برتقالي'),
                                    'yellow' => __('أصفر'),
                                    'purple' => __('بنفسجي'),
                                    'gray' => __('رمادي'),
                                    'black' => __('أسود'),
                                ];
                            @endphp
                            @foreach($colorOptions as $colorValue => $colorLabel)
                                <option value="{{ $colorValue }}" @selected(old('color_name') === $colorValue)>{{ $colorLabel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700">{{ __('لون الشهادة') }}</label>
                        <div class="mt-1 flex items-center gap-3">
                            <input
                                type="color"
                                name="color_hex"
                                value="{{ old('color_hex', '#34D399') }}"
                                class="h-11 w-16 cursor-pointer rounded-md border border-slate-300 bg-white p-1 shadow-sm"
                            >
                            <span class="text-xs text-slate-500">{{ __('اختر اللون مباشرة بدون كتابة الكود') }}</span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700">{{ __('حد التنبيه') }}</label>
                        <input
                            type="number"
                            name="low_stock_threshold"
                            min="0"
                            value="{{ old('low_stock_threshold', 10) }}"
                            class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700">{{ __('ملاحظات') }}</label>
                        <input
                            type="text"
                            name="notes"
                            value="{{ old('notes') }}"
                            class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
                        >
                    </div>

                    <div class="flex justify-end md:col-span-2 xl:col-span-4">
                        <button type="submit" class="rounded-lg bg-sky-600 px-6 py-2 font-semibold text-white hover:bg-sky-700">
                            {{ __('إضافة المخزون') }}
                        </button>
                    </div>
                </form>
            </section>

            <section class="rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h3 class="text-lg font-semibold text-slate-800">{{ __('دفعات الشهادات') }}</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-500">{{ __('النوع') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-500">{{ __('السنة') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-500">{{ __('اللون') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-500">{{ __('المدى') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-500">{{ __('المخزون الكلي') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-500">{{ __('المستهلك') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-500">{{ __('المتبقي') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-slate-500">{{ __('الحالة') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse($batches as $batch)
                                @php
                                    $remaining = (int) $batch->available_count;
                                    $isLow = $remaining <= (int) $batch->low_stock_threshold;
                                @endphp
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 text-sm text-slate-700">{{ $batch->insuranceType?->localized_name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-slate-700">{{ $batch->year }}</td>
                                    <td class="px-4 py-3 text-sm text-slate-700">
                                        <div class="flex items-center gap-2">
                                            @if(!empty($batch->color_hex))
                                                <span class="h-4 w-4 rounded border border-slate-300" style="background-color: {{ $batch->color_hex }}"></span>
                                            @endif
                                            @php
                                                $storedColorName = $batch->color_name;
                                                $displayColor = $storedColorName ? ($colorOptions[$storedColorName] ?? __($storedColorName)) : ($batch->color_hex ?? '-');
                                            @endphp
                                            <span>{{ $displayColor }}</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 font-mono text-sm text-slate-700">{{ $batch->start_number }} -> {{ $batch->end_number }}</td>
                                    <td class="px-4 py-3 text-sm font-semibold text-slate-800">{{ number_format($batch->total_count) }}</td>
                                    <td class="px-4 py-3 text-sm font-semibold text-rose-700">{{ number_format($batch->consumed_count) }}</td>
                                    <td class="px-4 py-3 text-sm font-semibold {{ $isLow ? 'text-amber-700' : 'text-emerald-700' }}">{{ number_format($remaining) }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        @if($isLow)
                                            <span class="rounded-full bg-amber-100 px-2 py-1 text-xs font-bold text-amber-800">{{ __('مخزون منخفض') }}</span>
                                        @else
                                            <span class="rounded-full bg-emerald-100 px-2 py-1 text-xs font-bold text-emerald-800">{{ __('جيد') }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-10 text-center text-sm text-slate-500">{{ __('لا توجد دفعات شهادات مسجلة حتى الآن.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4">{{ $batches->links() }}</div>
            </section>
        </div>
    </div>
</x-app-layout>
