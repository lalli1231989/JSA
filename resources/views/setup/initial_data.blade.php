<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-slate-800">{{ __('التهيئة الافتتاحية') }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ __('نموذج إدخال البيانات التاريخية عند بداية استعمال التطبيق') }}</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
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

            @if($errors->any())
                <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3">
                    <ul class="space-y-1 text-sm text-rose-700">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-base font-semibold text-slate-800">{{ __('نماذج Excel والاستيراد') }}</h3>
                <p class="mt-1 text-sm text-slate-500">{{ __('حمّل القالب الرسمي، عبّئه، ثم ارفعه للاستيراد بنفس البنية.') }}</p>

                <div class="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-2">
                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                        <h4 class="text-sm font-semibold text-slate-800">{{ __('ديون الشركات الافتتاحية') }}</h4>
                        <p class="mt-1 text-xs text-slate-500">{{ __('يتضمن: الشركة، المبلغ المستحق، المدفوع، الحالة، التاريخ.') }}</p>
                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            <a href="{{ route('setup.initial-data.templates.opening-debts') }}" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                {{ __('تحميل قالب الديون') }}
                            </a>
                            <form action="{{ route('setup.initial-data.import.opening-debts') }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-2">
                                @csrf
                                <input type="file" name="opening_debts_file" accept=".xlsx,.csv,.ods" required class="max-w-[210px] rounded-lg border-slate-300 text-xs">
                                <button type="submit" class="rounded-lg bg-sky-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-sky-700">{{ __('استيراد') }}</button>
                            </form>
                        </div>
                    </div>

                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                        <h4 class="text-sm font-semibold text-slate-800">{{ __('البواليص/الديون القديمة للعملاء') }}</h4>
                        <p class="mt-1 text-xs text-slate-500">{{ __('يتضمن: العميل، البوليصة، النوع، التواريخ، المبالغ المدفوعة والمتبقية.') }}</p>
                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            <a href="{{ route('setup.initial-data.templates.legacy-policies') }}" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                {{ __('تحميل قالب البواليص القديمة') }}
                            </a>
                            <form action="{{ route('setup.initial-data.import.legacy-policies') }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-2">
                                @csrf
                                <input type="file" name="legacy_policies_file" accept=".xlsx,.csv,.ods" required class="max-w-[210px] rounded-lg border-slate-300 text-xs">
                                <button type="submit" class="rounded-lg bg-slate-800 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-900">{{ __('استيراد') }}</button>
                            </form>
                        </div>
                    </div>
                </div>
            </section>

            <section class="rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h3 class="text-base font-semibold text-slate-800">{{ __('الحسابات المالية') }}</h3>
                    <p class="mt-1 text-sm text-slate-500">{{ __('إدارة الحسابات مثل La caisse والبنوك والشيكات تحت التحصيل') }}</p>
                </div>
                <div class="space-y-4 p-6">
                    <form action="{{ route('setup.initial-data.accounts.store') }}" method="POST" class="grid grid-cols-1 gap-3 rounded-lg border border-slate-200 bg-slate-50 p-4 md:grid-cols-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-600">{{ __('اسم الحساب') }}</label>
                            <input type="text" name="name" required placeholder="CIH / BOA / La caisse" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600">{{ __('نوع الحساب') }}</label>
                            <select name="type" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                                <option value="cash">{{ __('الصندوق النقدي') }}</option>
                                <option value="bank">{{ __('حساب بنكي') }}</option>
                                <option value="check">{{ __('شيكات قيد التحصيل') }}</option>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                                <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-sky-600">
                                <span>{{ __('نشط') }}</span>
                            </label>
                        </div>
                        <div class="flex items-end justify-end">
                            <button type="submit" class="inline-flex items-center rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-700">
                                {{ __('إضافة حساب') }}
                            </button>
                        </div>
                    </form>

                    <div class="overflow-x-auto rounded-lg border border-slate-200">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-3 py-2 text-right text-xs font-semibold text-slate-600">{{ __('اسم الحساب') }}</th>
                                    <th class="px-3 py-2 text-right text-xs font-semibold text-slate-600">{{ __('النوع') }}</th>
                                    <th class="px-3 py-2 text-right text-xs font-semibold text-slate-600">{{ __('الحالة') }}</th>
                                    <th class="px-3 py-2 text-right text-xs font-semibold text-slate-600">{{ __('الرصيد الحالي') }}</th>
                                    <th class="px-3 py-2 text-center text-xs font-semibold text-slate-600">{{ __('إجراءات') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @forelse($cashBoxes as $box)
                                    <tr>
                                        <td class="px-3 py-2">
                                            <form action="{{ route('setup.initial-data.accounts.update', $box) }}" method="POST" class="grid grid-cols-1 gap-2 md:grid-cols-4 md:items-center">
                                                @csrf
                                                @method('PUT')
                                                <input type="text" name="name" value="{{ $box->name }}" class="rounded-lg border-slate-300 text-sm md:col-span-2">
                                                <select name="type" class="rounded-lg border-slate-300 text-sm">
                                                    <option value="cash" @selected($box->type === 'cash')>{{ __('الصندوق النقدي') }}</option>
                                                    <option value="bank" @selected($box->type === 'bank')>{{ __('حساب بنكي') }}</option>
                                                    <option value="check" @selected($box->type === 'check')>{{ __('شيكات قيد التحصيل') }}</option>
                                                </select>
                                                <label class="inline-flex items-center gap-2 text-xs text-slate-700">
                                                    <input type="checkbox" name="is_active" value="1" @checked($box->is_active) class="rounded border-slate-300 text-sky-600">
                                                    <span>{{ __('نشط') }}</span>
                                                </label>
                                                <div class="md:col-span-4">
                                                    <button type="submit" class="rounded-lg border border-slate-300 bg-white px-3 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50">{{ __('تحديث') }}</button>
                                                </div>
                                            </form>
                                        </td>
                                        <td class="px-3 py-2 text-slate-700">{{ $box->type_label }}</td>
                                        <td class="px-3 py-2 text-slate-700">
                                            @if($box->is_active)
                                                <span class="rounded-full bg-emerald-100 px-2 py-1 text-xs font-semibold text-emerald-700">{{ __('نشط') }}</span>
                                            @else
                                                <span class="rounded-full bg-slate-200 px-2 py-1 text-xs font-semibold text-slate-700">{{ __('معطل') }}</span>
                                            @endif
                                        </td>
                                        <td class="px-3 py-2 font-semibold text-slate-800">{{ number_format((float) $box->current_balance, 2) }} {{ __('د.م') }}</td>
                                        <td class="px-3 py-2 text-center">
                                            <form action="{{ route('setup.initial-data.accounts.destroy', $box) }}" method="POST" onsubmit="return confirm('{{ __('هل أنت متأكد من حذف الحساب؟') }}')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg border border-rose-300 bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700 hover:bg-rose-100">
                                                    {{ __('حذف') }}
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-8 text-center text-slate-500">{{ __('لا توجد حسابات مالية بعد') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <section class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <div class="rounded-lg border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-4">
                        <h3 class="text-base font-semibold text-slate-800">{{ __('الرصيد الافتتاحي (مرة واحدة فقط)') }}</h3>
                    </div>
                    <form action="{{ route('setup.initial-data.opening-balance.store') }}" method="POST" class="grid grid-cols-1 gap-4 p-6 md:grid-cols-2">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-600">{{ __('الحساب') }}</label>
                            <select name="cash_box_id" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                                <option value="">{{ __('اختر الحساب') }}</option>
                                @foreach($cashBoxes as $box)
                                    <option value="{{ $box->id }}">{{ __($box->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600">{{ __('الرصيد المستهدف') }}</label>
                            <input type="number" step="0.01" name="opening_balance" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600">{{ __('تاريخ الإثبات') }}</label>
                            <input type="date" name="as_of_date" value="{{ now()->format('Y-m-d') }}" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600">{{ __('ملاحظة') }}</label>
                            <input type="text" name="notes" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                        </div>
                        <div class="md:col-span-2 flex justify-end">
                            <button type="submit" class="inline-flex items-center rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-700">
                                {{ __('تسجيل الرصيد الافتتاحي') }}
                            </button>
                        </div>
                    </form>
                </div>

                <div class="rounded-lg border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-4">
                        <h3 class="text-base font-semibold text-slate-800">{{ __('تحويل بين الحسابات') }}</h3>
                    </div>
                    <form action="{{ route('setup.initial-data.transfers.store') }}" method="POST" class="grid grid-cols-1 gap-4 p-6 md:grid-cols-2">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-600">{{ __('من حساب') }}</label>
                            <select name="from_cash_box_id" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                                <option value="">{{ __('اختر الحساب') }}</option>
                                @foreach($cashBoxes as $box)
                                    <option value="{{ $box->id }}">{{ __($box->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600">{{ __('إلى حساب') }}</label>
                            <select name="to_cash_box_id" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                                <option value="">{{ __('اختر الحساب') }}</option>
                                @foreach($cashBoxes as $box)
                                    <option value="{{ $box->id }}">{{ __($box->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600">{{ __('المبلغ') }}</label>
                            <input type="number" step="0.01" name="amount" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600">{{ __('تاريخ التحويل') }}</label>
                            <input type="date" name="transfer_date" value="{{ now()->format('Y-m-d') }}" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600">{{ __('رقم المرجع') }}</label>
                            <input type="text" name="reference_number" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600">{{ __('ملاحظة') }}</label>
                            <input type="text" name="notes" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                        </div>
                        <div class="md:col-span-2 flex justify-end">
                            <button type="submit" class="inline-flex items-center rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900">
                                {{ __('تنفيذ التحويل') }}
                            </button>
                        </div>
                    </form>
                </div>
            </section>

            <section class="rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h3 class="text-base font-semibold text-slate-800">{{ __('ديون الشركات الافتتاحية') }}</h3>
                </div>
                <div class="space-y-4 p-6">
                    <form action="{{ route('setup.initial-data.opening-debts.store') }}" method="POST" class="grid grid-cols-1 gap-3 rounded-lg border border-slate-200 bg-slate-50 p-4 md:grid-cols-5">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-600">{{ __('الشركة') }}</label>
                            <select name="insurance_company_id" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                                <option value="">{{ __('اختر الشركة') }}</option>
                                @foreach($companies as $company)
                                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600">{{ __('المبلغ') }}</label>
                            <input type="number" step="0.01" name="amount_due" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600">{{ __('تاريخ الإثبات') }}</label>
                            <input type="date" name="as_of_date" value="{{ now()->format('Y-m-d') }}" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600">{{ __('ملاحظة') }}</label>
                            <input type="text" name="notes" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                        </div>
                        <div class="flex items-end justify-end">
                            <button type="submit" class="inline-flex items-center rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-700">
                                {{ __('إضافة الدين') }}
                            </button>
                        </div>
                    </form>

                    <div class="overflow-x-auto rounded-lg border border-slate-200">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-3 py-2 text-right text-xs font-semibold text-slate-600">{{ __('الشركة') }}</th>
                                    <th class="px-3 py-2 text-right text-xs font-semibold text-slate-600">{{ __('إجمالي الدين') }}</th>
                                    <th class="px-3 py-2 text-right text-xs font-semibold text-slate-600">{{ __('المدفوع') }}</th>
                                    <th class="px-3 py-2 text-right text-xs font-semibold text-slate-600">{{ __('المتبقي') }}</th>
                                    <th class="px-3 py-2 text-right text-xs font-semibold text-slate-600">{{ __('الحالة') }}</th>
                                    <th class="px-3 py-2 text-right text-xs font-semibold text-slate-600">{{ __('سداد') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @forelse($openingDebts as $debt)
                                    <tr>
                                        <td class="px-3 py-2 font-semibold text-slate-800">{{ $debt->company->name ?? '-' }}</td>
                                        <td class="px-3 py-2 text-slate-700">{{ number_format((float) $debt->amount_due, 2) }} {{ __('د.م') }}</td>
                                        <td class="px-3 py-2 text-slate-700">{{ number_format((float) $debt->amount_paid, 2) }} {{ __('د.م') }}</td>
                                        <td class="px-3 py-2 font-semibold {{ $debt->amount_remaining > 0 ? 'text-amber-700' : 'text-emerald-700' }}">
                                            {{ number_format((float) $debt->amount_remaining, 2) }} {{ __('د.م') }}
                                        </td>
                                        <td class="px-3 py-2">
                                            <span class="rounded-full px-2 py-1 text-xs font-semibold {{
                                                $debt->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' :
                                                ($debt->payment_status === 'partial' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-700')
                                            }}">
                                                {{ $debt->payment_status === 'paid' ? __('مؤدى') : ($debt->payment_status === 'partial' ? __('جزئي') : __('غير مؤدى')) }}
                                            </span>
                                        </td>
                                        <td class="px-3 py-2">
                                            @if($debt->amount_remaining > 0)
                                                <form action="{{ route('setup.initial-data.opening-debts.pay', $debt) }}" method="POST" class="grid grid-cols-1 gap-2 md:grid-cols-9">
                                                    @csrf
                                                    <input type="number" step="0.01" name="amount" max="{{ $debt->amount_remaining }}" required placeholder="{{ __('المبلغ') }}" class="rounded-lg border-slate-300 text-xs">
                                                    <input type="date" name="payment_date" value="{{ now()->format('Y-m-d') }}" required class="rounded-lg border-slate-300 text-xs">
                                                    <select name="payment_method" class="rounded-lg border-slate-300 text-xs">
                                                        <option value="bank_transfer">{{ __('تحويل بنكي') }}</option>
                                                        <option value="cash">{{ __('نقدي') }}</option>
                                                        <option value="check">{{ __('شيك') }}</option>
                                                    </select>
                                                    <select name="cash_box_id" required class="rounded-lg border-slate-300 text-xs">
                                                        <option value="">{{ __('الحساب') }}</option>
                                                        @foreach($cashBoxes as $box)
                                                            <option value="{{ $box->id }}">{{ __($box->name) }}</option>
                                                        @endforeach
                                                    </select>
                                                    <input type="text" name="bank_reference" placeholder="{{ __('مرجع بنكي') }}" class="rounded-lg border-slate-300 text-xs">
                                                    <input type="text" name="check_number" placeholder="{{ __('رقم الشيك') }}" class="rounded-lg border-slate-300 text-xs">
                                                    <input type="text" name="check_bank_name" placeholder="{{ __('اسم بنك الشيك') }}" class="rounded-lg border-slate-300 text-xs">
                                                    <input type="date" name="check_due_date" class="rounded-lg border-slate-300 text-xs">
                                                    <button type="submit" class="rounded-lg bg-slate-800 px-2 py-1 text-xs font-semibold text-white hover:bg-slate-900">{{ __('سداد') }}</button>
                                                </form>
                                            @else
                                                <span class="text-xs text-slate-400">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">{{ __('لا توجد ديون افتتاحية مسجلة') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <section class="rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h3 class="text-base font-semibold text-slate-800">{{ __('سجل التحويلات والسدادات الافتتاحية') }}</h3>
                </div>
                <div class="grid grid-cols-1 gap-4 p-6 lg:grid-cols-2">
                    <div class="overflow-x-auto rounded-lg border border-slate-200">
                        <table class="min-w-full divide-y divide-slate-200 text-xs">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-2 py-2 text-right font-semibold text-slate-600">{{ __('التاريخ') }}</th>
                                    <th class="px-2 py-2 text-right font-semibold text-slate-600">{{ __('من') }}</th>
                                    <th class="px-2 py-2 text-right font-semibold text-slate-600">{{ __('إلى') }}</th>
                                    <th class="px-2 py-2 text-right font-semibold text-slate-600">{{ __('المبلغ') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @forelse($transfers as $transfer)
                                    <tr>
                                        <td class="px-2 py-2">{{ optional($transfer->transfer_date)->format('Y-m-d') }}</td>
                                        <td class="px-2 py-2">{{ isset($transfer->fromCashBox) ? __($transfer->fromCashBox->name) : '-' }}</td>
                                        <td class="px-2 py-2">{{ isset($transfer->toCashBox) ? __($transfer->toCashBox->name) : '-' }}</td>
                                        <td class="px-2 py-2 font-semibold">{{ number_format((float) $transfer->amount, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="px-2 py-4 text-center text-slate-500">{{ __('لا توجد تحويلات بعد') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="overflow-x-auto rounded-lg border border-slate-200">
                        <table class="min-w-full divide-y divide-slate-200 text-xs">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-2 py-2 text-right font-semibold text-slate-600">{{ __('التاريخ') }}</th>
                                    <th class="px-2 py-2 text-right font-semibold text-slate-600">{{ __('الشركة') }}</th>
                                    <th class="px-2 py-2 text-right font-semibold text-slate-600">{{ __('المبلغ') }}</th>
                                    <th class="px-2 py-2 text-right font-semibold text-slate-600">{{ __('الحساب') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @forelse($openingDebtPayments as $payment)
                                    <tr>
                                        <td class="px-2 py-2">{{ optional($payment->payment_date)->format('Y-m-d') }}</td>
                                        <td class="px-2 py-2">{{ $payment->debt->company->name ?? '-' }}</td>
                                        <td class="px-2 py-2 font-semibold">{{ number_format((float) $payment->amount, 2) }}</td>
                                        <td class="px-2 py-2">{{ isset($payment->cashBox) ? __($payment->cashBox->name) : '-' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="px-2 py-4 text-center text-slate-500">{{ __('لا توجد سدادات افتتاحية بعد') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
