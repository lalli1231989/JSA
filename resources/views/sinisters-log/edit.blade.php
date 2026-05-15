<x-app-layout>
    <div class="py-6">
        <div class="mx-auto max-w-[95%] px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <div class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400 mb-4">
                <a href="{{ route('dashboard') }}" class="hover:text-slate-700 dark:hover:text-slate-300">{{ __('لوحة التحكم') }}</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                <a href="{{ route('sinisters-log.index') }}" class="hover:text-slate-700 dark:hover:text-slate-300">{{ __('سجل الحوادث') }}</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                <span>{{ $sinister->sinister_number }}</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                <span>{{ __('تعديل') }}</span>
            </div>

            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">{{ __('تعديل الحادث') }}: {{ $sinister->sinister_number }}</h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('تعديل بيانات الحادث المسجل') }}</p>
                </div>
                <a href="{{ route('sinisters-log.show', $sinister) }}" class="inline-flex items-center rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-300 transition hover:bg-slate-50 dark:hover:bg-slate-700">
                    <svg class="w-4 h-4 ms-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    {{ __('العودة للتفاصيل') }}
                </a>
            </div>

            @if($errors->any())
                <div class="mb-4 rounded-lg border border-rose-200 dark:border-rose-800 bg-rose-50 dark:bg-rose-900/20 px-4 py-3 text-sm text-rose-800 dark:text-rose-300">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('sinisters-log.update', $sinister) }}" method="POST" class="rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm">
                @csrf
                @method('PUT')
                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <!-- Policy Selection (Read-only display) -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">{{ __('البوليصة') }}</label>
                            <div class="block w-full rounded-lg border border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-700 px-4 py-2 text-sm text-slate-700 dark:text-slate-300">
                                {{ $sinister->policy->policy_number ?? '-' }} - {{ $sinister->policy->client->full_name ?? '-' }}
                            </div>
                            <input type="hidden" name="policy_id" value="{{ $sinister->policy_id }}">
                        </div>

                        <!-- Sinister Number -->
                        <div>
                            <label for="sinister_number" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">
                                {{ __('رقم الحادث') }} <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="sinister_number" name="sinister_number" value="{{ old('sinister_number', $sinister->sinister_number) }}" required class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f]">
                        </div>

                        <!-- Type -->
                        <div>
                            <label for="type" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">
                                {{ __('نوع الحادث') }} <span class="text-rose-500">*</span>
                            </label>
                            <select id="type" name="type" required class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f]">
                                <option value="">{{ __('اختر النوع') }}</option>
                                <option value="accident" @selected(old('type', $sinister->type) === 'accident')>{{ __('حادثة') }}</option>
                                <option value="theft" @selected(old('type', $sinister->type) === 'theft')>{{ __('سرقة') }}</option>
                                <option value="fire" @selected(old('type', $sinister->type) === 'fire')>{{ __('حريق') }}</option>
                                <option value="natural_disaster" @selected(old('type', $sinister->type) === 'natural_disaster')>{{ __('كارثة طبيعية') }}</option>
                                <option value="glass_breakage" @selected(old('type', $sinister->type) === 'glass_breakage')>{{ __('كسور زجاج') }}</option>
                                <option value="other" @selected(old('type', $sinister->type) === 'other')>{{ __('أخرى') }}</option>
                            </select>
                        </div>

                        <!-- Incident Date -->
                        <div>
                            <label for="incident_date" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">
                                {{ __('تاريخ الحادث') }} <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" id="incident_date" name="incident_date" value="{{ old('incident_date', optional($sinister->incident_date)->format('Y-m-d')) }}" required class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f]">
                        </div>

                        <!-- Declaration Date -->
                        <div>
                            <label for="declaration_date" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">
                                {{ __('تاريخ التصريح') }} <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" id="declaration_date" name="declaration_date" value="{{ old('declaration_date', optional($sinister->declaration_date)->format('Y-m-d')) }}" required class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f]">
                        </div>

                        <!-- Damage Amount -->
                        <div>
                            <label for="damage_amount" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">
                                {{ __('مبلغ الضرر') }} ({{ __('د.م') }})
                            </label>
                            <input type="number" id="damage_amount" name="damage_amount" value="{{ old('damage_amount', $sinister->damage_amount) }}" step="0.01" min="0" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f]" placeholder="0.00">
                        </div>

                        <!-- Compensation Amount -->
                        <div>
                            <label for="compensation_amount" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">
                                {{ __('مبلغ التعويض') }} ({{ __('د.م') }})
                            </label>
                            <input type="number" id="compensation_amount" name="compensation_amount" value="{{ old('compensation_amount', $sinister->compensation_amount) }}" step="0.01" min="0" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f]" placeholder="0.00">
                        </div>

                        <!-- Status -->
                        <div>
                            <label for="status" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">
                                {{ __('الحالة') }} <span class="text-rose-500">*</span>
                            </label>
                            <select id="status" name="status" required class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f]">
                                <option value="">{{ __('اختر الحالة') }}</option>
                                <option value="reported" @selected(old('status', $sinister->status) === 'reported')>{{ __('مُبلغ') }}</option>
                                <option value="under_review" @selected(old('status', $sinister->status) === 'under_review')>{{ __('قيد المراجعة') }}</option>
                                <option value="expert_assigned" @selected(old('status', $sinister->status) === 'expert_assigned')>{{ __('تم تعيين خبير') }}</option>
                                <option value="approved" @selected(old('status', $sinister->status) === 'approved')>{{ __('مقبول') }}</option>
                                <option value="rejected" @selected(old('status', $sinister->status) === 'rejected')>{{ __('مرفوض') }}</option>
                                <option value="compensated" @selected(old('status', $sinister->status) === 'compensated')>{{ __('تم التعويض') }}</option>
                                <option value="closed" @selected(old('status', $sinister->status) === 'closed')>{{ __('مغلق') }}</option>
                            </select>
                        </div>

                        <!-- Expert Name -->
                        <div>
                            <label for="expert_name" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">
                                {{ __('اسم الخبير') }}
                            </label>
                            <input type="text" id="expert_name" name="expert_name" value="{{ old('expert_name', $sinister->expert_name) }}" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f]" placeholder="{{ __('اسم خبير الخسائر') }}">
                        </div>

                        <!-- Description -->
                        <div class="md:col-span-2">
                            <label for="description" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">{{ __('وصف الحادث') }}</label>
                            <textarea id="description" name="description" rows="3" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f]" placeholder="{{ __('وصف تفصيلي للحادث...') }}">{{ old('description', $sinister->description) }}</textarea>
                        </div>

                        <!-- Notes -->
                        <div class="md:col-span-2">
                            <label for="notes" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">{{ __('ملاحظات') }}</label>
                            <textarea id="notes" name="notes" rows="2" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f]" placeholder="{{ __('ملاحظات إضافية...') }}">{{ old('notes', $sinister->notes) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-700/50 px-6 py-4 rounded-b-lg">
                    <a href="{{ route('sinisters-log.show', $sinister) }}" class="rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-300 transition hover:bg-slate-50 dark:hover:bg-slate-700">
                        {{ __('إلغاء') }}
                    </a>
                    <button type="submit" class="inline-flex items-center rounded-lg bg-[#1e3a5f] dark:bg-[#2a4f7f] px-6 py-2 text-sm font-semibold text-white transition hover:bg-[#152d4a] dark:hover:bg-[#1e3a5f]">
                        <svg class="w-4 h-4 ms-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        {{ __('تحديث الحادث') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
