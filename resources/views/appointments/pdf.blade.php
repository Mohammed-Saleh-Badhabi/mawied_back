<!DOCTYPE html>
<html dir="rtl" lang="ar">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        body {
            font-family: 'freeserif', sans-serif;
            direction: rtl;
            text-align: right;
            font-size: 10pt;
        }

        .header {
            text-align: center;
            color: #800000;
            margin-bottom: 20px;
            border-bottom: 2px solid #800000;
            padding-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #800000;
            color: white;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .badge {
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 9pt;
        }

        .badge-isolation {
            background-color: #fee2e2;
            color: #b91c1c;
        }

        .badge-normal {
            background-color: #dcfce7;
            color: #15803d;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>تقرير توزيع الغرف والحجوزات اليومي</h1>
        <p>تاريخ التقرير: {{ date('Y/m/d') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>رقم الغرفة</th>
                <th>الممرض المسؤول</th>
                <th>اليوم</th>
                <th>الوقت</th>
                <th>الأسرة (كلي/متبقي)</th>
                <th>نوع الغرفة</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($roomsGrouped as $roomAppointments)
                @php
                    $room = $roomAppointments->first()->bed->room;
                    $nurse = $roomAppointments->first()->nurse;
                    $totalBeds = $room->beds->count();
                    $booked = $roomAppointments->count();
                    $remaining = $totalBeds - $booked;
                @endphp
                <tr>
                    <td style="font-weight: bold;">{{ $room->room_number }}</td>
                    <td>{{ $nurse->name ?? '—' }}</td>
                    <td>{{ $room->day_arabic }}</td>
                    <td dir="ltr">
                        {{ $room->appointment_time ? \Carbon\Carbon::parse($room->appointment_time)->format('h:i A') : $room->period_arabic }}
                    </td>
                    <td>{{ $totalBeds }} / <span style="color: green; font-weight: bold;">{{ $remaining }}</span>
                    </td>
                    <td>
                        <span class="badge {{ $room->is_infectious ? 'badge-isolation' : 'badge-normal' }}">
                            {{ $room->is_infectious ? 'عزل' : 'عادية' }}
                        </span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
