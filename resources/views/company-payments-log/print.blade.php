<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <title>{{ __('سجل أداءات الشركات') }} - {{ \App\Models\Setting::get('company_name', config('app.name')) }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Cairo', 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            color: #334155;
            background: #fff;
            padding: 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid #1e3a5f;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header .logo { font-size: 20px; font-weight: bold; color: #1e3a5f; }
        .header .title { font-size: 18px; font-weight: bold; color: #1e3a5f; }
        .header .date { font-size: 11px; color: #64748b; }
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }
        .stat-box {
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 10px;
            text-align: center;
        }
        .stat-box .label { font-size: 10px; color: #64748b; font-weight: 600; }
        .stat-box .value { font-size: 18px; font-weight: bold; color: #1e3a5f; margin-top: 4px; }
        .stat-box.amount .value { color: #059669; }
        .stat-box.month .value { color: #0ea5e9; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th {
            background: #f8fafc;
            color: #475569;
            font-weight: 700;
            font-size: 10px;
            padding: 8px;
            border: 1px solid #e2e8f0;
            text-align: right;
        }
        td {
            padding: 8px;
            border: 1px solid #e2e8f0;
            font-size: 11px;
            vertical-align: middle;
        }
        tr:nth-child(even) { background: #f8fafc; }
        .method-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 700;
        }
        .method-cash { background: #d1fae5; color: #065f46; }
        .method-check { background: #fef3c7; color: #92400e; }
        .method-bank_transfer { background: #e0f2fe; color: #0369a1; }
        .method-direct_debit { background: #ede9fe; color: #5b21b6; }
        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            color: #64748b;
        }
        .text-center { text-align: center; }
        .font-bold { font-weight: 700; }
        .text-green { color: #059669; }
        .period-info {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 8px 12px;
            margin-bottom: 15px;
            font-size: 11px;
        }
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
        }
        @page { margin: 15mm; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <div class="logo">{{ \App\Models\Setting::get('company_name', 'Jossour Assurances') }}</div>
            <div class="date">{{ __('سجل أداءات الشركات') }}</div>
        </div>
        <div class="text-center">
            <div class="title">{{ __('تقرير مدفوعات الشركات') }}</div>
            <div class="date">{{ now()->format('Y-m-d H:i') }}</div>
        </div>
    </div>

    @if(request('period') || request('company_id') || request('payment_method'))
    <div class="period-info">
        <strong>{{ __('الفلاتر') }}:</strong>
        @if(request('period')) {{ __('الفترة') }}: {{ __(request('period')) }} | @endif
        @if(request('company_id')) {{ __('الشركة') }}: {{ $companies->firstWhere('id', request('company_id'))->name ?? '' }} | @endif
        @if(request('payment_method')) {{ __('طريقة الدفع') }}: {{ __(request('payment_method')) }} | @endif
        @if(request('date_from')) {{ __('من') }}: {{ request('date_from') }} @endif
        @if(request('date_to')) {{ __('إلى') }}: {{ request('date_to') }} @endif
    </div>
    @endif

    <div class="stats">
        <div class="stat-box">
            <div class="label">{{ __('إجمالي الدفعات') }}</div>
            <div class="value">{{ number_format($stats['total'] ?? 0) }}</div>
        </div>
        <div class="stat-box month">
            <div class="label">{{ __('هذا الشهر') }}</div>
            <div class="value">{{ number_format($stats['this_month'] ?? 0) }}</div>
        </div>
        <div class="stat-box amount">
            <div class="label">{{ __('إجمالي المبالغ') }}</div>
            <div class="value">{{ number_format($stats['total_amount'] ?? 0, 2) }}</div>
        </div>
        <div class="stat-box month">
            <div class="label">{{ __('هذا الشهر') }}</div>
            <div class="value">{{ number_format($stats['this_month_amount'] ?? 0, 2) }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>{{ __('الشركة') }}</th>
                <th>{{ __('الفترة') }}</th>
                <th>{{ __('التاريخ') }}</th>
                <th>{{ __('المبلغ') }}</th>
                <th>{{ __('طريقة الدفع') }}</th>
                <th>{{ __('تفاصيل') }}</th>
            </tr>
        </thead>
        <tbody>
            @php
                $methodLabels = [
                    'cash' => __('نقدي'), 'check' => __('شيك'),
                    'bank_transfer' => __('تحويل بنكي'), 'direct_debit' => __('خصم مباشر'),
                ];
            @endphp
            @forelse($payments ?? [] as $index => $payment)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="font-bold">{{ $payment->company->name ?? '-' }}</td>
                <td>
                    @if($payment->month && $payment->year)
                        {{ $payment->month }}/{{ $payment->year }}
                    @elseif($payment->period_start && $payment->period_end)
                        {{ $payment->period_start }} {{ __('إلى') }} {{ $payment->period_end }}
                    @else
                        -
                    @endif
                </td>
                <td>{{ optional($payment->payment_date)->format('Y-m-d') }}</td>
                <td class="text-green font-bold">{{ number_format($payment->amount, 2) }}</td>
                <td><span class="method-badge method-{{ $payment->payment_method }}">{{ $methodLabels[$payment->payment_method] ?? $payment->payment_method }}</span></td>
                <td>
                    @if($payment->check_number)
                        {{ __('شيك') }}: {{ $payment->check_number }}
                    @elseif($payment->reference)
                        {{ __('مرجع') }}: {{ $payment->reference }}
                    @else
                        -
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">{{ __('لا توجد دفعات مسجلة') }}</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <span>{{ \App\Models\Setting::get('company_name', 'Jossour Assurances') }}</span>
        <span>{{ __('تم الطباعة بتاريخ') }}: {{ now()->format('Y-m-d H:i') }}</span>
    </div>

    <div class="no-print" style="margin-top: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 8px 20px; background: #1e3a5f; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-family: inherit; font-size: 12px;">
            {{ __('طباعة') }}
        </button>
    </div>
</body>
</html>
