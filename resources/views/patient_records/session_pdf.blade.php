<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>سجل جلسة - غرفة {{ $room->room_number ?? $room->name }}</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 14px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #800000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #800000;
            margin: 0;
        }

        .info-card {
            background-color: #ecf0f1;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        /* تنسيقات جدول الهيدر الجديد لترتيب البيانات */
        .info-table {
            width: 100%;
            border-collapse: collapse;
            border: none;
        }

        .info-table td {
            border: none;
            /* إخفاء الحدود */
            padding: 8px 5px;
            text-align: right;
            width: 33.33%;
            /* تقسيم العرض بالتساوي لـ 3 أعمدة */
            font-size: 15px;
            background-color: transparent;
        }

        /* تنسيقات الجدول الرئيسي للمرضى */
        table.patients-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table.patients-table th,
        table.patients-table td {
            border: 1px solid #bdc3c7;
            padding: 10px;
            text-align: center;
        }

        table.patients-table th {
            background-color: #800000;
            color: white;
        }

        table.patients-table tr:nth-child(even) {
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
        <h1>تقرير الجلسة (قائمة المرضى)</h1>
    </div>

    <!-- بطاقة المعلومات بعد التعديل لتصبح 3 بيانات في كل صف -->
    <div class="info-card">
        <table class="info-table">
            <tr>
                <td><strong>الغرفة:</strong> {{ $room->room_number ?? ($room->name ?? 'غير محدد') }}</td>
                <td><strong>تاريخ الجلسة:</strong> {{ \Carbon\Carbon::parse($date)->format('Y-m-d') }}</td>
                <td><strong>يوم الجلسة:</strong> {{ $room->day_arabic ?? 'غير متوفر' }}</td>
            </tr>
            <tr>
                <td><strong>وقت الجلسة:</strong> <span dir="ltr">{{ $room->appointment_time ? \Carbon\Carbon::parse($room->appointment_time)->format('h:i A') : ($room->period_arabic ?? 'غير متوفر') }}</span></td>
                <td><strong>الممرض المسؤول:</strong> {{ $appointments->first()?->nurse?->name ?? 'غير محدد' }}</td>
                <td><strong>عدد المرضى:</strong> {{ $appointments->count() }}</td>
            </tr>
        </table>
    </div>

    <h3 style="color: #800000;">قائمة المرضى في هذه الجلسة:</h3>
    <table class="patients-table">
        <thead>
            <tr>
                <th>اسم المريض</th>
                <th>السرير</th>
                <th>حالة التحضير</th>
                <th>ملاحظات</th>
            </tr>
        </thead>
        <tbody>
            @forelse($appointments as $appointment)
                <tr>
                    <td>{{ $appointment->patient->user->name ?? 'غير متوفر' }}</td>
                    <td>{{ $appointment->bed->bed_number ?? 'غير محدد' }}</td>
                    <td>
                        @if ($appointment->preparation && $appointment->preparation->is_prepared)
                            <span class="badge-success">مُجهز</span>
                        @else
                            <span class="badge-danger">بانتظار التجهيز</span>
                        @endif
                    </td>
                    <td>{{ $appointment->preparation?->notes ?? '' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">لا يوجد مرضى مجدولين في هذه الجلسة.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>

</html>
