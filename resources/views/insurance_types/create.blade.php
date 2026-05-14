<x-app-layout>
    <div class="py-6">
        <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="bg-sky-700 px-6 py-4">
                    <h2 class="text-xl font-bold text-white">{{ __('إضافة نوع تأمين جديد') }}</h2>
                </div>

                <form action="{{ route('insurance-types.store') }}" method="POST" class="space-y-4 p-6">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-slate-700">{{ __('اسم النوع') }} *</label>
                        <input type="text" name="name" required value="{{ old('name') }}"
                               class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700">{{ __('الاسم بالفرنسية') }}</label>
                        <input type="text" name="name_fr" value="{{ old('name_fr') }}"
                               class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700">{{ __('وصف مختصر') }}</label>
                        <textarea name="description" rows="2"
                                  class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700">{{ __('نسبة الربح (%)') }} *</label>
                        <input type="number" name="commission_rate" step="0.01" min="0" max="100" required
                               value="{{ old('commission_rate') }}"
                               class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                    </div>

                    <div class="space-y-2 rounded-lg border border-slate-200 bg-slate-50 p-4">
                        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                            <input type="checkbox" name="is_vehicle_insurance" value="1" {{ old('is_vehicle_insurance', 1) ? 'checked' : '' }}
                                   class="rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                            <span>{{ __('هذا نوع تأمين مرتبط بعربة (رقم العربة + رقم الشهادة إجباريان)') }}</span>
                        </label>

                        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', 1) ? 'checked' : '' }}
                                   class="rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                            <span>{{ __('نشط') }}</span>
                        </label>
                    </div>

                    <div class="flex justify-end gap-4 border-t border-slate-200 pt-4">
                        <a href="{{ route('insurance-types.index') }}" class="rounded-lg bg-slate-500 px-6 py-2 font-bold text-white hover:bg-slate-600">
                            {{ __('إلغاء') }}
                        </a>
                        <button type="submit" class="rounded-lg bg-sky-600 px-8 py-2 font-bold text-white shadow hover:bg-sky-700">
                            {{ __('حفظ') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
