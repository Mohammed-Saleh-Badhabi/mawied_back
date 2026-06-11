<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>سجل المريض - {{ $patient->user->name ?? '' }}</title>
    <style>
        body {

            font-family: sans-serif;
            font-size: 14px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #2c3e50;
            margin: 0;
        }

        .info-card {
            background-color: #ecf0f1;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .info-card p {
            margin: 5px 0;
            font-size: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #bdc3c7;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #34495e;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .badge-success {
            color: green;
            font-weight: bold;
        }

        .badge-danger {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>سجل جلسات المريض الطبية</h1>
    </div>

    <div class="info-card">
        <p><strong>اسم المريض:</strong> {{ $patient->user->name ?? 'غير متوفر' }}</p>
        <p><strong>رقم الهاتف:</strong> {{ $patient->user->phone_number ?? 'غير متوفر' }}</p>
        <p><strong>العمر:</strong> {{ $patient->age ?? 'غير محدد' }} سنة</p>
    </div>

    <h3 style="color: #2c3e50;">تفاصيل الجلسات السابقة:</h3>
    <table>
        <thead>
            <tr>
                <th>التاريخ</th>
                <th>اليوم</th>
                <th>الوقت</th>
                <th>الممرض/ة</th>
                <th>التحضير</th>
                <th>الضغط (قبل)</th>
                <th>الضغط (بعد)</th>
                <th>الوزن (قبل)</th>
                <th>الوزن (بعد)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($patient->appointments as $appointment)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('Y-m-d') }}</td>
                    <td>{{ $appointment->bed?->room?->day_arabic ?? 'غير متوفر' }}</td>
                    <td dir="ltr">{{ $appointment->appointment_time ? \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') : ($appointment->bed?->room?->period_arabic ?? 'غير متوفر') }}</td>
                    <td>{{ $appointment->nurse->name ?? 'غير محدد' }}</td>
                    <td>
                        @if ($appointment->preparation && $appointment->preparation->is_prepared)
                            <span class="badge-success">تم</span>
                        @else
                            <span class="badge-danger">لم يتم</span>
                        @endif
                    </td>
                    <td>{{ $appointment->preparation?->blood_pressure_before ?? '--' }}</td>
                    <td>{{ $appointment->preparation?->blood_pressure_after ?? '--' }}</td>
                    <td>{{ $appointment->preparation?->weight_before ? $appointment->preparation->weight_before . ' كجم' : '--' }}
                    </td>
                    <td>{{ $appointment->preparation?->weight_after ? $appointment->preparation->weight_after . ' كجم' : '--' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">لا توجد جلسات مسجلة لهذا المريض.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>

</html>
