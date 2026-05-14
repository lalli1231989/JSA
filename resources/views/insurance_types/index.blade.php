<x-app-layout>
    <div class="py-6">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="mb-6 flex items-center justify-between">
                <h2 class="text-2xl font-bold text-slate-800">{{ __('أنواع التأمين') }}</h2>
                <a href="{{ route('insurance-types.create') }}"
                   class="rounded-lg bg-sky-600 px-6 py-2 font-bold text-white shadow hover:bg-sky-700">
                    {{ __('نوع جديد') }}
                </a>
            </div>

            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-3 text-right text-xs font-bold text-slate-500">#</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-slate-500">{{ __('الاسم') }}</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-slate-500">{{ __('الفرنسية') }}</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-slate-500">{{ __('نسبة الربح') }}</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-slate-500">{{ __('تأمين عربة') }}</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-slate-500">{{ __('الحالة') }}</th>
                            <th class="px-4 py-3 text-center text-xs font-bold text-slate-500">{{ __('إجراءات') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse($types as $type)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3 text-sm">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3 text-sm font-medium">{{ $type->name }}</td>
                                <td class="px-4 py-3 text-sm text-slate-500">{{ $type->name_fr ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm font-bold text-emerald-700">{{ number_format((float) $type->commission_rate, 2) }}%</td>
                                <td class="px-4 py-3 text-sm">
                                    @if($type->is_vehicle_insurance)
                                        <span class="rounded-full bg-sky-100 px-2 py-1 text-xs font-bold text-sky-800">{{ __('نعم') }}</span>
                                    @else
                                        <span class="rounded-full bg-slate-100 px-2 py-1 text-xs font-bold text-slate-700">{{ __('لا') }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    @if($type->is_active)
                                        <span class="rounded-full bg-emerald-100 px-2 py-1 text-xs font-bold text-emerald-800">{{ __('نشط') }}</span>
                                    @else
                                        <span class="rounded-full bg-rose-100 px-2 py-1 text-xs font-bold text-rose-700">{{ __('معطل') }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center text-sm">
                                    <a href="{{ route('insurance-types.edit', $type) }}" class="mx-2 text-sky-700 hover:underline">{{ __('تعديل') }}</a>
                                    <form action="{{ route('insurance-types.destroy', $type) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('هل أنت متأكد؟') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="mx-2 text-rose-700 hover:underline">{{ __('حذف') }}</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-slate-500">{{ __('لا توجد أنواع تأمين مسجلة') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $types->links() }}</div>
        </div>
    </div>
</x-app-layout>
