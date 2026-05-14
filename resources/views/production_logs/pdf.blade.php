<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>سجل الإنتاج</title>
    <style>
        body { font-family: Arial, sans-serif; direction: rtl; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: right; font-size: 12px; }
        th { background-color: #4a5568; color: white; }
        tr:nth-child(even) { background-color: #f7fafc; }
        h2 { text-align: center; }
        .header { text-align: center; margin-bottom: 30px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>سجل الإنتاج - وكالة التأمين</h2>
        <p>تاريخ التقرير: {{ now()->format('Y-m-d') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>العميل</th>
                <th>الهاتف</th>
                <th>الشركة</th>
                <th>النوع</th>
                <th>رقم البوليصة</th>
                <th>السعر</th>
                <th>الرسوم</th>
                <th>الإجمالي</th>
                <th>الحالة</th>
                <th>الموظف</th>
                <th>التاريخ</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $log)
            <tr>
                <td>{{ $log->client_name }}</td>
                <td>{{ $log->client_phone }}</td>
                <td>{{ $log->insurance_company }}</td>
                <td>{{ $log->insurance_type }}</td>
                <td>{{ $log->policy_number }}</td>
                <td>{{ number_format($log->price, 2) }}</td>
                <td>{{ $log->installment_fees > 0 ? number_format($log->installment_fees, 2) : '-' }}</td>
                <td>{{ number_format($log->total_amount, 2) }}</td>
                <td>{{ $log->payment_status }}</td>
                <td>{{ $log->created_by }}</td>
                <td>{{ $log->created_at_log }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
