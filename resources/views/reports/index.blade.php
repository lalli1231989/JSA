<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">التقارير</h2>
                    <p class="text-sm text-gray-500">تقارير شهرية مفصلة للطباعة والمراجعة المحاسبية</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('reports.print-detailed', ['type' => 'company-payments'] + request()->query()) }}" target="_blank" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-900">طباعة أداء الشركات</a>
                    <a href="{{ route('reports.print-detailed', ['type' => 'expenses'] + request()->query()) }}" target="_blank" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-900">طباعة المصاريف</a>
                    <a href="{{ route('reports.print-detailed', ['type' => 'cancellations'] + request()->query()) }}" target="_blank" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-900">طباعة الإلغاءات</a>
                    <a href="{{ route('reports.print-detailed', ['type' => 'claims'] + request()->query()) }}" target="_blank" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-900">طباعة المطالبات</a>
                </div>
            </div>

            <form method="GET" class="grid grid-cols-1 gap-4 rounded-lg border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-4 xl:grid-cols-7">
                <div>
                    <label class="block text-sm font-medium text-gray-700">من تاريخ</label>
                    <input type="date" name="from_date" value="{{ request('from_date') }}" class="mt-1 block w-full border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">إلى تاريخ</label>
                    <input type="date" name="to_date" value="{{ request('to_date') }}" class="mt-1 block w-full border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">الشركة</label>
                    <select name="company_id" class="mt-1 block w-full border-gray-300 rounded-md">
                        <option value="">كل الشركات</option>
                        @foreach($companies as $company)
                            <option value="{{ $company->id }}" {{ request('company_id') == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">نوع التأمين</label>
                    <select name="insurance_type_id" class="mt-1 block w-full border-gray-300 rounded-md">
                        <option value="">الكل</option>
                        @foreach($types as $type)
                            <option value="{{ $type->id }}" {{ request('insurance_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">حالة الدفع</label>
                    <select name="payment_status" class="mt-1 block w-full border-gray-300 rounded-md">
                        <option value="">الكل</option>
                        <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>مدفوع</option>
                        <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>معلق</option>
                        <option value="partial" {{ request('payment_status') == 'partial' ? 'selected' : '' }}>جزئي</option>
                        <option value="debt" {{ request('payment_status') == 'debt' ? 'selected' : '' }}>دين</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">الصندوق</label>
                    <select name="cash_box_id" class="mt-1 block w-full border-gray-300 rounded-md">
                        <option value="">كل الصناديق</option>
                        @foreach($cashBoxes as $cashBox)
                            <option value="{{ $cashBox->id }}" {{ request('cash_box_id') == $cashBox->id ? 'selected' : '' }}>{{ $cashBox->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">حالة المطالبة</label>
                    <select name="claim_status" class="mt-1 block w-full border-gray-300 rounded-md">
                        <option value="">الكل</option>
                        <option value="reported" {{ request('claim_status') == 'reported' ? 'selected' : '' }}>مبلغة</option>
                        <option value="under_review" {{ request('claim_status') == 'under_review' ? 'selected' : '' }}>قيد المراجعة</option>
                        <option value="approved" {{ request('claim_status') == 'approved' ? 'selected' : '' }}>مقبولة</option>
                        <option value="rejected" {{ request('claim_status') == 'rejected' ? 'selected' : '' }}>مرفوضة</option>
                        <option value="settled" {{ request('claim_status') == 'settled' ? 'selected' : '' }}>محسومة</option>
                    </select>
                </div>
                <div class="md:col-span-4 xl:col-span-7 flex gap-2">
                    <button type="submit" class="rounded-md bg-slate-800 px-6 py-2 text-sm font-semibold text-white hover:bg-slate-900">عرض التقرير</button>
                    <a href="{{ route('reports.index') }}" class="rounded-md border border-slate-300 bg-white px-6 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">إلغاء الفلتر</a>
                </div>
            </form>

            <div class="grid grid-cols-2 md:grid-cols-4 xl:grid-cols-6 gap-4">
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">إجمالي البوالص</div>
                    <div class="text-xl font-bold text-slate-900">{{ number_format($totalAmount, 2) }} د.م</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">دفعات الزبناء</div>
                    <div class="text-xl font-bold text-slate-900">{{ number_format($totalPolicyPayments, 2) }} د.م</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">المصاريف</div>
                    <div class="text-xl font-bold text-slate-900">{{ number_format($totalExpenses, 2) }} د.م</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">أداءات الشركات</div>
                    <div class="text-xl font-bold text-slate-900">{{ number_format($totalCompanyPayments, 2) }} د.م</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">قيمة المطالبات</div>
                    <div class="text-xl font-bold text-slate-900">{{ number_format($totalClaims, 2) }} د.م</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <div class="text-xs font-semibold text-slate-500">المطالبات المحسومة</div>
                    <div class="text-xl font-bold text-slate-900">{{ number_format($totalClaimsSettled, 2) }} د.م</div>
                </div>
            </div>

            <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-gray-800">أداءات شركات التأمين</h3>
                    <a href="{{ route('reports.print-detailed', ['type' => 'company-payments'] + request()->query()) }}" target="_blank" class="text-sm font-semibold text-sky-700 hover:underline">طباعة هذا التقرير</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-3 text-right text-xs font-bold text-gray-500">تاريخ الأداء</th>
                                <th class="px-3 py-3 text-right text-xs font-bold text-gray-500">الشركة</th>
                                <th class="px-3 py-3 text-right text-xs font-bold text-gray-500">رقم العملية</th>
                                <th class="px-3 py-3 text-right text-xs font-bold text-gray-500">رقم البوليصة</th>
                                <th class="px-3 py-3 text-right text-xs font-bold text-gray-500">باسم</th>
                                <th class="px-3 py-3 text-right text-xs font-bold text-gray-500">النوع</th>
                                <th class="px-3 py-3 text-right text-xs font-bold text-gray-500">المبلغ للشركة</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($companyPayments as $payment)
                                @foreach($payment->policies as $policy)
                                    @php
                                        $commissionRate = $policy->insuranceType->commission_rate ?? 0;
                                        $companyDue = $policy->total_amount - ($policy->price * ($commissionRate / 100));
                                    @endphp
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-3 py-3 text-sm">{{ optional($payment->payment_date)->format('Y-m-d') }}</td>
                                        <td class="px-3 py-3 text-sm">{{ $payment->company->name ?? '-' }}</td>
                                        <td class="px-3 py-3 text-sm font-mono">{{ $payment->bank_reference ?? '-' }}</td>
                                        <td class="px-3 py-3 text-sm font-medium">{{ $policy->policy_number }}</td>
                                        <td class="px-3 py-3 text-sm">{{ $policy->client->full_name ?? '-' }}</td>
                                        <td class="px-3 py-3 text-sm">{{ $policy->insuranceType->name ?? '-' }}</td>
                                        <td class="px-3 py-3 text-sm font-bold text-slate-900">{{ number_format($companyDue, 2) }} د.م</td>
                                    </tr>
                                @endforeach
                            @empty
                                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">لا توجد أداءات شركات</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-gray-800">جرد المصاريف</h3>
                    <a href="{{ route('reports.print-detailed', ['type' => 'expenses'] + request()->query()) }}" target="_blank" class="text-sm font-semibold text-sky-700 hover:underline">طباعة هذا التقرير</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">التاريخ</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">العنوان</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">النوع</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">الصندوق</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">الموظف</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">المبلغ</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($expenses as $expense)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm">{{ optional($expense->expense_date)->format('Y-m-d') }}</td>
                                    <td class="px-4 py-3 text-sm font-medium">{{ $expense->title }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $expense->category_label }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $expense->cashBox->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $expense->creator->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm font-bold text-slate-900">{{ number_format($expense->amount, 2) }} د.م</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">لا توجد مصاريف</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-gray-800">الإلغاءات والفسخ</h3>
                    <a href="{{ route('reports.print-detailed', ['type' => 'cancellations'] + request()->query()) }}" target="_blank" class="text-sm font-semibold text-sky-700 hover:underline">طباعة هذا التقرير</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">التاريخ</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">العملية</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">البوليصة</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">العميل</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">الشركة</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">الموظف</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">ملاحظات</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($cancellationLogs as $log)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm">{{ optional($log->created_at)->format('Y-m-d') }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $log->operation_type_label }}</td>
                                    <td class="px-4 py-3 text-sm font-medium">{{ $log->policy_number }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $log->client_name }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $log->insurance_company }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $log->creator->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $log->notes ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">لا توجد إلغاءات أو فسخ</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-gray-800">المطالبات والحوادث</h3>
                    <a href="{{ route('reports.print-detailed', ['type' => 'claims'] + request()->query()) }}" target="_blank" class="text-sm font-semibold text-sky-700 hover:underline">طباعة هذا التقرير</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">رقم المطالبة</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">تاريخ الحادث</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">تاريخ التصريح</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">البوليصة</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">العميل</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">الشركة</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">النوع</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">الحالة</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-500">المبلغ</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($claims as $claim)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm font-medium">{{ $claim->claim_number }}</td>
                                    <td class="px-4 py-3 text-sm">{{ optional($claim->incident_date)->format('Y-m-d') }}</td>
                                    <td class="px-4 py-3 text-sm">{{ optional($claim->report_date)->format('Y-m-d') }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $claim->policy->policy_number ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $claim->policy->client->full_name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $claim->policy->insuranceCompany->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $claim->claimType->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $claim->status_label }}</td>
                                    <td class="px-4 py-3 text-sm font-bold text-slate-900">{{ number_format($claim->amount_claimed ?? 0, 2) }} د.م</td>
                                </tr>
                            @empty
                                <tr><td colspan="9" class="px-4 py-8 text-center text-gray-500">لا توجد مطالبات</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
