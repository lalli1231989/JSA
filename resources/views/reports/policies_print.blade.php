<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تقرير البواليص</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; color: #333; }
        h1 { text-align: center; color: #1f2937; margin-bottom: 5px; }
        .subtitle { text-align: center; color: #6b7280; margin-bottom: 20px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #d1d5db; padding: 8px; text-align: right; font-size: 13px; }
        th { background-color: #f3f4f6; font-weight: bold; }
        .text-center { text-align: center; }
        .total-row { background-color: #f9fafb; font-weight: bold; }
        .profit { color: #7c3aed; }
        @media print {
            .no-print { display: none; }
            body { margin: 0; }
        }
    </style>
</head>
<body>

    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; font-size: 16px; cursor: pointer;">
            🖨️ اضغط هنا للطباعة / حفظ PDF
        </button>
    </div>

    <h1>تقرير البواليص</h1>
    <div class="subtitle">تاريخ التقرير: {{ now()->format('Y-m-d') }}</div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>رقم البوليصة</th>
                <th>العميل</th>
                <th>النوع</th>
                <th>الشركة</th>
                <th>السعر</th>
                <th>الإجمالي</th>
                <th>الحالة</th>
                @if($role === 'admin')
                <th>الربح</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @php $total = 0; $totalProfit = 0; @endphp
            @foreach($policies as $index => $policy)
            @php
                $total += $policy->total_amount;
                $profit = ($policy->insuranceType ? $policy->price * ($policy->insuranceType->commission_rate / 100) : 0);
                $totalProfit += $profit;
            @endphp
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $policy->policy_number }}</td>
                <td>{{ $policy->client->full_name ?? '-' }}</td>
                <td>{{ $policy->insuranceType->name ?? '-' }}</td>
                <td>{{ $policy->insuranceCompany->name ?? '-' }}</td>
                <td>{{ number_format($policy->price, 2) }}</td>
                <td>{{ number_format($policy->total_amount, 2) }}</td>
                <td>{{ $policy->payment_status }}</td>
                @if($role === 'admin')
                <td class="profit">{{ number_format($profit, 2) }}</td>
                @endif
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="6" class="text-center">الإجمالي</td>
                <td>{{ number_format($total, 2) }}</td>
                <td></td>
                @if($role === 'admin')
                <td class="profit">{{ number_format($totalProfit, 2) }}</td>
                @endif
            </tr>
        </tbody>
    </table>

</body>
</html>
