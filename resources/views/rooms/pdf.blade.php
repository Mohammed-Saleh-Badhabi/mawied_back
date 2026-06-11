<!DOCTYPE html>
<html dir="rtl" lang="ar">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        body {
            font-family: 'freeserif', sans-serif;
            direction: rtl;
            text-align: right;
            font-size: 12px;
        }

        header {
            text-align: center;
            border-bottom: 2px solid #800000;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #800000;
            color: white;
        }

        .infectious {
            color: red;
            font-weight: bold;
        }

        .normal {
            color: blue;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>تقرير إحصائيات الغرف والأسرة</h1>
        <p>تاريخ الاستخراج: {{ date('Y/m/d H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>م</th>
                <th>رقم الغرفة</th>
                <th>اليوم</th>
                <th>الوقت</th>
                <th>نوع الغرفة</th>
                {{-- <th>إجمالي الأسرة</th>
                <th>الأسرة المشغولة</th> --}}
                <th>حالة الامتلاء</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rooms as $room)
                @php
                    $used = $room->appointments()->count();
                    $total = $room->beds()->count();
                @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $room->room_number }}</td>
                    <td>{{ $room->day_arabic }}</td>
                    <td dir="ltr">
                        {{ $room->appointment_time ? \Carbon\Carbon::parse($room->appointment_time)->format('h:i A') : $room->period_arabic }}
                    </td>
                    <td class="{{ $room->is_infectious ? 'infectious' : 'normal' }}">
                        {{ $room->is_infectious ? 'عزل' : 'عادية' }}
                    </td>
                    {{-- <td>{{ $total }}</td>
                    <td>{{ $used }}</td> --}}
                    <td>{{ $used }} / {{ $total }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
