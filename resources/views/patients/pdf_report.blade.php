<!DOCTYPE html>
<html dir="rtl" lang="ar">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        body {
            font-family: 'freeserif', sans-serif;
            /* ضروري جداً للعربية */
            direction: rtl;
            text-align: right;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #800000;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #800000;
            color: white;
            font-size: 14px;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>تقرير قائمة المرضى</h1>
        <p>تاريخ الاستخراج: {{ date('Y/m/d') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>م</th>
                <th>الاسم</th>
                <th>العمر</th>
                <th>الجنس</th>
                <th>رقم الهاتف</th>
                <th>الحالة</th>
                <th>فايرس</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($patients as $patient)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $patient->name }}</td>
                    <td>{{ $patient->patientInfo->age ?? '-' }}</td>
                    <td>{{ $patient->gender == 'male' ? 'أنثى' : 'ذكر' }}</td>
                    <td>{{ $patient->phone_number }}</td>
                    <td>{{ $patient->patientInfo->status_label ?? 'غير محدد' }}</td>
                    <td>
                        @if ($patient->patientInfo->is_infectious)
                            <span style="color: red;">نعم</span>
                        @else
                            <span>لا</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>
