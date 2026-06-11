<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body { font-family: 'freeserif', sans-serif; direction: rtl; text-align: right; }
        .header { text-align: center; border-bottom: 2px solid #800000; padding-bottom: 10px; margin-bottom: 20px; }
        .room-info { margin-bottom: 20px; background: #f9f9f9; padding: 15px; border-radius: 10px; }
        .room-info table { width: 100%; border: none; }
        .room-info td { border: none; padding: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background-color: #800000; color: white; }
        .label { color: #555; font-size: 12px; }
        .val { font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>تفاصيل الغرفة رقم ({{ $room->room_number }})</h1>
        <p>تقرير الحالات داخل الغرفة - {{ date('Y/m/d') }}</p>
    </div>

    <div class="room-info">
        <table>
            <tr>
                <td><span class="label">نوع الغرفة:</span> <span class="val">{{ $room->is_infectious ? 'عزل' : 'عادية' }}</span></td>
                <td><span class="label">اليوم:</span> <span class="val">{{ $room->day_arabic }}</span></td>
                <td><span class="label">الوقت:</span> <span class="val" dir="ltr">{{ $room->appointment_time ? \Carbon\Carbon::parse($room->appointment_time)->format('h:i A') : $room->period_arabic }}</span></td>
            </tr>
            <tr>
                <td><span class="label">الممرض:</span> <span class="val">{{ $roomAppointments->first()?->nurse?->name ?? '—' }}</span></td>
                <td><span class="label">إجمالي المرضى:</span> <span class="val">{{ $roomAppointments->count() }}</span></td>
                <td></td>
            </tr>
        </table>
    </div>

    <h3>قائمة المرضى وتوزيع الأسرة</h3>
    <table>
        <thead>
            <tr>
                <th>م</th>
                <th>اسم المريض</th>
                <th>رقم السرير</th>
            </tr>
        </thead>
        <tbody>
            @foreach($roomAppointments as $index => $appointment)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $appointment->patient?->user?->name ?? '—' }}</td>
                <td>{{ $appointment->bed?->bed_number ?? '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
