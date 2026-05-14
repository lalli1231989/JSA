<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; color: #111827; margin: 24px; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #111827; padding-bottom: 12px; margin-bottom: 18px; }
        h1 { font-size: 22px; margin: 0 0 6px; }
        .muted { color: #6b7280; font-size: 12px; }
        .summary { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 18px; }
        .box { border: 1px solid #d1d5db; border-radius: 6px; padding: 10px; }
        .box strong { display: block; font-size: 18px; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; font-size: 11px; }
        th, td { border: 1px solid #d1d5db; padding: 6px; text-align: right; vertical-align: top; }
        th { background: #f3f4f6; font-weight: 700; }
        .text-left { text-align: left; }
        .section { margin-top: 18px; }
        @media print {
            body { margin: 12mm; }
            .no-print { display: none; }
            table { page-break-inside: auto; }
            tr { page-break-inside: avoid; page-break-after: auto; }
        }
    </style>
</head>
<body>
    <button class="no-print" onclick="window.print()" style="margin-bottom:16px;padding:8px 14px;border:0;border-radius:6px;background:#2563eb;color:white;font-weight:bold;">طباعة</button>

    <div class="header">
        <div>
            <h1>{{ $title }}</h1>
            <div class="muted">
                الفترة:
                {{ $fromDate ?: 'البداية' }}
                إلى
                {{ $toDate ?: 'اليوم' }}
            </div>
        </div>
        <div class="muted text-left">
            تاريخ الطباعة: {{ now()->format('Y-m-d H:i') }}
        </div>
    </div>

    @if($type === 'company-payments')
        @php
            $policiesCount = $companyPayments->sum(fn($payment) => $payment->policies->count());
            $total = $companyPayments->sum('total_amount');
        @endphp
        <div class="summary">
            <div class="box">عدد الأداءات<strong>{{ $companyPayments->count() }}</strong></div>
            <div class="box">عدد البوالص المؤداة<strong>{{ $policiesCount }}</strong></div>
            <div class="box">المجموع<strong>{{ number_format($total, 2) }} د.م</strong></div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>تاريخ الأداء</th>
                    <th>الشركة</th>
                    <th>رقم العملية البنكية</th>
                    <th>رقم البوليصة</th>
                    <th>باسم</th>
                    <th>نوع التأمين</th>
                    <th>المبلغ للشركة</th>
                </tr>
            </thead>
            <tbody>
                @forelse($companyPayments as $payment)
                    @foreach($payment->policies as $policy)
                        @php
                            $commissionRate = $policy->insuranceType->commission_rate ?? 0;
                            $companyDue = $policy->total_amount - ($policy->price * ($commissionRate / 100));
                        @endphp
                        <tr>
                            <td>{{ optional($payment->payment_date)->format('Y-m-d') }}</td>
                            <td>{{ $payment->company->name ?? '-' }}</td>
                            <td>{{ $payment->bank_reference ?? '-' }}</td>
                            <td>{{ $policy->policy_number }}</td>
                            <td>{{ $policy->client->full_name ?? '-' }}</td>
                            <td>{{ $policy->insuranceType->name ?? '-' }}</td>
                            <td>{{ number_format($companyDue, 2) }} د.م</td>
                        </tr>
                    @endforeach
                @empty
                    <tr><td colspan="7">لا توجد بيانات</td></tr>
                @endforelse
            </tbody>
        </table>
    @endif

    @if($type === 'expenses')
        <div class="summary">
            <div class="box">عدد المصاريف<strong>{{ $expenses->count() }}</strong></div>
            <div class="box">المجموع<strong>{{ number_format($expenses->sum('amount'), 2) }} د.م</strong></div>
            <div class="box">عدد الصناديق<strong>{{ $expenses->pluck('cash_box_id')->filter()->unique()->count() }}</strong></div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>التاريخ</th>
                    <th>العنوان</th>
                    <th>النوع</th>
                    <th>الصندوق</th>
                    <th>الموظف</th>
                    <th>المبلغ</th>
                    <th>الوصف</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expenses as $expense)
                    <tr>
                        <td>{{ optional($expense->expense_date)->format('Y-m-d') }}</td>
                        <td>{{ $expense->title }}</td>
                        <td>{{ $expense->category_label }}</td>
                        <td>{{ $expense->cashBox->name ?? '-' }}</td>
                        <td>{{ $expense->creator->name ?? '-' }}</td>
                        <td>{{ number_format($expense->amount, 2) }} د.م</td>
                        <td>{{ $expense->description ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7">لا توجد بيانات</td></tr>
                @endforelse
            </tbody>
        </table>
    @endif

    @if($type === 'cancellations')
        <div class="summary">
            <div class="box">عدد العمليات<strong>{{ $cancellationLogs->count() }}</strong></div>
            <div class="box">إلغاءات<strong>{{ $cancellationLogs->where('operation_type', 'cancel')->count() }}</strong></div>
            <div class="box">فسخ<strong>{{ $cancellationLogs->whereIn('operation_type', ['terminate', 'annulation'])->count() }}</strong></div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>التاريخ</th>
                    <th>العملية</th>
                    <th>رقم البوليصة</th>
                    <th>العميل</th>
                    <th>الشركة</th>
                    <th>الموظف</th>
                    <th>ملاحظات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cancellationLogs as $log)
                    <tr>
                        <td>{{ optional($log->created_at)->format('Y-m-d') }}</td>
                        <td>{{ $log->operation_type_label }}</td>
                        <td>{{ $log->policy_number }}</td>
                        <td>{{ $log->client_name }}</td>
                        <td>{{ $log->insurance_company }}</td>
                        <td>{{ $log->creator->name ?? '-' }}</td>
                        <td>{{ $log->notes ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7">لا توجد بيانات</td></tr>
                @endforelse
            </tbody>
        </table>
    @endif

    @if($type === 'claims')
        <div class="summary">
            <div class="box">عدد المطالبات<strong>{{ $claims->count() }}</strong></div>
            <div class="box">المبلغ المطالب به<strong>{{ number_format($claims->sum('amount_claimed'), 2) }} د.م</strong></div>
            <div class="box">المبلغ المحسوم<strong>{{ number_format($claims->sum('amount_settled'), 2) }} د.م</strong></div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>رقم المطالبة</th>
                    <th>تاريخ الحادث</th>
                    <th>تاريخ التصريح</th>
                    <th>رقم البوليصة</th>
                    <th>العميل</th>
                    <th>الشركة</th>
                    <th>نوع المطالبة</th>
                    <th>الحالة</th>
                    <th>المبلغ المطالب به</th>
                    <th>المبلغ المحسوم</th>
                </tr>
            </thead>
            <tbody>
                @forelse($claims as $claim)
                    <tr>
                        <td>{{ $claim->claim_number }}</td>
                        <td>{{ optional($claim->incident_date)->format('Y-m-d') }}</td>
                        <td>{{ optional($claim->report_date)->format('Y-m-d') }}</td>
                        <td>{{ $claim->policy->policy_number ?? '-' }}</td>
                        <td>{{ $claim->policy->client->full_name ?? '-' }}</td>
                        <td>{{ $claim->policy->insuranceCompany->name ?? '-' }}</td>
                        <td>{{ $claim->claimType->name ?? '-' }}</td>
                        <td>{{ $claim->status_label }}</td>
                        <td>{{ number_format($claim->amount_claimed ?? 0, 2) }} د.م</td>
                        <td>{{ number_format($claim->amount_settled ?? 0, 2) }} د.م</td>
                    </tr>
                @empty
                    <tr><td colspan="10">لا توجد بيانات</td></tr>
                @endforelse
            </tbody>
        </table>
    @endif
</body>
</html>
