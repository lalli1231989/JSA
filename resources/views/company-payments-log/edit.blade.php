<x-app-layout>
    <div class="py-6">
        <div class="mx-auto max-w-[95%] px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <div class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400 mb-4">
                <a href="{{ route('dashboard') }}" class="hover:text-slate-700 dark:hover:text-slate-300">{{ __('لوحة التحكم') }}</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                <a href="{{ route('company-payments-log.index') }}" class="hover:text-slate-700 dark:hover:text-slate-300">{{ __('سجل أداءات الشركات') }}</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                <span>{{ __('دفعة') }} #{{ $payment->id }}</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                <span>{{ __('تعديل') }}</span>
            </div>

            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">{{ __('تعديل الدفعة') }} #{{ $payment->id }}</h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('تعديل بيانات الدفعة المسجلة') }}</p>
                </div>
                <a href="{{ route('company-payments-log.show', $payment) }}" class="inline-flex items-center rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-300 transition hover:bg-slate-50 dark:hover:bg-slate-700">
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

            <form action="{{ route('company-payments-log.update', $payment) }}" method="POST" class="rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm" x-data="{ paymentMethod: '{{ old('payment_method', $payment->payment_method) }}', periodType: '{{ $payment->month ? 'monthly' : 'custom' }}' }">
                @csrf
                @method('PUT')
                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <!-- Company -->
                        <div>
                            <label for="company_id" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">
                                {{ __('الشركة') }} <span class="text-rose-500">*</span>
                            </label>
                            <select id="company_id" name="company_id" required class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f]">
                                <option value="">{{ __('اختر الشركة') }}</option>
                                @foreach($companies ?? [] as $company)
                                    <option value="{{ $company->id }}" @selected(old('company_id', $payment->company_id) == $company->id)>{{ $company->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Payment Date -->
                        <div>
                            <label for="payment_date" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">
                                {{ __('تاريخ الدفع') }} <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" id="payment_date" name="payment_date" value="{{ old('payment_date', optional($payment->payment_date)->format('Y-m-d')) }}" required class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f]">
                        </div>

                        <!-- Period Type -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('نوع الفترة') }}</label>
                            <div class="flex items-center gap-4">
                                <label class="inline-flex items-center">
                                    <input type="radio" name="period_type" value="monthly" x-model="periodType" class="text-[#1e3a5f] focus:ring-[#1e3a5f]">
                                    <span class="ms-2 text-sm text-slate-700 dark:text-slate-300">{{ __('شهري') }}</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" name="period_type" value="custom" x-model="periodType" class="text-[#1e3a5f] focus:ring-[#1e3a5f]">
                                    <span class="ms-2 text-sm text-slate-700 dark:text-slate-300">{{ __('فترة مخصصة') }}</span>
                                </label>
                            </div>
                        </div>

                        <!-- Monthly Period -->
                        <div x-show="periodType === 'monthly'" class="grid grid-cols-2 gap-4 md:col-span-2">
                            <div>
                                <label for="month" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">{{ __('الشهر') }}</label>
                                <select id="month" name="month" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f]">
                                    @for($m = 1; $m <= 12; $m++)
                                        <option value="{{ $m }}" @selected(old('month', $payment->month) == $m)>{{ $m }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div>
                                <label for="year" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">{{ __('السنة') }}</label>
                                <select id="year" name="year" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f]">
                                    @for($y = now()->year; $y >= now()->year - 5; $y--)
                                        <option value="{{ $y }}" @selected(old('year', $payment->year) == $y)>{{ $y }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        <!-- Custom Period -->
                        <div x-show="periodType === 'custom'" class="grid grid-cols-2 gap-4 md:col-span-2" x-cloak>
                            <div>
                                <label for="period_start" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">{{ __('بداية الفترة') }}</label>
                                <input type="date" id="period_start" name="period_start" value="{{ old('period_start', $payment->period_start) }}" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f]">
                            </div>
                            <div>
                                <label for="period_end" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">{{ __('نهاية الفترة') }}</label>
                                <input type="date" id="period_end" name="period_end" value="{{ old('period_end', $payment->period_end) }}" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f]">
                            </div>
                        </div>

                        <!-- Amount -->
                        <div>
                            <label for="amount" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">
                                {{ __('المبلغ') }} ({{ __('د.م') }}) <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" id="amount" name="amount" value="{{ old('amount', $payment->amount) }}" step="0.01" min="0" required class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f]" placeholder="0.00">
                        </div>

                        <!-- Payment Method -->
                        <div>
                            <label for="payment_method" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">
                                {{ __('طريقة الدفع') }} <span class="text-rose-500">*</span>
                            </label>
                            <select id="payment_method" name="payment_method" x-model="paymentMethod" required class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f]">
                                <option value="">{{ __('اختر طريقة الدفع') }}</option>
                                <option value="cash" @selected(old('payment_method', $payment->payment_method) === 'cash')>{{ __('نقدي') }}</option>
                                <option value="check" @selected(old('payment_method', $payment->payment_method) === 'check')>{{ __('شيك') }}</option>
                                <option value="bank_transfer" @selected(old('payment_method', $payment->payment_method) === 'bank_transfer')>{{ __('تحويل بنكي') }}</option>
                                <option value="direct_debit" @selected(old('payment_method', $payment->payment_method) === 'direct_debit')>{{ __('خصم مباشر') }}</option>
                            </select>
                        </div>

                        <!-- Check Details -->
                        <div x-show="paymentMethod === 'check'" x-cloak class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4 p-4 rounded-lg bg-amber-50 dark:bg-amber-900/10 border border-amber-200 dark:border-amber-800">
                            <div>
                                <label for="check_number" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">{{ __('رقم الشيك') }}</label>
                                <input type="text" id="check_number" name="check_number" value="{{ old('check_number', $payment->check_number) }}" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm">
                            </div>
                            <div>
                                <label for="check_date" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">{{ __('تاريخ الشيك') }}</label>
                                <input type="date" id="check_date" name="check_date" value="{{ old('check_date', optional($payment->check_date)->format('Y-m-d')) }}" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm">
                            </div>
                            <div>
                                <label for="bank_name" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">{{ __('البنك') }}</label>
                                <input type="text" id="bank_name" name="bank_name" value="{{ old('bank_name', $payment->bank_name) }}" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm" placeholder="{{ __('اسم البنك') }}">
                            </div>
                            <div>
                                <label for="check_due_date" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">{{ __('تاريخ الاستحقاق') }}</label>
                                <input type="date" id="check_due_date" name="check_due_date" value="{{ old('check_due_date', optional($payment->check_due_date)->format('Y-m-d')) }}" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm">
                            </div>
                        </div>

                        <!-- Reference -->
                        <div x-show="paymentMethod === 'bank_transfer' || paymentMethod === 'direct_debit'" x-cloak>
                            <label for="reference" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">{{ __('المرجع') }}</label>
                            <input type="text" id="reference" name="reference" value="{{ old('reference', $payment->reference) }}" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f]" placeholder="{{ __('رقم المرجع أو العملية') }}">
                        </div>

                        <!-- Description -->
                        <div class="md:col-span-2">
                            <label for="description" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">{{ __('الوصف') }}</label>
                            <textarea id="description" name="description" rows="3" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm focus:border-[#1e3a5f] focus:ring-[#1e3a5f]" placeholder="{{ __('وصف إضافي للدفعة...') }}">{{ old('description', $payment->description) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-700/50 px-6 py-4 rounded-b-lg">
                    <a href="{{ route('company-payments-log.show', $payment) }}" class="rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-300 transition hover:bg-slate-50 dark:hover:bg-slate-700">
                        {{ __('إلغاء') }}
                    </a>
                    <button type="submit" class="inline-flex items-center rounded-lg bg-[#1e3a5f] dark:bg-[#2a4f7f] px-6 py-2 text-sm font-semibold text-white transition hover:bg-[#152d4a] dark:hover:bg-[#1e3a5f]">
                        <svg class="w-4 h-4 ms-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        {{ __('تحديث الدفعة') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
